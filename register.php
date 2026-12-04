<?php
// Registration page: no session check (public page)
require "db.php";

function show_message($type, $text) {
    echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Registration</title>
    <link rel='stylesheet' href='style.css'>
</head>
<body>
    <div class='container'>
        <div class='msg $type'>$text</div>
    </div>
</body>
</html>";
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: register.html");
    exit;
}

$matric   = trim($_POST["matric"]);
$name     = trim($_POST["name"]);
$password = $_POST["password"];
$role     = $_POST["role"];

// Basic validation
if ($matric == "" || $name == "" || $password == "" || $role == "") {
    show_message("error", "All fields are required. <a href='register.html'>Back</a>");
    exit;
}

// Hash the password before storing
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Prepared statement to prevent SQL injection
$sql  = "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $hashed, $role);

try {
    mysqli_stmt_execute($stmt);
    show_message("success", "Registration successful! <a href='login.html'>Login</a> now.");
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        show_message("error", "Matric number already registered. <a href='register.html'>Back</a>");
    } else {
        show_message("error", "Error: " . htmlspecialchars($e->getMessage()));
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>