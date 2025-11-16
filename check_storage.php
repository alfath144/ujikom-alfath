90p8;;dwaaa<?php
// Test storage directory structure and permissions

echo "Checking storage directory structure and permissions...\n\n";

// Check if storage directory exists
$storagePath = __DIR__ . '/storage';
if (!file_exists($storagePath)) {
    die("Error: Storage directory does not exist at: $storagePath\n");
}

echo "✓ Storage directory exists: $storagePath\n";

// Check storage/app/public/fotos directory
$fotosPath = $storagePath . '/app/public/fotos';
if (!file_exists($fotosPath)) {
    echo "Creating directory: $fotosPath\n";
    if (!mkdir($fotosPath, 0755, true)) {
        echo "Error: Failed to create directory: $fotosPath\n";
    } else {
        echo "✓ Created directory: $fotosPath\n";
    }
} else {
    echo "✓ Fotos directory exists: $fotosPath\n";
}

// Check if storage is writable
$testFile = $storagePath . '/test_write.txt';
if (file_put_contents($testFile, 'test') !== false) {
    echo "✓ Storage directory is writable\n";
    unlink($testFile);
} else {
    echo "Error: Storage directory is not writable\n";
}

// Check if storage/app is writable
$appPath = $storagePath . '/app';
if (is_writable($appPath)) {
    echo "✓ Storage/app directory is writable\n";
} else {
    echo "Error: Storage/app directory is not writable\n";
}

// Check if storage/app/public is writable
$publicPath = $storagePath . '/app/public';
if (is_writable($publicPath)) {
    echo "✓ Storage/app/public directory is writable\n";
} else {
    echo "Error: Storage/app/public directory is not writable\n";
}

// Check if storage/app/public/fotos is writable
if (is_writable($fotosPath)) {
    echo "✓ Storage/app/public/fotos directory is writable\n";
} else {
    echo "Error: Storage/app/public/fotos directory is not writable\n";
}

// Check storage symlink
$symlink = __DIR__ . '/public/storage';
if (is_link($symlink) || is_dir($symlink)) {
    echo "✓ Storage symlink exists: $symlink\n";
    echo "  Symlink points to: " . readlink($symlink) . "\n";
} else {
    echo "Warning: Storage symlink does not exist. Run: php artisan storage:link\n";
}

echo "\nTest completed.\n";
