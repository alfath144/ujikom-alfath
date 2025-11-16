<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DownloadController extends Controller
{
    public function downloadCompressed(Request $request)
    {
        \Log::info('Download request received', [
            'image_url' => $request->input('image_url'),
            'quality' => $request->input('quality'),
            'filename' => $request->input('filename')
        ]);
        
        // Validate request
        $validator = Validator::make($request->all(), [
            'image_url' => 'required|url',
            'quality' => 'required|in:high,low',
            'filename' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed', $validator->errors()->toArray());
            return response()->json(['error' => 'Invalid request', 'details' => $validator->errors()], 400);
        }

        try {
            $imageUrl = $request->input('image_url');
            $quality = $request->input('quality');
            $filename = $request->input('filename');
            
            \Log::info('Starting compression', [
                'image_url' => $imageUrl,
                'quality' => $quality,
                'filename' => $filename
            ]);
            
            // Convert asset URL to local path if needed
            $localPath = $this->getLocalImagePath($imageUrl);
            
            // Try to get image content with timeout - OPTIMIZED FOR SPEED
            $imageContent = false;
            $maxAttempts = 2; // Reduced from 3 to 2
            
            for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
                \Log::info("Attempt $attempt to get image content");
                
                if ($localPath && file_exists($localPath)) {
                    $imageContent = file_get_contents($localPath);
                } else {
                    // Use cURL with shorter timeout for faster processing
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $imageUrl);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Reduced from 10 to 5 seconds
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
                    $imageContent = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                    
                    if ($httpCode !== 200) {
                        $imageContent = false;
                    }
                }
                
                if ($imageContent !== false) {
                    break;
                }
                
                if ($attempt < $maxAttempts) {
                    usleep(500000); // Reduced wait time to 0.5 seconds
                }
            }
            
            if ($imageContent === false) {
                \Log::error('Failed to get image content after all attempts');
                return response()->json(['error' => 'Failed to download image'], 400);
            }

            \Log::info('Image content obtained, starting compression');
            
            // Create image from content with error handling
            try {
                $image = Image::make($imageContent);
                \Log::info('Image created successfully', ['width' => $image->width(), 'height' => $image->height()]);
            } catch (\Exception $e) {
                \Log::error('Failed to create image: ' . $e->getMessage());
                return response()->json(['error' => 'Invalid image format'], 400);
            }
            
            // Apply compression based on quality - OPTIMIZED FOR SPEED
            $originalWidth = $image->width();
            $originalHeight = $image->height();
            
            switch ($quality) {
                case 'high':
                    \Log::info('Applying high quality compression', [
                        'original_size' => $originalWidth . 'x' . $originalHeight
                    ]);
                    // High quality: 80% quality, max width 1600px (faster than 1920px)
                    if ($originalWidth > 1600) {
                        $image->resize(1600, null, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });
                        \Log::info('Resized for high quality', [
                            'new_size' => $image->width() . 'x' . $image->height()
                        ]);
                    }
                    $qualityValue = 80; // Reduced from 85% for faster processing
                    break;
                    
                case 'low':
                    \Log::info('Applying low quality compression', [
                        'original_size' => $originalWidth . 'x' . $originalHeight
                    ]);
                    // Low quality: 50% quality, max width 600px (faster than 800px)
                    if ($originalWidth > 600) {
                        $image->resize(600, null, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });
                        \Log::info('Resized for low quality', [
                            'new_size' => $image->width() . 'x' . $image->height()
                        ]);
                    }
                    $qualityValue = 50; // Reduced from 60% for faster processing
                    break;
                    
                default:
                    return response()->json(['error' => 'Invalid quality setting'], 400);
            }

            \Log::info('Encoding image with quality: ' . $qualityValue);
            
            // Optimize image for faster processing
            $image->sharpen(10); // Slight sharpening to compensate for compression
            
            // Encode image with compression - OPTIMIZED
            $compressedImage = $image->encode('jpg', $qualityValue);
            
            // Force garbage collection to free memory
            unset($image);
            gc_collect_cycles();
            
            // Generate filename with quality suffix
            $downloadFilename = $filename . '_' . $quality . '.jpg';
            
            $originalSize = strlen($imageContent);
            $compressedSize = strlen($compressedImage);
            $compressionRatio = round((1 - $compressedSize / $originalSize) * 100, 2);
            
            \Log::info('Compression completed', [
                'original_size' => $originalSize,
                'compressed_size' => $compressedSize,
                'compression_ratio' => $compressionRatio . '%',
                'quality_setting' => $qualityValue,
                'filename' => $downloadFilename
            ]);
            
            // Ensure compression actually happened
            if ($compressedSize >= $originalSize) {
                \Log::warning('Compression may not have worked properly', [
                    'original' => $originalSize,
                    'compressed' => $compressedSize
                ]);
            }
            
            // Return the compressed image as download
            return response($compressedImage)
                ->header('Content-Type', 'image/jpeg')
                ->header('Content-Disposition', 'attachment; filename="' . $downloadFilename . '"')
                ->header('Content-Length', strlen($compressedImage))
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
                
        } catch (\Exception $e) {
            \Log::error('Image compression error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Return a more detailed error for debugging
            return response()->json([
                'error' => 'Failed to process image',
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }
    
    private function getLocalImagePath($imageUrl)
    {
        // Extract the path from asset URL
        $baseUrl = config('app.url');
        if (strpos($imageUrl, $baseUrl) === 0) {
            $path = str_replace($baseUrl, '', $imageUrl);
            $path = ltrim($path, '/');
            
            // Try storage path first
            $storagePath = storage_path('app/public/' . $path);
            if (file_exists($storagePath)) {
                return $storagePath;
            }
            
            // Try public path
            $publicPath = public_path($path);
            if (file_exists($publicPath)) {
                return $publicPath;
            }
        }
        
        return null;
    }
    
    public function downloadOriginal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image_url' => 'required|url',
            'filename' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Invalid request'], 400);
        }

        try {
            $imageUrl = $request->input('image_url');
            $filename = $request->input('filename');
            
            \Log::info('Starting original download', [
                'image_url' => $imageUrl,
                'filename' => $filename
            ]);
            
            // Convert asset URL to local path if needed
            $localPath = $this->getLocalImagePath($imageUrl);
            
            if ($localPath && file_exists($localPath)) {
                \Log::info('Serving local file', ['path' => $localPath]);
                // Serve local file directly
                return response()->download($localPath, $filename . '.jpg');
            } else {
                \Log::info('Downloading from URL', ['url' => $imageUrl]);
                
                // Use cURL for better reliability
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $imageUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 15);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
                
                $imageContent = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $error = curl_error($ch);
                curl_close($ch);
                
                if ($imageContent === false || $httpCode !== 200) {
                    \Log::error('Failed to download image', [
                        'http_code' => $httpCode,
                        'error' => $error
                    ]);
                    return response()->json(['error' => 'Failed to download image'], 400);
                }
                
                \Log::info('Image downloaded successfully', ['size' => strlen($imageContent)]);
                
                return response($imageContent)
                    ->header('Content-Type', 'image/jpeg')
                    ->header('Content-Disposition', 'attachment; filename="' . $filename . '.jpg"')
                    ->header('Content-Length', strlen($imageContent))
                    ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
            }
        } catch (\Exception $e) {
            \Log::error('Original download error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to download original image'], 500);
        }
    }
}
