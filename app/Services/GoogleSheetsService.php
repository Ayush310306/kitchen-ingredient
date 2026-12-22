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

        // Get Google credentials from Laravel environment configuration
        $encodedCredentials = config(
            'services.google.service_account_json_base64'
        );

        if (empty($encodedCredentials)) {
            throw new \RuntimeException(
                'Google service account credentials are missing.'
            );
        }

        // Decode Base64 credentials
        $decodedCredentials = base64_decode(
            $encodedCredentials,
            true
        );

        if ($decodedCredentials === false) {
            throw new \RuntimeException(
                'Invalid Base64 Google credentials.'
            );
        }

        // Convert decoded JSON into an array
        $credentials = json_decode(
            $decodedCredentials,
            true
        );

        if (
            !is_array($credentials) ||
            empty($credentials['client_email']) ||
            empty($credentials['private_key'])
        ) {
            throw new \RuntimeException(
                'Invalid Google service account JSON.'
            );
        }

        // Get Google Spreadsheet ID
        $spreadsheetId = config('services.google.sheet_id');

        if (empty($spreadsheetId)) {
            throw new \RuntimeException(
                'Google Sheet ID is not configured.'
            );
        }

        // Initialize Google API client
        $client = new Client();

        $client->setApplicationName(
            'Restaurant Ingredient Tracker'
        );

        $client->setScopes([
            Sheets::SPREADSHEETS
        ]);

        $client->setAuthConfig($credentials);

        $service = new Sheets($client);

        // Prepare usage records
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

        // Append records directly to Google Sheets
        $service->spreadsheets_values->append(
            $spreadsheetId,
            'Usage Records!A:F',
            $body,
            $params
        );
    }
}
