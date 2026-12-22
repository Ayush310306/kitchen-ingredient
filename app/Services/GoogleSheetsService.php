<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;

class GoogleSheetsService
{
    public function appendUsages(array $usages): void
    {
        if (empty($usages)) {
            return;
        }

        $client = new Client();

        $client->setApplicationName('Restaurant Ingredient Tracker');

        $client->setScopes([
            Sheets::SPREADSHEETS
        ]);

        $client->setAuthConfig(
            base_path('storage/app/google/service-account.json')
        );

        $service = new Sheets($client);

        $spreadsheetId = config('services.google.sheet_id')
            ?: env('GOOGLE_SHEET_ID');

        if (!$spreadsheetId) {
            throw new \RuntimeException('Google Sheet ID is not configured.');
        }

        $values = [];

        foreach ($usages as $usage) {
            $values[] = [
                $usage['id'],
                $usage['chef_name'],
                $usage['ingredient_name'],
                $usage['quantity'],
                $usage['unit'],
                $usage['created_at'],
            ];
        }

        $body = new ValueRange([
            'values' => $values
        ]);

        $params = [
            'valueInputOption' => 'USER_ENTERED',
            'insertDataOption' => 'INSERT_ROWS'
        ];

        $service->spreadsheets_values->append(
            $spreadsheetId,
            'Usage Records!A:F',
            $body,
            $params
        );
    }
}
