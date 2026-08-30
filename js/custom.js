document.addEventListener('DOMContentLoaded', function () {
  const yearNode = document.getElementById('currentYear');
  if (yearNode) {
    yearNode.textContent = new Date().getFullYear();
  }

  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage) {
      link.classList.add('active');
    }
  });

  const navbarCollapse = document.getElementById('mainNav');
  if (navbarCollapse) {
    navbarCollapse.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', function () {
        const bsCollapse = bootstrap.Collapse.getOrCreateInstance(navbarCollapse);
        if (window.innerWidth < 992) {
          bsCollapse.hide();
        }
      });
    });
  }
});
