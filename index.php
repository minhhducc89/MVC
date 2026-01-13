<?php 
// Require toàn bộ các file khai báo môi trường, thực thi,...(không require view)
session_start();
// Require file Common
require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ

// Require toàn bộ file Controllers
require_once './controllers/ProductController.php';
require_once './controllers/HomeController.php';
require_once './controllers/AdminController.php';
require_once './controllers/CategoryController.php';
require_once './controllers/AuthController.php';
// Require toàn bộ file Models
require_once './models/ProductModel.php';
require_once './models/CategoryModel.php';
require_once './models/UserModel.php';
require_once './models/CartModel.php';

// // Route
$mode = $_GET['mode'] ?? '/';
if (isset($_GET['mode'])&&$mode == 'admin'){
    require_once './route/admin.php';
}else{
    require_once './route/client.php';
}
