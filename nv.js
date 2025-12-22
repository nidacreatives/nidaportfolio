<<<<<<< HEAD
$(document).ready(function () {
  // Smooth scroll
  $('nav ul li a').on('click', function (e) {
    e.preventDefault();
    var target = $(this).attr('href');
    $('html, body').animate({ scrollTop: $(target).offset().top - 70 }, 800);
  });

  // Hero Slider
  let slides = $('.slide');
  let dots = $('.dot');
  let current = 0;
  let slideInterval = setInterval(nextSlide, 5000);

  function showSlide(index) {
    slides.removeClass('active').eq(index).addClass('active');
    dots.removeClass('active').eq(index).addClass('active');
    current = index;
  }

  function nextSlide() {
    showSlide((current + 1) % slides.length);
  }
  function prevSlide() {
    showSlide((current - 1 + slides.length) % slides.length);
  }

  $('.next').click(function () {
    clearInterval(slideInterval);
    nextSlide();
    slideInterval = setInterval(nextSlide, 5000);
  });
  $('.prev').click(function () {
    clearInterval(slideInterval);
    prevSlide();
    slideInterval = setInterval(nextSlide, 5000);
  });
  $('.dot').click(function () {
    clearInterval(slideInterval);
    let index = $(this).data('slide');
    showSlide(index);
    slideInterval = setInterval(nextSlide, 5000);
  });

  // Scroll reveal animations
  function revealOnScroll() {
    $('.fade-in').each(function () {
      let elementTop = $(this).offset().top;
      let windowBottom = $(window).scrollTop() + $(window).height();
      if (windowBottom > elementTop + 50) {
        $(this).addClass('active');
      }
    });
  }
  $(window).on('scroll', revealOnScroll);
  revealOnScroll();

  // Particles.js configuration
  particlesJS('particles-js', {
    particles: {
      number: { value: 80, density: { enable: true, value_area: 800 } },
      color: { value: '#ff007f' },
      shape: { type: 'circle' },
      opacity: { value: 0.5 },
      size: { value: 3 },
      line_linked: {
        enable: true,
        distance: 150,
        color: '#ff007f',
        opacity: 0.4,
        width: 1,
      },
      move: { enable: true, speed: 2 },
    },
    interactivity: {
      detect_on: 'canvas',
      events: {
        onhover: { enable: true, mode: 'repulse' },
        onclick: { enable: true, mode: 'push' },
      },
      modes: { repulse: { distance: 100 }, push: { particles_nb: 4 } },
    },
    retina_detect: true,
  });
});
=======
$(document).ready(function () {
  // Smooth scroll
  $('nav ul li a').on('click', function (e) {
    e.preventDefault();
    var target = $(this).attr('href');
    $('html, body').animate({ scrollTop: $(target).offset().top - 70 }, 800);
  });

  // Hero Slider
  let slides = $('.slide');
  let dots = $('.dot');
  let current = 0;
  let slideInterval = setInterval(nextSlide, 5000);

  function showSlide(index) {
    slides.removeClass('active').eq(index).addClass('active');
    dots.removeClass('active').eq(index).addClass('active');
    current = index;
  }

  function nextSlide() {
    showSlide((current + 1) % slides.length);
  }
  function prevSlide() {
    showSlide((current - 1 + slides.length) % slides.length);
  }

  $('.next').click(function () {
    clearInterval(slideInterval);
    nextSlide();
    slideInterval = setInterval(nextSlide, 5000);
  });
  $('.prev').click(function () {
    clearInterval(slideInterval);
    prevSlide();
    slideInterval = setInterval(nextSlide, 5000);
  });
  $('.dot').click(function () {
    clearInterval(slideInterval);
    let index = $(this).data('slide');
    showSlide(index);
    slideInterval = setInterval(nextSlide, 5000);
  });

  // Scroll reveal animations
  function revealOnScroll() {
    $('.fade-in').each(function () {
      let elementTop = $(this).offset().top;
      let windowBottom = $(window).scrollTop() + $(window).height();
      if (windowBottom > elementTop + 50) {
        $(this).addClass('active');
      }
    });
  }
  $(window).on('scroll', revealOnScroll);
  revealOnScroll();

  // Particles.js configuration
  particlesJS('particles-js', {
    particles: {
      number: { value: 80, density: { enable: true, value_area: 800 } },
      color: { value: '#ff007f' },
      shape: { type: 'circle' },
      opacity: { value: 0.5 },
      size: { value: 3 },
      line_linked: {
        enable: true,
        distance: 150,
        color: '#ff007f',
        opacity: 0.4,
        width: 1,
      },
      move: { enable: true, speed: 2 },
    },
    interactivity: {
      detect_on: 'canvas',
      events: {
        onhover: { enable: true, mode: 'repulse' },
        onclick: { enable: true, mode: 'push' },
      },
      modes: { repulse: { distance: 100 }, push: { particles_nb: 4 } },
    },
    retina_detect: true,
  });
});
>>>>>>> b25e00981528cd0a5ca1bd0848be244287374f89
