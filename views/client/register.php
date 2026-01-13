<?php
require_once 'header.php';
?>
<main>
    <div class="container">
        <div class="login">
            <h1>ĐĂNG KÝ TÀI KHOẢN</h1>
            <form action="<?= BASE_URL?>?act=register" method="POST">
                <input type="text" name="username" placeholder="Tên đăng nhập" required>
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <input type="text" name="fullname" placeholder="Họ và tên" required>
                <input type="date" name="birth" placeholder="Ngày sinh" required>
                <p>Bạn đã có tài khoản? <a href="<?= BASE_URL?>?act=login">Đăng nhập</a></p>
                <button type="submit">Đăng ký</button>
            </form>
        </div>
    </div>
</main>
<?php
require_once 'footer.php';
?>