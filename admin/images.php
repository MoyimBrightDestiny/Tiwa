<?php
require_once __DIR__ . '/../config.php';
require_admin();

$success = '';
$error = '';

// Handle image deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security token mismatch.';
    } else {
        $filename = sanitize_string($_POST['delete_image'], 100);
        $imagePath = __DIR__ . '/../uploads/products/' . $filename;
        $thumbPath = __DIR__ . '/../uploads/products/thumb_' . $filename;
        
        if (file_exists($imagePath)) {
            if (unlink($imagePath)) {
                // Also delete thumbnail if exists
                if (file_exists($thumbPath)) {
                    unlink($thumbPath);
                }
                $success = 'Image deleted successfully.';
            } else {
                $error = 'Failed to delete image.';
            }
        } else {
            $error = 'Image not found.';
        }
    }
}

// Get all uploaded images
$uploadDir = __DIR__ . '/../uploads/products/';
$webPath = '/uploads/products/';
$images = [];

if (is_dir($uploadDir)) {
    $files = scandir($uploadDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && !strpos($file, 'thumb_') === 0) {
            $filePath = $uploadDir . $file;
            if (is_file($filePath) && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file)) {
                $images[] = [
                    'filename' => $file,
                    'path' => $webPath . $file,
                    'size' => filesize($filePath),
                    'modified' => filemtime($filePath)
                ];
            }
        }
    }
}

// Sort by modification time (newest first)
usort($images, function($a, $b) {
    return $b['modified'] - $a['modified'];
});

$currentPage = 'images';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Image Gallery - Admin - FixIt Depot</title>
  <link rel="stylesheet" href="../assets.css">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <h2>FixIt <span style="color:#ff6b00;">Depot</span></h2>
    <ul class="admin-menu">
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="products.php">Products</a></li>
      <li><a href="categories.php">Categories</a></li>
      <li><a href="orders.php">Orders</a></li>
      <li><a href="customers.php">Customers</a></li>
      <li><a href="users.php">Users</a></li>
      <li><a href="contact-messages.php">Messages</a></li>
      <li><a href="images.php" class="active">Images</a></li>
      <li><a href="settings.php">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
      <h1>Uploaded Images (<?= count($images) ?>)</h1>
      <a href="products.php?action=create" class="btn-primary">Upload New Image</a>
    </div>
    
    <?php if (empty($images)): ?>
      <div style="text-align:center; padding:2rem; color:#9ba2b2;">
        <p>No images uploaded yet.</p>
        <p style="margin-top:0.5rem;"><a href="products.php?action=create" style="color:#00d1ff;">Add a product</a> to upload images.</p>
      </div>
    <?php else: ?>
      <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(250px,1fr)); gap:1rem;">
        <?php foreach ($images as $image): ?>
          <div style="background:var(--bg-alt); border-radius:8px; overflow:hidden; border:1px solid rgba(255,255,255,0.05);">
            <div style="aspect-ratio:4/3; overflow:hidden;">
              <img src="<?= e($image['path']) ?>" alt="<?= e($image['filename']) ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div style="padding:1rem;">
              <div style="font-size:0.9rem; font-weight:600; margin-bottom:0.5rem; word-break:break-all;">
                <?= e($image['filename']) ?>
              </div>
              <div style="font-size:0.8rem; color:#9ba2b2; margin-bottom:0.8rem;">
                <?= formatFileSize($image['size']) ?> • <?= date('M j, Y', $image['modified']) ?>
              </div>
              <div style="display:flex; gap:0.5rem; align-items:center;">
                <button onclick="copyToClipboard('<?= e($image['path']) ?>')" 
                        style="background:rgba(0,209,255,0.1); color:#00d1ff; border:1px solid rgba(0,209,255,0.3); padding:0.3rem 0.6rem; border-radius:4px; font-size:0.8rem; cursor:pointer;">
                  Copy URL
                </button>
                <form method="post" style="margin:0;" onsubmit="return confirm('Delete this image? This cannot be undone.')">
                  <?= csrf_field() ?>
                  <input type="hidden" name="delete_image" value="<?= e($image['filename']) ?>">
                  <button type="submit" style="background:rgba(255,138,128,0.1); color:#ff8a80; border:1px solid rgba(255,138,128,0.3); padding:0.3rem 0.6rem; border-radius:4px; font-size:0.8rem; cursor:pointer;">
                    Delete
                  </button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>

<script>
function copyToClipboard(text) {
  if (navigator.clipboard) {
    navigator.clipboard.writeText(window.location.origin + text).then(function() {
      // Show temporary success message
      const button = event.target;
      const originalText = button.textContent;
      button.textContent = 'Copied!';
      button.style.background = 'rgba(126,224,163,0.1)';
      button.style.color = '#7ee0a3';
      setTimeout(() => {
        button.textContent = originalText;
        button.style.background = 'rgba(0,209,255,0.1)';
        button.style.color = '#00d1ff';
      }, 2000);
    });
  } else {
    // Fallback for older browsers
    const textarea = document.createElement('textarea');
    textarea.value = window.location.origin + text;
    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand('copy');
    document.body.removeChild(textarea);
    alert('URL copied to clipboard!');
  }
}
</script>

</body>
</html>

<?php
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