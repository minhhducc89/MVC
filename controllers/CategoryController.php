<?php 
class CategoryController {
       public $modelCategory;

    public function __construct()
    {
        $this->modelCategory = new CategoryModel();
    }

    public function AddCategory() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        //    echo "Thực hiện xử lý dữ liệu từ form...";
        //  print_r($_POST);
        $id = $this->modelCategory->AddCategoryModel($_POST);
        echo "ID danh mục mới được thêm: " . $id;
        }
       
        else{
        $title = "Thêm mới danh mục";
        require_once './views/admin/addcategory.php';
        }
    }
    public function ViewCategory(){
        $title = "Danh sách danh mục";
        $result = $this->modelCategory->getAllCategory();
        require_once './views/admin/listcategory.php';
    }
    public function DeleteCategory() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $this->modelCategory->DeleteCategoryModel($id);
        }
        header("Location: ?mode=admin&act=category");
    }

    public function EditCategory() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelCategory->UpdateCategoryModel($_POST);
            header("Location: ?mode=admin&act=category");
        } else {
            $id = $_GET['id'];
            $category = $this->modelCategory->GetOneCategory($id);
            $title = "Sửa danh mục";
            require_once './views/admin/editcategory.php'; 
        }
    }





}
?>