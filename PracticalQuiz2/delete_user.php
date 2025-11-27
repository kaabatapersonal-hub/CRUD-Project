<?php
$conn = new mysqli("localhost", "ceiscy_ks922", "W4xYO16R*,LE", "ceiscy_ks922");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: view_users.php");
    exit;
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>