<?php 
class AuthController {
       public $modelUser;

    public function __construct()
    {
        $this->modelUser = new UserModel();
    }

    public function Register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        //    echo "Thực hiện xử lý dữ liệu từ form...";
        //  print_r($_POST);
       //Lưu thông tin người dùng vào cơ sở dữ liệu
          $id = $this->modelUser->Register($_POST);
          if ($id >0 ) {
              // Đăng ký thành công, chuyển hướng đến trang đăng nhập
              header("Location: " . BASE_URL . "?act=login");
              exit();
          } else {
              // Xử lý lỗi nếu đăng ký không thành công
              $error = "Đăng ký không thành công. Vui lòng thử lại.";
              require_once './views/client/register.php';
          }
        }
       
        else{
        require_once './views/client/register.php';
        }
    }
       public function Login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // print_r($_POST);
        $result = $this->modelUser->Login($_POST);
        // print_r($result);
        if (empty($result)){
            echo "Sai tên đăng nhập hoặc mật khẩu";
        }else{
            print_r($result);
            $user = array("id"=>$result['id'], "username"=>$result['username'],"role"=>$result['role'], "fullname"=>$result['fullname']);
            $_SESSION['user'] = $user;
            echo "Đăng nhập thành công";
        }
        }
       
        else{
        require_once './views/client/login.php';
        }
    }
    
}
?>