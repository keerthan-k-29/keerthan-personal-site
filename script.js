/* Assignment 1: JavaScript and jQuery interactions */
document.addEventListener('DOMContentLoaded', function () {
  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  const menuButton = document.querySelector('.menu-toggle');
  const navLinks = document.querySelector('.nav-links');
  if (menuButton && navLinks) {
    menuButton.addEventListener('click', function () {
      const isOpen = navLinks.classList.toggle('open');
      menuButton.setAttribute('aria-expanded', String(isOpen));
      menuButton.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
    });
    navLinks.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      navLinks.classList.remove('open');
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.setAttribute('aria-label', 'Open navigation');
    }));
  }

  // jQuery: staggered reveal on scroll, with a graceful no-jQuery fallback.
  if (window.jQuery) {
    const $ = window.jQuery;
    const $items = $('.reveal');
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            $(entry.target).addClass('visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      $items.each(function () { observer.observe(this); });
    } else {
      $items.addClass('visible');
    }

    // Smooth in-page navigation for footer and skip links.
    $('a[href^="#"]').on('click', function (event) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        event.preventDefault();
        $('html, body').animate({ scrollTop: $(target).offset().top - 84 }, 450);
      }
    });
  } else {
    document.querySelectorAll('.reveal').forEach(element => element.classList.add('visible'));
  }
});
