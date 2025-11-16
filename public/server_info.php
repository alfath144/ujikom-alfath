<?php
// Display server information
echo "<h1>Server Information</h1>";

echo "<h2>PHP Information</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Current User: " . get_current_user() . "<br>";
echo "Current Directory: " . __DIR__ . "<br>";

// Check if we can write to the current directory
$testFile = __DIR__ . '/test_write.txt';
if (file_put_contents($testFile, 'test') !== false) {
    echo "<div style='color:green'>✓ Can write to " . __DIR__ . "</div>";
    unlink($testFile);
} else {
    echo "<div style='color:red'>✗ Cannot write to " . __DIR__ . "</div>";
}

// Check storage directory
$storageDir = __DIR__ . '/../storage';
echo "<h2>Storage Directory</h2>";
if (is_dir($storageDir)) {
    echo "Storage directory exists: " . realpath($storageDir) . "<br>";
    
    // Check if storage is writable
    $testFile = $storageDir . '/test_write.txt';
    if (file_put_contents($testFile, 'test') !== false) {
        echo "<div style='color:green'>✓ Storage directory is writable</div>";
        unlink($testFile);
    } else {
        echo "<div style='color:red'>✗ Storage directory is not writable</div>";
    }
    
    // Check storage/app/public/fotos
    $fotosDir = $storageDir . '/app/public/fotos';
    if (is_dir($fotosDir)) {
        echo "Fotos directory exists: " . realpath($fotosDir) . "<br>";
        
        // Check if fotos directory is writable
        $testFile = $fotosDir . '/test_write.txt';
        if (file_put_contents($testFile, 'test') !== false) {
            echo "<div style='color:green'>✓ Fotos directory is writable</div>";
            unlink($testFile);
        } else {
            echo "<div style='color:red'>✗ Fotos directory is not writable</div>";
        }
    } else {
        echo "<div style='color:red'>✗ Fotos directory does not exist</div>";
    }
} else {
    echo "<div style='color:red'>✗ Storage directory does not exist</div>";
}

// Check storage symlink
$symlink = __DIR__ . '/storage';
if (is_link($symlink) || is_dir($symlink)) {
    echo "<h2>Storage Symlink</h2>";
    echo "Symlink exists and points to: " . readlink($symlink) . "<br>";
    
    // Test if the symlink is working
    $testFile = $symlink . '/test.txt';
    if (file_put_contents($testFile, 'test') !== false) {
        echo "<div style='color:green'>✓ Can write through symlink</div>";
        unlink($testFile);
    } else {
        echo "<div style='color:red'>✗ Cannot write through symlink</div>";
    }
} else {
    echo "<h2>Storage Symlink</h2>";
    echo "<div style='color:red'>✗ Storage symlink does not exist</div>";
    echo "Run: <code>php artisan storage:link</code> to create it<br>";
}

// Display permissions
function getFilePermissions($path) {
    $perms = fileperms($path);
    if (($perms & 0xC000) == 0xC000) $info = 's';
    elseif (($perms & 0xA000) == 0xA000) $info = 'l';
    elseif (($perms & 0x8000) == 0x8000) $info = '-';
    elseif (($perms & 0x6000) == 0x6000) $info = 'b';
    elseif (($perms & 0x4000) == 0x4000) $info = 'd';
    elseif (($perms & 0x2000) == 0x2000) $info = 'c';
    elseif (($perms & 0x1000) == 0x1000) $info = 'p';
    else $info = 'u';

    // Owner
    $info .= (($perms & 0x0100) ? 'r' : '-');
    $info .= (($perms & 0x0080) ? 'w' : '-');
    $info .= (($perms & 0x0040) ? (($perms & 0x0800) ? 's' : 'x' ) : (($perms & 0x0800) ? 'S' : '-'));

    // Group
    $info .= (($perms & 0x0020) ? 'r' : '-');
    $info .= (($perms & 0x0010) ? 'w' : '-');
    $info .= (($perms & 0x0008) ? (($perms & 0x0400) ? 's' : 'x' ) : (($perms & 0x0400) ? 'S' : '-'));

    // World
    $info .= (($perms & 0x0004) ? 'r' : '-');
    $info .= (($perms & 0x0002) ? 'w' : '-');
    $info .= (($perms & 0x0001) ? (($perms & 0x0200) ? 't' : 'x' ) : (($perms & 0x0200) ? 'T' : '-'));

    return $info;
}

echo "<h2>Directory Permissions</h2>";
$dirs = [
    'storage' => __DIR__ . '/../storage',
    'storage/app' => __DIR__ . '/../storage/app',
    'storage/app/public' => __DIR__ . '/../storage/app/public',
    'storage/app/public/fotos' => __DIR__ . '/../storage/app/public/fotos',
    'public' => __DIR__
];

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Directory</th><th>Exists</th><th>Writable</th><th>Permissions</th></tr>";

foreach ($dirs as $name => $dir) {
    $exists = file_exists($dir);
    $isWritable = $exists ? is_writable($dir) : false;
    $perms = $exists ? getFilePermissions($dir) : 'N/A';
    
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>" . ($exists ? '✓' : '✗') . "</td>";
    echo "<td>" . ($isWritable ? '✓' : '✗') . "</td>";
    echo "<td>$perms</td>";
    echo "</tr>";
}

echo "</table>";

// Display PHP info if requested
if (isset($_GET['phpinfo'])) {
    phpinfo();
}
?>
