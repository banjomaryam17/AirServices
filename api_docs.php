<?php
session_start();
$pageTitle = 'API Documentation - AirService';
require 'header.php';
?>

<h1>AirService API Documentation</h1>

<p>
    This project exposes a simple JSON web service that describes the AirService system.
    The endpoint is designed to be easy for both humans and other programs to consume.
</p>

<h2>Endpoint</h2>

<p><strong>HTTP method:</strong> GET</p>
<p><code>/AirService/api/info.php</code></p>

<p>Full URL on this server:</p>
<p><code>http://localhost/AIRSERVICE/api/info.php</code></p>

<h2>Response format</h2>

<p>
    The <code>info.php</code> endpoint returns data in
    <strong>JSON (JavaScript Object Notation)</strong>.
    JSON is a lightweight text format that is easy for both humans and programs to read and write,
    so it is commonly used for web services.
</p>

<p>The top-level JSON object contains three fields:</p>

<ul>
    <li>
        <code>projectName</code> – a string giving the name of this system.
        For this project the value is <code>"AirService"</code>.
    </li>
    <li>
        <code>description</code> – a string that briefly explains what the system does.
        In this API it summarises that AirService is a small PHP web application
        with login and a live weather page.
    </li>
    <li>
        <code>features</code> – an array (list) of strings.
        Each element in the array describes one key feature of the application,
        such as user registration, the weather page, or the JSON API itself.
    </li>
</ul>

<p>Every successful response is returned with:</p>

<ul>
    <li>HTTP status code <code>200 OK</code>, and</li>
    <li>
        the header
        <code>Content-Type: application/json; charset=utf-8</code>,
        which tells the client that the body contains JSON data encoded in UTF-8.
    </li>
</ul>

<p>
    Because the format is simple and self-describing, any client that can make an HTTP GET request
    and parse JSON (for example, a web browser, mobile app, or another server)
    can easily consume this web service.
</p>

<h2>Example response</h2>

<p>You can see a nicely formatted version by calling:</p>

<p>
    <code>http://localhost/AIRSERVICE/api/info.php?pretty=1</code>
</p>

<pre><?php
$example = [
    'projectName' => 'AirService',
    'description' => 'A simple PHP web service demo with user login and weather.',
    'features' => [
        'User registration and login',
        'Session-based access control',
        'Styled HTML pages with navbar',
        'Live weather page using Open-Meteo',
        'Simple JSON API endpoint'
    ]
];
echo htmlspecialchars(json_encode($example, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
?></pre>

<?php require 'footer.php'; ?>
