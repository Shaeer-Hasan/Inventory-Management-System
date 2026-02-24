<?php
include 'db_config.php'; 
if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $query = "SELECT * FROM tbl_user WHERE email = '$email' AND is_active = 1 LIMIT 1";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['user_password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['user_name'];
            header("Location: login.php?login=success");
            exit();
        } else {
            header("Location: login.php?error=invalid_credentials");
        }
    } else {
        header("Location: login.php?error=user_not_found");
    }
}
?>