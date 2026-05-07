(() => {
  const DEFAULT_AUTOPLAY_MS = 5000;

  const createPaginationDot = (index) => {
    const button = document.createElement("button");
    button.type = "button";
    button.className = "hero-slider__dot";
    button.setAttribute("aria-label", `Go to slide ${index + 1}`);
    button.innerHTML = `
      <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false">
        <circle class="hero-slider__dot-outline" cx="10" cy="10" r="7"></circle>
        <circle class="hero-slider__dot-progress" cx="10" cy="10" r="7"></circle>
      </svg>
    `;

    return button;
  };

  const initSlider = (slider) => {
    const slides = Array.from(slider.querySelectorAll(".hero-slider__slide"));
    const pagination = slider.querySelector(".hero-slider__pagination");

    if (!pagination || slides.length < 2) {
      return;
    }

    const configuredMs = Number.parseInt(slider.dataset.autoplay || "", 10);
    const autoplayMs =
      Number.isFinite(configuredMs) && configuredMs > 0 ? configuredMs : DEFAULT_AUTOPLAY_MS;

    const dots = slides.map((_, index) => {
      const dot = createPaginationDot(index);
      pagination.appendChild(dot);
      return dot;
    });

    let activeIndex = 0;
    let timerId = null;

    const setProgressAnimation = (dot, isActive) => {
      const progress = dot.querySelector(".hero-slider__dot-progress");

      if (!progress) {
        return;
      }

      progress.style.animation = "none";

      if (!isActive) {
        return;
      }

      void progress.getBoundingClientRect();
      progress.style.animation = `hero-dot-progress ${autoplayMs}ms linear forwards`;
    };

    const setActiveSlide = (nextIndex) => {
      activeIndex = (nextIndex + slides.length) % slides.length;

      slides.forEach((slide, index) => {
        const isActive = index === activeIndex;
        slide.classList.toggle("is-active", isActive);
        slide.setAttribute("aria-hidden", isActive ? "false" : "true");
      });

      dots.forEach((dot, index) => {
        const isActive = index === activeIndex;
        dot.classList.toggle("is-active", isActive);
        dot.setAttribute("aria-current", isActive ? "true" : "false");
        setProgressAnimation(dot, isActive);
      });
    };

    const queueNextSlide = () => {
      window.clearTimeout(timerId);
      timerId = window.setTimeout(() => {
        setActiveSlide(activeIndex + 1);
        queueNextSlide();
      }, autoplayMs);
    };

    dots.forEach((dot, index) => {
      dot.addEventListener("click", () => {
        setActiveSlide(index);
        queueNextSlide();
      });
    });

    setActiveSlide(0);
    queueNextSlide();
  };

  const boot = () => {
    document.querySelectorAll(".hero-slider").forEach(initSlider);
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
