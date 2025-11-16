<?php
// Check and fix storage symlink and permissions

echo "<h1>Storage Configuration Check</h1>";

// Paths
$storagePath = dirname(__DIR__) . '/storage/app/public';
$publicPath = dirname(__DIR__) . '/public/storage';
$fotosPath = $storagePath . '/fotos';
$thumbsPath = $fotosPath . '/thumbs';

// Check if storage directory exists
if (!file_exists($storagePath)) {
    echo "<div style='color:red'>Error: Storage directory not found at: $storagePath</div>";
    exit;
} else {
    echo "<div>✓ Storage directory exists: $storagePath</div>";
}

// Check if fotos directory exists
if (!file_exists($fotosPath)) {
    if (mkdir($fotosPath, 0777, true)) {
        echo "<div>✓ Created fotos directory: $fotosPath</div>";
    } else {
        echo "<div style='color:red'>Error: Could not create fotos directory: $fotosPath</div>";
    }
} else {
    echo "<div>✓ Fotos directory exists: $fotosPath</div>";
}

// Check if thumbs directory exists
if (!file_exists($thumbsPath)) {
    if (mkdir($thumbsPath, 0777, true)) {
        echo "<div>✓ Created thumbs directory: $thumbsPath</div>";
    } else {
        echo "<div style='color:red'>Error: Could not create thumbs directory: $thumbsPath</div>";
    }
} else {
    echo "<div>✓ Thumbs directory exists: $thumbsPath</div>";
}

// Check storage symlink
if (file_exists($publicPath)) {
    if (is_link($publicPath) || is_dir($publicPath)) {
        $target = readlink($publicPath);
        echo "<div>✓ Storage symlink exists: $publicPath -> $target</div>";
        
        // Check if symlink points to the correct location
        $correctTarget = realpath(dirname(__DIR__) . '/storage/app/public');
        if (realpath($target) !== $correctTarget) {
            echo "<div style='color:orange'>Warning: Symlink points to wrong location. It should point to: $correctTarget</div>";
            // Remove incorrect symlink
            if (is_link($publicPath)) {
                unlink($publicPath);
                echo "<div>Removed incorrect symlink</div>";
            } else {
                echo "<div style='color:red'>Error: $publicPath is not a symlink. Please remove it manually.</div>";
            }
        }
    } else {
        echo "<div style='color:red'>Error: $publicPath exists but is not a symlink or directory</div>";
    }
} else {
    echo "<div style='color:orange'>Warning: Storage symlink does not exist at: $publicPath</div>";
}

// Try to create symlink if it doesn't exist or was removed
if (!file_exists($publicPath)) {
    if (PHP_OS === 'WINNT') {
        // Windows
        $cmd = 'mklink /J ' . escapeshellarg($publicPath) . ' ' . escapeshellarg($storagePath);
        $output = [];
        $return_var = 0;
        exec($cmd, $output, $return_var);
        
        if ($return_var === 0) {
            echo "<div style='color:green'>✓ Created storage symlink using mklink</div>";
        } else {
            echo "<div style='color:red'>Error creating symlink. Please run this command as Administrator:</div>";
            echo "<pre>mklink /J " . str_replace('/', '\\', $publicPath) . ' ' . str_replace('/', '\\', $storagePath) . "</pre>";
        }
    } else {
        // Unix/Linux
        if (symlink($storagePath, $publicPath)) {
            echo "<div style='color:green'>✓ Created storage symlink</div>";
        } else {
            echo "<div style='color:red'>Error creating symlink. Please run this command:</div>";
            echo "<pre>ln -s " . $storagePath . ' ' . $publicPath . "</pre>";
        }
    }
}

// Check permissions
echo "<h2>Directory Permissions</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Directory</th><th>Exists</th><th>Writable</th><th>Permissions</th></tr>";

$dirs = [
    'storage' => dirname($storagePath),
    'storage/app' => dirname($storagePath),
    'storage/app/public' => $storagePath,
    'storage/app/public/fotos' => $fotosPath,
    'storage/app/public/fotos/thumbs' => $thumbsPath,
    'public' => dirname($publicPath)
];

foreach ($dirs as $name => $dir) {
    $exists = file_exists($dir);
    $writable = $exists ? is_writable($dir) : false;
    $perms = $exists ? substr(sprintf('%o', fileperms($dir)), -4) : 'N/A';
    
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>" . ($exists ? '✓' : '✗') . "</td>";
    echo "<td>" . ($writable ? '✓' : '✗') . "</td>";
    echo "<td>$perms</td>";
    echo "</tr>";
    
    // Try to fix permissions if not writable
    if ($exists && !$writable) {
        if (chmod($dir, 0755)) {
            echo "<tr><td colspan='4' style='color:green'>Fixed permissions for $name</td></tr>";
        } else {
            echo "<tr><td colspan='4' style='color:red'>Failed to fix permissions for $name. Please run: <pre>chmod 755 $dir</pre></td></tr>";
        }
    }
}

echo "</table>";

// Check if we can access the images
echo "<h2>Test Image Access</h2>";
$testImage = $fotosPath . '/test_image.jpg';
$testThumb = $thumbsPath . '/test_thumb.jpg';

// Create a test image if it doesn't exist
if (!file_exists($testImage)) {
    $im = imagecreatetruecolor(100, 50);
    $bg = imagecolorallocate($im, 0, 0, 0);
    $textColor = imagecolorallocate($im, 255, 255, 255);
    imagefilledrectangle($im, 0, 0, 99, 49, $bg);
    imagestring($im, 5, 10, 10, 'Test Image', $textColor);
    imagejpeg($im, $testImage, 90);
    imagedestroy($im);
    
    // Create a thumbnail
    $im = imagecreatetruecolor(50, 25);
    imagecopyresampled($im, imagecreatefromjpeg($testImage), 0, 0, 0, 0, 50, 25, 100, 50);
    imagejpeg($im, $testThumb, 90);
    imagedestroy($im);
    
    echo "<div>Created test images:</div>";
}

// Display test images if they exist
if (file_exists($testImage)) {
    $webImage = str_replace(dirname(__DIR__) . '/public', '', $testImage);
    $webThumb = str_replace(dirname(__DIR__) . '/public', '', $testThumb);
    
    echo "<div style='margin: 20px 0;'>";
    echo "<div>Test Image: <a href='$webImage' target='_blank'>$webImage</a></div>";
    echo "<div>Test Thumbnail: <a href='$webThumb' target='_blank'>$webThumb</a></div>";
    echo "<div style='margin-top: 10px;'>";
    echo "<img src='$webImage' style='border: 1px solid #ccc; margin-right: 20px;' title='Test Image'>";
    echo "<img src='$webThumb' style='border: 1px solid #ccc;' title='Test Thumbnail'>";
    echo "</div>";
    echo "</div>";
}

// Check .htaccess file
$htaccess = dirname(__DIR__) . '/public/.htaccess';
if (!file_exists($htaccess)) {
    echo "<h2>.htaccess File</h2>";
    echo "<div style='color:orange'>.htaccess file is missing. Creating a default one...</div>";
    
    $htaccessContent = "<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>";
    
    if (file_put_contents($htaccess, $htaccessContent)) {
        echo "<div style='color:green'>✓ Created .htaccess file</div>";
    } else {
        echo "<div style='color:red'>Error creating .htaccess file. Please create it manually with the following content:</div>";
        echo "<pre>" . htmlspecialchars($htaccessContent) . "</pre>";
    }
}

echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li>Check if the test images above are displayed correctly</li>";
echo "<li>If you see broken images, make sure the storage symlink is properly created</li>";
echo "<li>If you're on Windows, you might need to run the command prompt as Administrator to create the symlink</li>";
echo "<li>After fixing the symlink, refresh this page to verify the images load correctly</li>";
echo "</ol>";

echo "<h2>Manual Symlink Creation (if needed)</h2>";
echo "<p>If the automatic symlink creation failed, please follow these steps:</p>";
echo "<ol>";
echo "<li>Open Command Prompt as Administrator</li>";
echo "<li>Run this command:</li>";
echo "</ol>";
echo "<pre>mklink /J " . str_replace('/', '\\', $publicPath) . ' ' . str_replace('/', '\\', $storagePath) . "</pre>";

echo "<p>After creating the symlink, <a href=''>refresh this page</a> to verify everything is working.</p>";
?>
