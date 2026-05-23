<?php

if(!isset($_SESSION)){
    session_start();
}
 
$db = mysqli_connect('localhost', 'root', '', 'ia_project');

$error = array();


 
if (isset($_POST['register'])) {

    $username = mysqli_real_escape_string($db, $_POST['un']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['pass0']);
    $password2 = mysqli_real_escape_string($db, $_POST['psw2']);

    // validation
    if (empty($username)) {
        array_push($error, "Username is required");
    }
    if (empty($email)) {
        array_push($error, "Email is required");
    }
    if (empty($password)) {
        array_push($error, "Password is required");
    }
    if ($password != $password2) {
        array_push($error, "Passwords do not match");
    }

   
    if (count($error) == 0) {

        $sql = "INSERT INTO user (name, email, password, confirm_password) 
                VALUES ('$username', '$email', '$password', '$password2')";

        mysqli_query($db, $sql);
 
        header('location: login.php');
        exit();
    }
}


 
if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['pass0']);

    if (empty($email)) {
        array_push($error, "Email is required");
    }
    if (empty($password)) {
        array_push($error, "Password is required");
    }

    if (count($error) == 0) {

        $query = "SELECT * FROM user WHERE email='$email' AND password='$password'";
        $result = mysqli_query($db, $query);

        if (mysqli_num_rows($result) == 1) {

            $_SESSION['email'] = $email;
            $_SESSION['success'] = "Welcome, you are logged in";
            header('location: home.php');} 
         
    }
}


 
if (isset($_GET['logout'])) {

    session_destroy();
    unset($_SESSION['email']);

    header('location: login.php');
    exit();
}
?>