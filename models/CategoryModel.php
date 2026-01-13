<?php 
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class CategoryModel 
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết truy vấn danh sách sản phẩm 
    public function getAllCategory($type = null)
    {
        $sql = "SELECT * FROM category";
        if ($type!== null){
            $sql .= ' where type = :type';
        }
        $stmt = $this->conn->prepare($sql);
        if ($type!== null){
            $stmt->execute(
                [
                    'type' => $type
                ]
            );
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }
    // Viết truy vấn thêm mới danh mục
    public function AddCategoryModel($data){
        $sql = "insert into category(name, type) values(:name, :type)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'name' => $data['name'],
            'type' => $data['type']
        ]);
        return $this->conn->lastInsertId();
    }
    public function DeleteCategoryModel($id) {
        $sql = "DELETE FROM category WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
    public function GetOneCategory($id) {
        $sql = "SELECT * FROM category WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    public function UpdateCategoryModel($data) {
        $sql = "UPDATE category SET name = :name, type = :type WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'id' => $data['id'],
            'name' => $data['name'],
            'type' => $data['type']
        ]);
    }




}
