<?php
require_once 'header.php';
?>
<main>
    <div class="container">
        <div class="login">
            <h1>ĐĂNG NHẬP</h1>
            <form action="<?= BASE_URL?>?act=login" method="POST">
                <input type="text" name="username" placeholder="Tên đăng nhập" required>
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <p>Bạn chưa có tài khoản? <a href="<?= BASE_URL?>?act=register">Đăng ký</a></p>
                <button type="submit">Đăng nhập</button>
            </form>
        </div>
    </div>
</main>
<?php
require_once 'footer.php';
?>