<?php

session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.html");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate");  

require "db.php";

$sql    = "SELECT matric, name, role AS accessLevel FROM users ORDER BY matric";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container wide">
        <div class="topbar">
            <div>
                <h2>User List</h2>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>
                   (<?php echo htmlspecialchars($_SESSION["role"]); ?>)</p>
            </div>
            <a class="btn btn-red" href="logout.php">Logout</a>
        </div>

        <table>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th colspan="2">Action</th>
            </tr>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $m = urlencode($row["matric"]);
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["matric"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["accessLevel"]) . "</td>";
                    echo "<td><a class='link-update' href='update_form.php?matric=$m'>Update</a></td>";
                    echo "<td><a class='link-delete' href='delete.php?matric=$m' onclick=\"return confirm('Delete this user?');\">Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No records found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
<?php
mysqli_close($conn);
?>