<?php
session_start();
$pageTitle = 'Weather - AirService';
require 'header.php';

$loggedIn = isset($_SESSION['user_id']);

$forecast = null;
$error = null;

// Example location: London
$lat = 51.5072;
$lon = -0.1276;
$apiUrl = "https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&daily=temperature_2m_max,temperature_2m_min&timezone=Europe%2FLondon";

// Call the Open-Meteo API
$raw = @file_get_contents($apiUrl);
if ($raw === false) {
    $error = 'Could not load live weather data. Please check your internet connection.';
} else {
    $forecast = json_decode($raw, true);
    if (!isset($forecast['daily'])) {
        $error = 'Weather data format was not as expected.';
    }
}
?>

<div class="weather-hero">
    <div class="weather-hero-content">
        <h1>Live Weather Forecast</h1>
        <p>Simple, live forecast powered by the free Open-Meteo API.</p>

        <div class="hero-buttons">
            <a class="btn" href="#forecast">View forecast</a>
            <?php if (!$loggedIn): ?>
                <a class="btn btn-secondary" href="login.php">Log in for full week</a>
            <?php endif; ?>
        </div>

        <?php if (!$loggedIn): ?>
            <p class="small-muted">
                Guests can see today’s weather. Log in to unlock the full week and extra world-weather info.
            </p>
        <?php else: ?>
            <p class="small-muted">
                You’re logged in – enjoy the full 7-day forecast and global weather links below.
            </p>
        <?php endif; ?>
    </div>
</div>

<div id="forecast">
    <h2 class="section-title">Forecast</h2>

    <?php if ($error !== null): ?>

        <p class="error"><?php echo htmlspecialchars($error); ?></p>

    <?php elseif ($forecast !== null): ?>

        <?php
        $dates   = $forecast['daily']['time'];
        $maxTemp = $forecast['daily']['temperature_2m_max'];
        $minTemp = $forecast['daily']['temperature_2m_min'];

        // 1 day for guests, full week for logged-in users
        $daysToShow = $loggedIn ? count($dates) : 1;
        ?>

        <div class="weather-grid">
            <?php for ($i = 0; $i < $daysToShow; $i++): ?>
                <div class="weather-card">
                    <h3><?php echo htmlspecialchars(date('D j M', strtotime($dates[$i]))); ?></h3>
                    <p>
                        High: <strong><?php echo htmlspecialchars($maxTemp[$i]); ?> °C</strong><br>
                        Low: <strong><?php echo htmlspecialchars($minTemp[$i]); ?> °C</strong>
                    </p>
                    <?php if ($i === 0): ?>
                        <p class="small-muted">Today</p>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>

        <p class="small-muted">
            Data source: <a href="https://open-meteo.com/" target="_blank">Open-Meteo</a>
        </p>

    <?php else: ?>
        <p>No weather data available.</p>
    <?php endif; ?>
</div>

<?php if ($loggedIn): ?>
    <h2 class="section-title">World weather news &amp; maps</h2>
    <p>As a logged-in user, you also get quick access to external weather information:</p>
    <ul class="link-list">
        <li><a href="https://www.metoffice.gov.uk/weather/world" target="_blank">Met Office – World Weather</a></li>
        <li><a href="https://www.bbc.com/weather" target="_blank">BBC Weather</a></li>
        <li><a href="https://www.accuweather.com/" target="_blank">AccuWeather global forecasts</a></li>
    </ul>
<?php endif; ?>

<?php require 'footer.php'; ?>
