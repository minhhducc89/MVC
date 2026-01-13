<?php
require_once 'header.php';
?>
<main> 
    <div class="container">
        <section class="main">
            <div class="tl">
                <h2>TẤT CẢ SẢN PHẨM</h2>
            </div>
            <div class="filter">
            <form method="GET" action="">
                <div class="filter">
                    <div class="filter-icon"><img src="views/client/assets/images/iconboloc.png" alt=""></div>
                    <p>BỘ LỌC</p>
                    <select name="sort_price" >
                        <option value="">Lọc giá</option>
                        <option value="" >Giá tăng dần</option>
                        <option value="" >Giá giảm dần</option>
                    </select>
                </div>
            </form>
            </div>
            <div class="card_grid">
                <?php 
                    foreach ($products as $product) {
                        extract($product);
                        include 'paths/all_product.php';
                    }
                ?>
            </div>
                <div class="pagination">
                    <span>1</span>
                    <span>2</span>
                    <span>3</span>
                    <span>...</span>
                    <span>></span>
                </div>
        </section>
    </div>
</main>
<?php
require_once 'footer.php';
?>