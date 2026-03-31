<?php
require_once 'init.php';
requireAdmin();
$categories = getCategories();
$id = (int)($_GET['id'] ?? 0);
$product = $id ? getProductById($id) : null;
$error = '';
$assets = '../dashtreme-master/assets';
$pageTitle = $product ? 'Edit Product' : 'Add Product';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imageName = trim($_POST['image'] ?? '') ?: null;
    if (!empty($_FILES['product_image']['name']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['product_image']['tmp_name']);
        finfo_close($finfo);
        if (in_array($mime, $allowed)) {
            $ext = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION) ?: 'jpg';
            $imageName = 'product-' . uniqid() . '.' . strtolower($ext);
            $uploadDir = dirname(__DIR__) . '/ButikuTini/images/';
            if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
            if (is_dir($uploadDir) && is_writable($uploadDir) && move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadDir . $imageName)) {
                // success
            } else {
                $imageName = trim($_POST['image'] ?? '') ?: null;
            }
        }
    }
    $data = [
        'category_id' => (int)($_POST['category_id'] ?? 0) ?: null,
        'name' => trim($_POST['name'] ?? ''),
        'slug' => trim($_POST['slug'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'short_description' => trim($_POST['short_description'] ?? ''),
        'price' => (float)($_POST['price'] ?? 0),
        'sale_price' => !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null,
        'image' => $imageName,
        'stock' => (int)($_POST['stock'] ?? 0),
        'sizes' => trim($_POST['sizes'] ?? 'S,M,L,XL') ?: 'S,M,L,XL',
        'colors' => trim($_POST['colors'] ?? 'Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown') ?: 'Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown',
        'status' => $_POST['status'] ?? 'active',
        'label' => $_POST['label'] ?? 'none'
    ];
    if (empty($data['name']) || $data['price'] <= 0) {
        $error = 'Name and price are required.';
    } else {
        if ($product) {
            updateProduct($id, $data);
            $variants = [];
            foreach ($_POST['variant_qty'] ?? [] as $key => $qty) {
                if (is_string($key) && strpos($key, '|') !== false && trim($key) !== '') {
                    $variants[$key] = max(0, (int)$qty);
                }
            }
            saveProductVariants($id, $variants);
            header('Location: product-edit.php?id=' . $id . '&saved=1');
            exit;
        } else {
            $newId = createProduct($data);
            if ($newId) {
                $variants = [];
                foreach ($_POST['variant_qty'] ?? [] as $key => $qty) {
                    if (is_string($key) && strpos($key, '|') !== false && trim($key) !== '') {
                        $variants[$key] = max(0, (int)$qty);
                    }
                }
                saveProductVariants($newId, $variants);
                header('Location: product-edit.php?id=' . $newId . '&saved=1');
                exit;
            }
            $error = 'Could not create product.';
        }
    }
} elseif ($product) {
    $_POST = $product;
}

$existingVariants = $product ? getProductVariants($product['id']) : [];

require_once 'includes/header.php';
?>

<h2><?= $product ? 'Edit Product' : 'Add Product' ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Product saved.</div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card p-4" style="max-width:950px">
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Name *</label>
      <input type="text" name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Slug</label>
      <input type="text" name="slug" class="form-control" value="<?= e($_POST['slug'] ?? '') ?>" placeholder="auto-generated if empty">
    </div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-control">
        <option value="">-- None --</option>
        <?php foreach ($categories as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (($_POST['category_id'] ?? 0) == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 mb-3">
      <label class="form-label">Price *</label>
      <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?= e($_POST['price'] ?? '') ?>" required>
    </div>
    <div class="col-md-3 mb-3">
      <label class="form-label">Sale Price</label>
      <input type="number" name="sale_price" class="form-control" step="0.01" min="0" value="<?= e($_POST['sale_price'] ?? '') ?>" placeholder="optional">
    </div>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Image</label>
      <div id="image-upload-zone" class="border rounded p-3 text-center" style="min-height:120px; background:#f8f9fa; cursor:pointer;">
        <input type="file" name="product_image" id="product_image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" class="d-none">
        <input type="hidden" name="image" id="image-filename" value="<?= e($_POST['image'] ?? '') ?>">
        <div id="upload-prompt">
          <p class="mb-1 text-muted small">Drag & drop image here or <strong>browse</strong></p>
          <p class="mb-0 text-muted" style="font-size:0.85rem;">JPG, PNG, GIF, WebP</p>
        </div>
        <div id="image-preview" class="d-none">
          <img id="preview-img" src="" alt="Preview" class="img-thumbnail mb-2" style="max-height:100px">
          <p class="mb-0 small"><span id="preview-name"></span> <a href="#" id="remove-image" class="text-danger">Remove</a></p>
        </div>
      </div>
      <small class="text-muted">Upload new or keep current. Leave empty to use item1.jpg.</small>
    </div>
    <div class="col-md-2 mb-3">
      <label class="form-label">Stock</label>
      <input type="number" name="stock" class="form-control" min="0" value="<?= (int)($_POST['stock'] ?? 0) ?>">
    </div>
    <div class="col-md-3 mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-control">
        <option value="active" <?= ($_POST['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="draft" <?= ($_POST['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
        <option value="sold" <?= ($_POST['status'] ?? '') === 'sold' ? 'selected' : '' ?>>Sold</option>
      </select>
    </div>
    <div class="col-md-3 mb-3">
      <label class="form-label">Label</label>
      <select name="label" class="form-control">
        <option value="none" <?= ($_POST['label'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
        <option value="new" <?= ($_POST['label'] ?? '') === 'new' ? 'selected' : '' ?>>New</option>
        <option value="sale" <?= ($_POST['label'] ?? '') === 'sale' ? 'selected' : '' ?>>Sale</option>
        <option value="sold" <?= ($_POST['label'] ?? '') === 'sold' ? 'selected' : '' ?>>Sold</option>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Sizes (comma-separated)</label>
    <input type="text" name="sizes" class="form-control" value="<?= e($_POST['sizes'] ?? 'S,M,L,XL') ?>" placeholder="S,M,L,XL" id="sizes-input">
    <small class="text-muted">e.g. XS,S,M,L,XL or 36,38,40,42</small>
  </div>
  <div class="mb-3">
    <label class="form-label">Colors (comma-separated)</label>
    <input type="text" name="colors" class="form-control" value="<?= e($_POST['colors'] ?? 'Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown') ?>" placeholder="Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown" id="colors-input">
    <small class="text-muted">e.g. Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown</small>
  </div>
  <div class="mb-4 card">
    <div class="card-header bg-light">
      <strong>Stock per size & color</strong>
      <small class="d-block text-muted">Set quantity for each combination. Clients see only options with stock. Leave blank or 0 to hide that size/color.</small>
    </div>
    <div class="card-body p-3">
      <?php
      $sizesList = array_map('trim', explode(',', $_POST['sizes'] ?? 'S,M,L,XL'));
      $colorsList = array_map('trim', explode(',', $_POST['colors'] ?? 'Black,White,Navy,Grey,Blue,Light Blue,Green,Dark Green,Red,Brown'));
      $sizesList = array_filter($sizesList);
      $colorsList = array_filter($colorsList);
      if (empty($sizesList)) $sizesList = ['S','M','L','XL'];
      if (empty($colorsList)) $colorsList = ['Black','White','Navy','Grey','Blue','Light Blue','Green','Dark Green','Red','Brown'];
      ?>
      <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0">
          <thead>
            <tr>
              <th>Size \ Color</th>
              <?php foreach ($colorsList as $c): ?><th><?= e($c) ?></th><?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($sizesList as $s): ?>
            <tr>
              <th><?= e($s) ?></th>
              <?php foreach ($colorsList as $c): 
                $key = $s . '|' . $c;
                $val = $existingVariants[$key] ?? $_POST['variant_qty'][$key] ?? '';
              ?>
              <td><input type="number" name="variant_qty[<?= e($key) ?>]" class="form-control form-control-sm" min="0" value="<?= e($val) ?>" placeholder="0" style="width:60px"></td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="small text-muted mt-2 mb-0">If all cells are 0 or empty, the product uses total <strong>Stock</strong> above instead. Once you set any quantity here, variant stock takes over.</p>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Short Description</label>
    <input type="text" name="short_description" class="form-control" value="<?= e($_POST['short_description'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="4"><?= e($_POST['description'] ?? '') ?></textarea>
  </div>
  <button type="submit" class="btn btn-primary">Save Product</button>
  <a href="products.php" class="btn btn-secondary">Cancel</a>
</form>

<script>
(function() {
  var zone = document.getElementById('image-upload-zone');
  var fileInput = document.getElementById('product_image');
  var imageInput = document.getElementById('image-filename');
  var prompt = document.getElementById('upload-prompt');
  var preview = document.getElementById('image-preview');
  var previewImg = document.getElementById('preview-img');
  var previewName = document.getElementById('preview-name');
  var removeBtn = document.getElementById('remove-image');
  var currentImg = '<?= e(addslashes($_POST['image'] ?? '')) ?>';
  var storeUrl = '<?= e(STORE_URL) ?>';

  function showPreview(fileOrSrc, name) {
    if (fileOrSrc instanceof File) {
      var r = new FileReader();
      r.onload = function() { previewImg.src = r.result; };
      r.readAsDataURL(fileOrSrc);
      previewName.textContent = fileOrSrc.name;
    } else if (fileOrSrc) {
      previewImg.src = storeUrl + '/images/' + fileOrSrc;
      previewName.textContent = fileOrSrc;
    }
    prompt.classList.add('d-none');
    preview.classList.remove('d-none');
  }

  function hidePreview() {
    fileInput.value = '';
    imageInput.value = '';
    preview.classList.add('d-none');
    prompt.classList.remove('d-none');
  }

  if (currentImg) showPreview(currentImg, currentImg);

  zone.addEventListener('click', function(e) {
    if (!e.target.closest('#remove-image')) fileInput.click();
  });

  zone.addEventListener('dragover', function(e) {
    e.preventDefault();
    zone.classList.add('border-primary');
    zone.style.background = '#e7f1ff';
  });
  zone.addEventListener('dragleave', function() {
    zone.classList.remove('border-primary');
    zone.style.background = '#f8f9fa';
  });
  zone.addEventListener('drop', function(e) {
    e.preventDefault();
    zone.classList.remove('border-primary');
    zone.style.background = '#f8f9fa';
    var f = e.dataTransfer.files[0];
    if (f && f.type.match(/^image\//)) {
      fileInput.files = e.dataTransfer.files;
      imageInput.value = '';
      showPreview(f, f.name);
    }
  });

  fileInput.addEventListener('change', function() {
    if (this.files[0]) {
      imageInput.value = '';
      showPreview(this.files[0], this.files[0].name);
    }
  });

  removeBtn.addEventListener('click', function(e) {
    e.preventDefault();
    hidePreview();
  });
})();
</script>
<?php require_once 'includes/footer.php'; ?>
