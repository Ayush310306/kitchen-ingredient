<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

use App\Models\Chef;
use App\Models\Ingredient;
use App\Models\IngredientUsage;
use App\Services\GoogleSheetsService;

class DashboardController extends Controller
{
    // CHEF INVENTORY PAGE
    public function publicIndex()
    {
        $chef = Auth::guard('chef')->user();

        if (!$chef) {
            return redirect()->route('chef.login');
        }

        $ingredients = Ingredient::all();

        return view('inventory', compact('chef', 'ingredients'));
    }


    // ADMIN DASHBOARD
    public function index()
    {
        $chefs = Chef::all();
        $ingredients = Ingredient::all();

        $recentUsages = IngredientUsage::whereDate(
            'created_at',
            today()
        )
        ->latest()
        ->get();

        return view('dashboard', compact(
            'chefs',
            'ingredients',
            'recentUsages'
        ));
    }


    // AI MULTIPLE INGREDIENT RECOGNITION USING GEMINI
    public function recognizeIngredient(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        try {

            $ingredients = Ingredient::pluck('name')->toArray();

            $image = base64_encode(
                file_get_contents($request->file('image')->getRealPath())
            );

            $mimeType = $request->file('image')->getMimeType();

            $apiKey = config('services.gemini.key');

            if (!$apiKey) {

                Log::error('Gemini API key is missing.');

                return response()->json([
                    'message' => 'Gemini API key is not configured.'
                ], 500);
            }

            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey
            ])
            ->timeout(60)
            ->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent',
                [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' =>
                                        'You are a food ingredient recognition system. ' .
                                        'Examine the image and identify all clearly visible, distinct food ingredients. ' .
                                        'Choose ingredient names ONLY from this database list: ' .
                                        json_encode($ingredients) .
                                        '. Return ONLY a valid JSON array of exact ingredient names. ' .
                                        'Example: ["Tomato", "Onion", "Potato"]. ' .
                                        'Do not return quantities, descriptions, markdown, or explanations. ' .
                                        'Do not guess or include ingredients that are not clearly visible. ' .
                                        'If no ingredient can be confidently identified, return [].'
                                ],
                                [
                                    'inline_data' => [
                                        'mime_type' => $mimeType,
                                        'data' => $image
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0,
                        'responseMimeType' => 'application/json'
                    ]
                ]
            );

            if (!$response->successful()) {

                Log::error(
                    'Gemini API error: ' . $response->body()
                );

                return response()->json([
                    'message' => 'Gemini recognition failed. Check the Laravel log.'
                ], 502);
            }

            $recognizedText = trim(
                $response->json('candidates.0.content.parts.0.text', '')
            );

            $recognizedNames = json_decode($recognizedText, true);

            if (!is_array($recognizedNames) ||
                json_last_error() !== JSON_ERROR_NONE) {

                Log::warning(
                    'Invalid Gemini recognition response: ' . $recognizedText
                );

                return response()->json([
                    'message' => 'Could not process the recognized ingredients. Please try again.'
                ], 502);
            }

            $matchedIngredients = [];
            $unmatchedIngredients = [];
            $matchedIds = [];

            foreach ($recognizedNames as $recognizedName) {

                if (!is_string($recognizedName) ||
                    trim($recognizedName) === '') {
                    continue;
                }

                $recognizedName = trim($recognizedName);

                $ingredient = Ingredient::whereRaw(
                    'LOWER(name) = ?',
                    [mb_strtolower($recognizedName)]
                )->first();

                if (!$ingredient) {

                    $unmatchedIngredients[] = $recognizedName;

                    continue;
                }

                if (in_array($ingredient->id, $matchedIds)) {
                    continue;
                }

                $matchedIds[] = $ingredient->id;

                $matchedIngredients[] = [
                    'ingredient_id' => $ingredient->id,
                    'ingredient_name' => $ingredient->name
                ];
            }

            if (empty($matchedIngredients)) {

                return response()->json([
                    'message' => 'No matching ingredients could be recognized. Please add them manually.'
                ]);
            }

            return response()->json([
                'ingredients' => $matchedIngredients,
                'unmatched' => $unmatchedIngredients
            ]);

        } catch (\Throwable $e) {

            Log::error(
                'Gemini ingredient recognition error: ' .
                $e->getMessage()
            );

            return response()->json([
                'message' => 'Something went wrong during ingredient recognition.'
            ], 500);
        }
    }


    // SAVE MULTIPLE INGREDIENT USAGES
    public function store(Request $request)
    {
        $chefUser = Auth::guard('chef')->user();
        $adminUser = Auth::guard('web')->user();

        if (!$chefUser && !$adminUser) {
            abort(403);
        }

        $rules = [
            'ingredients' => 'required|array|min:1|max:100',
            'ingredients.*.ingredient_id' => 'required|integer|distinct|exists:ingredients,id',
            'ingredients.*.quantity' => 'required|numeric|min:0.01',
            'ingredients.*.unit' => 'required|in:kg,g,litre,ml',
        ];

        if (!$chefUser) {
            $rules['chef_id'] = 'required|exists:chefs,id';
        }

        $validated = $request->validate($rules);

        // Determine the chef
        if ($chefUser) {

            $chef = $chefUser;

        } else {

            $chef = Chef::findOrFail($validated['chef_id']);
        }

        // Create all usage records in the database
        $savedUsages = DB::transaction(function () use ($validated, $chef) {

            $usages = [];

            foreach ($validated['ingredients'] as $item) {

                $ingredient = Ingredient::findOrFail(
                    $item['ingredient_id']
                );

                $usage = IngredientUsage::create([
                    'chef_id' => $chef->id,
                    'chef_name' => $chef->name,
                    'ingredient_id' => $ingredient->id,
                    'ingredient_name' => $ingredient->name,
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                ]);

                $usages[] = $usage;
            }

            return $usages;
        });


        // SEND EACH SAVED RECORD TO GOOGLE SHEETS
        $sheetsSuccess = 0;
        $sheetsFailed = 0;

        try {

            $googleSheets = new GoogleSheetsService();

            foreach ($savedUsages as $usage) {

                try {

                    $googleSheets->appendUsage($usage);

                    $sheetsSuccess++;

                    Log::info('Google Sheets sync successful', [
                        'usage_id' => $usage->id,
                        'ingredient' => $usage->ingredient_name,
                        'chef' => $usage->chef_name,
                    ]);

                } catch (\Throwable $e) {

                    $sheetsFailed++;

                    Log::error('Google Sheets append failed', [
                        'usage_id' => $usage->id,
                        'ingredient' => $usage->ingredient_name,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

        } catch (\Throwable $e) {

            $sheetsFailed = count($savedUsages);

            Log::error('Google Sheets service initialization failed', [
                'error' => $e->getMessage(),
            ]);
        }


        // RESPONSE
        $message = count($savedUsages) .
            ' ingredient usage record(s) saved successfully.';

        if ($sheetsFailed === 0) {

            $message .= ' All records were also synced to Google Sheets.';

        } elseif ($sheetsSuccess > 0) {

            $message .= ' Some records could not be synced to Google Sheets. Check the Laravel log.';

        } else {

            $message .= ' However, Google Sheets sync failed. Check the Laravel log.';
        }

        if ($chefUser) {

            return redirect()->route('inventory.public')
                ->with('success', $message);

        }

        return redirect()->route('dashboard')
            ->with('success', $message);
    }
}
