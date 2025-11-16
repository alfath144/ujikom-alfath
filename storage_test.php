<?php

echo "Testing storage configuration...\n";

// Check if storage/app/public/fotos exists and is writable
$fotosDir = __DIR__ . '/storage/app/public/fotos';
if (!file_exists($fotosDir)) {
    echo "Creating directory: $fotosDir\n";
    if (!mkdir($fotosDir, 0755, true)) {
        die("Failed to create directory: $fotosDir\n");
    }
    echo "Directory created successfully\n";
} else {
    echo "Directory already exists: $fotosDir\n";
}

// Test file creation
$testFile = $fotosDir . '/test.txt';
if (file_put_contents($testFile, 'test') !== false) {
    echo "Successfully created test file: $testFile\n";
    
    // Test if file is readable
    if (file_exists($testFile)) {
        echo "Test file exists and is readable\n";
        
        // Test if file is accessible via web
        $webPath = '/storage/fotos/test.txt';
        $webUrl = 'http://' . $_SERVER['HTTP_HOST'] . $webPath;
        echo "Testing web access to: $webUrl\n";
        
        $headers = @get_headers($webUrl);
        if ($headers && strpos($headers[0], '200')) {
            echo "File is accessible via web\n";
        } else {
            echo "File is NOT accessible via web. Check your web server configuration.\n";
            echo "Make sure the storage symlink exists in the public directory.\n";
        }
        
        // Clean up
        unlink($testFile);
    } else {
        echo "Failed to verify test file\n";
    }
} else {
    echo "Failed to create test file. Check directory permissions.\n";
    echo "Make sure PHP has write permissions to: " . dirname($fotosDir) . "\n";
}

// Check if storage symlink exists
$symlink = __DIR__ . '/public/storage';
if (is_link($symlink) || is_dir($symlink)) {
    echo "Storage symlink exists: $symlink\n";
    echo "Symlink points to: " . readlink($symlink) . "\n";
} else {
    echo "Storage symlink does NOT exist. You need to create it with: php artisan storage:link\n";
}

echo "\nStorage test completed.\n";
