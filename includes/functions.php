<?php
require_once __DIR__ . '/config.php';

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function getFlash(string $key): ?string
{
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }

    return null;
}

const ALLOWED_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
const ALLOWED_IMAGE_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
const MAX_IMAGE_UPLOAD_SIZE = 2 * 1024 * 1024;

function generateUniqueImageFilename(string $originalName): string
{
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $safeBase = preg_replace('/[^A-Za-z0-9._-]+/', '_', pathinfo($originalName, PATHINFO_FILENAME));
    $safeBase = trim((string) $safeBase, '._');

    if ($safeBase === '') {
        $safeBase = 'upload';
    }

    return $safeBase . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
}

function deleteUploadedImage(?string $relativePath): void
{
    if ($relativePath === null || trim((string) $relativePath) === '') {
        return;
    }

    $normalized = str_replace('\\', '/', trim((string) $relativePath));
    if ($normalized === '' || strpos($normalized, '../') !== false || strpos($normalized, '..\\') !== false) {
        return;
    }

    $rootDir = dirname(__DIR__);
    $absolutePath = $rootDir . '/' . ltrim($normalized, '/');
    $resolvedRoot = realpath($rootDir);
    $resolvedTarget = realpath($absolutePath);

    if ($resolvedRoot === false || $resolvedTarget === false) {
        return;
    }

    $rootPrefix = rtrim($resolvedRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if (strncmp($resolvedTarget, $rootPrefix, strlen($rootPrefix)) !== 0) {
        return;
    }

    if (is_file($resolvedTarget)) {
        @unlink($resolvedTarget);
    }
}

function validateImageUpload(array $file, int $maxBytes = MAX_IMAGE_UPLOAD_SIZE): array
{
    if (!isset($file['name'], $file['tmp_name'], $file['error'])) {
        return ['valid' => false, 'error' => 'Invalid upload data.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive.',
            UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive.',
            UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write the file to disk.',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
        ];

        return ['valid' => false, 'error' => $errors[$file['error']] ?? 'Upload failed.'];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return ['valid' => false, 'error' => 'Invalid uploaded file.'];
    }

    $fileSize = (int) ($file['size'] ?? 0);
    if ($fileSize <= 0 || $fileSize > $maxBytes) {
        return ['valid' => false, 'error' => 'Image must be between 1 byte and 2 MB.'];
    }

    $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_IMAGE_EXTENSIONS, true)) {
        return ['valid' => false, 'error' => 'Only JPG, JPEG, PNG, and WEBP images are allowed.'];
    }

    $detectedMime = @mime_content_type($file['tmp_name']);
    if (!is_string($detectedMime) || !in_array($detectedMime, ALLOWED_IMAGE_MIME_TYPES, true)) {
        return ['valid' => false, 'error' => 'Invalid image MIME type.'];
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false || !isset($imageInfo['mime'])) {
        return ['valid' => false, 'error' => 'The uploaded file is not a valid image.'];
    }

    if (!in_array($imageInfo['mime'], ALLOWED_IMAGE_MIME_TYPES, true)) {
        return ['valid' => false, 'error' => 'Image type is not allowed.'];
    }

    $content = @file_get_contents($file['tmp_name']);
    if ($content === false) {
        return ['valid' => false, 'error' => 'Unable to read uploaded file.'];
    }

    $contentLower = strtolower((string) $content);
    if (strpos($contentLower, '<?php') !== false || strpos($contentLower, '<script') !== false) {
        return ['valid' => false, 'error' => 'PHP script uploads are not allowed.'];
    }

    return ['valid' => true, 'extension' => $extension, 'mime' => $detectedMime, 'size' => $fileSize];
}

function saveUploadedImage(array $file, string $targetDir, ?string $oldImagePath = null, int $maxBytes = MAX_IMAGE_UPLOAD_SIZE): ?string
{
    $validation = validateImageUpload($file, $maxBytes);
    if (!$validation['valid']) {
        return null;
    }

    $targetDir = rtrim($targetDir, DIRECTORY_SEPARATOR);
    if ($targetDir === '' || strpos($targetDir, '..') !== false) {
        return null;
    }

    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        return null;
    }

    $filename = generateUniqueImageFilename((string) $file['name']);
    $targetPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return null;
    }

    if ($oldImagePath !== null && $oldImagePath !== '') {
        deleteUploadedImage($oldImagePath);
    }

    $projectRoot = dirname(__DIR__);
    $relativePath = str_replace('\\', '/', str_replace($projectRoot . '/', '', $targetPath));
    return $relativePath;
}
