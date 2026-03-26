<?php
require_once __DIR__ . '/../config.php';
require_admin();

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security token mismatch. Please try again.';
    } else {
    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $discount = (int)($_POST['discount_percent'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
        $imageUrl = trim($_POST['image_url'] ?? '');

        if (!$name || !$sku || $price <= 0) {
            $error = 'Please fill in all required fields with valid values.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO products (category_id, name, sku, description, price, discount_percent, stock, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$categoryId, $name, $sku, $description, $price, $discount, $stock, $imageUrl]);
                $newId = $pdo->lastInsertId();
                admin_log('create', 'product', $newId, ['name' => $name, 'sku' => $sku]);
                $success = 'Product created successfully.';
                $action = 'list';
            } catch (PDOException $e) {
                $error = 'Error creating product. SKU might already exist.';
            }
        }
    } elseif ($action === 'edit' && $id) {
        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $discount = (int)($_POST['discount_percent'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
        $imageUrl = trim($_POST['image_url'] ?? '');

        if (!$name || !$sku || $price <= 0) {
            $error = 'Please fill in all required fields with valid values.';
        } else {
            try {
                $stmt = $pdo->prepare('UPDATE products SET category_id = ?, name = ?, sku = ?, description = ?, price = ?, discount_percent = ?, stock = ?, image_url = ?, updated_at = NOW() WHERE id = ?');
                $stmt->execute([$categoryId, $name, $sku, $description, $price, $discount, $stock, $imageUrl, $id]);
                admin_log('update', 'product', $id, ['name' => $name, 'sku' => $sku]);
                $success = 'Product updated successfully.';
                $action = 'list';
            } catch (PDOException $e) {
                $error = 'Error updating product.';
            }
        }
    } elseif ($action === 'delete' && $id) {
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
        admin_log('delete', 'product', $id, null);
        $success = 'Product deleted successfully.';
        $action = 'list';
    }
    }
}

// Fetch data based on action
if ($action === 'list') {
    $stmt = $pdo->query('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC');
    $products = $stmt->fetchAll();
} elseif ($action === 'edit' && $id) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) {
        $action = 'list';
        $error = 'Product not found.';
    }
}

// Get categories for form
$catStmt = $pdo->query('SELECT * FROM categories ORDER BY name');
$categories = $catStmt->fetchAll();

$currentPage = 'products';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products - Admin - FixIt Depot</title>
  <link rel="stylesheet" href="../assets.css">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <h2>FixIt <span style="color:#ff6b00;">Depot</span></h2>
    <ul class="admin-menu">
      <li><a href="index.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
      <li><a href="products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">Products</a></li>
      <li><a href="categories.php" class="<?= $currentPage === 'categories' ? 'active' : '' ?>">Categories</a></li>
      <li><a href="orders.php" class="<?= $currentPage === 'orders' ? 'active' : '' ?>">Orders</a></li>
      <li><a href="customers.php" class="<?= $currentPage === 'customers' ? 'active' : '' ?>">Customers</a></li>
      <li><a href="users.php" class="<?= $currentPage === 'users' ? 'active' : '' ?>">Users</a></li>
      <li><a href="contact-messages.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Messages</a></li>
      <li><a href="settings.php" class="<?= $currentPage === 'settings' ? 'active' : '' ?>">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    
    <?php if ($action === 'list'): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <h1>Products (<?= count($products) ?>)</h1>
        <a href="?action=create" class="btn-primary">Add Product</a>
      </div>
      
      <table class="table">
        <thead>
          <tr>
            <th>Image</th>
            <th>Name / SKU</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><?php if ($p['image_url']): ?><img src="<?= e($p['image_url']) ?>" alt="" style="width:40px; height:40px; object-fit:cover; border-radius:4px;"><?php endif; ?></td>
              <td>
                <div style="font-weight:600;"><?= e($p['name']) ?></div>
                <div style="font-size:0.8rem; color:#9ba2b2;">SKU: <?= e($p['sku']) ?></div>
              </td>
              <td><?= e($p['category_name'] ?? 'No category') ?></td>
              <td>
                €<?= number_format($p['price'], 2) ?>
                <?php if ((int)$p['discount_percent'] > 0): ?>
                  <div style="font-size:0.8rem; color:#ff6b00;">-<?= (int)$p['discount_percent'] ?>%</div>
                <?php endif; ?>
              </td>
              <td><?= (int)$p['stock'] ?></td>
              <td>
                <a href="?action=edit&id=<?= (int)$p['id'] ?>" style="color:#00d1ff; font-size:0.85rem;">Edit</a>
                <form method="post" action="?action=delete&id=<?= (int)$p['id'] ?>" style="display:inline; margin-left:0.5rem;" onsubmit="return confirm('Delete this product?')">
                  <button type="submit" style="background:none; border:none; color:#ff8a80; font-size:0.85rem; cursor:pointer;">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    
    <?php elseif ($action === 'create' || $action === 'edit'): ?>
      <h1><?= $action === 'create' ? 'Add New Product' : 'Edit Product' ?></h1>
      <form method="post" style="max-width:600px;">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="name">Product Name*</label>
          <input type="text" id="name" name="name" value="<?= e($product['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="sku">SKU*</label>
          <input type="text" id="sku" name="sku" value="<?= e($product['sku'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="category_id">Category</label>
          <select id="category_id" name="category_id">
            <option value="">No category</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int)$cat['id'] ?>" <?= isset($product) && (int)$product['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description"><?= e($product['description'] ?? '') ?></textarea>
        </div>
        <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label for="price">Price*</label>
            <input type="number" step="0.01" id="price" name="price" value="<?= $product['price'] ?? '' ?>" required>
          </div>
          <div class="form-group">
            <label for="discount_percent">Discount %</label>
            <input type="number" min="0" max="100" id="discount_percent" name="discount_percent" value="<?= (int)($product['discount_percent'] ?? 0) ?>">
          </div>
          <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" min="0" id="stock" name="stock" value="<?= (int)($product['stock'] ?? 0) ?>">
          </div>
        </div>
        <div class="form-group">
          <label for="image_option">Product Image</label>
          <div style="margin-bottom:0.5rem;">
            <label style="display:inline-flex; align-items:center; margin-right:1rem; font-size:0.9rem;">
              <input type="radio" name="image_option" value="url" id="image_url_option" checked style="margin-right:0.3rem;"> Use Image URL
            </label>
            <label style="display:inline-flex; align-items:center; font-size:0.9rem;">
              <input type="radio" name="image_option" value="upload" id="image_upload_option" style="margin-right:0.3rem;"> Upload Image File
            </label>
          </div>
          
          <!-- URL Input -->
          <div id="url_input" style="margin-bottom:0.5rem;">
            <input type="url" id="image_url" name="image_url" placeholder="Enter image URL (e.g., https://example.com/image.jpg)" value="<?= e($product['image_url'] ?? '') ?>">
          </div>
          
          <!-- File Upload -->
          <div id="file_input" style="display:none; margin-bottom:0.5rem;">
            <input type="file" id="image_file" name="image_file" accept="image/*" style="margin-bottom:0.5rem;">
            <div style="font-size:0.8rem; color:#9ba2b2;">Max file size: 10MB. Supported: JPG, PNG, GIF, WebP</div>
            <div id="upload_progress" style="display:none; margin-top:0.5rem;">
              <div style="background:rgba(255,255,255,0.1); border-radius:4px; height:20px; overflow:hidden;">
                <div id="progress_bar" style="background:var(--accent); height:100%; width:0%; transition:width 0.3s ease;"></div>
              </div>
              <div id="upload_status" style="font-size:0.8rem; margin-top:0.3rem;"></div>
            </div>
          </div>
          
          <!-- Preview -->
          <div id="image_preview" style="margin-top:0.5rem;">
            <?php if (isset($product['image_url']) && $product['image_url']): ?>
              <img src="<?= e($product['image_url']) ?>" alt="Current image" style="max-width:200px; max-height:150px; border-radius:8px; object-fit:cover;">
            <?php endif; ?>
          </div>
        </div>
        
        <div style="display:flex; gap:0.8rem;">
          <button type="submit" class="btn-primary" id="submit_btn"><?= $action === 'create' ? 'Create Product' : 'Update Product' ?></button>
          <a href="?action=list" style="padding:0.6rem 1.1rem; border:1px solid rgba(255,255,255,0.2); border-radius:999px; font-size:0.9rem;">Cancel</a>
        </div>
      </form>
    <?php endif; ?>
  </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlOption = document.getElementById('image_url_option');
    const uploadOption = document.getElementById('image_upload_option');
    const urlInput = document.getElementById('url_input');
    const fileInput = document.getElementById('file_input');
    const imageFile = document.getElementById('image_file');
    const imageUrl = document.getElementById('image_url');
    const imagePreview = document.getElementById('image_preview');
    const submitBtn = document.getElementById('submit_btn');
    
    // Switch between URL and file upload
    urlOption.addEventListener('change', function() {
        if (this.checked) {
            urlInput.style.display = 'block';
            fileInput.style.display = 'none';
            imageFile.required = false;
        }
    });
    
    uploadOption.addEventListener('change', function() {
        if (this.checked) {
            urlInput.style.display = 'none';
            fileInput.style.display = 'block';
            imageUrl.value = ''; // Clear URL when switching to upload
        }
    });
    
    // Handle file upload
    imageFile.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            
            // Validate file size (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('File is too large. Maximum size is 10MB.');
                this.value = '';
                return;
            }
            
            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                updatePreview(e.target.result);
            };
            reader.readAsDataURL(file);
            
            // Upload file immediately
            uploadImage(file);
        }
    });
    
    // Handle URL input
    imageUrl.addEventListener('input', function() {
        const url = this.value.trim();
        if (url) {
            updatePreview(url);
        } else {
            clearPreview();
        }
    });
    
    function uploadImage(file) {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
        
        const progressContainer = document.getElementById('upload_progress');
        const progressBar = document.getElementById('progress_bar');
        const uploadStatus = document.getElementById('upload_status');
        
        progressContainer.style.display = 'block';
        uploadStatus.textContent = 'Uploading...';
        submitBtn.disabled = true;
        
        const xhr = new XMLHttpRequest();
        
        xhr.upload.onprogress = function(e) {
            if (e.lengthComputable) {
                const percentComplete = (e.loaded / e.total) * 100;
                progressBar.style.width = percentComplete + '%';
                uploadStatus.textContent = `Uploading... ${Math.round(percentComplete)}%`;
            }
        };
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        imageUrl.value = response.url;
                        updatePreview(response.url);
                        uploadStatus.textContent = `Upload complete! (${response.size})`;
                        uploadStatus.style.color = '#7ee0a3';
                    } else {
                        uploadStatus.textContent = 'Error: ' + response.error;
                        uploadStatus.style.color = '#ff8a80';
                    }
                } catch (e) {
                    uploadStatus.textContent = 'Error: Invalid server response';
                    uploadStatus.style.color = '#ff8a80';
                }
            } else {
                uploadStatus.textContent = 'Upload failed. Please try again.';
                uploadStatus.style.color = '#ff8a80';
            }
            submitBtn.disabled = false;
        };
        
        xhr.onerror = function() {
            uploadStatus.textContent = 'Upload failed. Please check your connection.';
            uploadStatus.style.color = '#ff8a80';
            submitBtn.disabled = false;
        };
        
        xhr.open('POST', '/admin/upload_image.php');
        xhr.send(formData);
    }
    
    function updatePreview(src) {
        imagePreview.innerHTML = `<img src="${src}" alt="Preview" style="max-width:200px; max-height:150px; border-radius:8px; object-fit:cover;">`;
    }
    
    function clearPreview() {
        imagePreview.innerHTML = '';
    }
});
</script>

</body>
</html>
