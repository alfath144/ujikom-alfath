<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Debug Agenda Data ===\n\n";

try {
    // Check if Agenda model exists
    echo "1. Checking Agenda model...\n";
    if (class_exists('\App\Models\Agenda')) {
        echo "✅ Agenda model exists\n";
    } else {
        echo "❌ Agenda model not found\n";
        exit(1);
    }
    
    // Check table structure
    echo "\n2. Checking table structure...\n";
    $columns = DB::select("SHOW COLUMNS FROM agendas");
    echo "Table 'agendas' columns:\n";
    foreach ($columns as $col) {
        echo "  - {$col->Field} ({$col->Type})\n";
    }
    
    // Check all agenda data
    echo "\n3. Checking all agenda data...\n";
    $allAgendas = DB::table('agendas')->get();
    echo "Total agendas: " . count($allAgendas) . "\n";
    
    if (count($allAgendas) > 0) {
        echo "\nFirst few agendas:\n";
        $sample = $allAgendas->take(5);
        foreach ($sample as $agenda) {
            echo "  - ID: {$agenda->id}\n";
            echo "    Title: " . ($agenda->title ?? 'N/A') . "\n";
            echo "    Date: " . ($agenda->date ?? 'N/A') . "\n";
            echo "    Status: " . ($agenda->status ?? 'N/A') . "\n";
            echo "    Created: " . ($agenda->created_at ?? 'N/A') . "\n";
            echo "\n";
        }
    } else {
        echo "❌ No agenda data found!\n";
    }
    
    // Test the exact query from welcome.blade.php
    echo "\n4. Testing welcome.blade.php query...\n";
    echo "Query: Agenda with status='upcoming' and date >= now()\n";
    
    $upcomingAgendas = \App\Models\Agenda::where('status', 'upcoming')
        ->where('date', '>=', now())
        ->orderBy('date', 'asc')
        ->limit(4)
        ->get();
        
    echo "Results: " . count($upcomingAgendas) . " agendas found\n";
    
    if (count($upcomingAgendas) > 0) {
        foreach ($upcomingAgendas as $agenda) {
            echo "  - {$agenda->title} ({$agenda->date}) - Status: {$agenda->status}\n";
        }
    }
    
    // Test different queries to find data
    echo "\n5. Testing alternative queries...\n";
    
    // All agendas regardless of status/date
    $allAgendasModel = \App\Models\Agenda::all();
    echo "All agendas (any status/date): " . count($allAgendasModel) . "\n";
    
    // Future agendas (any status)
    $futureAgendas = \App\Models\Agenda::where('date', '>=', now())->get();
    echo "Future agendas (any status): " . count($futureAgendas) . "\n";
    
    // Upcoming status only
    $upcomingOnly = \App\Models\Agenda::where('status', 'upcoming')->get();
    echo "Status 'upcoming' only: " . count($upcomingOnly) . "\n";
    
    // Check what statuses exist
    echo "\n6. Available statuses:\n";
    $statuses = DB::table('agendas')->select('status')->distinct()->get();
    foreach ($statuses as $status) {
        $count = DB::table('agendas')->where('status', $status->status)->count();
        echo "  - '{$status->status}': {$count} agendas\n";
    }
    
    // Suggest fix
    echo "\n=== SUGGESTED FIX ===\n";
    if (count($allAgendasModel) > 0 && count($upcomingAgendas) == 0) {
        echo "Problem: Query filters are too restrictive.\n";
        
        if (count($futureAgendas) > 0) {
            echo "✅ Future agendas exist - remove status filter\n";
            echo "Change query to: ->where('date', '>=', now())\n";
        } else {
            echo "✅ Use all agendas - remove date filter too\n";
            echo "Change query to: ->orderBy('date', 'desc')->limit(4)\n";
        }
    } else {
        echo "Query seems correct. Check if agendas exist with proper dates.\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n=== End Debug ===\n";
