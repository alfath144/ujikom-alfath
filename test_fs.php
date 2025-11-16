<?php

// Test file system operations
echo "Testing file system operations...\n";

// Test creating a directory
$testDir = __DIR__ . '/test_dir';
if (!file_exists($testDir)) {
    if (mkdir($testDir, 0755)) {
        echo "Created directory: $testDir\n";
        
        // Test creating a file
        $testFile = $testDir . '/test.txt';
        if (file_put_contents($testFile, 'test') !== false) {
            echo "Created test file: $testFile\n";
            
            // Test reading the file
            $content = file_get_contents($testFile);
            echo "File content: $content\n";
            
            // Test deleting the file
            if (unlink($testFile)) {
                echo "Deleted test file\n";
            } else {
                echo "Failed to delete test file\n";
            }
        } else {
            echo "Failed to create test file\n";
        }
        
        // Test deleting the directory
        if (rmdir($testDir)) {
            echo "Deleted test directory\n";
        } else {
            echo "Failed to delete test directory\n";
        }
    } else {
        echo "Failed to create test directory\n";
    }
} else {
    echo "Test directory already exists\n";
}

// Test storage directory
$storageDir = __DIR__ . '/storage';
if (is_dir($storageDir)) {
    echo "Storage directory exists: $storageDir\n";
    
    // Check if storage directory is writable
    $testFile = $storageDir . '/test_write.txt';
    if (file_put_contents($testFile, 'test') !== false) {
        echo "Successfully wrote to storage directory\n";
        unlink($testFile);
    } else {
        echo "Failed to write to storage directory. Check permissions.\n";
    }
    
    // Check storage/app/public/fotos
    $fotosDir = $storageDir . '/app/public/fotos';
    if (is_dir($fotosDir)) {
        echo "Fotos directory exists: $fotosDir\n";
        
        // Test writing to fotos directory
        $testFile = $fotosDir . '/test.txt';
        if (file_put_contents($testFile, 'test') !== false) {
            echo "Successfully wrote to fotos directory\n";
            unlink($testFile);
        } else {
            echo "Failed to write to fotos directory. Check permissions.\n";
        }
    } else {
        echo "Fotos directory does not exist. Creating...\n";
        if (mkdir($fotosDir, 0755, true)) {
            echo "Created fotos directory\n";
        } else {
            echo "Failed to create fotos directory. Check permissions.\n";
        }
    }
} else {
    echo "Storage directory does not exist. Make sure you're running this script from the Laravel root directory.\n";
}
