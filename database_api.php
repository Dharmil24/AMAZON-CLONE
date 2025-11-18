<?php
/**
 * Database API Examples - MySQL/MySQLi
 * Demonstrates database operations in PHP
 */

class DatabaseAPI {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "mydb";
    private $conn;

    // Constructor - Connect to database
    public function __construct() {
        echo "=== DATABASE API EXAMPLES ===\n\n";
        echo "Note: This is a demonstration. Actual database connection requires MySQL server.\n\n";
    }

    // Connect to database
    public function connect() {
        echo "1. CONNECTING TO DATABASE:\n";
        echo "--------------------------\n";
        echo "mysqli_connect(\$host, \$username, \$password, \$database)\n";
        echo "Example:\n";
        echo "\$conn = mysqli_connect('localhost', 'root', '', 'mydb');\n\n";
        
        // Uncomment below for actual connection
        // $this->conn = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        // if (!$this->conn) {
        //     die("Connection failed: " . mysqli_connect_error());
        // }
    }

    // Create table
    public function createTable() {
        echo "2. CREATE TABLE:\n";
        echo "----------------\n";
        $sql = "CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            age INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        echo "$sql\n\n";
        
        // mysqli_query($this->conn, $sql);
    }

    // Insert data
    public function insertData() {
        echo "3. INSERT DATA:\n";
        echo "---------------\n";
        
        // Simple insert
        $sql = "INSERT INTO users (name, email, age) 
                VALUES ('John Doe', 'john@example.com', 30)";
        echo "Simple Insert:\n$sql\n\n";
        
        // Prepared statement (secure)
        echo "Prepared Statement (Secure):\n";
        echo "\$stmt = mysqli_prepare(\$conn, 'INSERT INTO users (name, email, age) VALUES (?, ?, ?)');\n";
        echo "mysqli_stmt_bind_param(\$stmt, 'ssi', \$name, \$email, \$age);\n";
        echo "mysqli_stmt_execute(\$stmt);\n\n";
    }

    // Select data
    public function selectData() {
        echo "4. SELECT DATA:\n";
        echo "---------------\n";
        
        // Select all
        echo "Select All:\n";
        $sql = "SELECT * FROM users";
        echo "$sql\n\n";
        
        echo "Fetch Results:\n";
        echo "\$result = mysqli_query(\$conn, \$sql);\n";
        echo "while (\$row = mysqli_fetch_assoc(\$result)) {\n";
        echo "    echo \$row['name'] . ' - ' . \$row['email'];\n";
        echo "}\n\n";
        
        // Select with WHERE
        echo "Select with WHERE:\n";
        $sql = "SELECT * FROM users WHERE age > 25";
        echo "$sql\n\n";
        
        // Select with JOIN
        echo "Select with JOIN:\n";
        $sql = "SELECT users.name, orders.order_id 
                FROM users 
                INNER JOIN orders ON users.id = orders.user_id";
        echo "$sql\n\n";
    }

    // Update data
    public function updateData() {
        echo "5. UPDATE DATA:\n";
        echo "---------------\n";
        
        $sql = "UPDATE users SET age = 31 WHERE email = 'john@example.com'";
        echo "$sql\n\n";
        
        echo "mysqli_query(\$conn, \$sql);\n";
        echo "echo 'Rows affected: ' . mysqli_affected_rows(\$conn);\n\n";
    }

    // Delete data
    public function deleteData() {
        echo "6. DELETE DATA:\n";
        echo "---------------\n";
        
        $sql = "DELETE FROM users WHERE id = 1";
        echo "$sql\n\n";
        
        echo "mysqli_query(\$conn, \$sql);\n\n";
    }

    // Transaction example
    public function transaction() {
        echo "7. TRANSACTIONS:\n";
        echo "----------------\n";
        
        echo "mysqli_begin_transaction(\$conn);\n";
        echo "try {\n";
        echo "    mysqli_query(\$conn, 'INSERT INTO users ...');\n";
        echo "    mysqli_query(\$conn, 'UPDATE accounts ...');\n";
        echo "    mysqli_commit(\$conn);\n";
        echo "} catch (Exception \$e) {\n";
        echo "    mysqli_rollback(\$conn);\n";
        echo "}\n\n";
    }

    // PDO Examples
    public function pdoExamples() {
        echo "8. PDO (PHP Data Objects):\n";
        echo "--------------------------\n";
        
        echo "Connect:\n";
        echo "\$pdo = new PDO('mysql:host=localhost;dbname=mydb', 'root', '');\n\n";
        
        echo "Prepared Statement:\n";
        echo "\$stmt = \$pdo->prepare('SELECT * FROM users WHERE email = :email');\n";
        echo "\$stmt->execute(['email' => 'john@example.com']);\n";
        echo "\$user = \$stmt->fetch(PDO::FETCH_ASSOC);\n\n";
        
        echo "Insert with PDO:\n";
        echo "\$stmt = \$pdo->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');\n";
        echo "\$stmt->execute(['name' => 'John', 'email' => 'john@example.com']);\n\n";
    }

    // Common database functions
    public function commonFunctions() {
        echo "9. COMMON DATABASE FUNCTIONS:\n";
        echo "-----------------------------\n";
        
        echo "mysqli_num_rows(\$result) - Get number of rows\n";
        echo "mysqli_affected_rows(\$conn) - Get affected rows\n";
        echo "mysqli_insert_id(\$conn) - Get last inserted ID\n";
        echo "mysqli_real_escape_string(\$conn, \$string) - Escape special characters\n";
        echo "mysqli_error(\$conn) - Get last error\n";
        echo "mysqli_close(\$conn) - Close connection\n\n";
    }

    // Security best practices
    public function securityPractices() {
        echo "10. SECURITY BEST PRACTICES:\n";
        echo "----------------------------\n";
        
        echo "✓ Always use prepared statements\n";
        echo "✓ Never trust user input\n";
        echo "✓ Use mysqli_real_escape_string() for dynamic queries\n";
        echo "✓ Validate and sanitize all inputs\n";
        echo "✓ Use password_hash() for passwords\n";
        echo "✓ Limit database user permissions\n";
        echo "✓ Use HTTPS for sensitive data\n";
        echo "✓ Keep PHP and MySQL updated\n\n";
    }

    // Run all examples
    public function runAll() {
        $this->connect();
        $this->createTable();
        $this->insertData();
        $this->selectData();
        $this->updateData();
        $this->deleteData();
        $this->transaction();
        $this->pdoExamples();
        $this->commonFunctions();
        $this->securityPractices();
        
        echo "=== END OF DATABASE EXAMPLES ===\n";
    }
}

// Run the examples
$db = new DatabaseAPI();
$db->runAll();
?>
