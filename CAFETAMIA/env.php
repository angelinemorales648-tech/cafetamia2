<?php
/**
 * env.php - .env Loader
 * I-require ito sa simula ng bawat PHP file na kailangan ng env vars.
 * Ilagay ang .env sa root ng project (katabi ng db.php).
 */

function loadEnv(string $path): void {
    if (!file_exists($path)) {
        die(".env file not found at: $path");
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (str_starts_with(trim($line), '#')) continue;

        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $key   = trim($key);
            $value = trim($value);
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Load the .env file — adjust path kung naiiba ang location
// Ng ganito:
loadEnv(__DIR__ . DIRECTORY_SEPARATOR . '.env');
