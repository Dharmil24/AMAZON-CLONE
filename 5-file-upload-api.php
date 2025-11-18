<?php
/**
 * File Upload API
 * Handling file uploads via API
 */

header('Content-Type: application/json');

class FileUploadAPI {
    private $uploadDir;
    private $allowedTypes;
    private $maxSize;

    public function __construct($uploadDir = 'uploads/', $maxSize = 5242880) {
        $this->uploadDir = $uploadDir;
        $this->maxSize = $maxSize; // 5MB default
        $this->allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

        // Create upload directory if it doesn't exist
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function handleUpload() {
        // Check if file was uploaded
        if (!isset($_FILES['file'])) {
            return $this->error('No file uploaded', 400);
        }

        $file = $_FILES['file'];

        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return $this->error('Upload error: ' . $this->getUploadError($file['error']), 400);
        }

        // Validate file size
        if ($file['size'] > $this->maxSize) {
            return $this->error('File too large. Max size: ' . ($this->maxSize / 1024 / 1024) . 'MB', 400);
        }

        // Validate file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedTypes)) {
            return $this->error('Invalid file type. Allowed: ' . implode(', ', $this->allowedTypes), 400);
        }

        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $destination = $this->uploadDir . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $this->success([
                'filename' => $filename,
                'original_name' => $file['name'],
                'size' => $file['size'],
                'type' => $mimeType,
                'path' => $destination,
                'url' => '/' . $destination
            ], 'File uploaded successfully', 201);
        } else {
            return $this->error('Failed to move uploaded file', 500);
        }
    }

    public function handleMultipleUploads() {
        if (!isset($_FILES['files'])) {
            return $this->error('No files uploaded', 400);
        }

        $files = $_FILES['files'];
        $uploadedFiles = [];
        $errors = [];

        // Normalize files array
        $fileCount = count($files['name']);
        
        for ($i = 0; $i < $fileCount; $i++) {
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i]
            ];

            $_FILES['file'] = $file;
            $result = json_decode($this->handleUpload(), true);

            if ($result['success']) {
                $uploadedFiles[] = $result['data'];
            } else {
                $errors[] = [
                    'file' => $file['name'],
                    'error' => $result['message']
                ];
            }
        }

        return $this->success([
            'uploaded' => $uploadedFiles,
            'errors' => $errors,
            'total' => count($uploadedFiles),
            'failed' => count($errors)
        ], 'Upload completed');
    }

    public function listFiles() {
        $files = [];
        $dir = scandir($this->uploadDir);

        foreach ($dir as $file) {
            if ($file !== '.' && $file !== '..') {
                $filePath = $this->uploadDir . $file;
                $files[] = [
                    'filename' => $file,
                    'size' => filesize($filePath),
                    'modified' => date('Y-m-d H:i:s', filemtime($filePath)),
                    'url' => '/' . $filePath
                ];
            }
        }

        return $this->success($files, 'Files retrieved successfully');
    }

    public function deleteFile($filename) {
        $filePath = $this->uploadDir . basename($filename);

        if (!file_exists($filePath)) {
            return $this->error('File not found', 404);
        }

        if (unlink($filePath)) {
            return $this->success(null, 'File deleted successfully');
        } else {
            return $this->error('Failed to delete file', 500);
        }
    }

    private function getUploadError($code) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
        ];

        return $errors[$code] ?? 'Unknown error';
    }

    private function success($data, $message = 'Success', $code = 200) {
        http_response_code($code);
        return json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], JSON_PRETTY_PRINT);
    }

    private function error($message, $code = 400) {
        http_response_code($code);
        return json_encode([
            'success' => false,
            'message' => $message
        ], JSON_PRETTY_PRINT);
    }
}

// API Router
$api = new FileUploadAPI();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'upload';

switch ($action) {
    case 'upload':
        if ($method === 'POST') {
            echo $api->handleUpload();
        }
        break;

    case 'multiple':
        if ($method === 'POST') {
            echo $api->handleMultipleUploads();
        }
        break;

    case 'list':
        if ($method === 'GET') {
            echo $api->listFiles();
        }
        break;

    case 'delete':
        if ($method === 'DELETE' && isset($_GET['filename'])) {
            echo $api->deleteFile($_GET['filename']);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
}

/*
Usage Examples:

1. Single file upload:
   curl -X POST -F "file=@image.jpg" http://localhost/5-file-upload-api.php?action=upload

2. Multiple files upload:
   curl -X POST -F "files[]=@file1.jpg" -F "files[]=@file2.pdf" http://localhost/5-file-upload-api.php?action=multiple

3. List files:
   curl http://localhost/5-file-upload-api.php?action=list

4. Delete file:
   curl -X DELETE http://localhost/5-file-upload-api.php?action=delete&filename=abc123.jpg
*/
?>
