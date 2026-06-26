<?php include("navbar.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update</title>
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
      text-align: center;
    }

    .error {
      background: #f2dede;
      color: #a94442;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 8px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Update Record</h2>

    <?php
    // DB Connection
    $conn = new mysqli("localhost", "root", "", "mycrud");
    if ($conn->connect_error) {
        die("<p class='error'>Connection failed: " . $conn->connect_error . "</p>");
    }

    // Get ID safely
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        echo "<p class='error'>⚠ Invalid record ID.</p>";
        exit;
    }

    $id = intval($_GET['id']);

    // Fetch existing data (Prepared Statement)
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<p class='error'>❌ Record not found!</p>";
        exit;
    }

    $row = $result->fetch_assoc();

    // Update logic
    if (isset($_POST['update'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);

        if (!empty($name) && !empty($email) && !empty($phone)) {
            $update = $conn->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=?");
            $update->bind_param("sssi", $name, $email, $phone, $id);

            if ($update->execute()) {
                echo "<p class='success'>✅ Record Updated Successfully!</p>";

                // Refresh updated data
                $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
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
      <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

      <label>Email:</label>
      <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

      <label>Phone:</label>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>

      <button type="submit" name="update">Update Record</button>
    </form>
  </div>
</body>
</html>
