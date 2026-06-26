<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD Dashboard</title>
  <link rel="stylesheet" href="style.css"> <!-- agar external css hai -->
  <style>
    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    .table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    .table th, .table td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }

    .table th {
      background: #2c3e50;
      color: white;
    }

    .table tr:nth-child(even) {
      background: #f9f9f9;
    }

    .table tr:hover {
      background: #f1f1f1;
    }

    .btn {
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 6px;
      font-weight: 500;
      transition: 0.3s;
      display: inline-block;
      margin: 2px;
    }

    .btn.edit {
      background: #3498db;
      color: white;
    }

    .btn.edit:hover {
      background: #2980b9;
    }

    .btn.delete {
      background: #e74c3c;
      color: white;
    }

    .btn.delete:hover {
      background: #c0392b;
    }

    .btn.add {
      background: #1abc9c;
      color: white;
      margin-bottom: 15px;
      float: right;
    }

    .btn.add:hover {
      background: #16a085;
    }

    .error {
      background: #f2dede;
      color: #a94442;
      padding: 10px;
      border-radius: 6px;
      text-align: center;
    }
  </style>
</head>
<body>
  <?php include("navbar.php"); ?>
  
  <div class="container">
    <h2>All Records</h2>
    <a href="add.php" class="btn add">+ Add New</a>
    <div style="clear:both;"></div>

    <?php
    // Database connection
    $conn = new mysqli("localhost", "root", "", "mycrud");

    if ($conn->connect_error) {
        die("<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>");
    }

    // Fetch all users
    $result = $conn->query("SELECT * FROM users ORDER BY id DESC");

    if ($result && $result->num_rows > 0) {
        echo "<table class='table'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".htmlspecialchars($row['name'])."</td>";
            echo "<td>".htmlspecialchars($row['email'])."</td>";
            echo "<td>".htmlspecialchars($row['phone'])."</td>";
            echo "<td>
                    <a href='update.php?id=".$row['id']."' class='btn edit'>Edit</a>
                    <a href='delete.php?id=".$row['id']."' class='btn delete' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                  </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='error'>⚠ No records found.</p>";
    }
    ?>
  </div>
</body>
</html>