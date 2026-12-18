<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ImageStorage
{
    /**
     * Store uploaded image on local public disk, or as a compressed base64 Data URI on read-only serverless (Vercel).
     */
    public static function store(UploadedFile $file, string $folder, bool $prefixStorage = true): string
    {
        $isServerless = (bool) (isset($_ENV['VERCEL']) || env('VERCEL') || ! is_writable(public_path('storage')));

        if (! $isServerless) {
            $path = $file->store($folder, 'public');

            return $prefixStorage ? '/storage/' . $path : $path;
        }

        return self::encodeCompressedDataUri($file);
    }

    /**
     * Compress and resize uploaded image into a compact JPEG Data URI so it fits cleanly in database storage.
     */
    private static function encodeCompressedDataUri(UploadedFile $file): string
    {
        $rawBytes = file_get_contents($file->getRealPath());
        $mime = $file->getMimeType() ?: 'image/jpeg';

        if (function_exists('imagecreatefromstring')) {
            $src = @imagecreatefromstring($rawBytes);
            if ($src !== false) {
                $width = imagesx($src);
                $height = imagesy($src);
                $maxWidth = 900;

                if ($width > $maxWidth) {
                    $newWidth = $maxWidth;
                    $newHeight = (int) round($height * ($maxWidth / $width));
                    $dst = imagecreatetruecolor($newWidth, $newHeight);
                    $white = imagecolorallocate($dst, 255, 255, 255);
                    imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $white);
                    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($src);
                    $src = $dst;
                }

                ob_start();
                imagejpeg($src, null, 75);
                $compressed = ob_get_clean();
                imagedestroy($src);

                if ($compressed !== false && strlen($compressed) > 0) {
                    return 'data:image/jpeg;base64,' . base64_encode($compressed);
                }
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($rawBytes);
    }
}
