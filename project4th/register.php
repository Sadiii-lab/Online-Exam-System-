<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once  'connect.php';
session_start();
if (!isset($conn)) {
    die("conn variable not created");
}


if (isset($_POST['signUp'])) {

    $firstName = $_POST['fName'];
    $lastName  = $_POST['lName'];
    $email     = $_POST['email'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // check email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "Email already exists!";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO users (firstName, lastName, email, password)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $firstName, $lastName, $email, $password);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            echo "Registration failed!";
        }
    }
}
?>
