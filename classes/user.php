<?php

class User {
    private $conn;
    private $table = "users";

    public $id;
    public $username;
    public $email;
    public $password;
    public $role;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register new user
    public function register() {
        $sql = "INSERT INTO " . $this->table . " (username, email, password, role) 
                VALUES (?, ?, ?, 'customer')";
        
        $stmt = $this->conn->prepare($sql);
        
        // Hash password
        $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
        
        $stmt->bind_param("sss", $this->username, $this->email, $hashedPassword);
        
        if ($stmt->execute()) {
            $this->id = $this->conn->insert_id;
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }

    // Login user
    public function login($username, $password) {
        $sql = "SELECT * FROM " . $this->table . " WHERE username = ? ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $this->id = $user['id'];
                $this->username = $user['username'];
                $this->email = $user['email'];
                $this->role = $user['role'];
                
                $stmt->close();
                return true;
            }
        }
        
        $stmt->close();
        return false;
    }

    // Get user by ID
    public function getById($id) {
        $sql = "SELECT id, username, email, role FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        $stmt->close();
        return $user;
    }

    // Update profile
    public function update() {
        $sql = "UPDATE " . $this->table . " SET username = ?, email = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $this->username, $this->email, $this->id);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Change password
    public function changePassword($newPassword) {
        $sql = "UPDATE " . $this->table . " SET password = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt->bind_param("si", $hashedPassword, $this->id);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Check if email exists
    public function emailExists($email) {
        $sql = "SELECT id FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        
        $stmt->close();
        return $exists;
    }

    // Check if username exists
    public function usernameExists($username) {
        $sql = "SELECT id FROM " . $this->table . " WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        
        $stmt->close();
        return $exists;
    }
}

?>