<?php
// Test image processing functionality

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Process uploaded file
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $uploadDir = __DIR__ . '/../storage/app/public/fotos/';
    $thumbDir = $uploadDir . 'thumbs/';
    
    // Create directories if they don't exist
    if (!file_exists($thumbDir)) {
        mkdir($thumbDir, 0777, true);
    }
    
    $originalFile = $uploadDir . basename($_FILES['image']['name']);
    $thumbFile = $thumbDir . 'thumb_' . basename($_FILES['image']['name']);
    
    // Move uploaded file
    if (move_uploaded_file($_FILES['image']['tmp_name'], $originalFile)) {
        // Create thumbnail (200x200)
        createThumbnail($originalFile, $thumbFile, 200);
        
        echo "<div style='color:green'>Image processed successfully!</div>";
        echo "<div>Original: <a href='/storage/fotos/" . basename($originalFile) . "' target='_blank'>View</a></div>";
        echo "<div>Thumbnail: <a href='/storage/fotos/thumbs/thumb_" . basename($originalFile) . "' target='_blank'>View</a></div>";
        
        // Display images
        echo "<div style='margin-top: 20px;'>";
        echo "<div style='float: left; margin-right: 20px;'>";
        echo "<h3>Original</h3>";
        echo "<img src='/storage/fotos/" . basename($originalFile) . "' style='max-width: 500px; border: 1px solid #ccc;'>";
        echo "</div>";
        
        echo "<div style='float: left;'>";
        echo "<h3>Thumbnail (200x200)</h3>";
        echo "<img src='/storage/fotos/thumbs/thumb_" . basename($originalFile) . "' style='border: 1px solid #ccc;'>";
        echo "</div>";
        echo "<div style='clear: both;'></div>";
        echo "</div>";
    } else {
        echo "<div style='color:red'>Error uploading file.</div>";
    }
}

/**
 * Create a thumbnail from an image file
 */
function createThumbnail($source, $destination, $thumbWidth = 200) {
    // Get the image details
    list($width, $height, $type) = getimagesize($source);
    
    // Calculate thumbnail height to maintain aspect ratio
    $thumbHeight = floor($height * ($thumbWidth / $width));
    
    // Create a new true color image
    $thumb = imagecreatetruecolor($thumbWidth, $thumbHeight);
    
    // Load the source image based on type
    switch ($type) {
        case IMAGETYPE_JPEG:
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = imagecreatefrompng($source);
            // Preserve transparency for PNG
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = imagecreatefromgif($source);
            // Preserve transparency for GIF
            $transparent = imagecolortransparent($sourceImage);
            if ($transparent >= 0) {
                $transparent_color = imagecolorsforindex($sourceImage, $transparent);
                $transparent_new = imagecolorallocate($thumb, $transparent_color['red'], $transparent_color['green'], $transparent_color['blue']);
                imagefill($thumb, 0, 0, $transparent_new);
                imagecolortransparent($thumb, $transparent_new);
            }
            break;
        default:
            return false;
    }
    
    // Resize the image
    imagecopyresampled($thumb, $sourceImage, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $width, $height);
    
    // Save the thumbnail
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($thumb, $destination, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($thumb, $destination, 9);
            break;
        case IMAGETYPE_GIF:
            imagegif($thumb, $destination);
            break;
    }
    
    // Free up memory
    imagedestroy($thumb);
    imagedestroy($sourceImage);
    
    return true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Image Processing</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        .images { margin-top: 20px; }
        .image-container { margin-bottom: 20px; border: 1px solid #ddd; padding: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Image Processing Test</h1>
        
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="image">Select an image to upload and process:</label>
                <input type="file" name="image" id="image" accept="image/*" required>
            </div>
            <div class="form-group">
                <button type="submit">Process Image</button>
            </div>
        </form>
        
        <div class="info">
            <h3>Upload Directory Info:</h3>
            <p>Upload Directory: <?php echo __DIR__ . '/../storage/app/public/fotos/'; ?></p>
            <p>Thumbnails Directory: <?php echo __DIR__ . '/../storage/app/public/fotos/thumbs/'; ?></p>
            <p>Is upload directory writable: <?php echo is_writable(__DIR__ . '/../storage/app/public/fotos/') ? 'Yes' : 'No'; ?></p>
        </div>
    </div>
</body>
</html>
