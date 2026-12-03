<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? db()->fetch("SELECT * FROM pages WHERE id = ?", [$id]) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => clean($_POST['title'] ?? ''),
        'slug' => slugify($_POST['title'] ?? ''),
        'content' => $_POST['content'] ?? '',
        'meta_title' => clean($_POST['meta_title'] ?? ''),
        'meta_description' => clean($_POST['meta_description'] ?? ''),
    ];
    try {
        if ($id) { db()->update('pages', $data, 'id = ?', [$id]); }
        else { db()->insert('pages', $data); }
        setFlash('success', 'Saved.');
        redirect(ADMIN_URL . '?p=pages');
    } catch (Exception $e) { setFlash('error', $e->getMessage()); }
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2><?= $id ? 'Edit' : 'Add' ?> Page</h2>
        <a href="<?= ADMIN_URL ?>?p=pages" class="btn-admin btn-admin-outline btn-admin-sm">&larr; Back</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" class="admin-form">
            <div class="form-group">
                <label>Page Title *</label>
                <input type="text" name="title" class="form-control" value="<?= clean($item['title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Content (HTML allowed)</label>
                <textarea name="content" class="form-control" rows="15" style="font-family:monospace;font-size:0.9rem;"><?= htmlspecialchars($item['content'] ?? '') ?></textarea>
                <div class="form-hint">You can use HTML tags for formatting. Basic tags: &lt;h2&gt;, &lt;h3&gt;, &lt;p&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;a&gt;, &lt;img&gt;</div>
            </div>
            <h3 style="margin:20px 0 15px;color:var(--admin-primary);border-bottom:1px solid var(--admin-border);padding-bottom:10px;">
                <i class="fas fa-search"></i> SEO
            </h3>
            <div class="form-group">
                <label>Meta Title</label>
                <input type="text" name="meta_title" class="form-control" value="<?= clean($item['meta_title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Meta Description</label>
                <textarea name="meta_description" class="form-control" rows="2"><?= clean($item['meta_description'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> Save</button>
        </form>
    </div>
</div>
