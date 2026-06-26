<?php include("navbar.php"); ?>

<h2 class="text-danger mb-4"><i class="fa fa-trash"></i> Delete User</h2>

<!-- Delete Form -->
<form action="delete.php" method="post" class="row g-3 mb-4">
  <div class="col-md-8">
    <input type="text" name="userId" class="form-control form-control-lg" placeholder="Enter User ID to delete..." required>
  </div>
  <div class="col-md-4">
    <button type="submit" name="delete" class="btn btn-danger btn-lg w-100">
      <i class="fa fa-trash"></i> Delete
    </button>
  </div>
</form>

<?php
// Agar form submit hua hai
if (isset($_POST['delete'])) {
    $userId = $_POST['userId'];

    // Database connection
    $conn = new mysqli("localhost", "root", "", "mycrud");
    if ($conn->connect_error) {
        die("<div class='alert alert-danger'>Connection failed: " . $conn->connect_error . "</div>");
    }

    // Check user exist
    $check = $conn->query("SELECT * FROM users WHERE id='$userId'");
    if ($check->num_rows > 0) {
        // Delete query
        $sql = "DELETE FROM users WHERE userId='$userId'";
        if ($conn->query($sql) === TRUE) {
            echo "<div class='alert alert-success'>User with ID <strong>$userId</strong> deleted successfully ✅</div>";
        } else {
            echo "<div class='alert alert-danger'>Error deleting record: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>No user found with ID <strong>$userId</strong> ❌</div>";
    }

    $conn->close();
}
?>

</div> <!-- container end -->
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>