<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Slider;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CleanupUnusedImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:cleanup {--force : Delete files without asking for confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete image files in public/products-Images that are not referenced in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $directory = public_path('products-Images');

        if (!File::isDirectory($directory)) {
            $this->error("Directory not found: $directory");
            return;
        }

        $files = File::files($directory);
        
        $usedImages = collect();

        // Get all used images from database
        $usedImages = $usedImages->merge(Product::pluck('image_url'));
        $usedImages = $usedImages->merge(Category::pluck('icon_url'));
        $usedImages = $usedImages->merge(Slider::pluck('image_path'));
        $usedImages = $usedImages->merge(ProductImage::pluck('url'));

        // Normalize paths (some might have products-Images/ prefix, some might not)
        $usedImages = $usedImages->filter()->map(function ($path) {
            return basename($path);
        })->unique()->toArray();

        $toDelete = [];
        $totalSize = 0;

        foreach ($files as $file) {
            $filename = $file->getFilename();
            if (!in_array($filename, $usedImages)) {
                $toDelete[] = $file->getPathname();
                $totalSize += $file->getSize();
            }
        }

        if (empty($toDelete)) {
            $this->info("No unused images found.");
            return;
        }

        $this->info("Found " . count($toDelete) . " unused images (" . number_format($totalSize / 1024 / 1024, 2) . " MB).");

        if (!$this->option('force') && !$this->confirm('Do you want to delete these files?')) {
            $this->info("Cleanup cancelled.");
            return;
        }

        foreach ($toDelete as $path) {
            File::delete($path);
            $this->line("Deleted: " . basename($path));
        }

        $this->info("Cleanup completed.");
    }
}
