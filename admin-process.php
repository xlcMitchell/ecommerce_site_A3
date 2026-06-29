<?php
/**
 * Handles administrative state variations, CRUD routing, and security isolation.
 */
session_start();
require_once 'dbconnect.php';

// Verify that the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the CSRF token is present in the request and in the session
    if (isset($_POST['csrf_token'], $_SESSION['csrf_token'])) {
        // Check if the token has not expired (e.g., valid for 5 minutes)
        $max_time = 7200; // max time lengthened 
        if (time() - $_SESSION['csrf_token_time'] <= $max_time) {
            // Verify that the token matches
            if (hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                // Token is valid; proceed with form processing
                echo "Form submitted successfully!";
 
                // Perform other operations with the form data
 
                // Regenerate the token after use
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $_SESSION['csrf_token_time'] = time();
            } else {
                // Invalid CSRF token; handle the error
                header('HTTP/1.1 400 Bad Request');
                echo "An error occurred with your request. Please try again.";
                exit;
            }
        } else {
            // Token expired; handle the error
            header('HTTP/1.1 400 Bad Request');
            echo "The CSRF token has expired. Please reload the page and try again.";
            exit;
        }
    } else {
        // Missing token; handle the error
        header('HTTP/1.1 400 Bad Request');
        echo "An error occurred with your request. Please try again.";
        exit;
    }
}

// --- SECTION 1: AUTHENTICATION HANDLING ---
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['error_msg'] = "All input credentials must be provided.";
        header("Location: login.php");
        exit();
    }

    // Query the database 
    $stmt = $pdo->prepare("SELECT * FROM users WHERE Email_address = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['Hashed_password'])) {
        if ($user['Account_active'] !== 'Yes') {
            $_SESSION['error_msg'] = "This administrative access token has been deactivated.";
            header("Location: login.php");
            exit();
        }
        
        // Block external standard public web accounts from reaching administration zone
        if ($user['Access_level'] === 'Customer') {
            $_SESSION['error_msg'] = "Access Denied. Insufficient administrative security tier clearance.";
            header("Location: login.php");
            exit();
        }

        // Initialize safe authorization session bindings
        $_SESSION['admin_userid'] = $user['Userid'];
        $_SESSION['admin_name']   = $user['User_full_name'];
        $_SESSION['admin_role']   = $user['Access_level'];

        header("Location: manage-users.php");
        exit();
    } else {
        $_SESSION['error_msg'] = "Invalid administrative login credentials detected.";
        header("Location: login.php");
        exit();
    }
}

// --- GATEKEEPER CHECK: VERIFY AUTHENTICATED STAFF STATUS FOR CRUD ---
if (!isset($_SESSION['admin_role'])) {
    die("Access Denied. Unauthorized server interaction prohibited.");
}

// --- SECTION 2: CREATE USER OPERATION ---
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $name    = trim($_POST['full_name']);
    $email   = trim($_POST['email']);
    $pass    = trim($_POST['password']);
    $role    = $_POST['access_level'];
    $active  = $_POST['account_active'];

    if (empty($name) || empty($email) || empty($pass)) {
        $_SESSION['error_msg'] = "All data entry text elements are required.";
        header("Location: manage-users.php");
        exit();
    }

    // Standard cryptographically secure hashing conversion using modern BCRYPT
    $hashedPassword = password_hash($pass, PASSWORD_BCRYPT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (User_full_name, Email_address, Hashed_password, Access_level, Account_active) VALUES (:name, :email, :pass, :role, :active)");
        $stmt->execute([
            'name'   => $name,
            'email'  => $email,
            'pass'   => $hashedPassword,
            'role'   => $role,
            'active' => $active
        ]);
        $_SESSION['success_msg'] = "User account initialization successfully executed.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database collision error: Profile identity parameters conflict.";
    }
    header("Location: manage-users.php");
    exit();
}

// --- SECTION 3: UPDATE USER OPERATION ---
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $userid  = intval($_POST['userid']);
    $name    = trim($_POST['full_name']);
    $email   = trim($_POST['email']);
    $role    = $_POST['access_level'];
    $active  = $_POST['account_active'];
    $newPass = trim($_POST['password']);

    if (empty($name) || empty($email)) {
        $_SESSION['error_msg'] = "Identity mappings cannot be updated to blank values.";
        header("Location: manage-users.php");
        exit();
    }

    try {
        if (!empty($newPass)) {
            // Include optional structural logic password overriding updates if provided
            $hashedPassword = password_hash($newPass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE users SET User_full_name = :name, Email_address = :email, Hashed_password = :pass, Access_level = :role, Account_active = :active WHERE Userid = :id");
            $stmt->execute([
                'name' => $name, 'email' => $email, 'pass' => $hashedPassword, 'role' => $role, 'active' => $active, 'id' => $userid
            ]);
        } else {
            // Update without changing the existing password
            $stmt = $pdo->prepare("UPDATE users SET User_full_name = :name, Email_address = :email, Access_level = :role, Account_active = :active WHERE Userid = :id");
            $stmt->execute([
                'name' => $name, 'email' => $email, 'role' => $role, 'active' => $active, 'id' => $userid
            ]);
        }
        $_SESSION['success_msg'] = "User record attributes successfully updated.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Modifications aborted: Constraint allocation anomalies.";
    }
    header("Location: manage-users.php");
    exit();
}

// --- SECTION 4: DELETE USER OPERATION ---
if (isset($_GET['action']) && $_GET['action'] === 'delete') {

     if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
        die("CSRF token validation failed on deletion request.");
    }
    $targetId = intval($_GET['id']);

    // Preventive isolation: Lock user from dropping their own session execution container
    if ($targetId === intval($_SESSION['admin_userid'])) {
        $_SESSION['error_msg'] = "Self-termination constraint breach: Active session profile protected.";
        header("Location: manage-users.php");
        exit();
    }

    $stmt = $pdo->prepare("DELETE FROM users WHERE Userid = :id");
    $stmt->execute(['id' => $targetId]);

    $_SESSION['success_msg'] = "Target entity successfully removed from schema storage tables.";
    header("Location: manage-users.php");
    exit();
}

// --- SECTION 5: ADMINISTRATIVE LOGOUT ---
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Unset all active operational session attributes
    $_SESSION = array();
    
    // Destroy the backend container entirely
    session_destroy();
    
    // Smoothly redirect back to the entry gateway gate
    header("Location: login.php");
    exit();
}
?>