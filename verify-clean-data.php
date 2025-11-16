<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\InformationSection;

echo "🔍 Verifying all data is clean...\n\n";

$sections = InformationSection::all();
$issuesFound = 0;

foreach ($sections as $section) {
    if ($section->images && is_array($section->images)) {
        foreach ($section->images as $img) {
            if (!is_string($img) || empty($img)) {
                echo "❌ Section #{$section->id} ({$section->title}) has invalid data: " . json_encode($img) . "\n";
                $issuesFound++;
            }
        }
    }
}

if ($issuesFound === 0) {
    echo "✅ All data is clean! No corrupted entries found.\n";
    echo "\n📊 Summary:\n";
    echo "   Total sections: " . $sections->count() . "\n";
    echo "   Sections with images: " . $sections->filter(fn($s) => $s->images && count($s->images) > 0)->count() . "\n";
} else {
    echo "\n⚠️  Found {$issuesFound} issues. Run fix-corrupted-images.php again.\n";
}
