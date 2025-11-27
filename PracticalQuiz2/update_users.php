<?php
$conn = new mysqli("localhost", "ceiscy_ks922", "W4xYO16R*,LE", "ceiscy_ks922");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id'];
$email = $_POST['email'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$gender = $_POST['gender'];
$country = $_POST['country'];

if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "UPDATE users SET email='$email', password='$password', first_name='$first_name', last_name='$last_name', gender='$gender', country='$country' WHERE id=$id";
} else {
    $sql = "UPDATE users SET email='$email', first_name='$first_name', last_name='$last_name', gender='$gender', country='$country' WHERE id=$id";
}

if ($conn->query($sql) === TRUE) {
    header("Location: updated_success.php");
    exit;
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>