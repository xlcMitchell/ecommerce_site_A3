<?php
require_once 'dbconnect.php';

// The password you want to use to log in
$plainPassword = 'AdminPassword123!'; 

// Encrypt it perfectly using the modern BCRYPT algorithm
$encryptedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (User_full_name, Email_address, Hashed_password, Access_level, Account_active) 
                           VALUES ('System Administrator', 'newadmin@store.com', :pass, 'Admin', 'Yes')");
    $stmt->execute(['pass' => $encryptedPassword]);
    
    echo "<h3>Success!</h3><p>Admin account created.</p>";
    echo "<p><strong>Email:</strong> newadmin@store.com</p>";
    echo "<p><strong>Password:</strong> " . $plainPassword . "</p>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>