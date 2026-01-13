<?php
// có class chứa các function thực thi xử lý logic 
class HomeController
{
    private $productModel;
    public function __construct(){
        $this->productModel = new ProductModel();
    }
    public function index() {
        $productModel = new ProductModel();

        $hotDeal = $productModel->getProductsByCategory(1);
        $thucPhamSach = $productModel->getProductsByCategory(2);
        $traiCay = $productModel->getProductsByCategory(3);
        $tuoiSong = $productModel->getProductsByCategory(4);

        require_once 'views/client/index.php';
    }
    public function Product()
    {
        $products = $this->productModel->getAllProduct();
        require_once './views/client/allproduct.php';
    }
    public function Blog()
    {
        require_once './views/client/blog.php';
    }


}
