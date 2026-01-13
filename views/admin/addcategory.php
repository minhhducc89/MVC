<?php
require_once "views/admin/header.php";
require_once "views/admin/sidebar.php";
?>

<main class="admin-content">
    <div class="box">
        <h1><?= $title ?></h1>
        <form method="POST" action="<?=BASE_URL?>?mode=admin&act=addcategory">
            <input type="text" name="name" placeholder="Tên danh mục"/>
            <label>Loại danh mục</label>
            <select name="type" >
                <option value="0">Tin tức</option>
                <option value="1">Sản phẩm</option>
            </select>
            <button type="submit">Thêm mới</button>
        </form>
    </div>
</main>

<?php
require_once "views/admin/footer.php";
?>
