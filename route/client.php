<?php
$act = $_GET['act'] ?? '/';
// Để bảo bảo tính chất chỉ gọi 1 hàm Controller để xử lý request thì mình sử dụng match
match ($act) {
    // Trang chủ
    '/'=>(new HomeController())->index(),
    'register' => (new AuthController())->Register(),
    'login' => (new AuthController())->Login(),
    'allproduct' =>(new HomeController())->Product(),
    'detail' => (new ProductController())->ProductDetail(),
    'addtocart' => (new ProductController())->AddToCart(),
    'cart' => (new ProductController())->Cart(),
    'updatecart' => (new ProductController())->UpdateCart(),
    'deletecartitem' => (new ProductController())->DeleteCartItem(),
    'blog' => (new HomeController())->Blog(),
    default => (new HomeController())->index(),
};
?>