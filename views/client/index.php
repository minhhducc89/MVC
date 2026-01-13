<?php
require_once 'header.php';
?>
<main>
    <div class="banner">
        <img src="views/client/assets/images/banner1.jpg" alt="">
    </div>
    <div class="container">
        <section class="main">
            <div class="title1">
                <img src="views/client/assets/images/hotdeal.png" alt="">
            </div>
            <div class="card_grid">
                <?php 
                    foreach ($hotDeal as $product) {
                        extract($product);
                        include 'paths/product_hot.php';
                    }
                ?>
                <div class="more">
                    <a href="<?= BASE_URL ?>?act=allproduct"><button>XEM THÊM</button></a>
                </div>
            </div>
           
            <div class="title2">
                <h2>THỰC PHẨM SẠCH</h2>
                    <div class="card_grid">
                    <?php 
                        foreach ($thucPhamSach as $product) {
                            extract($product);
                            include 'paths/product_sach.php';
                        }
                    ?>
                    <div class="more">
                        <a href="<?= BASE_URL ?>?act=allproduct"><button>XEM THÊM</button></a>
                    </div>

            </div>
            <div class="title3">
                <h2>TRÁI CÂY</h2>
                <div class="card_grid">
                <?php 
                    foreach ($traiCay as $product) {
                        extract($product);
                        include 'paths/product_trai_cay.php';
                    }
                ?>
                <div class="more">
                    <a href="<?= BASE_URL ?>?act=allproduct"><button>XEM THÊM</button></a>
                </div>
            </div>

            </div>
            <div class="title4">
                <h2>THỰC PHẨM TƯƠI SỐNG</h2>
                <div class="card_grid">
                <?php 
                    foreach ($tuoiSong as $product) {
                        extract($product);
                        include 'paths/product_tuoi_song.php';
                    }
                ?>
                <div class="more">
                    <a href="<?= BASE_URL ?>?act=allproduct"><button>XEM THÊM</button></a>
                </div>
            </div>

            </div>

            <div class="banner2">
                <img src="views/client/assets/images/banner2.jpg" alt="">
            </div>

        </section>
    </div>
</main>
<?php
require_once 'footer.php';
?>