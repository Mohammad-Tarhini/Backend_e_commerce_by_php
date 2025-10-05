<?php
class Product {
    private $conn;
    private $table = "products";

    public $id;
    public $name;
    public $description;
    public $price;
    public $stock;
    public $category_id;
    public $image;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all products
    public function getAll() {
        $sql = "SELECT * FROM " . $this->table;
        $result = $this->conn->query($sql);
        
        $products = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        return $products;
    }

    // Get single product by ID
    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        
        $stmt->close();
        return $product;
    }

    // Search products
    public function search($keyword) {
        $search = "%$keyword%";
        $sql = "SELECT * FROM " . $this->table . " WHERE name LIKE ? OR description LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $products = [];
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        $stmt->close();
        return $products;
    }

    // Get products with pagination
    public function getPaginated($page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM " . $this->table . " LIMIT ? OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $perPage, $offset);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $products = [];
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        $stmt->close();
        return $products;
    }

    // Get total count
    public function getCount() {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table;
        $result = $this->conn->query($sql);
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    // Create new product
    public function create() {
        $sql = "INSERT INTO " . $this->table . " 
                (name, description, price, stock, category_id, image) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssdiss", 
            $this->name, 
            $this->description, 
            $this->price, 
            $this->stock, 
            $this->category_id, 
            $this->image
        );
        
        if ($stmt->execute()) {
            $this->id = $this->conn->insert_id;
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }

    // Update product
    public function update() {
        $sql = "UPDATE " . $this->table . " 
                SET name = ?, description = ?, price = ?, stock = ?, category_id = ? 
                WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssdiii", 
            $this->name, 
            $this->description, 
            $this->price, 
            $this->stock, 
            $this->category_id,
            $this->id
        );
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Update stock
    public function updateStock($quantity) {
        $sql = "UPDATE " . $this->table . " SET stock = stock - ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $quantity, $this->id);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Delete product
    public function delete() {
        $sql = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $this->id);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Get products by category
    public function getByCategory($categoryId) {
        $sql = "SELECT * FROM " . $this->table . " WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $products = [];
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        $stmt->close();
        return $products;
    }
}
?>