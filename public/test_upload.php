<?php
// Test file upload functionality

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $targetDir = __DIR__ . '/../storage/app/public/fotos/';
    $fileName = time() . '_' . basename($_FILES['file']['name']);
    $targetFile = $targetDir . $fileName;
    
    // Create directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    // Try to upload file
    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
        echo "<div style='color:green'>File uploaded successfully to: $targetFile</div>";
        echo "<div>File URL: /storage/fotos/$fileName</div>";
        
        // Display the uploaded image if it's an image
        $imageInfo = @getimagesize($targetFile);
        if ($imageInfo !== false) {
            echo "<div><img src='/storage/fotos/$fileName' style='max-width: 500px; margin-top: 20px;'></div>";
        }
    } else {
        $error = error_get_last();
        echo "<div style='color:red'>Error uploading file: " . ($error['message'] ?? 'Unknown error') . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test File Upload</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Test File Upload</h1>
        
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="file">Select file to upload:</label>
                <input type="file" name="file" id="file">
            </div>
            <div class="form-group">
                <button type="submit">Upload File</button>
            </div>
        </form>
        
        <h2>Upload Directory Info:</h2>
        <?php
        $uploadDir = __DIR__ . '/../storage/app/public/fotos/';
        echo "<p>Upload Directory: $uploadDir</p>";
        echo "<p>Directory exists: " . (file_exists($uploadDir) ? 'Yes' : 'No') . "</p>";
        echo "<p>Is writable: " . (is_writable($uploadDir) ? 'Yes' : 'No') . "</p>";
        
        if (file_exists($uploadDir)) {
            echo "<h3>Files in directory:</h3><ul>";
            $files = scandir($uploadDir);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..') {
                    $filePath = $uploadDir . $file;
                    echo "<li>$file (" . filesize($filePath) . " bytes) - " . 
                         "<a href='/storage/fotos/$file' target='_blank'>View</a></li>";
                }
            }
            echo "</ul>";
        }
        ?>
    </div>
</body>
</html>
