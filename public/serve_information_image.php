<?php
/**
 * SERVE INFORMATION IMAGES
 * Alternative solution if symlink doesn't work
 * 
 * Usage in view:
 * <img src="/serve_information_image.php?file=information/filename.jpg">
 */

// Get file parameter
$file = $_GET['file'] ?? '';

if (empty($file)) {
    header('HTTP/1.0 404 Not Found');
    die('No file specified');
}

// Security: prevent directory traversal
$file = str_replace(['../', '..\\'], '', $file);

// Build full path
$storagePath = __DIR__ . '/../storage/app/public/' . $file;

// Check if file exists
if (!file_exists($storagePath) || !is_file($storagePath)) {
    header('HTTP/1.0 404 Not Found');
    die('File not found: ' . htmlspecialchars($file));
}

// Get file info
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $storagePath);
finfo_close($finfo);

// Verify it's an image
if (!str_starts_with($mimeType, 'image/')) {
    header('HTTP/1.0 403 Forbidden');
    die('Not an image file');
}

// Set headers
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($storagePath));
header('Cache-Control: public, max-age=31536000'); // Cache for 1 year
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');

// Output file
readfile($storagePath);
exit;
?>
