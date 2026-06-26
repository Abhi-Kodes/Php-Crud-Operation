<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<nav class="navbar navbar-expand-lg navbar-dark bg-warning">
  <div class="container-fluid">
    <a class="navbar-brand text-dark fw-bold" href="index.php">CRUD APP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold" href="index.php"><i class="fa fa-home"></i> Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold" href="add.php"><i class="fa fa-plus-circle"></i> Add</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold" href="update.php"><i class="fa fa-pen"></i> Update</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold" href="delete.php"><i class="fa fa-trash"></i> Delete</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold" href="search.php"><i class="fa fa-search"></i> Search</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">