<?php

class CartModel 
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function findCartByUser($userId){
        $sql = "SELECT * FROM carts WHERE userid = :userid";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['userid' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : 0;
    }

    public function addToCart($userId, $productId, $quantity = 1){
        $cartId = $this->findCartByUser($userId);
        if ($cartId == 0){
            $sql = "INSERT INTO carts (userid) VALUES (:userid)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(['userid' => $userId]);
            $cartId = $this->conn->lastInsertId();
        }

        $sql = "SELECT * FROM cartdetail WHERE cartid = :cartid AND productid = :productid";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['cartid' => $cartId, 'productid' => $productId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (empty($result)){
            $sqlinsert = "INSERT INTO cartdetail (cartid, productid, quantity) VALUES (:cartid, :productid, :quantity)";
            $stmt = $this->conn->prepare($sqlinsert);
            $stmt->execute(['cartid' => $cartId, 'productid' => $productId, 'quantity'=> $quantity]);
        } else {
            $idcartdetail = $result['id'];
            $sqlud = "UPDATE cartdetail SET quantity = :quantity WHERE id = :id";
            $stmt = $this->conn->prepare($sqlud);
            $stmt->execute(['id' => $idcartdetail, 'quantity' => $result['quantity'] + $quantity]);
        }
    }

    public function getAllProductInCart($userId){
        if ($userId == 0) return [];
        $sql = "SELECT p.id as productid, p.name, p.image, p.price, c.quantity 
                FROM cartdetail c
                JOIN carts ca ON ca.id = c.cartid
                JOIN products p ON p.id = c.productid
                WHERE ca.userid = :userid";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['userid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateQuantity($userId, $productId, $quantity) {
        $cartId = $this->findCartByUser($userId);
        if ($cartId == 0) return;
        $sql = "UPDATE cartdetail SET quantity = :quantity 
                WHERE cartid = :cartid AND productid = :productid";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':quantity' => $quantity,
            ':cartid' => $cartId,
            ':productid' => $productId
        ]);
    }

    public function deleteFromCart($userId, $productId) {
        $cartId = $this->findCartByUser($userId);
        if ($cartId == 0) return;
        $sql = "DELETE FROM cartdetail WHERE cartid = :cartid AND productid = :productid";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':cartid' => $cartId,
            ':productid' => $productId
        ]);
    }
}

?>