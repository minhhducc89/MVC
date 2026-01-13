<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="views/client/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<body>
    <header>
        <div class="container">
            <div class="nav1">
                <div class="logo">
                    <a href="index.php"><img src="views/client/assets/images/logo.png" alt="logo"></a>
                </div>
            
                <nav class="menu">
                    <a href="index.php">TRANG CHỦ</a>
                    <a href="<?= BASE_URL ?>?act=allproduct">SẢN PHẨM</a>
                    <a href="<?= BASE_URL ?>?act=blog">BLOGS</a>
                </nav>
                <div class="search">
                    <input type="text" placeholder="Tìm kiếm...">
                    <button type="submit">
                        <img src="views/client/assets/images/iconsearch.png" alt="Tìm kiếm">
                    </button>
                </div>
                <div class="icons">
                    <div class="icon-box">
                        <a href="<?= BASE_URL ?>?act=login">
                            <img src="views/client/assets/images/iconuser.png" alt="user">
                        </a>
                        <div class="tooltip">Đăng nhập</div>
                    </div>

                    <div class="icon-box">
                        <a href="<?= BASE_URL ?>?act=cart">
                            <img src="views/client/assets/images/iconcart.png" alt="cart">
                        </a>
                        <div class="tooltip">Giỏ hàng</div>
                    </div>
                </div>

            </div> 
            
        </div>
    </header>
