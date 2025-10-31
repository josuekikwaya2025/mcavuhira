// Scroll vers une section avec effet visuel rouge
function scrollToSection(id) {
  const section = document.getElementById(id);
  if (section) {
    section.scrollIntoView({ behavior: 'smooth' });
    section.classList.add('highlight-red');
    setTimeout(() => {
      section.classList.remove('highlight-red');
    }, 1500);
  }
}

// Menu responsive (hamburger)
function toggleMenu() {
  const menu = document.getElementById('menu-list');
  menu.classList.toggle('active');
}

// Animation d’apparition des sections au scroll
const animatedSections = document.querySelectorAll('section');

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
    }
  });
}, {
  threshold: 0.2
});

animatedSections.forEach(section => {
  observer.observe(section);
});


