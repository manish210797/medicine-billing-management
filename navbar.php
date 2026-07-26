<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">
  <link rel="stylesheet" href="style.css">
  <title>
    MedManager
  </title>
  <style>
    @media print {
      .no-print {
        display: none;
      }
    }

    body {
      background-color: rgba(232, 231, 231, 0.27);
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark no-print">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">💊 MedManager</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#medNavbar" aria-controls="medNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="medNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="regd.php">Register Medical</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="oldbill.php">Search Bill</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="reports.php">Reports</a>
          </li>
        </ul>
        <span class="navbar-text text-light">
          Pharmacy Admin
        </span>
      </div>
    </div>
  </nav>