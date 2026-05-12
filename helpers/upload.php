<?php
// ============================================================
// helpers/upload.php  –  File Upload Helpers
// ============================================================

define('UPLOAD_DIR',      BASE_PATH . '/uploads/employees/');
define('UPLOAD_MAX_SIZE', 300 * 1024);   // 300 KB in bytes
define('UPLOAD_ALLOWED',  ['image/jpeg']);  // Allowed MIME types
define('UPLOAD_EXT',      ['jpg', 'jpeg']);

/**
 * Handle employee photo upload.
 *
 * Returns the saved filename on success, or throws RuntimeException on failure.
 *
 * @param  array  $file   Entry from $_FILES
 * @return string         Filename stored on disk
 * @throws RuntimeException
 */
function uploadPhoto(array $file): string
{
    // 1. Basic upload error check
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload error code: ' . $file['error']);
    }

    // 2. File size check
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        throw new RuntimeException('File size exceeds 300 KB limit.');
    }

    // 3. Extension check
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, UPLOAD_EXT, true)) {
        throw new RuntimeException('Only JPG/JPEG files are allowed.');
    }

    // 4. MIME type check (real content, not just filename)
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, UPLOAD_ALLOWED, true)) {
        throw new RuntimeException('Invalid file type. Only JPEG images are allowed.');
    }

    // 5. Create destination directory if missing
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // 6. Generate a unique filename and move the file
    $newName = uniqid('emp_', true) . '.' . $ext;
    $dest    = UPLOAD_DIR . $newName;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Failed to save the uploaded file.');
    }

    return $newName;
}

/**
 * Delete an employee photo from disk.
 */
function deletePhoto(?string $filename): void
{
    if ($filename) {
        $path = UPLOAD_DIR . $filename;
        if (file_exists($path)) {
            unlink($path);
        }
    }
}

/**
 * Return the public URL for an employee photo (or a placeholder).
 */
function photoUrl(?string $filename): string
{
    if ($filename && file_exists(UPLOAD_DIR . $filename)) {
        return BASE_URL . '/uploads/employees/' . htmlspecialchars($filename);
    }
    return BASE_URL . '/assets/img/no-photo.png';
}
