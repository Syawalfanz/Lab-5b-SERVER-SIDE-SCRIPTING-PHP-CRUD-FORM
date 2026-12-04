<?php

session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.html");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate");

require "db.php";

if (!isset($_GET["matric"])) {
    header("Location: display.php");
    exit;
}

$matric = $_GET["matric"];

$sql  = "SELECT matric, name, role FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row    = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$row) {
    header("Location: display.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Update User</h1>
        <form action="update.php" method="post">
            <input type="hidden" name="old_matric" value="<?php echo htmlspecialchars($row['matric']); ?>">

            <label for="matric">Matric</label>
            <input type="text" id="matric" name="matric" maxlength="10"
                   value="<?php echo htmlspecialchars($row['matric']); ?>" required>

            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="100"
                   value="<?php echo htmlspecialchars($row['name']); ?>" required>

            <label for="role">Access Level</label>
            <input type="text" id="role" name="role" maxlength="10"
                   value="<?php echo htmlspecialchars($row['role']); ?>" required>

            <input type="submit" value="Update">
            <a class="btn btn-grey" href="display.php">Cancel</a>
        </form>
    </div>
</body>
</html>