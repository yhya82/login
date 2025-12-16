<?php
include "connect.php";
session_start();

// ========== SIGN UP ==========
if (isset($_POST['SignUp'])) {
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = md5($password); // You can improve this later

    // Check if email already exists
    $checkEmail = "SELECT * FROM customers WHERE email = '$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "Email already exists.";
    } else {
        $insertQuery = "INSERT INTO customers (firstName, lastName, email, password)
                        VALUES ('$firstname', '$lastname', '$email', '$hashed_password')";

        if ($conn->query($insertQuery) === TRUE) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error inserting user: " . $conn->error;
        }
    }
}

// ========== SIGN IN ==========
if (isset($_POST['SignIn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = md5($password);

    $sql = "SELECT * FROM customers WHERE email = '$email' AND password = '$hashed_password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $row['email'];
        header("Location: homepage.php");
        exit();
    } else {
        echo "Incorrect Email or Password.";
    }
}
?>
