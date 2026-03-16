<?php
// build.php

$apiKey = 'c00302d3322b4493b2f164559261203'; // Your API Key
$cities = ['London', 'Tokyo', 'Sydney', 'New York'];
$outputDir = __DIR__ . '/public';

// Ensure the public directory exists
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

echo "Starting SSG Build...\n";
echo "----------------------\n";

foreach ($cities as $city) {
    // 1. Fetch data from WeatherAPI
    $url = "http://api.weatherapi.com/v1/current.json?key={$apiKey}&q=" . urlencode($city);
    
    // Suppress warnings with @ in case the API call fails, so we can handle it gracefully
    $response = @file_get_contents($url);

    if ($response === false) {
        echo "[ERROR] Failed to fetch data for $city.\n";
        continue;
    }

    $weatherData = json_decode($response, true);

    // 2. Generate HTML using output buffering
    ob_start();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Weather in <?= htmlspecialchars($weatherData['location']['name']) ?></title>
        <style>
            body { font-family: sans-serif; padding: 2rem; max-width: 600px; margin: 0 auto; }
            .card { background: #f0f4f8; padding: 1.5rem; border-radius: 8px; margin-top: 1rem; }
            .flex { display: flex; align-items: center; gap: 1rem; }
            h2 { font-size: 3rem; margin: 0; }
            .note { margin-top: 2rem; font-size: 0.8rem; color: #666; }
        </style>
    </head>
    <body>
        <h1>Weather for <?= htmlspecialchars($weatherData['location']['name']) ?>, <?= htmlspecialchars($weatherData['location']['country']) ?></h1>
        
        <div class="card">
            <div class="flex">
                <img src="<?= htmlspecialchars($weatherData['current']['condition']['icon']) ?>" alt="<?= htmlspecialchars($weatherData['current']['condition']['text']) ?>">
                <h2><?= $weatherData['current']['temp_c'] ?>°C</h2>
            </div>
            
            <p style="font-size: 1.2rem; font-weight: bold;">
                <?= htmlspecialchars($weatherData['current']['condition']['text']) ?>
            </p>
            
            <ul style="list-style: none; padding: 0; margin-top: 1rem;">
                <li><strong>Humidity:</strong> <?= $weatherData['current']['humidity'] ?>%</li>
                <li><strong>Wind:</strong> <?= $weatherData['current']['wind_kph'] ?> km/h</li>
                <li><strong>Local Time:</strong> <?= htmlspecialchars($weatherData['location']['localtime']) ?></li>
            </ul>
        </div>

        <p class="note">
            * Note: Because this is a statically generated site, this data reflects the exact moment the build script was run (<?= date('Y-m-d H:i:s') ?>).
        </p>
    </body>
    </html>
    <?php
    $htmlContent = ob_get_clean();

    // 3. Save the static HTML file
    $filename = strtolower(str_replace(' ', '-', $city)) . '.html';
    $filepath = $outputDir . '/' . $filename;
    
    file_put_contents($filepath, $htmlContent);
    echo "[SUCCESS] Generated $filename\n";
}

echo "----------------------\n";
echo "Build complete! Your static files are in the /public folder.\n";