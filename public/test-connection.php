<?php
require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

use Illuminate\Support\Facades\DB;

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

function getDirectorySize($path) {
    $size = 0;
    $files = glob(rtrim($path, '/') . '/*', GLOB_NOSORT);
    foreach ($files as $file) {
        $size += is_file($file) ? filesize($file) : getDirectorySize($file);
    }
    return $size;
}

try {
    // Test database connection
    DB::connection()->getPdo();
    
    // Get database info
    $databaseName = DB::connection()->getDatabaseName();
    $tables = DB::select('SHOW TABLES');
    $tableNames = array_map('current', (array) $tables);
    
    // Get storage info
    $storagePath = storage_path('app/public');
    $publicStoragePath = public_path('storage');
    
    $data = [
        'status' => 'success',
        'database' => [
            'name' => $databaseName,
            'tables' => $tableNames,
            'fotos_count' => in_array('foto', $tableNames) ? DB::table('foto')->count() : 0,
        ],
        'paths' => [
            'storage' => $storagePath,
            'public' => public_path(),
            'base' => base_path(),
        ],
        'storage' => [
            'exists' => is_dir($storagePath),
            'writable' => is_writable($storagePath),
            'files_count' => is_dir($storagePath) ? count(glob($storagePath . '/*')) : 0,
            'size' => is_dir($storagePath) ? getDirectorySize($storagePath) : 0,
        ],
        'public_storage' => [
            'exists' => is_dir($publicStoragePath),
            'writable' => is_writable($publicStoragePath),
            'is_link' => is_link($publicStoragePath),
            'files_count' => is_dir($publicStoragePath) ? count(glob($publicStoragePath . '/*')) : 0,
        ]
    ];
    
    // Check first foto if exists
    if (in_array('foto', $tableNames)) {
        $foto = DB::table('foto')->first();
        if ($foto) {
            $file = $foto->file ?? $foto->file_path ?? null;
            $filePath = $file ? storage_path('app/public/' . ltrim($file, '/')) : null;
            
            $data['sample_foto'] = [
                'id' => $foto->id,
                'judul' => $foto->judul ?? null,
                'file' => $foto->file ?? null,
                'file_path' => $foto->file_path ?? null,
                'storage_path' => $filePath,
                'file_exists' => $filePath ? file_exists($filePath) : false,
                'is_readable' => $filePath ? is_readable($filePath) : false,
            ];
        }
    }
    
    // Check .env file permissions
    $envPath = base_path('.env');
    $data['env'] = [
        'exists' => file_exists($envPath),
        'readable' => is_readable($envPath),
        'writable' => is_writable($envPath),
    ];
    
    // Check PHP info
    $data['php'] = [
        'version' => phpversion(),
        'memory_limit' => ini_get('memory_limit'),
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
    ];
    
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ], JSON_PRETTY_PRINT);
}

// $kernel->terminate($request, $response);
