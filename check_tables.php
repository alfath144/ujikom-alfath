<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECK DATABASE TABLES ===\n\n";

try {
    // Check if sessions table exists
    $tables = \Illuminate\Support\Facades\DB::select("SHOW TABLES");
    echo "Available tables:\n";
    foreach($tables as $table) {
        $tableName = array_values((array)$table)[0];
        echo "   - " . $tableName . "\n";
    }
    
    echo "\nChecking sessions table structure:\n";
    $columns = \Illuminate\Support\Facades\DB::select("DESCRIBE sessions");
    foreach($columns as $column) {
        echo "   - " . $column->Field . " (" . $column->Type . ")\n";
    }
    
    echo "\nSessions count: " . \Illuminate\Support\Facades\DB::table('sessions')->count() . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
