// === Fade In Animation for Cards ===
const cards = document.querySelectorAll(".card");

const revealCards = () => {
  cards.forEach(card => {
    const rect = card.getBoundingClientRect();
    if (rect.top < window.innerHeight - 100) {
      card.classList.add("show");
    }
  });
};

window.addEventListener("scroll", revealCards);
revealCards(); // run once

// === Like Button Toggle ===
const likeButtons = document.querySelectorAll(".btn .icon");

likeButtons.forEach(icon => {
  icon.addEventListener("click", (e) => {
    const btn = e.target.closest(".btn");
    btn.classList.toggle("liked");
    if (btn.classList.contains("liked")) {
      btn.querySelector(".icon").textContent = "💖";
    } else {
      btn.querySelector(".icon").textContent = "❤";
    }
  });
});

// === Scroll To Top Button ===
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

// === Footer Form Submission ===
