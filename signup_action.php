<?php
include 'db_config.php'; 
if (isset($_POST['signup_btn'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['user_name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['user_password'];
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $checkEmail = "SELECT email FROM tbl_user WHERE email = '$email' LIMIT 1";
    $result = $conn->query($checkEmail);
    if ($result->num_rows > 0) {
        echo "Email already exists. Please login.";
    } else {
        $query = "INSERT INTO tbl_user (user_name, email, user_password, is_active, user_role) 
                  VALUES ('$name', '$email', '$hashed_password', 1, 0)";
        if ($conn->query($query)) {
            header("Location: login.php?success=account_created");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>