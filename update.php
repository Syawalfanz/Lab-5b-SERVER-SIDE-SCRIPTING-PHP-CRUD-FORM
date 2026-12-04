<?php

session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.html");
    exit;
}

require "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: display.php");
    exit;
}

$old_matric = $_POST["old_matric"];
$matric     = trim($_POST["matric"]);
$name       = trim($_POST["name"]);
$role       = trim($_POST["role"]);
$back       = "update_form.php?matric=" . urlencode($old_matric);
$error      = "";

if ($matric == "" || $name == "" || $role == "") {
    $error = "All fields are required.";
} else {
    $sql  = "UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $role, $old_matric);

    try {
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        
        if ($old_matric == $_SESSION["matric"]) {
            $_SESSION["matric"] = $matric;
            $_SESSION["name"]   = $name;
            $_SESSION["role"]   = $role;
        }

        header("Location: display.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $error = "Matric already exists.";
        } else {
            $error = "Error: " . htmlspecialchars($e->getMessage());
        }
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update Failed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="msg error">
            <?php echo $error; ?> <a href="<?php echo htmlspecialchars($back); ?>">Back</a>
        </div>
    </div>
</body>
</html>