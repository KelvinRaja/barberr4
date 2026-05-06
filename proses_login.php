<?php
session_start();
$conn = new mysqli("localhost", "root", "123", "barbershopr4");

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username); // "s" berarti input adalah String
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Verifikasi Password
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    header("Location: index.php");
    exit(); // Selalu gunakan exit setelah header location
} else {
    echo "Login gagal!";
}
?>
