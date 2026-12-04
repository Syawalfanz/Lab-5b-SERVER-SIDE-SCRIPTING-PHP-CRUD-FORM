<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.html");
    exit;
}

$matric   = trim($_POST["matric"]);
$password = $_POST["password"];

// Find user by matric
$sql  = "SELECT matric, name, password, role FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row    = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($conn);


if ($row && password_verify($password, $row["password"])) {
    session_regenerate_id(true);   // prevent session fixation
    $_SESSION["matric"] = $row["matric"];
    $_SESSION["name"]   = $row["name"];
    $_SESSION["role"]   = $row["role"];

    header("Location: display.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Failed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="msg error">
            Invalid username or password, try <a href="login.html">login</a> again.
        </div>
    </div>
</body>
</html>