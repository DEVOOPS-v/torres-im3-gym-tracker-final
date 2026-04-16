<?php
require_once __DIR__ . '/includes/config.php';

echo "<h2>Gym Tracker Installation</h2>";

try {
    // Drop tables if they exist (optional – careful!)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    // Users table
    $pdo->exec("DROP TABLE IF EXISTS attendance");
    $pdo->exec("DROP TABLE IF EXISTS subscriptions");
    $pdo->exec("DROP TABLE IF EXISTS members");
    $pdo->exec("DROP TABLE IF EXISTS membership_plans");
    $pdo->exec("DROP TABLE IF EXISTS users");

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // Create users table
    $pdo->exec("
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            role ENUM('admin', 'staff') DEFAULT 'staff',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Users table created.<br>";

    // Insert default admin
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', $hashedPassword, 'admin@gym.com', 'admin']);
    echo "✓ Default admin user created (username: admin / password: admin123).<br>";

    // Members table
    $pdo->exec("
        CREATE TABLE members (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(20),
            address TEXT,
            gender ENUM('Male', 'Female', 'Other'),
            date_of_birth DATE,
            join_date DATE NOT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Members table created.<br>";

    // Membership plans table
    $pdo->exec("
        CREATE TABLE membership_plans (
            id INT AUTO_INCREMENT PRIMARY KEY,
            plan_name VARCHAR(100) NOT NULL,
            description TEXT,
            duration_months INT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            features TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Membership plans table created.<br>";

    // Subscriptions table
    $pdo->exec("
        CREATE TABLE subscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            member_id INT NOT NULL,
            plan_id INT NOT NULL,
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            status ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
            payment_status ENUM('paid', 'pending', 'failed') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
            FOREIGN KEY (plan_id) REFERENCES membership_plans(id)
        )
    ");
    echo "✓ Subscriptions table created.<br>";

    // Attendance table
    $pdo->exec("
        CREATE TABLE attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            member_id INT NOT NULL,
            check_in_time DATETIME NOT NULL,
            check_out_time DATETIME DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
        )
    ");
    echo "✓ Attendance table created.<br>";

    echo "<h3 style='color:green;'>Installation completed successfully!</h3>";
    echo "<p>You can now <a href='index.php'>go to the homepage</a> or <a href='login.php'>login</a>.</p>";
    echo "<p><strong>Default login:</strong> username: <code>admin</code> / password: <code>admin123</code></p>";
} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Installation failed:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Make sure the database <code>gym_tracker</code> exists. Create it manually in phpMyAdmin if needed.</p>";
}
