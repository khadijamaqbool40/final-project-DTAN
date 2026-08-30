<?php
session_start();

require __DIR__ . '/config/database.php';

$conn = require __DIR__ . '/config/database.php';

function safeField($value)
{
    return trim((string) $value);
}

$errors = [];
$success = '';
$csrfToken = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrfToken;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        $errors[] = 'Invalid form request.';
    }

    $name = safeField($_POST['name'] ?? '');
    $email = safeField($_POST['email'] ?? '');
    $phone = safeField($_POST['phone'] ?? '');
    $subject = safeField($_POST['subject'] ?? '');
    $message = safeField($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    }

    if ($subject === '') {
        $errors[] = 'Subject is required.';
    }

    if ($message === '') {
        $errors[] = 'Message is required.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);

        if ($stmt->execute()) {
            $success = 'Your message has been sent successfully. We will contact you soon.';
            $_POST = [];
            $name = $email = $phone = $subject = $message = '';
        } else {
            $errors[] = 'Unable to save your message. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact | Sadaf Resort</title>
  <meta name="description" content="Contact Sadaf Resort in Gwadar for reservations, information, and hotel inquiries." />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .contact-page { padding-top: 120px; }
    .info-card {
      background: #fff;
      border-radius: 22px;
      box-shadow: var(--shadow);
      padding: 1.75rem;
      height: 100%;
    }
    .info-card i {
      font-size: 1.6rem;
      color: var(--accent);
      margin-bottom: 1rem;
    }
    .contact-form {
      background: #fff;
      border-radius: 22px;
      box-shadow: var(--shadow);
      padding: 2rem;
    }
    .map-box {
      border-radius: 22px;
      overflow: hidden;
      box-shadow: var(--shadow);
      height: 100%;
    }
    .hours-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .hours-list li {
      display: flex;
      justify-content: space-between;
      padding: 0.5rem 0;
      border-bottom: 1px solid rgba(17, 38, 63, 0.08);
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
          <li class="nav-item"><a class="nav-link" href="gallery.html">Gallery</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-book" href="contact.php">Book Now</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-banner contact-page">
    <div class="container text-center">
      <p class="section-kicker text-white">Contact</p>
      <h1>We are here to help</h1>
    </div>
  </header>

  <main class="py-5">
    <div class="container">
      <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
          <div class="info-card">
            <i class="fa-solid fa-location-dot"></i>
            <h4>Address</h4>
            <p>48G9+CVH, RCDC Club Street,<br />Marine Drive, Gwadar,<br />Balochistan, Pakistan</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card">
            <i class="fa-solid fa-phone"></i>
            <h4>Phone</h4>
            <p>+92 300 0000000</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card">
            <i class="fa-solid fa-envelope"></i>
            <h4>Email</h4>
            <p>info@sadafresort.com</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card">
            <i class="fa-solid fa-clock"></i>
            <h4>Business Hours</h4>
            <p>Mon - Sun<br />9:00 AM - 10:00 PM</p>
          </div>
        </div>
      </div>

      <div class="row g-4 align-items-stretch">
        <div class="col-lg-7">
          <div class="contact-form">
            <h2 class="section-title mb-4">Send a message</h2>

            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                  <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
              <div class="alert alert-success" role="alert"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form class="row g-3 needs-validation" method="post" novalidate>
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>" />

              <div class="col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
                <div class="invalid-feedback">Please enter your name.</div>
              </div>

              <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
                <div class="invalid-feedback">Please enter a valid email.</div>
              </div>

              <div class="col-md-6">
                <label for="phone" class="form-label">Phone</label>
                <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
                <div class="invalid-feedback">Please enter your phone number.</div>
              </div>

              <div class="col-md-6">
                <label for="subject" class="form-label">Subject</label>
                <input type="text" class="form-control" id="subject" name="subject" value="<?= htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
                <div class="invalid-feedback">Please enter a subject.</div>
              </div>

              <div class="col-12">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" required><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                <div class="invalid-feedback">Please enter your message.</div>
              </div>

              <div class="col-12">
                <button class="btn btn-primary" type="submit">Send Message</button>
              </div>
            </form>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="map-box">
            <iframe src="https://www.google.com/maps?q=Gwadar%20Balochistan%20Pakistan&output=embed" width="100%" height="100%" style="border:0; min-height: 500px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>

      <div class="row mt-5">
        <div class="col-lg-6">
          <div class="contact-form">
            <h3 class="mb-3">Business Hours</h3>
            <ul class="hours-list">
              <li><span>Monday - Friday</span><strong>9:00 AM - 10:00 PM</strong></li>
              <li><span>Saturday</span><strong>9:00 AM - 10:00 PM</strong></li>
              <li><span>Sunday</span><strong>10:00 AM - 8:00 PM</strong></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5>Sadaf Resort</h5>
          <p>Comfortable stays and family-friendly hospitality in Gwadar.</p>
        </div>
        <div class="col-md-4">
          <h5>Address</h5>
          <p>48G9+CVH, RCDC Club Street, Marine Drive, Nagman Ward, Gwadar Old City, Gwadar, 91200, Pakistan</p>
        </div>
        <div class="col-md-4">
          <h5>Quick Links</h5>
          <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="rooms.html">Rooms</a></li>
            <li><a href="gallery.html">Gallery</a></li>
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
    (() => {
      'use strict';
      const forms = document.querySelectorAll('.needs-validation');
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();
  </script>
</body>
</html>
