<?php 
class ProductController {
       public $modelCategory;
       public $modelProduct;
       private $cartModel;

    public function __construct()
    {
        $this->modelCategory = new CategoryModel();
        $this->modelProduct = new ProductModel();
        $this->cartModel = new CartModel();
    }
    public function Product()
    {
         require_once './views/client/allproduct.php';
    }
    public function AddProduct() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        //    echo "Thực hiện xử lý dữ liệu từ form...";
        // print_r($_FILES['image']);
        //  print_r($_POST);
        // Thực hiện upload ảnh
        $path = uploadFile($_FILES['image'], 'uploads/imgproduct/');
        // echo $path;
        $data = $_POST;
        $data['image'] = $path; // Lưu đường dẫn ảnh vào mảng dữ liệu
        // print_r($data);
        //Gọi model lưu dữ liệu sản phẩm
        $id = $this->modelProduct->AddProduct($data);
        echo "Sản phẩm mới được thêm: " . $id;
        }
       
        else{
        $title = "Thêm mới sản phẩm";
        $category = $this->modelCategory->getAllCategory(1); // Lấy danh sách danh mục loại sản phẩm
        // print_r($category);
        require_once './views/admin/product/add.php';
        }
    }
    public function ViewProduct(){
        $title = "Danh sách sản phẩm";
        $result = $this->modelProduct->getAllProduct();
        require_once './views/admin/product/list.php';
    }
    public function EditProduct() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST;

            if (!empty($_FILES['image']['name'])) {
                $data['image'] = uploadFile($_FILES['image'], 'uploads/imgproduct/');
            } else {
                // Nếu không upload ảnh mới, giữ ảnh cũ
                $oldProduct = $this->modelProduct->getOneProduct($data['id']);
                $data['image'] = $oldProduct['image'];
            }

            $this->modelProduct->updateProduct($data);
            header("Location: ?mode=admin&act=product");
        } else {
            $id = $_GET['id'];
            $product = $this->modelProduct->getOneProduct($id);
            $category = $this->modelCategory->getAllCategory(1);
            $title = "Sửa sản phẩm";
            require_once './views/admin/product/edit.php';
        }
    }

    public function DeleteProduct() {
        if (isset($_GET['id'])) {
            $this->modelProduct->deleteProduct($_GET['id']);
        }
        header("Location: ?mode=admin&act=product");
    }
    // public function allProduct() {
    //     $sort = isset($_GET['sort_price']) ? $_GET['sort_price'] : null;

    //     $productModel = new ProductModel();
    //     $products = $productModel->getAllProducts($sort); // truyền điều kiện sort vào model

    // //     require_once 'views/client/all_product.php';
    // }
        public function ProductDetail(){
            $id = $_GET['id'] ?? 0;
            if ($id > 0){
                $result = $this->modelProduct->getProductById($id);
                if (empty($result)){
                header("Location: /");
                }
                else{
                    extract($result);
                    require_once './views/client/productdetail.php';
                }
                
            }else{
                header("Location: /");
            }
        }
        public function AddToCart(){
            $userId = $_SESSION['user']['id'] ?? 0;
            header('Content-Type: application/json');
            if ($userId == 0) {
                $result = array(
                    'status' => false,
                    'message' => 'Bạn cần phải đăng nhập'
                );
                echo json_encode($result);
                return;
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $productid = $_POST['productid'] ;
                $quantity = $_POST['quantity'];
                $this->cartModel->addToCart($userId, $productid, $quantity);
                $data = $this->cartModel->getAllProductInCart($userId);
                $result = array(
                    'status' => true,
                    'message' => 'Thêm vào giỏ hàng thành công',
                    'data' => $data
                );
                echo json_encode($result);
               
            }
             
        }
        public function Cart() {
        if (!isset($_SESSION['user']['id'])) {
            header("Location: " . BASE_URL . "?act=login");
            exit;
        }
        $userId = $_SESSION['user']['id'];
        $cartModel = new CartModel();
        $cartItems = $cartModel->getAllProductInCart($userId);
        require_once './views/client/cartdetail.php';
    }

    
    public function UpdateCart() {
        $userId = $_SESSION['user']['id'] ?? 0;
        if ($userId == 0) {
            header("Location: " . BASE_URL . "?act=login");
            exit;
        }
        $productId = $_POST['productid'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        $cartModel = new CartModel();
        $cartModel->updateQuantity($userId, $productId, $quantity);
        header("Location: " . BASE_URL . "?act=cart");
        exit;
    }

    public function DeleteCartItem() {
        $userId = $_SESSION['user']['id'] ?? 0;
        if ($userId == 0) {
            header("Location: " . BASE_URL . "?act=login");
            exit;
        }
        $productId = $_GET['id'] ?? 0;
        $cartModel = new CartModel();
        $cartModel->deleteFromCart($userId, $productId);
        header("Location: " . BASE_URL . "?act=cart");
        exit;
    }
}
?>