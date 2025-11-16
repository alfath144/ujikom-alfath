<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\InformationSection;

echo "🔧 Fixing corrupted images data...\n\n";

$sections = InformationSection::all();
$fixedCount = 0;

foreach ($sections as $section) {
    $needsFix = false;
    $cleanImages = [];
    
    if ($section->images && is_array($section->images)) {
        foreach ($section->images as $img) {
            // Keep only string values
            if (is_string($img) && !empty($img)) {
                $cleanImages[] = $img;
            } else {
                $needsFix = true;
                echo "⚠️  Found corrupted data in section #{$section->id} ({$section->title}): " . json_encode($img) . "\n";
            }
        }
        
        if ($needsFix) {
            $section->images = $cleanImages;
            $section->save();
            $fixedCount++;
            echo "✅ Fixed section #{$section->id}\n";
        }
    }
}

echo "\n✅ Done! Fixed {$fixedCount} records.\n";
