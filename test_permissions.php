<?php
// Test web server user and permissions
echo "Web server user: " . get_current_user() . "\n";
echo "PHP version: " . phpversion() . "\n";

// Test if we can write to the current directory
$testFile = __DIR__ . '/test_permission_check.txt';
if (file_put_contents($testFile, 'test') !== false) {
    echo "Successfully wrote to " . __DIR__ . "\n";
    unlink($testFile);
} else {
    echo "Failed to write to " . __DIR__ . ". Check directory permissions.\n";}

// Test storage directory
$storageDir = __DIR__ . '/storage';
if (is_dir($storageDir)) {
    echo "Storage directory exists.\n";
    
    // Test creating a file in storage
    $testFile = $storageDir . '/permission_test.txt';
    if (file_put_contents($testFile, 'test') !== false) {
        echo "Successfully wrote to storage directory.\n";
        unlink($testFile);
    } else {
        echo "Failed to write to storage directory.\n";
    }
} else {
    echo "Storage directory does not exist.\n";
}
