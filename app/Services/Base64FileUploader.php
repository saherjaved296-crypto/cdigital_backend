<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Storage;

class Base64FileUploader
{
    protected array $mimeToExtension = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
    ];

    public function upload(?string $base64, string $directory = 'uploads'): array
    {
        if (empty($base64)) {
            throw new Exception('No file data provided.');
        }

        // Original
        // if (! preg_match('/^data:(.*);base64,/', $base64, $matches)) {
        //     throw new Exception('Invalid base64 format');
        // }

        // changed but failed
        // if (! preg_match('/^data:[a-zA-Z0-9\/.+-]+;base64,/', trim($base64), $matches)) {
        //     throw new Exception('Invalid base64 format');
        // }

        // this is working now
        if (preg_match('/^data:([^;]+);base64,/', $base64, $matches)) {
            $fileType = $matches[1];
        } else {
            throw new Exception('Invalid base64 format');
        }

        $mime = $fileType;
        $base64Data = substr($base64, strpos($base64, ',') + 1);
        $decodedData = base64_decode($base64Data);

        if ($decodedData === false) {
            throw new Exception('Base64 decode failed');
        }

        if (! array_key_exists($mime, $this->mimeToExtension)) {
            throw new Exception("Unsupported file type: $mime");
        }

        $extension = $this->mimeToExtension[$mime];
        $filename = uniqid().'.'.$extension;

        $filePath = "$directory/$filename";
        Storage::disk('public')->put($filePath, $decodedData);

        $url = request()->getSchemeAndHttpHost()."/storage/$filePath";

        return [
            'name' => $filePath,
            'url' => $url,
        ];
    }
}
