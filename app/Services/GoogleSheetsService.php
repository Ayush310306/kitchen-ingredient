<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;

class GoogleSheetsService
{
    public function appendUsage($usage)
    {
        $client = new Client();

        $client->setApplicationName('Restaurant Ingredient Tracker');

        $client->setScopes([
            Sheets::SPREADSHEETS
        ]);

        $client->setAuthConfig(
            base_path('storage/app/google/service-account.json')
        );

        $service = new Sheets($client);

        $spreadsheetId = env('GOOGLE_SHEET_ID');

        $range = 'Usage Records!A:F';

        $values = [
            [
                $usage->id,
                $usage->chef_name,
                $usage->ingredient_name,
                $usage->quantity,
                $usage->unit,
                $usage->created_at->format('d-m-Y H:i:s')
            ]
        ];

        $body = new ValueRange([
            'values' => $values
        ]);

        $params = [
            'valueInputOption' => 'USER_ENTERED',
            'insertDataOption' => 'INSERT_ROWS'
        ];

        $service->spreadsheets_values->append(
            $spreadsheetId,
            $range,
            $body,
            $params
        );
    }
}
