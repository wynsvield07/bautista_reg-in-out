<?php

session_start();

include '../config/database.php';

if ($_POST) {

    $fname = $_POST['first_name'];

    $lname = $_POST['last_name'];

    $email = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (first_name, last_name, email, password)

              VALUES (:fname, :lname, :email, :password)";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':fname', $fname);

    $stmt->bindParam(':lname', $lname);

    $stmt->bindParam(':email', $email);

    $stmt->bindParam(':password', $password);

    $stmt->execute();

    echo "Registered successfully!";

}

?>

<form method="POST">

    First Name: <input type="text" name="first_name"><br>

    Last Name: <input type="text" name="last_name"><br>

    Email: <input type="text" name="email"><br>

    Password: <input type="password" name="password"><br>

    <button type="submit">Register</button>

</form>

<a href="login.php">Login</a>