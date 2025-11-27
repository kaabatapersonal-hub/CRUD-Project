<?php
$conn = new mysqli("localhost", "ceiscy_ks922", "W4xYO16R*,LE", "ceiscy_ks922");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Client</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 100%;
        }

        .gender-options {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 5px;
        }

        .gender-options label {
            margin: 0;
            font-weight: normal;
        }

        input[type="submit"] {
            margin-top: 25px;
            padding: 12px;
            border: none;
            background-color: #dd9414ff;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #dd9414ff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Client Record</h2>

    <form action="update_users.php" method="post">
        <!-- Hidden ID -->
        <input type="hidden" name="id" value="<?= $row['id']; ?>">

        <!-- Email -->
        <label>Email:</label>
        <input type="email" name="email" value="<?= $row['email']; ?>" required>

        <!-- Password -->
        <label>Password:</label>
        <input type="password" name="password" placeholder="Leave blank to keep old">

        <!-- First Name -->
        <label>First Name:</label>
        <input type="text" name="first_name" value="<?= $row['first_name']; ?>" required>

        <!-- Last Name -->
        <label>Last Name:</label>
        <input type="text" name="last_name" value="<?= $row['last_name']; ?>" required>

        <!-- Gender -->
        <label>Gender:</label>
        <div class="gender-options">
            <input type="radio" name="gender" value="Male" <?= ($row['gender'] == "Male") ? "checked" : "" ?>>
            <label>Male</label>

            <input type="radio" name="gender" value="Female" <?= ($row['gender'] == "Female") ? "checked" : "" ?>>
            <label>Female</label>
        </div>

        <!-- Country -->
        <label>Country:</label>
        <select name="country" required>
            <option value="Ghana" <?= ($row['country'] == "Ghana") ? "selected" : "" ?>>Ghana</option>
            <option value="Nigeria" <?= ($row['country'] == "Nigeria") ? "selected" : "" ?>>Nigeria</option>
            <option value="Kenya" <?= ($row['country'] == "Kenya") ? "selected" : "" ?>>Kenya</option>
        </select>

        <!-- Submit -->
        <input type="submit" value="Update">
    </form>
</div>

</body>
</html>