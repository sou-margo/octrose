// === Scroll Reveal for Advice Items ===
const adviceItems = document.querySelectorAll(".advice-item");

const revealOnScroll = () => {
  adviceItems.forEach(item => {
    const rect = item.getBoundingClientRect();
    if (rect.top < window.innerHeight - 100) {
      item.classList.add("show");
    }
  });
};

window.addEventListener("scroll", revealOnScroll);
revealOnScroll(); // Run once on load


// === Smooth Scroll To Top Button ===
const scrollBtn = document.createElement("button");
scrollBtn.innerHTML = "↑";
scrollBtn.classList.add("scroll-top");
document.body.appendChild(scrollBtn);

window.addEventListener("scroll", () => {
  if (window.scrollY > 400) {
    scrollBtn.classList.add("visible");
  } else {
    scrollBtn.classList.remove("visible");
  }
});

scrollBtn.addEventListener("click", () => {
  window.scrollTo({ top: 0, behavior: "smooth" });
});


// === Contact Form ===
const contactForm = document.querySelector(".form-section form");
if (contactForm) {
  contactForm.addEventListener("submit", e => {
    e.preventDefault();
    alert("🌸 تم إرسال رسالتك بنجاح! شكراً لتواصلك معنا 💕");
    contactForm.reset();
  });
}


// === Highlight Active Navbar Link ===
const navLinks = document.querySelectorAll(".navbar a");
navLinks.forEach(link => {
  if (link.href === window.location.href) {
    link.classList.add("active");
  }
});
