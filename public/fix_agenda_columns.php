<?php
/**
 * FIX AGENDA COLUMNS & STORAGE LINK
 * 
 * Jalankan file ini di browser: http://127.0.0.1:8000/fix_agenda_columns.php
 * atau: http://localhost/smkn-4-gallery/public/fix_agenda_columns.php
 */

// Load Laravel
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "<h1>🔧 Fix Agenda Table Columns</h1>";
echo "<pre>";

try {
    $db = DB::connection();
    echo "✅ Database connected: " . $db->getDatabaseName() . "\n\n";
    
    // Check if columns exist
    echo "📋 Checking current table structure...\n";
    $columns = DB::select("SHOW COLUMNS FROM agendas");
    $columnNames = array_map(fn($col) => $col->Field, $columns);
    
    echo "Current columns: " . implode(', ', $columnNames) . "\n\n";
    
    $needsCreatedBy = !in_array('created_by', $columnNames);
    $needsUpdatedBy = !in_array('updated_by', $columnNames);
    
    if ($needsCreatedBy || $needsUpdatedBy) {
        echo "⚠️ Missing columns detected!\n\n";
        
        // Add created_by if missing
        if ($needsCreatedBy) {
            echo "➕ Adding 'created_by' column...\n";
            DB::statement("ALTER TABLE agendas ADD COLUMN created_by BIGINT UNSIGNED NULL AFTER image");
            echo "✅ created_by column added!\n\n";
        } else {
            echo "✅ created_by column already exists\n\n";
        }
        
        // Add updated_by if missing
        if ($needsUpdatedBy) {
            echo "➕ Adding 'updated_by' column...\n";
            DB::statement("ALTER TABLE agendas ADD COLUMN updated_by BIGINT UNSIGNED NULL AFTER created_by");
            echo "✅ updated_by column added!\n\n";
        } else {
            echo "✅ updated_by column already exists\n\n";
        }
        
        echo "🎉 Database columns fixed successfully!\n\n";
    } else {
        echo "✅ All required columns already exist!\n\n";
    }
    
    // Verify final structure
    echo "📋 Final table structure:\n";
    $finalColumns = DB::select("SHOW COLUMNS FROM agendas");
    foreach ($finalColumns as $col) {
        echo "  - {$col->Field} ({$col->Type}) " . ($col->Null == 'YES' ? 'NULL' : 'NOT NULL') . "\n";
    }
    
    echo "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    // Check storage link
    echo "🔗 Checking storage link...\n";
    $storagePath = __DIR__ . '/storage';
    $targetPath = __DIR__ . '/../storage/app/public';
    
    if (file_exists($storagePath)) {
        if (is_link($storagePath)) {
            echo "✅ Storage link exists!\n";
            echo "   Link: public/storage\n";
            echo "   Target: " . readlink($storagePath) . "\n";
        } else {
            echo "⚠️ public/storage exists but is not a symbolic link\n";
            echo "   This might cause image display issues\n";
        }
    } else {
        echo "❌ Storage link NOT found!\n";
        echo "   Please run: php artisan storage:link\n";
        echo "   Or create manual link:\n";
        echo "   mklink /D \"" . $storagePath . "\" \"" . $targetPath . "\"\n";
    }
    
    echo "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    // Check agendas folder
    echo "📁 Checking agendas storage folder...\n";
    $agendasFolder = $targetPath . '/agendas';
    if (file_exists($agendasFolder)) {
        echo "✅ Agendas folder exists: storage/app/public/agendas\n";
        $files = glob($agendasFolder . '/*');
        echo "   Files in folder: " . count($files) . "\n";
        if (count($files) > 0) {
            echo "   Sample files:\n";
            foreach (array_slice($files, 0, 3) as $file) {
                echo "   - " . basename($file) . "\n";
            }
        }
    } else {
        echo "❌ Agendas folder not found!\n";
        echo "   Creating folder...\n";
        mkdir($agendasFolder, 0775, true);
        echo "✅ Folder created!\n";
    }
    
    echo "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "🎉 ALL CHECKS COMPLETE!\n\n";
    echo "Next steps:\n";
    echo "1. Go to: http://127.0.0.1:8000/agenda_admin\n";
    echo "2. Try to create/edit agenda with image\n";
    echo "3. Image should display properly now!\n\n";
    
    echo "If storage link issue persists:\n";
    echo "Run in CMD: c:\\xampp\\php\\php.exe artisan storage:link\n\n";
    
} catch (Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "\n📝 Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "</pre>";
echo "<hr>";
echo "<p><strong>✅ You can now close this page and test agenda CRUD!</strong></p>";
echo "<p><a href='/agenda_admin' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Go to Agenda Admin →</a></p>";
?>
