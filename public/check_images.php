<?php
/**
 * CHECK IMAGE PATHS & STORAGE
 */

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "<h1>🔍 Check Agenda Images</h1>";
echo "<style>
    body { font-family: monospace; background: #1a1a1a; color: #fff; padding: 20px; }
    .success { color: #0f0; }
    .error { color: #f00; }
    .warning { color: #ff0; }
    .info { color: #0ff; }
    img { max-width: 100px; border: 2px solid #0f0; margin: 5px; }
</style>";
echo "<pre>";

try {
    echo "📋 Fetching agendas from database...\n\n";
    
    $agendas = DB::table('agendas')
        ->select('id', 'title', 'image')
        ->get();
    
    echo "Found " . $agendas->count() . " agendas\n\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    foreach ($agendas as $agenda) {
        echo "ID: {$agenda->id} | Title: {$agenda->title}\n";
        echo "Image in DB: " . ($agenda->image ?: '<span class="warning">NULL</span>') . "\n";
        
        if ($agenda->image) {
            // Check if file exists
            $storagePath = __DIR__ . '/../storage/app/public/' . $agenda->image;
            $publicPath = __DIR__ . '/storage/' . $agenda->image;
            
            echo "Storage path: " . $storagePath . "\n";
            echo "File exists in storage? " . (file_exists($storagePath) ? '<span class="success">✅ YES</span>' : '<span class="error">❌ NO</span>') . "\n";
            echo "File exists in public? " . (file_exists($publicPath) ? '<span class="success">✅ YES</span>' : '<span class="error">❌ NO</span>') . "\n";
            
            // Generate URL
            $url = '/storage/' . $agenda->image;
            echo "Expected URL: <span class='info'>{$url}</span>\n";
            
            // Try to display image
            if (file_exists($storagePath)) {
                $fileSize = filesize($storagePath);
                echo "File size: " . number_format($fileSize) . " bytes\n";
                echo "<img src='{$url}' alt='Image {$agenda->id}' onerror=\"this.src='';this.alt='❌ FAILED TO LOAD'\">\n";
            }
        } else {
            echo "<span class='warning'>⚠️ No image</span>\n";
        }
        
        echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    }
    
    // Check symlink
    echo "🔗 Checking symbolic link...\n";
    $symlinkPath = __DIR__ . '/storage';
    $targetPath = __DIR__ . '/../storage/app/public';
    
    if (file_exists($symlinkPath)) {
        if (is_link($symlinkPath)) {
            echo "<span class='success'>✅ Symbolic link exists!</span>\n";
            echo "Link: {$symlinkPath}\n";
            $linkTarget = readlink($symlinkPath);
            echo "Points to: {$linkTarget}\n";
            echo "Target exists? " . (file_exists($linkTarget) ? '<span class="success">✅ YES</span>' : '<span class="error">❌ NO</span>') . "\n";
        } else {
            echo "<span class='warning'>⚠️ public/storage exists but is NOT a symbolic link</span>\n";
            echo "This is a regular directory, which is OK!\n";
        }
        
        // Test access
        $testFile = $symlinkPath . '/agendas';
        echo "Can access agendas folder? " . (is_dir($testFile) ? '<span class="success">✅ YES</span>' : '<span class="error">❌ NO</span>') . "\n";
        
    } else {
        echo "<span class='error'>❌ public/storage does NOT exist!</span>\n";
        echo "Need to run: php artisan storage:link\n";
    }
    
    echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "🎯 SOLUTION:\n";
    echo "If images don't display above, the issue is with:\n";
    echo "1. Web server not serving public/storage correctly\n";
    echo "2. Permission issues\n";
    echo "3. .htaccess blocking access\n\n";
    
    echo "Try accessing directly:\n";
    echo "http://127.0.0.1:8000/storage/agendas/[filename]\n";
    
} catch (Exception $e) {
    echo "<span class='error'>❌ ERROR: " . $e->getMessage() . "</span>\n";
}

echo "</pre>";
?>
