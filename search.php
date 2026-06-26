<?php include("navbar.php"); ?>

<h2 class="text-warning mb-4"><i class="fa fa-search"></i> Search User</h2>

<!-- Search Form -->
<form action="search.php" method="get" class="row g-3 mb-4">
  <div class="col-md-8">
    <input type="text" name="keyword" class="form-control form-control-lg" placeholder="Enter User ID or Name to search..." required>
  </div>
  <div class="col-md-4">
    <button type="submit" class="btn btn-primary btn-lg w-100">
      <i class="fa fa-search"></i> Search
    </button>
  </div>
</form>

<?php
// Agar search form submit hua hai
if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];

    // Database connection
    $conn = new mysqli("localhost", "root", "", "mycrud");
    if ($conn->connect_error) {
        die("<div class='alert alert-danger'>Connection failed: " . $conn->connect_error . "</div>");
    }

    // Query
    $sql = "SELECT * FROM users WHERE id LIKE '%$keyword%' OR name LIKE '%$keyword%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<div class='table-responsive'>";
        echo "<table class='table table-hover table-dark table-striped align-middle text-center'>";
        echo "<thead class='table-warning text-dark'>
                <tr>
                  <th scope='col'>User ID</th>
                  <th scope='col'>Name</th>
                  <th scope='col'>Email</th>
                  <th scope='col'>Phone</th>
                  <th scope='col'>Actions</th>
                </tr>
              </thead><tbody>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['phone']."</td>
                    <td>
                      <a href='update.php?id=".$row['id']."' class='btn btn-sm btn-success me-2'>
                        <i class='fa fa-pen'></i> Update
                      </a>
                      <a href='delete.php?id=".$row['id']."' class='btn btn-sm btn-danger'>
                        <i class='fa fa-trash'></i> Delete
                      </a>
                    </td>
                  </tr>";
        }
        echo "</tbody></table></div>";
    } else {
        echo "<div class='alert alert-info'>No users found for '<strong>$keyword</strong>'</div>";
    }

    $conn->close();
}
?>

</div> <!-- container end -->
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>