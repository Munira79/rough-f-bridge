<?php
session_start();
// Include the config.php for session and database connection
include('config.php'); 

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header('location: login.php');
    exit();
}

// Hardcoded quotes for display
// In a real application, these would be pulled from a database
$quotes = [
    [
        'category' => 'Perseverance',
        'text' => 'Success is not final, failure is not fatal: it is the courage to continue that counts.',
        'author' => 'Winston Churchill'
    ],
    [
        'category' => 'Dreams',
        'text' => 'The future belongs to those who believe in the beauty of their dreams.',
        'author' => 'Eleanor Roosevelt'
    ],
    [
        'category' => 'Education',
        'text' => 'Education is the most powerful weapon which you can use to change the world.',
        'author' => 'Nelson Mandela'
    ],
    [
        'category' => 'Passion',
        'text' => 'The only way to do great work is to love what you do.',
        'author' => 'Steve Jobs'
    ],
    [
        'category' => 'Persistence',
        'text' => "Don't watch the clock; do what it does. Keep going.",
        'author' => 'Sam Levenson'
    ],
    [
        'category' => 'Learning',
        'text' => 'Learning never exhausts the mind.',
        'author' => 'Leonardo da Vinci'
    ],
];

// Select a random featured quote
$featured_quote = $quotes[array_rand($quotes)];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Motivational Quotes - FocusBridge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Pacifico&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .logo { font-family: 'Pacifico', cursive; }
        .card { border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .quote-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .quote-card { background: white; border-radius: 16px; padding: 24px; position: relative; }
        .featured-quote-card {
            background: linear-gradient(135deg, #a78bfa, #8b5cf6);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .featured-quote-card h2 { font-weight: 600; margin-bottom: 20px; }
        .featured-quote-card p { font-size: 1.25rem; }
        .featured-quote-card .author { font-style: italic; opacity: 0.8; }
        .quote-category { color: #64748b; font-weight: 600; font-size: 0.875rem; }
        .favorite-icon { cursor: pointer; color: #cbd5e1; transition: color 0.2s; }
        .favorite-icon:hover { color: #ef4444; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand logo text-primary fs-3" href="index.html">FocusBridge</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="quotes.php">Quotes</a></li>
            <li class="nav-item"><a class="nav-link" href="exams.php">Exam Reminders</a></li>
            <li class="nav-item"><a class="nav-link" href="tracker.php">Work Tracker</a></li>
            <li class="nav-item"><a class="nav-link" href="notes.php">Notes</a></li>
            <li class="nav-item"><a class="btn btn-primary ms-3" href="logout.php">Logout</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-0">Motivational Quotes</h2>
            <p class="text-muted">Inspirational words to keep you focused and motivated</p>
        </div>

        <div class="featured-quote-card card mb-5">
            <h2 class="mb-0">"<?php echo htmlspecialchars($featured_quote['text']); ?>"</h2>
            <p class="author">- <?php echo htmlspecialchars($featured_quote['author']); ?></p>
        </div>
        
        <div class="quote-grid">
            <?php foreach ($quotes as $quote): ?>
            <div class="quote-card card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="quote-category"><?php echo htmlspecialchars($quote['category']); ?></span>
                    <i class="ri-heart-line favorite-icon"></i>
                </div>
                <blockquote class="blockquote mb-0">
                    <p class="mb-2">"<?php echo htmlspecialchars($quote['text']); ?>"</p>
                    <footer class="blockquote-footer text-end mb-0">
                        <cite title="Source Title"><?php echo htmlspecialchars($quote['author']); ?></cite>
                    </footer>
                </blockquote>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container text-md-left">
            <div class="row text-md-left">
                <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 fw-bold"><i class="bi bi-mortarboard-fill me-2"></i>FocusBridge</h5>
                    <p>Your comprehensive study companion for tracking progress, managing exams, and staying motivated.</p>
                </div>
                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h6 class="text-uppercase mb-4 fw-bold">Features</h6>
                    <p><i class="bi bi-lightbulb me-2"></i>Motivational Quotes</p>
                    <p><i class="bi bi-calendar-event me-2"></i>Exam Reminders</p>
                    <p><i class="bi bi-clock-history me-2"></i>Work Tracker</p>
                    <p><i class="bi bi-upload me-2"></i>Notes Upload</p>
                </div>
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h6 class="text-uppercase mb-4 fw-bold">Support</h6>
                    <p><i class="bi bi-question-circle me-2"></i>Help Center</p>
                    <p><i class="bi bi-envelope me-2"></i>Contact Us</p>
                    <p><i class="bi bi-shield-lock me-2"></i>Privacy Policy</p>
                    <p><i class="bi bi-file-earmark-text me-2"></i>Terms of Service</p>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; 2024 FocusBridge. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>