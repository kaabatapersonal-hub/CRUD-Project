<?php
$conn = new mysqli("localhost", "ceiscy_ks922", "W4xYO16R*,LE", "ceiscy_ks922");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>



<!DOCTYPE html>
<html>
<head>
    <title>Users Records</title>
    <style>
        <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registered Users</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #f8f9fa;
      padding: 30px;
    }

    .container {
      background-color: #ffffff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      max-width: 1000px;
      margin: auto;
    }

    .centered {
      text-align: center;
      margin-bottom: 20px;
    }
    

    h1 {
      margin-bottom: 20px;
      color: #333;
    }

    .register-btn {
      background-color: #f48c06;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      margin-bottom: 20px;
      transition: background-color 0.3s ease;
    }

    .register-btn:hover {
      background-color: #d97706;
    }

    .user-table {
      width: 100%;
      border-collapse: separate !important;
      border-spacing: 0;
      border: 2px solid #ccc !important;
      border-radius: 8px;
      overflow: hidden;
    }

    .user-table thead {
      background-color: #f1f1f1;
    }

    .user-table th, .user-table td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ccc !important;
      border-right: 1px solid #ccc !important;
    }

    .user-table th:last-child,
    .user-table td:last-child {
      border-right: none !important;
    }

    .user-table tbody tr:last-child td {
      border-bottom: none !important;
    }

    .edit-btn, .delete-btn {
      padding: 6px 10px;
      border: none;
      border-radius: 5px;
      color: #fff;
      cursor: pointer;
      font-size: 0.9em;
      margin-right: 5px;
      transition: opacity 0.3s;
    }

    .edit-btn {
      background-color: #dd9414ff;
    }

    .edit-btn:hover {
      opacity: 0.85;
    }

    .delete-btn {
      background-color: #dd9414ff;
    }

    .delete-btn:hover {
      opacity: 0.85;
    }
    </style>
</head>
<body class = "body1">
    <div class="container">
        <h2>Registered users</h2>

        <div class="centered">
            <a href="index.php"><button class = "register-btn">Register New Client</button></a>
        </div>

        <table class="user-table">
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Country</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= $row['first_name'] . ' ' . $row['last_name']; ?></td>
                    <td><?= $row['gender']; ?></td>
                    <td><?= $row['country']; ?></td>
                    <td>
                        <a href="edit_users.php?id=<?= $row['id']; ?>"><button class = "edit-btn">Edit</button></a>
                        <a href="delete_user.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this user?');"><button class ="delete-btn">Delete</button></a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>