<?php
/**
 * TEST DIRECT STORAGE ACCESS
 * URL: http://127.0.0.1:8000/test_storage_access.php
 */

echo "<h1>🧪 Test Storage Access</h1>";
echo "<style>body{font-family:monospace;background:#1a1a1a;color:#fff;padding:20px;}img{border:3px solid #0f0;margin:10px;max-width:200px;}</style>";

echo "<h2>Test 1: Check if storage folder accessible</h2>";
$storagePath = __DIR__ . '/storage';
echo "Storage path: {$storagePath}<br>";
echo "Exists? " . (file_exists($storagePath) ? '✅ YES' : '❌ NO') . "<br>";
echo "Is directory? " . (is_dir($storagePath) ? '✅ YES' : '❌ NO') . "<br>";
echo "Is link? " . (is_link($storagePath) ? '✅ YES (symlink)' : '⚠️ NO (regular dir or not exists)') . "<br>";

echo "<hr>";

echo "<h2>Test 2: List files in storage/agendas</h2>";
$agendasPath = $storagePath . '/agendas';
if (is_dir($agendasPath)) {
    $files = scandir($agendasPath);
    $imageFiles = array_filter($files, function($f) use ($agendasPath) {
        return is_file($agendasPath . '/' . $f) && preg_match('/\.(jpg|jpeg|png|gif)$/i', $f);
    });
    
    echo "Found " . count($imageFiles) . " image files<br><br>";
    
    if (count($imageFiles) > 0) {
        echo "<h3>Attempting to display images:</h3>";
        $count = 0;
        foreach ($imageFiles as $file) {
            if ($count >= 5) break; // Max 5 images
            $webPath = '/storage/agendas/' . $file;
            echo "<div style='display:inline-block;margin:10px;text-align:center;'>";
            echo "<img src='{$webPath}' alt='{$file}' onerror=\"this.style.border='3px solid red';this.alt='❌ FAILED'\">";
            echo "<br><small>{$file}</small>";
            echo "<br><a href='{$webPath}' target='_blank'>Open Direct</a>";
            echo "</div>";
            $count++;
        }
    }
} else {
    echo "❌ agendas folder not found!<br>";
}

echo "<hr>";

echo "<h2>Test 3: Resolve Real Path</h2>";
$realPath = realpath($storagePath);
echo "Real path: " . ($realPath ?: 'NULL') . "<br>";

if ($realPath) {
    $agendasReal = $realPath . '/agendas';
    echo "Agendas real path: {$agendasReal}<br>";
    echo "Exists? " . (file_exists($agendasReal) ? '✅ YES' : '❌ NO') . "<br>";
}

echo "<hr>";

echo "<h2>Test 4: Direct File Access Test</h2>";
// Get one random file
$agendasPath = $storagePath . '/agendas';
if (is_dir($agendasPath)) {
    $files = glob($agendasPath . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
    if (count($files) > 0) {
        $testFile = basename($files[0]);
        $testUrl = "/storage/agendas/{$testFile}";
        
        echo "Test URL: <a href='{$testUrl}' target='_blank'>{$testUrl}</a><br>";
        echo "Click link above. If image opens = ✅ Working!<br>";
        echo "If 404 error = ❌ Storage access blocked!<br>";
    }
}

echo "<hr>";

echo "<h2>🔧 SOLUTION if images don't show:</h2>";
echo "<ol>";
echo "<li>Check if symlink works: <code>dir public\\storage</code> in CMD</li>";
echo "<li>If symlink broken, recreate: <code>php artisan storage:link</code></li>";
echo "<li>Check .htaccess not blocking storage folder</li>";
echo "<li>Restart Apache/XAMPP</li>";
echo "</ol>";

echo "<hr>";
echo "<a href='/agenda_admin' style='padding:10px 20px;background:#007bff;color:#fff;text-decoration:none;border-radius:5px;'>← Back to Agenda Admin</a>";
?>
