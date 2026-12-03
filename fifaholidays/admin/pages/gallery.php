<?php
if (isset($_GET['delete'])) {
    try { db()->delete('gallery', 'id = ?', [(int)$_GET['delete']]); setFlash('success', 'Deleted.'); } catch (Exception $e) {}
    redirect(ADMIN_URL . '?p=gallery');
}

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['images'])) {
    $uploaded = 0;
    $files = $_FILES['images'];
    for ($i = 0; $i < count($files['name']); $i++) {
        if (!empty($files['tmp_name'][$i])) {
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'size' => $files['size'][$i],
            ];
            $upload = handleUpload($file, 'gallery');
            if ($upload['success']) {
                try {
                    db()->insert('gallery', [
                        'title' => pathinfo($files['name'][$i], PATHINFO_FILENAME),
                        'image' => $upload['filename'],
                        'category' => clean($_POST['category'] ?? 'general'),
                    ]);
                    $uploaded++;
                } catch (Exception $e) {}
            }
        }
    }
    setFlash('success', "$uploaded photo(s) uploaded.");
    redirect(ADMIN_URL . '?p=gallery');
}

try { $items = db()->fetchAll("SELECT * FROM gallery ORDER BY sort_order, created_at DESC"); } catch (Exception $e) { $items = []; }
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2>Gallery (<?= count($items) ?> photos)</h2>
    </div>
    <div class="admin-card-body">
        <form method="POST" enctype="multipart/form-data" class="admin-form" style="margin-bottom:30px;">
            <div class="form-row">
                <div class="form-group">
                    <label>Upload Photos (multiple)</label>
                    <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" value="general" placeholder="e.g., kashmir, ladakh">
                </div>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-upload"></i> Upload</button>
        </form>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:15px;">
            <?php foreach ($items as $photo): ?>
            <div style="position:relative;">
                <img src="<?= uploadUrl($photo['image']) ?>" style="width:100%;height:120px;object-fit:cover;border-radius:8px;border:1px solid var(--admin-border);">
                <a href="<?= ADMIN_URL ?>?p=gallery&delete=<?= $photo['id'] ?>" onclick="return confirmDelete()"
                   style="position:absolute;top:5px;right:5px;background:var(--admin-danger);color:#fff;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.7rem;">
                    <i class="fas fa-times"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (empty($items)): ?>
        <div class="empty-state"><i class="fas fa-images"></i><br>No gallery photos yet. Upload some!</div>
        <?php endif; ?>
    </div>
</div>
