<?php

require __DIR__ . '/../vendor/autoload.php';

$client = new Google\Client();

$client->setApplicationName('Smoot Motor Gunung Sindur');
$client->setScopes([Google\Service\Sheets::SPREADSHEETS_READONLY]);

$client->setAuthConfig(__DIR__ . '/../credentials/google-service-account.json');

$service = new Google\Service\Sheets($client);

// Spreadsheet ID
$spreadsheetId = '1-hHJi6Sn9PRe3gSP5xD6h4e3KVji3kxkowvRE5Mrmkw';

// Nama Sheet
$range = 'Form Responses 1!A:J';