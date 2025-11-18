<?php
/**
 * Database API using PDO
 * CRUD operations with MySQL/SQLite
 */

class DatabaseAPI {
    private $pdo;

    public function __construct($dsn, $username = null, $password = null) {
        try {
            $this->pdo = new PDO($dsn, $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // Create table
    public function createUsersTable() {
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        
        $this->pdo->exec($sql);
        return ['success' => true, 'message' => 'Table created successfully'];
    }

    // CREATE - Insert new user
    public function createUser($name, $email) {
        try {
            $sql = "INSERT INTO users (name, email) VALUES (:name, :email)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['name' => $name, 'email' => $email]);
            
            return [
                'success' => true,
                'message' => 'User created successfully',
                'id' => $this->pdo->lastInsertId()
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // READ - Get all users
    public function getAllUsers() {
        $sql = "SELECT * FROM users ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        
        return [
            'success' => true,
            'data' => $stmt->fetchAll(),
            'count' => $stmt->rowCount()
        ];
    }

    // READ - Get user by ID
    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        $user = $stmt->fetch();
        
        return [
            'success' => $user !== false,
            'data' => $user ?: null
        ];
    }

    // UPDATE - Update user
    public function updateUser($id, $name, $email) {
        try {
            $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'id' => $id,
                'name' => $name,
                'email' => $email
            ]);
            
            return [
                'success' => true,
                'message' => 'User updated successfully',
                'affected_rows' => $stmt->rowCount()
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // DELETE - Delete user
    public function deleteUser($id) {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return [
            'success' => true,
            'message' => 'User deleted successfully',
            'affected_rows' => $stmt->rowCount()
        ];
    }

    // Search users
    public function searchUsers($keyword) {
        $sql = "SELECT * FROM users WHERE name LIKE :keyword OR email LIKE :keyword";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['keyword' => "%$keyword%"]);
        
        return [
            'success' => true,
            'data' => $stmt->fetchAll(),
            'count' => $stmt->rowCount()
        ];
    }
}

// Example Usage with SQLite (no server needed)
echo "=== Database API Example ===\n\n";

// Create database connection (SQLite for demo)
$db = new DatabaseAPI('sqlite:users.db');

// Create table
echo "1. Creating users table...\n";
$result = $db->createUsersTable();
echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";

// Create users
echo "2. Creating users...\n";
$result1 = $db->createUser('John Doe', 'john@example.com');
echo json_encode($result1, JSON_PRETTY_PRINT) . "\n";

$result2 = $db->createUser('Jane Smith', 'jane@example.com');
echo json_encode($result2, JSON_PRETTY_PRINT) . "\n";

$result3 = $db->createUser('Bob Johnson', 'bob@example.com');
echo json_encode($result3, JSON_PRETTY_PRINT) . "\n\n";

// Get all users
echo "3. Getting all users...\n";
$result = $db->getAllUsers();
echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";

// Get user by ID
echo "4. Getting user by ID (1)...\n";
$result = $db->getUserById(1);
echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";

// Update user
echo "5. Updating user...\n";
$result = $db->updateUser(1, 'John Updated', 'john.updated@example.com');
echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";

// Search users
echo "6. Searching users (keyword: 'jane')...\n";
$result = $db->searchUsers('jane');
echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";

// Delete user
echo "7. Deleting user (ID: 3)...\n";
$result = $db->deleteUser(3);
echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";

// Final list
echo "8. Final user list...\n";
$result = $db->getAllUsers();
echo json_encode($result, JSON_PRETTY_PRINT) . "\n";

/* 
For MySQL, use:
$db = new DatabaseAPI(
    'mysql:host=localhost;dbname=mydb',
    'username',
    'password'
);
*/
?>
