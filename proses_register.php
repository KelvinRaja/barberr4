<?php
$conn = new mysqli("localhost", "root", "123", "barbershopr4");

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

if ($conn->query($sql)) {
    header("Location: login.php");
} else {
    echo "Gagal daftar!";
}
?>
