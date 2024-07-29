<?php
// src/Service/FileUploader.php
namespace App\Service;

use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileUploader
{
    private $targetDirectory;
    private $slugger;

    public function __construct($targetDirectory, SluggerInterface $slugger)
    {
        $this->targetDirectory = $targetDirectory;
        $this->slugger = $slugger;
    }

    public function upload(UploadedFile $file): string
    {
    /*    $mimeType = $file->getMimeType();

        // Check MIME type
        if (!in_array($mimeType, ['image/jpeg', 'image/png'])) {
            throw new \Exception('Invalid file type.');
        }

        // Validate image content by checking for expected image magic numbers
        $fileContent = file_get_contents($file->getPathname());

        if ($mimeType === 'image/jpeg') {
            $valid = $this->validateJPEG($fileContent);
        } elseif ($mimeType === 'image/png') {
            $valid = $this->validatePNG($fileContent);
        } else {
            $valid = false;
        }

        if (!$valid) {
            throw new \Exception('Invalid image content.');
        }
*/
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $newFilename = $safeFilename.'-'.uniqid().'.'.$file->guessExtension();

        try {
            $file->move($this->getTargetDirectory(), $newFilename);
        } catch (FileException $e) {
            throw new \Exception('Could not move the file!');
        }

        return $newFilename;
    }

    private function validateJPEG($fileContent)
    {
        $magicNumbers = [
            'start' => 'FFD8',
            'end'   => 'FFD9'
        ];

        $fileStart = bin2hex(substr($fileContent, 0, 2)); // Start of the file
        $fileEnd = bin2hex(substr($fileContent, -2)); // End of the file

        return $fileStart === $magicNumbers['start'] && $fileEnd === $magicNumbers['end'];
    }

    private function validatePNG($fileContent)
    {
        $magicNumbers = [
            'start' => '89504E47',
            'end'   => '49454E44'
        ];

        $fileStart = bin2hex(substr($fileContent, 0, 8)); // Start of the file
        $fileEnd = bin2hex(substr($fileContent, -8)); // End of the file

        return $fileStart === $magicNumbers['start'] && $fileEnd === $magicNumbers['end'];
    }

    public function getTargetDirectory()
    {
        return $this->targetDirectory;
    }
}
