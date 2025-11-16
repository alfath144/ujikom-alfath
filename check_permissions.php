<?php
// Check web server user and permissions

echo "Web Server User: " . get_current_user() . "\n";
echo "PHP Version: " . phpversion() . "\n\n";

// Function to check if a directory is writable
function checkDir($path) {
    $exists = file_exists($path);
    $isDir = $exists ? is_dir($path) : false;
    $writable = $isDir ? is_writable($path) : false;
    
    echo ($exists ? "✓" : "✗") . " " . $path . "\n";
    if ($exists) {
        echo "   Directory: " . ($isDir ? "Yes" : "No") . "\n";
        echo "   Writable: " . ($writable ? "Yes" : "No") . "\n";
        echo "   Permissions: " . substr(sprintf('%o', fileperms($path)), -4) . "\n";
    }
    echo "\n";
    
    return $exists && $isDir && $writable;
}

// Check important directories
$dirs = [
    '.',
    'storage',
    'storage/app',
    'storage/app/public',
    'storage/app/public/fotos',
    'bootstrap/cache',
    'public'
];

foreach ($dirs as $dir) {
    echo "Checking: $dir\n";
    checkDir(__DIR__ . '/' . $dir);
}

// Try to create a test file
$testFile = __DIR__ . '/test_permission_check.txt';
if (file_put_contents($testFile, 'test') !== false) {
    echo "✓ Successfully created test file: $testFile\n";
    unlink($testFile);
} else {
    echo "✗ Failed to create test file in " . __DIR__ . "\n";
}

// Check storage symlink
$symlink = __DIR__ . '/public/storage';
if (is_link($symlink) || is_dir($symlink)) {
    echo "✓ Storage symlink exists: $symlink\n";
    echo "  Points to: " . readlink($symlink) . "\n";
} else {
    echo "✗ Storage symlink does not exist. Run: php artisan storage:link\n";
}

echo "\nTest completed.\n";
