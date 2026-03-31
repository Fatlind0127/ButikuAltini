<?php
require_once 'init.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$category = $id ? getCategoryById($id) : null;
$error = '';
$assets = '../dashtreme-master/assets';
$pageTitle = $category ? 'Edit Category' : 'Add Category';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'slug' => trim($_POST['slug'] ?? ''),
        'image' => trim($_POST['image'] ?? '') ?: null,
        'display_order' => (int)($_POST['display_order'] ?? 0)
    ];
    if (empty($data['name'])) {
        $error = 'Name is required.';
    } else {
        if ($category) {
            if (updateCategory($id, $data)) {
                header('Location: categories.php?saved=1');
                exit;
            }
            $error = 'Could not update category.';
        } else {
            $newId = createCategory($data);
            if ($newId) {
                header('Location: categories.php?saved=1');
                exit;
            }
            $error = 'Could not create category. Check that slug is unique.';
        }
    }
} elseif ($category) {
    $_POST = $category;
}

require_once 'includes/header.php';
?>

<h2><?= $category ? 'Edit Category' : 'Add Category' ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Category saved.</div><?php endif; ?>

<form method="post" class="card p-4" style="max-width:600px">
  <div class="mb-3">
    <label class="form-label">Name *</label>
    <input type="text" name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" required placeholder="e.g. T-Shirts">
  </div>
  <div class="mb-3">
    <label class="form-label">Slug</label>
    <input type="text" name="slug" class="form-control" value="<?= e($_POST['slug'] ?? '') ?>" placeholder="auto-generated if empty (e.g. t-shirts)">
    <small class="text-muted">URL-friendly identifier. Leave empty to auto-generate from name.</small>
  </div>
  <div class="mb-3">
    <label class="form-label">Image</label>
    <input type="text" name="image" class="form-control" value="<?= e($_POST['image'] ?? '') ?>" placeholder="category1.jpg">
    <small class="text-muted">Optional image filename for category display.</small>
  </div>
  <div class="mb-3">
    <label class="form-label">Display Order</label>
    <input type="number" name="display_order" class="form-control" min="0" value="<?= (int)($_POST['display_order'] ?? 0) ?>">
    <small class="text-muted">Lower numbers appear first. 0 = default.</small>
  </div>
  <button type="submit" class="btn btn-primary">Save Category</button>
  <a href="categories.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require_once 'includes/footer.php'; ?>
