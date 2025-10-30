// Wait until page is loaded
document.addEventListener("DOMContentLoaded", function() {
  // Highlight current navbar link
  const currentLocation = window.location.href;
  const navLinks = document.querySelectorAll(".navbar a");

  navLinks.forEach(link => {
    if (link.href === currentLocation) {
      link.classList.add("active");
    }
  });

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function(e) {
      e.preventDefault();
      document.querySelector(this.getAttribute("href")).scrollIntoView({
        behavior: "smooth"
      });
    });
  });

  // Scroll animation for cards
  const cards = document.querySelectorAll(".card");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add("visible");
    });
  }, { threshold: 0.3 });

  cards.forEach(card => observer.observe(card));
});
