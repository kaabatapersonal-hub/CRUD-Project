<?php
// Connect to the database
$conn = new mysqli("localhost", "ceiscy_ks922", "W4xYO16R*,LE", "ceiscy_ks922");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data safely
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure password hash
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$gender = $_POST['gender'];
$country = $_POST['country'];
$terms = isset($_POST['terms']) ? 1 : 0;
$newsletter = isset($_POST['newsletter']) ? 1 : 0;




// Insert into DB
$sql = "INSERT INTO users (email, password, first_name, last_name, gender, country, terms, newsletter)
        VALUES ('$email', '$password', '$first_name', '$last_name', '$gender', '$country', $terms, $newsletter)";

if ($conn->query($sql) === TRUE) {
    header("Location: success.php");
    exit;
} else {
    echo "Error: " . $conn->error;
}



$conn->close();
?>