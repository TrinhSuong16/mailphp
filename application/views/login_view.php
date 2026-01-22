<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin - ALPHA</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/login-style.css') ?>">

</head>
<body>
    <div class="login-box">
        <h3>ĐĂNG NHẬP ADMIN</h3>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="error-msg"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('index.php/auth/process_login') ?>" method="post">
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <button type="submit">ĐĂNG NHẬP</button>
        </form>

        <a href="<?= base_url() ?>" class="btn-back">← Quay lại trang chủ</a>
    </div>
</body>
</html>