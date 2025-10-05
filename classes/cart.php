<?php
class Cart {
    private $conn;
    private $table = "cart";

    public $id;
    public $user_id;
    public $product_id;
    public $quantity;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Add item to cart
    public function add() {
        // Check if item already exists
        $checkSql = "SELECT id, quantity FROM " . $this->table . " 
                     WHERE user_id = ? AND product_id = ?";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->bind_param("ii", $this->user_id, $this->product_id);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing item
            $row = $result->fetch_assoc();
            $newQuantity = $row['quantity'] + $this->quantity;
            
            $updateSql = "UPDATE " . $this->table . " SET quantity = ? WHERE id = ?";
            $updateStmt = $this->conn->prepare($updateSql);
            $updateStmt->bind_param("ii", $newQuantity, $row['id']);
            $success = $updateStmt->execute();
            $updateStmt->close();
        } else {
            // Insert new item
            $insertSql = "INSERT INTO " . $this->table . " (user_id, product_id, quantity) 
                         VALUES (?, ?, ?)";
            $insertStmt = $this->conn->prepare($insertSql);
            $insertStmt->bind_param("iii", $this->user_id, $this->product_id, $this->quantity);
            $success = $insertStmt->execute();
            $insertStmt->close();
        }
        
        $checkStmt->close();
        return $success;
    }

    // Get cart items with product details
    public function getItems($userId) {
        $sql = "SELECT c.id, c.quantity, c.product_id,
                       p.name, p.price, p.image, p.stock,
                       (c.quantity * p.price) as subtotal
                FROM " . $this->table . " c
                INNER JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $items = [];
        while($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        
        $stmt->close();
        return $items;
    }

    // Update cart item quantity
    public function updateQuantity($cartId, $quantity) {
        $sql = "UPDATE " . $this->table . " SET quantity = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $quantity, $cartId);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Remove item from cart
    public function remove($cartId) {
        $sql = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $cartId);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Clear user cart
    public function clear($userId) {
        $sql = "DELETE FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Get cart total
    public function getTotal($userId) {
        $sql = "SELECT SUM(c.quantity * p.price) as total
                FROM " . $this->table . " c
                INNER JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        $stmt->close();
        return $row['total'] ?? 0;
    }

    // Get cart item count
    public function getCount($userId) {
        $sql = "SELECT SUM(quantity) as count FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        $stmt->close();
        return $row['count'] ?? 0;
    }
}
?>