(function () {
  const slider = document.querySelector("[data-daiko-slider]");
  if (!slider) return;
  const slides = Array.from(slider.querySelectorAll("[data-daiko-slide]"));
  const dots = Array.from(slider.querySelectorAll("[data-daiko-dot]"));
  const prevBtn = slider.querySelector("[data-daiko-prev]");
  const nextBtn = slider.querySelector("[data-daiko-next]");
  if (slides.length < 2) return;

  let current = 0;
  let timer = null;

  function show(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle("is-active", i === current));
    dots.forEach((d, i) => d.classList.toggle("is-active", i === current));
  }

  function startAuto() {
    stopAuto();
    timer = setInterval(() => show(current + 1), 6500);
  }
  function stopAuto() {
    if (timer) clearInterval(timer);
    timer = null;
  }

  if (prevBtn) prevBtn.addEventListener("click", () => { show(current - 1); startAuto(); });
  if (nextBtn) nextBtn.addEventListener("click", () => { show(current + 1); startAuto(); });
  dots.forEach((d) => {
    d.addEventListener("click", () => {
      show(parseInt(d.dataset.daikoDot || "0", 10));
      startAuto();
    });
  });

  slider.addEventListener("mouseenter", stopAuto);
  slider.addEventListener("mouseleave", startAuto);
  startAuto();
})();
