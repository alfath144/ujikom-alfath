<?php
// Web-accessible script to check server configuration and permissions

echo "<h1>Server Configuration Check</h1>";

echo "<h2>PHP Information</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Web Server User: " . get_current_user() . "<br>";
echo "Current Directory: " . __DIR__ . "<br>";

// Function to check directory permissions
function checkDir($path, $name) {
    $exists = file_exists($path);
    $isDir = $exists ? is_dir($path) : false;
    $writable = $isDir ? is_writable($path) : false;
    
    $status = $exists ? ($writable ? "<span style='color:green'>✓ OK</span>" : "<span style='color:orange'>✗ Not Writable</span>") : "<span style='color:red'>✗ Does Not Exist</span>";
    
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>$path</td>";
    echo "<td>$status</td>";
    echo "<td>" . ($exists ? substr(sprintf('%o', fileperms($path)), -4) : 'N/A') . "</td>";
    echo "</tr>";
    
    return $exists && $isDir && $writable;
}

// Check important directories
echo "<h2>Directory Permissions</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Directory</th><th>Path</th><th>Status</th><th>Permissions</th></tr>";

$base = dirname(__DIR__);
$dirs = [
    'Project Root' => $base,
    'Storage' => "$base/storage",
    'Storage/App' => "$base/storage/app",
    'Storage/App/Public' => "$base/storage/app/public",
    'Storage/App/Public/Fotos' => "$base/storage/app/public/fotos",
    'Bootstrap/Cache' => "$base/bootstrap/cache",
    'Public' => "$base/public"
];

foreach ($dirs as $name => $dir) {
    checkDir($dir, $name);
}

echo "</table>";

// Check storage symlink
echo "<h2>Storage Symlink</h2>";
$symlink = __DIR__ . '/storage';
if (is_link($symlink) || is_dir($symlink)) {
    echo "<div style='color:green'>✓ Storage symlink exists: " . realpath($symlink) . "</div>";
} else {
    echo "<div style='color:red'>✗ Storage symlink does not exist. Run: php artisan storage:link</div>";
}

// Test file writing
echo "<h2>File Writing Test</h2>";
$testFile = __DIR__ . '/test_write.txt';
if (file_put_contents($testFile, 'test') !== false) {
    echo "<div style='color:green'>✓ Successfully wrote to " . __DIR__ . "</div>";
    unlink($testFile);
} else {
    echo "<div style='color:red'>✗ Failed to write to " . __DIR__ . "</div>";
}

// Check GD Library (for image processing)
echo "<h2>PHP Extensions</h2>";
$extensions = ['gd', 'fileinfo', 'pdo_mysql', 'openssl', 'mbstring', 'tokenizer', 'xml', 'ctype', 'json'];
echo "<ul>";
foreach ($extensions as $ext) {
    echo "<li>" . $ext . ": " . (extension_loaded($ext) ? "<span style='color:green'>✓ Loaded</span>" : "<span style='color:red'>✗ Not Loaded</span>") . "</li>";
}
echo "</ul>";

// Display PHP info if requested
if (isset($_GET['phpinfo'])) {
    phpinfo();
}
?>
