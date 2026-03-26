<?php
require_once __DIR__ . '/../config.php';
require_admin();

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security token mismatch. Please try again.';
    } else {
    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if (!$name) {
            $error = 'Category name is required.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
            $stmt->execute([$name, $description]);
            $catId = $pdo->lastInsertId();
            admin_log('create', 'category', $catId, ['name' => $name]);
            $success = 'Category created successfully.';
            $action = 'list';
        }
    } elseif ($action === 'edit' && $id) {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if (!$name) {
            $error = 'Category name is required.';
        } else {
            $stmt = $pdo->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
            $stmt->execute([$name, $description, $id]);
            admin_log('update', 'category', $id, ['name' => $name]);
            $success = 'Category updated successfully.';
            $action = 'list';
        }
    } elseif ($action === 'delete' && $id) {
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        admin_log('delete', 'category', $id, null);
        $success = 'Category deleted successfully.';
        $action = 'list';
    }
    }
}

if ($action === 'list') {
    $stmt = $pdo->query('SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name');
    $categories = $stmt->fetchAll();
} elseif ($action === 'edit' && $id) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $category = $stmt->fetch();
    if (!$category) {
        $action = 'list';
        $error = 'Category not found.';
    }
}

$currentPage = 'categories';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Categories - Admin - FixIt Depot</title>
  <link rel="stylesheet" href="../assets.css">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <h2>FixIt <span style="color:#ff6b00;">Depot</span></h2>
    <ul class="admin-menu">
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="products.php">Products</a></li>
      <li><a href="categories.php" class="active">Categories</a></li>
      <li><a href="orders.php">Orders</a></li>
      <li><a href="customers.php">Customers</a></li>
      <li><a href="users.php">Users</a></li>
      <li><a href="contact-messages.php">Messages</a></li>
      <li><a href="settings.php">Settings</a></li>
      <li style="margin-top:1rem;"><a href="../index.php">← Back to site</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main page-enter">
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    
    <?php if ($action === 'list'): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <h1>Categories (<?= count($categories) ?>)</h1>
        <a href="?action=create" class="btn-primary">Add Category</a>
      </div>
      
      <table class="table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Products</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $cat): ?>
            <tr>
              <td style="font-weight:600;"><?= e($cat['name']) ?></td>
              <td><?= e($cat['description']) ?></td>
              <td><?= (int)$cat['product_count'] ?></td>
              <td>
                <a href="?action=edit&id=<?= (int)$cat['id'] ?>" style="color:#00d1ff; font-size:0.85rem;">Edit</a>
                <form method="post" action="?action=delete&id=<?= (int)$cat['id'] ?>" style="display:inline; margin-left:0.5rem;" onsubmit="return confirm('Delete this category? Products will be uncategorized.')">
                  <button type="submit" style="background:none; border:none; color:#ff8a80; font-size:0.85rem; cursor:pointer;">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    
    <?php elseif ($action === 'create' || $action === 'edit'): ?>
      <h1><?= $action === 'create' ? 'Add New Category' : 'Edit Category' ?></h1>
      <form method="post" style="max-width:500px;">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="name">Category Name*</label>
          <input type="text" id="name" name="name" value="<?= e($category['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description"><?= e($category['description'] ?? '') ?></textarea>
        </div>
        <div style="display:flex; gap:0.8rem;">
          <button type="submit" class="btn-primary"><?= $action === 'create' ? 'Create Category' : 'Update Category' ?></button>
          <a href="?action=list" style="padding:0.6rem 1.1rem; border:1px solid rgba(255,255,255,0.2); border-radius:999px; font-size:0.9rem;">Cancel</a>
        </div>
      </form>
    <?php endif; ?>
  </main>
</div>
</body>
</html>