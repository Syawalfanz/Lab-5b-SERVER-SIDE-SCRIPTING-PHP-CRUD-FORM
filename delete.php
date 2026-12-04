<?php

session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.html");
    exit;
}

require "db.php";

if (isset($_GET["matric"])) {
    $matric = $_GET["matric"];

    $sql  = "DELETE FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // If the user deleted their own account, log them out
    if ($matric == $_SESSION["matric"]) {
        mysqli_close($conn);
        header("Location: logout.php");
        exit;
    }
}

mysqli_close($conn);
header("Location: display.php");
exit;
?>