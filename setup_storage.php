<?php

/**
 * Setup script untuk project SMKN 4 Gallery
 * Jalankan script ini setiap kali import project atau deploy
 */

echo "=== SMKN 4 GALLERY SETUP ===\n\n";

// 1. Create storage directories
echo "1. Creating storage directories...\n";
$directories = [
    'storage/app/public',
    'storage/app/public/fotos',
    'storage/app/public/gallery-covers',
    'storage/app/public/gallery-photos',
    'storage/app/public/thumbs',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        echo "   Created: {$dir}\n";
    } else {
        echo "   Exists: {$dir}\n";
    }
}

// 2. Set permissions (for Unix-like systems)
if (PHP_OS_FAMILY !== 'Windows') {
    echo "\n2. Setting permissions...\n";
    $commands = [
        'chmod -R 755 storage',
        'chmod -R 755 bootstrap/cache'
    ];
    
    foreach ($commands as $cmd) {
        exec($cmd, $output, $return);
        if ($return === 0) {
            echo "   ✓ {$cmd}\n";
        } else {
            echo "   ✗ {$cmd}\n";
        }
    }
} else {
    echo "\n2. Skipping permissions (Windows system)\n";
}

// 3. Create symlink or copy files
echo "\n3. Setting up public storage access...\n";
$sourceDir = __DIR__ . '/storage/app/public';
$targetDir = __DIR__ . '/public/storage';

// Remove existing target
if (is_dir($targetDir) || is_link($targetDir)) {
    if (is_link($targetDir)) {
        unlink($targetDir);
        echo "   Removed existing symlink\n";
    } else {
        removeDirectory($targetDir);
        echo "   Removed existing directory\n";
    }
}

// Try to create symlink first (works on Unix-like systems)
if (PHP_OS_FAMILY !== 'Windows') {
    if (symlink($sourceDir, $targetDir)) {
        echo "   ✓ Created symlink: {$targetDir} -> {$sourceDir}\n";
    } else {
        echo "   ✗ Failed to create symlink, copying files instead\n";
        copyRecursive($sourceDir, $targetDir);
        echo "   ✓ Copied files to public/storage\n";
    }
} else {
    // On Windows, just copy files
    copyRecursive($sourceDir, $targetDir);
    echo "   ✓ Copied files to public/storage (Windows)\n";
}

// 4. Test file access
echo "\n4. Testing file access...\n";
$testFiles = [
    'fotos/1756450718_B1kCOPWCUAAWix6.jpg',
    'gallery-covers/EToFsYBH7D53oblZYAvV21WKLPScbY3tAlVNwDwa.jpg'
];

foreach ($testFiles as $testFile) {
    $fullPath = $targetDir . '/' . $testFile;
    if (file_exists($fullPath)) {
        echo "   ✓ {$testFile} - " . filesize($fullPath) . " bytes\n";
    } else {
        echo "   ✗ {$testFile} - NOT FOUND\n";
    }
}

echo "\n=== SETUP COMPLETED ===\n";
echo "Your SMKN 4 Gallery is ready to use!\n";
echo "Run 'php artisan serve' to start the development server.\n";

/**
 * Remove directory recursively
 */
function removeDirectory($dir) {
    if (is_dir($dir)) {
        $objects = scandir($dir);
        foreach ($objects as $object) {
            if ($object != "." && $object != "..") {
                if (is_dir($dir . "/" . $object)) {
                    removeDirectory($dir . "/" . $object);
                } else {
                    unlink($dir . "/" . $object);
                }
            }
        }
        rmdir($dir);
    }
}

/**
 * Copy files recursively
 */
function copyRecursive($src, $dst) {
    $dir = opendir($src);
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    
    while (($file = readdir($dir)) !== false) {
        if ($file != '.' && $file != '..') {
            $srcFile = $src . '/' . $file;
            $dstFile = $dst . '/' . $file;
            
            if (is_dir($srcFile)) {
                copyRecursive($srcFile, $dstFile);
            } else {
                copy($srcFile, $dstFile);
            }
        }
    }
    closedir($dir);
}
