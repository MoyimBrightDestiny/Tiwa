<?php
require_once __DIR__ . '/../config.php';
require_admin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Check CSRF token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid security token']);
    exit;
}

// Check rate limiting
if (!check_rate_limit('image_upload', 20, 300)) {
    http_response_code(429);
    echo json_encode(['error' => 'Too many upload attempts. Please wait.']);
    exit;
}

$uploadDir = __DIR__ . '/../uploads/products/';
$webPath = '/uploads/products/';

// Ensure upload directory exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Check if file was uploaded
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE => 'File is too large (server limit)',
        UPLOAD_ERR_FORM_SIZE => 'File is too large (form limit)',
        UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
        UPLOAD_ERR_NO_FILE => 'No file was uploaded',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
        UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
    ];
    
    $error = $errorMessages[$_FILES['image']['error']] ?? 'Unknown upload error';
    http_response_code(400);
    echo json_encode(['error' => $error]);
    exit;
}

$file = $_FILES['image'];
$fileSize = $file['size'];
$fileName = $file['name'];
$fileTmp = $file['tmp_name'];

// Validate file size (max 10MB to be safe)
if ($fileSize > 10 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['error' => 'File is too large. Maximum size is 10MB.']);
    exit;
}

// Get file extension
$fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($fileExt, $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid file type. Allowed: JPG, PNG, GIF, WebP']);
    exit;
}

// Validate file is actually an image
$imageInfo = getimagesize($fileTmp);
if ($imageInfo === false) {
    http_response_code(400);
    echo json_encode(['error' => 'File is not a valid image']);
    exit;
}

// Generate unique filename
$newFileName = uniqid('product_', true) . '.' . $fileExt;
$targetPath = $uploadDir . $newFileName;
$webUrl = $webPath . $newFileName;

// Move uploaded file
if (move_uploaded_file($fileTmp, $targetPath)) {
    // Optional: Create thumbnail for better performance
    try {
        createThumbnail($targetPath, $uploadDir . 'thumb_' . $newFileName, 300, 300);
        $thumbnailUrl = $webPath . 'thumb_' . $newFileName;
    } catch (Exception $e) {
        $thumbnailUrl = $webUrl; // Use original if thumbnail creation fails
    }
    
    echo json_encode([
        'success' => true,
        'url' => $webUrl,
        'thumbnail' => $thumbnailUrl,
        'filename' => $newFileName,
        'size' => formatFileSize($fileSize)
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save uploaded file']);
}

function createThumbnail($source, $destination, $maxWidth, $maxHeight) {
    $imageInfo = getimagesize($source);
    if (!$imageInfo) return false;
    
    $width = $imageInfo[0];
    $height = $imageInfo[1];
    $type = $imageInfo[2];
    
    // Calculate new dimensions
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    $newWidth = intval($width * $ratio);
    $newHeight = intval($height * $ratio);
    
    // Create image resource
    switch ($type) {
        case IMAGETYPE_JPEG:
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = imagecreatefromgif($source);
            break;
        case IMAGETYPE_WEBP:
            $sourceImage = imagecreatefromwebp($source);
            break;
        default:
            return false;
    }
    
    if (!$sourceImage) return false;
    
    // Create thumbnail
    $thumbnail = imagecreatetruecolor($newWidth, $newHeight);
    
    // Preserve transparency for PNG and GIF
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);
        $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
        imagefilledrectangle($thumbnail, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    imagecopyresampled($thumbnail, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    // Save thumbnail
    $result = false;
    switch ($type) {
        case IMAGETYPE_JPEG:
            $result = imagejpeg($thumbnail, $destination, 85);
            break;
        case IMAGETYPE_PNG:
            $result = imagepng($thumbnail, $destination, 8);
            break;
        case IMAGETYPE_GIF:
            $result = imagegif($thumbnail, $destination);
            break;
        case IMAGETYPE_WEBP:
            $result = imagewebp($thumbnail, $destination, 85);
            break;
    }
    
    imagedestroy($sourceImage);
    imagedestroy($thumbnail);
    
    return $result;
}

function formatFileSize($size) {
    if ($size >= 1073741824) {
        return number_format($size / 1073741824, 2) . ' GB';
    } elseif ($size >= 1048576) {
        return number_format($size / 1048576, 2) . ' MB';
    } elseif ($size >= 1024) {
        return number_format($size / 1024, 2) . ' KB';
    } else {
        return $size . ' bytes';
    }
}
?>