<?php
require __DIR__ . '/config/database.php';

$conn = require __DIR__ . '/config/database.php';

$stmt = $conn->prepare('SELECT id, title, description, icon, image FROM services WHERE status = ? ORDER BY created_at DESC');
$status = 'active';
$stmt->bind_param('s', $status);
$stmt->execute();
$result = $stmt->get_result();
$services = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Services | Sadaf Resort</title>
  <meta name="description" content="Explore the services at Sadaf Resort in Gwadar, including Wi-Fi, parking, restaurant, room service, and beach access." />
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
          <li class="nav-item"><a class="nav-link active" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="rooms.html">Rooms</a></li>
          <li class="nav-item"><a class="nav-link" href="gallery.html">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-book" href="contact.html">Book Now</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-banner">
    <div class="container text-center">
      <p class="section-kicker text-white">Our Services</p>
      <h1>Comfort and convenience at every step</h1>
    </div>
  </header>

  <main>
    <section class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <p class="section-kicker">Service Highlights</p>
          <h2 class="section-title">Everything to make your stay easier</h2>
        </div>

        <div class="row g-4">
          <?php if (empty($services)): ?>
            <div class="col-12 text-center text-muted py-4">
              No services are available right now.
            </div>
          <?php else: ?>
            <?php foreach ($services as $service): ?>
              <div class="col-md-6 col-lg-3">
                <div class="feature-card h-100">
                  <?php if (!empty($service['image'])): ?>
                    <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>" style="width: 100%; height: 120px; object-fit: cover; border-radius: 12px; margin-bottom: 1rem; display: block;" />
                  <?php else: ?>
                    <i class="fa-solid <?= htmlspecialchars($service['icon'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                  <?php endif; ?>

                  <h4><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h4>
                  <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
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
            <li><a href="rooms.html">Rooms</a></li>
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
