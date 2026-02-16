<?php
// Koneksi ke database (Ganti sesuai info DB kamu)
$conn = mysqli_connect("localhost", "root", "", "database_kamu");

// INI ADALAH CELAHNYA: Variable $id langsung dimasukkan ke query tanpa filter
$id = $_GET['id']; 
$sql = "SELECT * FROM users WHERE id = $id";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
echo "User: " . $row['username'];
?>
