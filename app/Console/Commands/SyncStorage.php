<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SyncStorage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storage:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync storage files to public directory';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Syncing storage files...');
        
        try {
            $sourceDir = storage_path('app/public');
            $targetDir = public_path('storage');

            // Ensure target directory exists
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
                $this->info('Created target directory: ' . $targetDir);
            }

            // Copy files
            $copiedFiles = $this->copyRecursive($sourceDir, $targetDir);
            
            $this->info("Storage sync completed! Copied {$copiedFiles} files.");
            
        } catch (\Exception $e) {
            $this->error('Error syncing storage files: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }

    /**
     * Copy files recursively
     */
    private function copyRecursive($src, $dst)
    {
        $copiedFiles = 0;
        $dir = opendir($src);
        
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
        }
        
        while (($file = readdir($dir)) !== false) {
            if ($file != '.' && $file != '..') {
                $srcFile = $src . '/' . $file;
                $dstFile = $dst . '/' . $file;
                
                if (is_dir($srcFile)) {
                    $copiedFiles += $this->copyRecursive($srcFile, $dstFile);
                } else {
                    // Only copy if target file doesn't exist or is older
                    if (!file_exists($dstFile) || filemtime($srcFile) > filemtime($dstFile)) {
                        copy($srcFile, $dstFile);
                        $copiedFiles++;
                        $this->line("Copied: {$file}");
                    }
                }
            }
        }
        closedir($dir);
        
        return $copiedFiles;
    }
}
