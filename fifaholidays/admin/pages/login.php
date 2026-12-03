<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMIN_URL ?>assets/css/admin.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-box">
        <h1><i class="fas fa-lock"></i> Admin Login</h1>

        <?php if (!empty($loginError)): ?>
        <div class="admin-alert admin-alert-error"><?= clean($loginError) ?></div>
        <?php endif; ?>

        <form method="POST" class="admin-form">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Enter username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary" style="width:100%;padding:12px;font-size:1rem;">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <p style="text-align:center;margin-top:20px;color:var(--admin-muted);font-size:0.8rem;">
            <a href="<?= BASE_URL ?>" style="color:var(--admin-primary);">&larr; Back to website</a>
        </p>
    </div>
</div>
</body>
</html>
