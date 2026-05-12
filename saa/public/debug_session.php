<?php
echo "Current SESSION_DRIVER: " . config('session.driver') . "\n";
echo "Current SESSION_DOMAIN: " . config('session.domain') . "\n";
echo "Current APP_URL: " . config('app.url') . "\n";

$sessionsPath = storage_path('framework/sessions');
echo "Sessions path: " . $sessionsPath . "\n";
echo "Is writable: " . (is_writable($sessionsPath) ? "YES" : "NO") . "\n";

if (!is_dir($sessionsPath)) {
    echo "Creating sessions directory...\n";
    mkdir($sessionsPath, 0777, true);
}

echo "\nDone.";
