<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Registration Form</h1>

    <form action="" method="post">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Email:
    <input type="text" name="email" required>
    <br><br>

    Password:
    <input type="text" name="pass" required >
    <br><br>

    Confirm Password:
    <input type="text" name="cpass" required>
    <br><br>

    Job_title:
    <input type="text" name="job">
    <br><br>

    <button type="submit">Submit</button>
    </form>
</body>
</html>


<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pass = $_POST["pass"] ?? "";
    $cpass = $_POST["cpass"] ?? "";
    $job = trim($_POST["job"] ?? "");

    if (empty($name) || empty($email) || empty($pass) || empty($cpass) || empty($job)) {
        echo "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
    } elseif ($pass !== $cpass) {
        echo "Passwords do not match";
    } else {
        $hashed_password = password_hash($pass ,PASSWORD_DEFAULT);

        $sql = $conn->prepare("INSERT INTO registrations(name, email, password, job_title) VALUES (?, ?, ?, ?)");
        $sql->bind_param("ssss", $name, $email, $hashed_password, $job);

        if ($sql->execute()) {
            echo "Registration successful";
        } else {
            echo "Registration failed: " ;
        }
    }
        
}
?>