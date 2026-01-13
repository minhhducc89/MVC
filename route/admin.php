<?php
$act = $_GET['act'] ?? '/';
if (isset($_SESSION['user'])){
    // print_r($_SESSION['user']);
    if($_SESSION['user']['role']!='admin'){
        echo "Bạn không có quyền truy cập";
    }else{
        match ($act) {
    // Trang chủ
            '/'=>(new AdminController())->index(),
            'addcategory' => (new CategoryController())->AddCategory(),
            'category' => (new CategoryController())->ViewCategory(),
            'deletecategory' => (new CategoryController())->DeleteCategory(),
            'editcategory' => (new CategoryController())->EditCategory(),
            
            'addproduct' => (new ProductController())->AddProduct(),
            'product' => (new ProductController())->ViewProduct(),
            'editproduct' => (new ProductController())->EditProduct(),
            'deleteproduct' => (new ProductController())->DeleteProduct(),
            default=>(new AdminController())->index(),
        };
    }
}
else {
     echo "Bạn không có quyền truy cập";
}


// Để bảo bảo tính chất chỉ gọi 1 hàm Controller để xử lý request thì mình sử dụng match

?>