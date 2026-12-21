<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Chef;
use App\Models\Ingredient;
use App\Models\IngredientUsage;
use App\Services\GoogleSheetsService;

class DashboardController extends Controller
{
    // PUBLIC INVENTORY PAGE - No login required
    public function publicIndex()
    {
        $chefs = Chef::all();
        $ingredients = Ingredient::all();

        // No usage records are passed to the public page
        return view('inventory', compact(
            'chefs',
            'ingredients'
        ));
    }


    // ADMIN DASHBOARD - Login required
    public function index()
    {
        $chefs = Chef::all();
        $ingredients = Ingredient::all();

        // Only today's ingredient usage records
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


    // AI INGREDIENT RECOGNITION USING GEMINI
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
                                        'You are an ingredient recognition system. ' .
                                        'Identify exactly one food ingredient visible in this image. ' .
                                        'Choose ONLY from the following database ingredient names: ' .
                                        json_encode($ingredients) .
                                        '. Return ONLY the exact ingredient name from the list. ' .
                                        'If you cannot confidently identify it or there is no suitable match, ' .
                                        'return exactly NOT_FOUND. Do not guess.'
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
                        'temperature' => 0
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

            $recognizedName = trim(
                $response->json('candidates.0.content.parts.0.text', '')
            );

            $recognizedName = trim(
                $recognizedName,
                " \t\n\r\0\x0B`\"'"
            );

            if (
                $recognizedName === '' ||
                strtoupper($recognizedName) === 'NOT_FOUND'
            ) {
                return response()->json([
                    'message' => 'Ingredient could not be recognized. Please select it manually.'
                ]);
            }

            $ingredient = Ingredient::whereRaw(
                'LOWER(name) = ?',
                [mb_strtolower($recognizedName)]
            )->first();

            if (!$ingredient) {

                Log::warning(
                    'Gemini returned an unmatched ingredient: ' .
                    $recognizedName
                );

                return response()->json([
                    'message' => 'No matching ingredient found. Please select it manually.'
                ]);
            }

            return response()->json([
                'ingredient_id' => $ingredient->id,
                'ingredient_name' => $ingredient->name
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


    // SAVE INGREDIENT USAGE - PUBLIC AND ADMIN
    public function store(Request $request)
    {
        $request->validate([
            'chef_id' => 'required|exists:chefs,id',
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|in:kg,g,litre,ml'
        ]);

        $chef = Chef::findOrFail($request->chef_id);
        $ingredient = Ingredient::findOrFail($request->ingredient_id);

        $usage = IngredientUsage::create([
            'chef_id' => $chef->id,
            'chef_name' => $chef->name,
            'ingredient_id' => $ingredient->id,
            'ingredient_name' => $ingredient->name,
            'quantity' => $request->quantity,
            'unit' => $request->unit
        ]);

        $redirectRoute = Auth::check()
            ? 'dashboard'
            : 'inventory.public';

        try {

            $googleSheets = new GoogleSheetsService();
            $googleSheets->appendUsage($usage);

        } catch (\Throwable $e) {

            Log::error(
                'Google Sheets sync failed: ' . $e->getMessage()
            );

            return redirect()->route($redirectRoute)
                ->with(
                    'success',
                    'Record saved in MySQL, but Google Sheets sync failed. Check the Laravel log.'
                );
        }

        return redirect()->route($redirectRoute)
            ->with(
                'success',
                'Ingredient usage saved in MySQL and Google Sheets!'
            );
    }
}
