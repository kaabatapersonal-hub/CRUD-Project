<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Responsive Registration Form</title>

  <!-- Link to the external CSS file for styling -->
  <link rel="stylesheet" href="project1.css">

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <!-- Form starts here, submitting data to register.php using POST method -->
    <form class="registration-form" action="register.php" method="POST">
      <h2>Responsive Registration Form</h2>

      <!-- Email input with icon -->
      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email" required>
      </div>

      <!-- Password input with icon -->
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>

      <!-- Two text fields side by side: First Name and Last Name -->
      <div class="name-fields">
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="first_name" placeholder="First Name" required>
        </div>
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="last_name" placeholder="Last Name" required>
        </div>
      </div>

      <!-- Gender radio buttons -->
      <div class="gender">
        <label><input type="radio" name="gender" value="male" required> Male</label>
        <label><input type="radio" name="gender" value="female" required> Female</label>
      </div>

      <!-- Country select dropdown -->
      <div class="input-group">
        <select name="country" required>
          <option value="">Select a country</option>
          <option value="ghana">Ghana</option>
          <option value="nigeria">Nigeria</option>
          <option value="kenya">Kenya</option>
        </select>
      </div>

      <!-- Checkbox options for terms and newsletter -->
      <div class="checkboxes">
        <label><input type="checkbox" name="terms" required> I agree with terms and conditions</label><br>
        <label><input type="checkbox" name="newsletter"> I want to receive the newsletter</label>
      </div>

      <!-- Submit button -->
      <button type="submit">Register</button>
    </form>
  </div>
</body>
</html>