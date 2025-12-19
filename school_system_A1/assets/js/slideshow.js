document.addEventListener("DOMContentLoaded", () => {
  // Slideshow
  const wrap = document.querySelector("[data-slideshow]");
  if (wrap) {
    const slides = Array.from(wrap.querySelectorAll(".slide"));
    const dots = Array.from(wrap.querySelectorAll(".dot"));
    const prev = wrap.querySelector("[data-prev]");
    const next = wrap.querySelector("[data-next]");

    let i = 0;

    const show = (idx) => {
      i = (idx + slides.length) % slides.length;
      slides.forEach((s, n) => s.classList.toggle("active", n === i));
      dots.forEach((d, n) => d.classList.toggle("active", n === i));
    };

    const goNext = () => show(i + 1);
    const goPrev = () => show(i - 1);

    if (next) next.addEventListener("click", goNext);
    if (prev) prev.addEventListener("click", goPrev);
    dots.forEach((d, n) => d.addEventListener("click", () => show(n)));

    show(0);

    // autoplay every 2 seconds
    let timer = setInterval(goNext, 2000);

    wrap.addEventListener("mouseenter", () => clearInterval(timer));
    wrap.addEventListener("mouseleave", () => timer = setInterval(goNext, 2000));
  }

  // Quote shuffle
  const q = document.querySelector("[data-quote]");
  if (q) {
    const quotes = [
      "“Soft organisation is still organisation.”",
      "“Small steps every day create big results.”",
      "“Be kind. Be curious. Be consistent.”",
      "“Learn bravely, grow gently.”",
      "“Discipline, but make it pastel.”"
    ];
    q.addEventListener("click", () => {
      q.textContent = quotes[Math.floor(Math.random() * quotes.length)];
    });
  }
});
