
<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$matric = $_GET['matric'] ?? "";
$message = "";

// Update user information
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "sss", $name, $role, $matric);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: users.php");
        exit();
    } else {
        $message = "Update failed.";
    }
}

// Get selected user information
$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

    <h2>Update User</h2>

    <form method="POST">

        Matric:
        <input type="text"
               value="<?php echo htmlspecialchars($user['matric']); ?>"
               readonly>
        <br><br>

        Name:
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($user['name']); ?>"
               required>
        <br><br>

        Access Level:
        <input type="text" name="role"
               value="<?php echo htmlspecialchars($user['role']); ?>"
               required>
        <br><br>

        <input type="submit" name="update" value="Update">

        <a href="users.php">Cancel</a>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
