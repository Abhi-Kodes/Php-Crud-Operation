<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add</title>
</head>
<style>
    .container {
  max-width: 500px;
  margin: 50px auto;
  background: #ffffff;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
}

.container h2 {
  margin-bottom: 20px;
  color: #2c3e50;
  text-align: center;
}

.form-box {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.form-box label {
  font-weight: 500;
  color: #2c3e50;
}

.form-box input {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  transition: 0.3s;
}

.form-box input:focus {
  border-color: #1abc9c;
  box-shadow: 0 0 5px rgba(26,188,156,0.5);
}

.form-box button {
  background: #1abc9c;
  color: white;
  padding: 12px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  font-weight: 600;
  transition: 0.3s;
}

.form-box button:hover {
  background: #16a085;
}

.success {
  background: #dff0d8;
  color: #3c763d;
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 8px;
}

.error {
  background: #f2dede;
  color: #a94442;
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 8px;
}
</style>
<body>
    <?php include("navbar.php"); ?>
<div class="container">
  <h2>Add New Record</h2>

  <?php
  // Database connection
  $conn = new mysqli("localhost", "root", "", "mycrud");

  if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
  }

  // Insert logic
  if (isset($_POST['submit'])) {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $phone = $_POST['phone'];

      if (!empty($name) && !empty($email) && !empty($phone)) {
          $sql = "INSERT INTO users (name, email, phone) VALUES ('$name', '$email', '$phone')";
          if ($conn->query($sql) === TRUE) {
              echo "<p class='success'>✅ Record Added Successfully!</p>";
          } else {
              echo "<p class='error'>❌ Error: " . $conn->error . "</p>";
          }
      } else {
          echo "<p class='error'>⚠ All fields are required!</p>";
      }
  }
  ?>

  <form method="POST" class="form-box">
    <label>Full Name:</label>
    <input type="text" name="name" placeholder="Enter full name" required>

    <label>Email:</label>
    <input type="email" name="email" placeholder="Enter email" required>

    <label>Phone:</label>
    <input type="text" name="phone" placeholder="Enter phone number" required>

    <button type="submit" name="submit">Add Record</button>
  </form>
</div>
</body>
</html>