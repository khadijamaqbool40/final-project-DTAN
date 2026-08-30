<?php
require __DIR__ . '/config/database.php';

$conn = require __DIR__ . '/config/database.php';

$category = $_GET['category'] ?? 'all';
$allowedCategories = ['all', 'rooms', 'restaurant', 'beach', 'hotel', 'events'];
if (!in_array($category, $allowedCategories, true)) {
    $category = 'all';
}

if ($category === 'all') {
    $query = 'SELECT id, title, category, image FROM gallery ORDER BY created_at DESC';
    $stmt = $conn->prepare($query);
} else {
    $query = 'SELECT id, title, category, image FROM gallery WHERE category = ? ORDER BY created_at DESC';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $category);
}

$stmt->execute();
$result = $stmt->get_result();
$galleryItems = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gallery | Sadaf Resort</title>
  <meta name="description" content="Explore the gallery of Sadaf Resort with rooms, restaurant, beach, hotel, and event photography." />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .gallery-page { padding-top: 120px; }
    .gallery-filter {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 0.75rem;
      margin-bottom: 2rem;
    }
    .filter-btn {
      border: none;
      background: #edf3f8;
      color: var(--dark);
      padding: 0.75rem 1.25rem;
      border-radius: 999px;
      font-weight: 700;
      transition: 0.3s ease;
    }
    .filter-btn.active,
    .filter-btn:hover {
      background: var(--primary);
      color: var(--white);
    }
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.25rem;
    }
    .gallery-item {
      position: relative;
      overflow: hidden;
      border-radius: 20px;
      box-shadow: var(--shadow);
      cursor: pointer;
      background: #fff;
    }
    .gallery-item img {
      width: 100%;
      height: 260px;
      object-fit: cover;
      transition: transform 0.4s ease;
    }
    .gallery-item:hover img {
      transform: scale(1.06);
    }
    .gallery-item .caption {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      padding: 0.9rem 1rem;
      background: linear-gradient(180deg, rgba(17, 38, 63, 0), rgba(17, 38, 63, 0.8));
      color: var(--white);
      font-weight: 700;
    }
    .lightbox {
      position: fixed;
      inset: 0;
      background: rgba(10, 15, 25, 0.9);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 1200;
      padding: 2rem;
    }
    .lightbox.show {
      display: flex;
    }
    .lightbox-content {
      position: relative;
      max-width: 920px;
      width: 100%;
      background: #fff;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: var(--shadow);
    }
    .lightbox-content img {
      width: 100%;
      max-height: 80vh;
      object-fit: cover;
    }
    .lightbox-close {
      position: absolute;
      top: 10px;
      right: 14px;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: none;
      background: rgba(255,255,255,0.9);
      font-size: 1.5rem;
      line-height: 1;
      cursor: pointer;
    }
  </style>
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
          <li class="nav-item"><a class="nav-link" href="rooms.html">Rooms</a></li>
          <li class="nav-item"><a class="nav-link active" href="gallery.php">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-book" href="contact.html">Book Now</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-banner gallery-page">
    <div class="container text-center">
      <p class="section-kicker text-white">Our Gallery</p>
      <h1>Moments of comfort, cuisine, and coastal beauty</h1>
    </div>
  </header>

  <main class="py-5">
    <div class="container">
      <div class="gallery-filter" aria-label="Gallery filter buttons">
        <a href="gallery.php?category=all" class="filter-btn <?= $category === 'all' ? 'active' : '' ?>">All</a>
        <a href="gallery.php?category=rooms" class="filter-btn <?= $category === 'rooms' ? 'active' : '' ?>">Rooms</a>
        <a href="gallery.php?category=restaurant" class="filter-btn <?= $category === 'restaurant' ? 'active' : '' ?>">Restaurant</a>
        <a href="gallery.php?category=beach" class="filter-btn <?= $category === 'beach' ? 'active' : '' ?>">Beach</a>
        <a href="gallery.php?category=hotel" class="filter-btn <?= $category === 'hotel' ? 'active' : '' ?>">Hotel</a>
        <a href="gallery.php?category=events" class="filter-btn <?= $category === 'events' ? 'active' : '' ?>">Events</a>
      </div>

      <div class="gallery-grid">
        <?php if (empty($galleryItems)): ?>
          <div class="col-12 text-center text-muted">No gallery images available.</div>
        <?php else: ?>
          <?php foreach ($galleryItems as $item): ?>
            <div class="gallery-item" data-category="<?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?>">
              <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>" />
              <div class="caption"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <div class="lightbox" id="lightbox" aria-modal="true" role="dialog">
    <div class="lightbox-content">
      <button class="lightbox-close" aria-label="Close image">&times;</button>
      <img id="lightboxImage" src="" alt="Expanded gallery view" />
    </div>
  </div>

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
            <li><a href="rooms.html">Rooms</a></li>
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
  <script>
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const closeBtn = document.querySelector('.lightbox-close');

    document.querySelectorAll('.gallery-item').forEach(item => {
      item.addEventListener('click', () => {
        const img = item.querySelector('img');
        lightboxImage.src = img.src;
        lightboxImage.alt = img.alt;
        lightbox.classList.add('show');
      });
    });

    const closeLightbox = () => lightbox.classList.remove('show');
    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeLightbox();
    });
  </script>
</body>
</html>
