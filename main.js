// main/main.js
document.addEventListener("DOMContentLoaded", () => {
  /***** Utility safe selector *****/
  const $ = (sel) => document.querySelector(sel);
  const $$ = (sel) => Array.from(document.querySelectorAll(sel));

  /* -------- Slider (سلايدر الإحصائيات) -------- */
  const track = $("#slider-track");
  const leftBtn = document.querySelector(".left-btn");
  const rightBtn = document.querySelector(".right-btn");
  let index = 0;
  let totalCards = 0;
  let cardWidth = 320; // افتراضي احتياطي
  let visibleCards = 1;
  let autoSlideInterval = null;

  function recalcSlider() {
    if (!track) return;
    const cards = $$(".cards");
    totalCards = cards.length;
    if (cards.length > 0) {
      // حساب عرض البطاقة فعلياً (يشمل margin الأيمن)
      const rect = cards[0].getBoundingClientRect();
      const style = window.getComputedStyle(cards[0]);
      const marginRight = parseFloat(style.marginRight) || 0;
      const marginLeft = parseFloat(style.marginLeft) || 0;
      cardWidth = rect.width + marginLeft + marginRight;
    }
    const containerWidth = track.parentElement ? track.parentElement.clientWidth : window.innerWidth;
    visibleCards = Math.max(1, Math.floor(containerWidth / cardWidth));
    // Adjust index if overflow
    if (index > Math.max(0, totalCards - visibleCards)) {
      index = Math.max(0, totalCards - visibleCards);
      applyTransform();
    }
  }

  function applyTransform() {
    if (!track) return;
    const maxShift = Math.max(0, index * cardWidth);
    track.style.transform = `translateX(-${maxShift}px)`;
  }

  // Arrow handlers (safeguarded)
  if (rightBtn) {
    rightBtn.addEventListener("click", () => {
      if (index < totalCards - visibleCards) {
        index++;
        applyTransform();
        restartAutoSlide();
      }
    });
  }
  if (leftBtn) {
    leftBtn.addEventListener("click", () => {
      if (index > 0) {
        index--;
        applyTransform();
        restartAutoSlide();
      }
    });
  }

  // Auto slide with pause on hover
  function startAutoSlide() {
    stopAutoSlide();
    autoSlideInterval = setInterval(() => {
      if (totalCards <= visibleCards) return;
      index = (index + 1) % Math.max(1, totalCards - visibleCards + 1);
      applyTransform();
    }, 3000);
  }
  function stopAutoSlide() {
    if (autoSlideInterval) {
      clearInterval(autoSlideInterval);
      autoSlideInterval = null;
    }
  }
  function restartAutoSlide() {
    stopAutoSlide();
    startAutoSlide();
  }

  if (track) {
    // pause when hovering slider area
    track.addEventListener("mouseenter", stopAutoSlide);
    track.addEventListener("mouseleave", startAutoSlide);
  }

  // Recalc on load and resize
  window.addEventListener("resize", () => {
    recalcSlider();
    applyTransform();
  });

  // Initial calc and start
  recalcSlider();
  applyTransform();
  startAutoSlide();

  /* -------- Scroll to stats when "اقرأ المزيد" clicked -------- */
  const readMore = document.querySelector(".hero-text h3");
  const statsSection = document.querySelector(".space");
  if (readMore && statsSection) {
    readMore.style.cursor = "pointer";
    readMore.addEventListener("click", () => {
      statsSection.scrollIntoView({ behavior: "smooth" });
    });
  }

  /* -------- Scroll To Top button -------- */
  const scrollBtn = document.getElementById("scrollTopBtn");
  if (scrollBtn) {
    window.addEventListener("scroll", () => {
      scrollBtn.style.display = window.scrollY > 300 ? "block" : "none";
    });
    scrollBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  /* -------- Simple form validation (إن وُجد) -------- */
  const form = document.querySelector("form");
  if (form) {
    form.addEventListener("submit", (e) => {
      // If your form has action="" and no backend, prevent default
      e.preventDefault();
      const name = document.getElementById("name") ? document.getElementById("name").value.trim() : "";
      const email = document.getElementById("email") ? document.getElementById("email").value.trim() : "";
      const story = document.getElementById("story") ? document.getElementById("story").value.trim() : "";
      if (!name || !email || !story) {
        alert("من فضلك املئي جميع الحقول قبل الإرسال 🌸");
        return;
      }
      // هنا يمكنك إرسال البيانات عبر fetch إذا أردت
      alert("شكرًا لمشاركتك 💕");
      form.reset();
    });
  }

  /* -------- Typing effect for hero subtitle (إن وُجد) -------- */
  const heroSubtitle = document.querySelector(".hero-text h2");
  if (heroSubtitle) {
    const originalText = heroSubtitle.textContent.trim();
    heroSubtitle.textContent = "";
    let ti = 0;
    const speed = 80; // ms per character
    (function typeChar() {
      if (ti < originalText.length) {
        heroSubtitle.textContent += originalText.charAt(ti);
        ti++;
        setTimeout(typeChar, speed);
      }
    })();
  }

  /* -------- Floating ribbons/particles on canvas (اختياري) -------- */
  const canvas = document.getElementById("ribbons");
  if (canvas && canvas.getContext) {
    const ctx = canvas.getContext("2d");
    function resizeCanvas() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    }
    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();

    const ribbons = Array.from({ length: 18 }, () => ({
      x: Math.random() * canvas.width,
      y: Math.random() * canvas.height,
      r: Math.random() * 25 + 8,
      dx: Math.random() * 0.8 - 0.4,
      dy: Math.random() * 0.6 + 0.2,
      alpha: Math.random() * 0.4 + 0.08
    }));

    function draw() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ribbons.forEach(r => {
        ctx.beginPath();
        ctx.arc(r.x, r.y, r.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(210,75,151, ${r.alpha})`; // rgba pinkish
        ctx.fill();
        r.y += r.dy;
        r.x += r.dx;
        if (r.y - r.r > canvas.height) r.y = -r.r;
        if (r.x - r.r > canvas.width) r.x = -r.r;
        if (r.x + r.r < 0) r.x = canvas.width + r.r;
      });
      requestAnimationFrame(draw);
    }
    draw();
  }

  /* -------- Safety: Log if important elements missing (helps debugging) -------- */
  const missing = [];
  if (!track) missing.push("slider-track");
  if (!leftBtn) missing.push("left-btn");
  if (!rightBtn) missing.push("right-btn");
  if (!document.querySelector(".cards")) missing.push(".cards (no cards found)");
  if (missing.length) {
    console.info("ملاحظة: بعض العناصر غير موجودة في الصفحة:", missing.join(", "));
  }
  
});
