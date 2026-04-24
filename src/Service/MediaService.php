<?php

namespace App\Service;

class MediaService 
{
    private string $uploadDir;

    public function __construct(string $uploadDir = '/public/uploads')
    {
        $this->uploadDir = $uploadDir;
    }
    
    public function upload(string $file): string
    {
        // Logique upload
        return $this->uploadDir . '/' . $file;
    }
}
