<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - FocusBridge</title>

  <!-- Bootstrap & Remix Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Pacifico&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc;
    }
    .logo {
      font-family: 'Pacifico', cursive;
    }
    .hero {
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      color: white;
      padding: 80px 0;
    }
    .feature-card {
      background: white;
      border-radius: 16px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      padding: 24px;
      transition: transform 0.3s ease;
    }
    .feature-card:hover {
      transform: translateY(-5px);
    }
    .stats-box {
      background: white;
      border-radius: 16px;
      padding: 24px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .cta-section {
      background: linear-gradient(to right, #10b981, #34d399);
      color: white;
      padding: 50px 20px;
      border-radius: 16px;
      text-align: center;
      margin: 40px 0;
    }
    footer {
      background: #e5e7eb;
      padding: 20px 0;
      text-align: center;
      color: #4b5563;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand logo text-primary fs-3" href="admin_dashboard.php">FocusBridge</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="quotes.php">Quotes</a></li>
          <li class="nav-item"><a class="nav-link" href="exams.php">Exam Reminders</a></li>
          <li class="nav-item"><a class="nav-link" href="tracker.php">Work Tracker</a></li>
          <li class="nav-item"><a class="nav-link" href="notes.php">Notes</a></li>
          <!-- ✅ Show Logout instead of Login -->
          <li class="nav-item"><a class="btn btn-danger ms-3" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero text-center" style="
    background-image: url('images/study-bg2.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  ">
    <div class="container text-white">
      <h1 class="display-4 fw-bold">Welcome Admin</h1>
      <p class="lead">You are logged in as <strong>Administrator</strong>. Manage exams, track attendance, and motivate students.</p>
      <a href="logout.php" class="btn btn-light mt-3">Logout</a>
    </div>
  </section>

  <!-- You can copy the rest of index.php sections here (features, stats, etc.) -->

  <footer>
    <p>&copy; 2025 FocusBridge. All rights reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
