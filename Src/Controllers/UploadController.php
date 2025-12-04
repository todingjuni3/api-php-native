<?php
namespace Src\Controllers;

class UploadController extends BaseController {
    public function store() {
        // Basic file upload handling
        if (!isset($_FILES['file'])) {
            return $this->error(400, 'No file uploaded');
        }

        $file = $_FILES['file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return $this->error(400, 'File upload error: ' . $file['error']);
        }

        // Simple validation
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            return $this->error(400, 'Invalid file type');
        }

        // Move to uploads directory
        $uploadDir = __DIR__ . '/../../Uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = time() . '_' . basename($file['name']);
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $this->ok([
                'filename' => $filename,
                'path' => $targetPath,
                'size' => $file['size'],
                'type' => $file['type']
            ], 201);
        } else {
            return $this->error(500, 'Failed to save file');
        }
    }
}