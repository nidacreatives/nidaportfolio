// Smooth Scroll for Navigation
const navLinks = document.querySelectorAll('a[href^="#"]');
navLinks.forEach((link) => {
  link.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) target.scrollIntoView({ behavior: 'smooth' });
  });
});

// Contact Form Validation
const contactForm = document.querySelector('form');
if (contactForm) {
  contactForm.addEventListener('submit', function (e) {
    const name = contactForm.querySelector('input[type="text"]').value.trim();
    const email = contactForm.querySelector('input[type="email"]').value.trim();
    const message = contactForm.querySelector('textarea').value.trim();

    if (!name || !email || !message) {
      alert('Please fill in all fields!');
      e.preventDefault();
      return false;
    }

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!emailPattern.test(email)) {
      alert('Please enter a valid email address!');
      e.preventDefault();
      return false;
    }
  });
}

// Portfolio Hover Effect
const portfolioImages = document.querySelectorAll('.projects img');
portfolioImages.forEach((img) => {
  img.addEventListener('mouseenter', () => {
    img.style.transform = 'scale(1.05)';
    img.style.transition = 'all 0.3s ease';
  });
  img.addEventListener('mouseleave', () => {
    img.style.transform = 'scale(1)';
  });
});

// Scroll Animation for Sections
const sections = document.querySelectorAll('section');
window.addEventListener('scroll', () => {
  const scrollPos = window.scrollY + window.innerHeight * 0.8;
  sections.forEach((section) => {
    if (scrollPos > section.offsetTop) {
      section.style.opacity = 1;
      section.style.transform = 'translateY(0)';
    } else {
      section.style.opacity = 0;
      section.style.transform = 'translateY(50px)';
    }
  });
});

// Initialize sections on page load
sections.forEach((section) => {
  section.style.opacity = 0;
  section.style.transform = 'translateY(50px)';
});
