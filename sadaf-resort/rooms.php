<?php
require __DIR__ . '/config/database.php';

$conn = require __DIR__ . '/config/database.php';

$stmt = $conn->prepare('SELECT id, title, description, price, guests, image FROM rooms WHERE status = ? ORDER BY created_at DESC');
$status = 'active';
$stmt->bind_param('s', $status);
$stmt->execute();
$result = $stmt->get_result();
$rooms = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rooms | Sadaf Resort</title>
  <meta name="description" content="Explore our elegant rooms at Sadaf Resort in Gwadar, including deluxe rooms, family suites, and premium accommodations." />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.html">Sadaf <span>Resort</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
          <li class="nav-item"><a class="nav-link" href="services.html">Services</a></li>
          <li class="nav-item"><a class="nav-link active" href="rooms.php">Rooms</a></li>
          <li class="nav-item"><a class="nav-link" href="gallery.html">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-book" href="contact.html">Book Now</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-banner">
    <div class="container text-center">
      <p class="section-kicker text-white">Our Rooms</p>
      <h1>Rest in comfort, style, and serenity</h1>
    </div>
  </header>

  <main>
    <section class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <p class="section-kicker">Stay Options</p>
          <h2 class="section-title">Choose the room that suits your trip</h2>
        </div>

        <div class="row g-4">
          <?php if (empty($rooms)): ?>
            <div class="col-12 text-center py-4 text-muted">No active rooms available at the moment.</div>
          <?php else: ?>
            <?php foreach ($rooms as $room): ?>
              <div class="col-md-6 col-lg-4">
                <div class="room-card h-100">
                  <?php if (!empty($room['image'])): ?>
                    <img src="<?= htmlspecialchars($room['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($room['title'], ENT_QUOTES, 'UTF-8') ?>" />
                  <?php else: ?>
                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe5fa?auto=format&fit=crop&w=900&q=80" alt="<?= htmlspecialchars($room['title'], ENT_QUOTES, 'UTF-8') ?>" />
                  <?php endif; ?>
                  <div class="room-card-body">
                    <h4><?= htmlspecialchars($room['title'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <p><?= htmlspecialchars($room['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3 fw-semibold text-dark">
                      <span><i class="fa-solid fa-user-group me-2"></i><?= (int)$room['guests'] ?> Guests</span>
                      <span>PKR <?= htmlspecialchars(number_format((float)$room['price'], 2), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                      <a href="contact.html" class="btn btn-primary flex-grow-1">Book Now</a>
                      <a href="contact.html" class="btn btn-outline-primary flex-grow-1">Contact</a>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5>Sadaf Resort</h5>
          <p>Comfortable stays and family-friendly hospitality in Gwadar.</p>
        </div>
        <div class="col-md-4">
          <h5>Location</h5>
          <p>48G9+CVH, RCDC Club Street, Marine Drive, Nagman Ward, Gwadar Old City, Gwadar, 91200, Pakistan</p>
        </div>
        <div class="col-md-4">
          <h5>Quick Links</h5>
          <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="contact.html">Contact</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© 2026 Sadaf Resort. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/script.js"></script>
</body>
</html>
