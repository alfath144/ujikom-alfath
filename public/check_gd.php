<?php
// Check GD library and image processing

echo "<h1>GD Library Test</h1>";

// Check if GD is installed
if (extension_loaded('gd') && function_exists('gd_info')) {
    echo "<div style='color:green'>✓ GD Library is installed</div>";
    
    // Display GD version
    $gdInfo = gd_info();
    echo "<h3>GD Version: " . $gdInfo['GD Version'] . "</h3>";
    
    // Display supported formats
    echo "<h3>Supported Formats:</h3>";
    echo "<ul>";
    echo "<li>GIF Support: " . ($gdInfo['GIF Read Support'] ? 'Yes' : 'No') . "</li>";
    echo "<li>JPEG Support: " . ($gdInfo['JPEG Support'] ? 'Yes' : 'No') . "</li>";
    echo "<li>PNG Support: " . ($gdInfo['PNG Support'] ? 'Yes' : 'No') . "</li>";
    echo "<li>WebP Support: " . ($gdInfo['WebP Support'] ?? 'No') . "</li>";
    echo "</ul>";
    
    // Test image creation
    echo "<h3>Image Creation Test:</h3>";
    $testImage = imagecreatetruecolor(200, 50);
    $bgColor = imagecolorallocate($testImage, 70, 130, 180);
    $textColor = imagecolorallocate($testImage, 255, 255, 255);
    
    imagefill($testImage, 0, 0, $bgColor);
    imagestring($testImage, 5, 10, 10, 'GD Library Works!', $textColor);
    
    // Save the image
    $testImagePath = __DIR__ . '/gd_test.png';
    imagepng($testImage, $testImagePath);
    imagedestroy($testImage);
    
    if (file_exists($testImagePath)) {
        echo "<div style='color:green'>✓ Successfully created test image</div>";
        echo "<div><img src='gd_test.png' alt='GD Test Image' style='border: 1px solid #000;'></div>";
        unlink($testImagePath); // Clean up
    } else {
        echo "<div style='color:red'>✗ Failed to create test image</div>";
    }
    
} else {
    echo "<div style='color:red'>✗ GD Library is NOT installed or enabled</div>";
    echo "<p>Please enable the GD extension in your php.ini file by uncommenting or adding:</p>";
    echo "<pre>extension=gd</pre>";
}

// Display PHP info for GD
echo "<h3>PHP Info for GD:</h3>";
ob_start();
phpinfo(INFO_MODULES);
$phpinfo = ob_get_clean();
$phpinfo = preg_replace('%^.*<div class=\"center\">(.*)<\/div>.*$%ms', '$1', $phpinfo);
echo $phpinfo;
?>
