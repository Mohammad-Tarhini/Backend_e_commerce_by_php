<?php
class Order {
    private $conn;
    private $table = "orders";

    public $id;
    public $user_id;
    public $total_amount;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create order from cart
    public function createFromCart($userId) {
        // Start transaction
        $this->conn->begin_transaction();
        
        try {
            // Get cart items
            $cartSql = "SELECT c.product_id, c.quantity, p.price, p.stock
                       FROM cart c
                       INNER JOIN products p ON c.product_id = p.id
                       WHERE c.user_id = ?";
            $cartStmt = $this->conn->prepare($cartSql);
            $cartStmt->bind_param("i", $userId);
            $cartStmt->execute();
            $cartResult = $cartStmt->get_result();
            
            if ($cartResult->num_rows == 0) {
                throw new Exception("Cart is empty");
            }
            
            // Calculate total
            $total = 0;
            $items = [];
            while($item = $cartResult->fetch_assoc()) {
                if ($item['stock'] < $item['quantity']) {
                    throw new Exception("Insufficient stock for product ID: " . $item['product_id']);
                }
                $total += $item['price'] * $item['quantity'];
                $items[] = $item;
            }
            $cartStmt->close();
            
            // Create order
            $orderSql = "INSERT INTO " . $this->table . " (user_id, total_amount, status) 
                        VALUES (?, ?, 'pending')";
            $orderStmt = $this->conn->prepare($orderSql);
            $orderStmt->bind_param("id", $userId, $total);
            $orderStmt->execute();
            $orderId = $this->conn->insert_id;
            $orderStmt->close();
            
            // Insert order items and update stock
            $itemSql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                       VALUES (?, ?, ?, ?)";
            $itemStmt = $this->conn->prepare($itemSql);
            
            $stockSql = "UPDATE products SET stock = stock - ? WHERE id = ?";
            $stockStmt = $this->conn->prepare($stockSql);
            
            foreach($items as $item) {
                $itemStmt->bind_param("iiid", $orderId, $item['product_id'], 
                                     $item['quantity'], $item['price']);
                $itemStmt->execute();
                
                $stockStmt->bind_param("ii", $item['quantity'], $item['product_id']);
                $stockStmt->execute();
            }
            
            $itemStmt->close();
            $stockStmt->close();
            
            // Clear cart
            $clearSql = "DELETE FROM cart WHERE user_id = ?";
            $clearStmt = $this->conn->prepare($clearSql);
            $clearStmt->bind_param("i", $userId);
            $clearStmt->execute();
            $clearStmt->close();
            
            // Commit transaction
            $this->conn->commit();
            
            $this->id = $orderId;
            return $orderId;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    // Get order by ID
    public function getById($orderId) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        
        $stmt->close();
        return $order;
    }

    // Get order items
    public function getItems($orderId) {
        $sql = "SELECT oi.*, p.name, p.image
                FROM order_items oi
                INNER JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $items = [];
        while($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        
        $stmt->close();
        return $items;
    }

    // Get user orders
    public function getUserOrders($userId) {
        $sql = "SELECT * FROM " . $this->table . " 
                WHERE user_id = ? 
                ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $orders = [];
        while($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        $stmt->close();
        return $orders;
    }

    // Update order status
    public function updateStatus($orderId, $status) {
        $sql = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $orderId);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Get all orders (admin)
    public function getAll($limit = 50) {
        $sql = "SELECT o.*, u.username, u.email
                FROM " . $this->table . " o
                INNER JOIN users u ON o.user_id = u.id
                ORDER BY o.created_at DESC
                LIMIT ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $orders = [];
        while($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        $stmt->close();
        return $orders;
    }
}
?>