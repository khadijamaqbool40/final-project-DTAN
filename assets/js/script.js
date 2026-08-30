document.addEventListener('DOMContentLoaded', function () {
  const body = document.body;

  // ---------------------------------------------------------------------------
  // Add lightweight styles for UI behaviors
  // ---------------------------------------------------------------------------
  const styles = `
    .lightbox {
      position: fixed;
      inset: 0;
      background: rgba(7, 27, 45, 0.9);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.25s ease, visibility 0.25s ease;
      z-index: 2000;
    }

    .lightbox.active {
      opacity: 1;
      visibility: visible;
    }

    .lightbox-content {
      position: relative;
      max-width: min(90vw, 900px);
      width: 100%;
      background: #fff;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 22px 60px rgba(0, 0, 0, 0.2);
    }

    .lightbox-content img {
      width: 100%;
      max-height: 78vh;
      object-fit: cover;
      display: block;
      background: #edf3f8;
    }

    .lightbox-caption {
      padding: 0.9rem 1rem;
      font-weight: 600;
      color: #1e293b;
      text-align: center;
      background: #fff;
    }

    .lightbox-close {
      position: absolute;
      top: 0.8rem;
      right: 0.8rem;
      width: 42px;
      height: 42px;
      border: none;
      border-radius: 50%;
      background: rgba(15, 23, 42, 0.8);
      color: #fff;
      font-size: 1.2rem;
      cursor: pointer;
    }

    .reveal {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    .is-invalid {
      border-color: #d94f4f !important;
      box-shadow: 0 0 0 0.2rem rgba(217, 79, 79, 0.12) !important;
    }

    .form-message {
      margin-top: 0.75rem;
      padding: 0.8rem 1rem;
      border-radius: 12px;
      font-size: 0.95rem;
      font-weight: 600;
      display: none;
    }

    .form-message.show {
      display: block;
    }

    .form-message.success {
      background: rgba(28, 156, 115, 0.12);
      color: #0f6a4d;
    }

    .form-message.error {
      background: rgba(217, 79, 79, 0.12);
      color: #a93131;
    }

    .back-to-top {
      position: fixed;
      right: 1.25rem;
      bottom: 1.25rem;
      width: 46px;
      height: 46px;
      border: none;
      border-radius: 50%;
      background: linear-gradient(135deg, #f7b267, #e89a4d);
      color: #14213d;
      font-size: 1.3rem;
      box-shadow: 0 16px 32px rgba(247, 178, 103, 0.35);
      opacity: 0;
      visibility: hidden;
      transform: translateY(16px);
      transition: all 0.25s ease;
      z-index: 1200;
      cursor: pointer;
    }

    .back-to-top.visible {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .filter-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }

    .filter-btn {
      border: 1px solid rgba(10, 61, 98, 0.15);
      background: #fff;
      color: #1e293b;
      border-radius: 999px;
      padding: 0.7rem 1.15rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .filter-btn.active,
    .filter-btn:hover {
      background: #0a3d62;
      color: #fff;
      border-color: #0a3d62;
    }

    .gallery-item.hidden {
      display: none !important;
    }
  `;

  const styleTag = document.createElement('style');
  styleTag.textContent = styles;
  document.head.appendChild(styleTag);

  // ---------------------------------------------------------------------------
  // Mobile navbar toggle
  // ---------------------------------------------------------------------------
  const navbarToggle = document.querySelector('.navbar-toggler');
  const navbarCollapse = document.getElementById('mainNav');

  if (navbarToggle && navbarCollapse) {
    navbarToggle.addEventListener('click', function () {
      const expanded = navbarToggle.getAttribute('aria-expanded') === 'true';
      navbarToggle.setAttribute('aria-expanded', String(!expanded));
    });

    navbarCollapse.querySelectorAll('.nav-link').forEach(function (link) {
      link.addEventListener('click', function () {
        if (window.innerWidth < 992) {
          navbarCollapse.classList.remove('show');
          navbarToggle.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  // ---------------------------------------------------------------------------
  // Smooth scrolling for anchor links
  // ---------------------------------------------------------------------------
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (event) {
      const targetSelector = anchor.getAttribute('href');
      if (!targetSelector || targetSelector === '#') {
        return;
      }

      const target = document.querySelector(targetSelector);
      if (!target) {
        return;
      }

      event.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // ---------------------------------------------------------------------------
  // Gallery lightbox
  // ---------------------------------------------------------------------------
  const galleryImages = document.querySelectorAll('.gallery-card img, .gallery-item img, [data-lightbox-image]');

  if (galleryImages.length) {
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';

    const lightboxContent = document.createElement('div');
    lightboxContent.className = 'lightbox-content';

    const closeButton = document.createElement('button');
    closeButton.type = 'button';
    closeButton.className = 'lightbox-close';
    closeButton.setAttribute('aria-label', 'Close image preview');
    closeButton.textContent = '×';

    const image = document.createElement('img');
    image.alt = 'Preview';

    const caption = document.createElement('div');
    caption.className = 'lightbox-caption';

    lightboxContent.appendChild(closeButton);
    lightboxContent.appendChild(image);
    lightboxContent.appendChild(caption);
    lightbox.appendChild(lightboxContent);
    body.appendChild(lightbox);

    const closeLightbox = function () {
      lightbox.classList.remove('active');
    };

    closeButton.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function (event) {
      if (event.target === lightbox) {
        closeLightbox();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeLightbox();
      }
    });

    galleryImages.forEach(function (img) {
      img.style.cursor = 'pointer';
      img.addEventListener('click', function () {
        image.src = img.getAttribute('src');
        image.alt = img.getAttribute('alt') || 'Gallery image';
        caption.textContent = img.getAttribute('alt') || 'Gallery image';
        lightbox.classList.add('active');
      });
    });
  }

  // ---------------------------------------------------------------------------
  // Gallery filtering
  // ---------------------------------------------------------------------------
  const filterButtons = document.querySelectorAll('[data-filter]');
  const filterableItems = document.querySelectorAll('[data-category]');

  if (filterButtons.length && filterableItems.length) {
    filterButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        const filterValue = button.getAttribute('data-filter');

        filterButtons.forEach(function (item) {
          item.classList.toggle('active', item === button);
        });

        filterableItems.forEach(function (item) {
          const category = item.getAttribute('data-category');
          const match = filterValue === 'all' || category === filterValue;
          item.classList.toggle('hidden', !match);
        });
      });
    });
  }

  // ---------------------------------------------------------------------------
  // Form validation
  // ---------------------------------------------------------------------------
  const formsToValidate = document.querySelectorAll('form[data-validate]');

  const clearFieldError = function (field) {
    field.classList.remove('is-invalid');
    const message = field.parentElement.querySelector('.field-error');
    if (message) {
      message.remove();
    }
  };

  const showFieldError = function (field, message) {
    field.classList.add('is-invalid');

    const existing = field.parentElement.querySelector('.field-error');
    if (existing) {
      existing.textContent = message;
      return;
    }

    const error = document.createElement('div');
    error.className = 'field-error text-danger small mt-2';
    error.textContent = message;
    field.parentElement.appendChild(error);
  };

  const showFormMessage = function (form, message, type) {
    let alertBox = form.querySelector('.form-message');
    if (!alertBox) {
      alertBox = document.createElement('div');
      alertBox.className = 'form-message';
      form.appendChild(alertBox);
    }

    alertBox.textContent = message;
    alertBox.className = 'form-message show ' + type;
  };

  formsToValidate.forEach(function (form) {
    form.addEventListener('submit', function (event) {
      let isValid = true;

      const requiredFields = form.querySelectorAll('input[required], textarea[required], select[required]');

      requiredFields.forEach(function (field) {
        clearFieldError(field);

        const value = field.value.trim();
        if (!value) {
          isValid = false;
          showFieldError(field, 'This field is required.');
          return;
        }

        if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
          isValid = false;
          showFieldError(field, 'Please enter a valid email address.');
          return;
        }

        if (field.type === 'tel' && value && !/^[0-9+()\-\s]+$/.test(value)) {
          isValid = false;
          showFieldError(field, 'Please enter a valid phone number.');
        }
      });

      if (!isValid) {
        event.preventDefault();
        showFormMessage(form, 'Please correct the highlighted fields and try again.', 'error');
      } else {
        showFormMessage(form, 'Your form has been submitted successfully.', 'success');
      }
    });
  });

  // ---------------------------------------------------------------------------
  // Delete confirmation
  // ---------------------------------------------------------------------------
  document.querySelectorAll('[data-confirm-delete]').forEach(function (button) {
    button.addEventListener('click', function (event) {
      const message = button.getAttribute('data-confirm-delete') || 'Are you sure you want to delete this item?';
      const confirmed = window.confirm(message);

      if (!confirmed) {
        event.preventDefault();
      }
    });
  });

  // ---------------------------------------------------------------------------
  // Alert message helper
  // ---------------------------------------------------------------------------
  const alertContainer = document.querySelector('[data-alert-container]');

  if (alertContainer) {
    const alerts = alertContainer.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
      alert.classList.add('fade-in');
    });
  }

  window.showAlert = function (message, type) {
    const alert = document.createElement('div');
    alert.className = 'alert alert-' + (type || 'info');
    alert.setAttribute('role', 'alert');
    alert.textContent = message;

    if (alertContainer) {
      alertContainer.innerHTML = '';
      alertContainer.appendChild(alert);
      return;
    }

    const wrapper = document.createElement('div');
    wrapper.className = 'container mt-3';
    wrapper.appendChild(alert);
    body.prepend(wrapper);
  };

  // ---------------------------------------------------------------------------
  // Back-to-top button
  // ---------------------------------------------------------------------------
  const backToTopButton = document.createElement('button');
  backToTopButton.type = 'button';
  backToTopButton.className = 'back-to-top';
  backToTopButton.setAttribute('aria-label', 'Back to top');
  backToTopButton.innerHTML = '<i class="fa-solid fa-arrow-up"></i>';
  body.appendChild(backToTopButton);

  const toggleBackToTop = function () {
    if (window.scrollY > 300) {
      backToTopButton.classList.add('visible');
    } else {
      backToTopButton.classList.remove('visible');
    }
  };

  toggleBackToTop();
  window.addEventListener('scroll', toggleBackToTop, { passive: true });

  backToTopButton.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // ---------------------------------------------------------------------------
  // Simple scroll animation
  // ---------------------------------------------------------------------------
  const revealElements = document.querySelectorAll('.reveal, .feature-box, .service-card, .room-card, .gallery-card, .contact-card, .stat-box');

  if ('IntersectionObserver' in window && revealElements.length) {
    const revealObserver = new IntersectionObserver(function (entries, observer) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    revealElements.forEach(function (element) {
      element.classList.add('reveal');
      revealObserver.observe(element);
    });
  } else {
    revealElements.forEach(function (element) {
      element.classList.add('visible');
    });
  }
});
