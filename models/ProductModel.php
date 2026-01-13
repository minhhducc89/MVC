<?php 
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class ProductModel 
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết truy vấn danh sách sản phẩm 
    // public function getAllProduct()
    // {
    //     $sql = "SELECT * FROM products";
    //     $stmt = $this->conn->prepare($sql);
    //     $stmt->execute();
    //     return $stmt->fetchAll();
    // }
    // Viết truy vấn thêm mới danh mục
    public function AddProduct($data){
        $sql = "insert into products(name, catid, image, price, description, description1, description2, description3) 
        values(:name, :catid, :image, :price, :description, :description1, :description2, :description3)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'name' => $data['name'] ?? '',
            'catid' => $data['catid'] ?? 0,
            'image' => $data['image'] ?? '',
            'price' => $data['price'] ?? 0,
            'description' => $data['description'],
            'description1' => $data['description1'],
            'description2' => $data['description2'],
            'description3' => $data['description3']

        ]);
        return $this->conn->lastInsertId();
        
    }
    public function getOneProduct($id) {
        $sql = "SELECT * FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateProduct($data) {
        $sql = "UPDATE products SET name = :name, catid = :catid, image = :image, price = :price, description = :description, description1 = :description1, description2 = :description2, description3 = :description3 WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'id' => $data['id'],
            'name' => $data['name'],
            'catid' => $data['catid'],
            'image' => $data['image'],
            'price' => $data['price'],
            'description' => $data['description'],
            'description1' => $data['description1'],
            'description2' => $data['description2'],
            'description3' => $data['description3']
        ]);
    }

    public function deleteProduct($id) {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
    //lay ds san phẩm 
    public function getAllProduct(){
        $sql = "SELECT * FROM products";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    // lấy chi tiết sản phẩm theo 
    public function getProductById($id) {
        $sql = "SELECT * FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    public function getProductsByCategory($category_id, $limit = 8) {
        $sql = "SELECT * FROM products WHERE catid = :catid LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':catid', $category_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   
    


}
