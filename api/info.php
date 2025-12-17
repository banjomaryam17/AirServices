<?php
// Simple JSON web service for AirService

header('Content-Type: application/json; charset=utf-8');

// Example data about project
$data = [
    'projectName' => 'AirService',
    'description' => 'A simple PHP web service demo with user login and weather.',
    'features' => [
        'User registration and login',
        'Session-based access control',
        'Styled HTML pages with navbar',
        'Live weather page using Open-Meteo',
        'Simple JSON API endpoint',
        'Database using MAMP or XAMPP'
    ]
];

// If user adds ?pretty=1 to the URL, format the JSON nicely
$pretty = isset($_GET['pretty']) && $_GET['pretty'] === '1';

$options = 0;
if ($pretty) {
    $options = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES;
}

echo json_encode($data, $options);
echo "\n";
