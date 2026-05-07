(() => {
  const EDGE_TOLERANCE = 3;

  const initTopSellersCarousel = (section) => {
    const track = section.querySelector(".top-sellers__track");
    const prevButton = section.querySelector(".top-sellers__arrow--prev");
    const nextButton = section.querySelector(".top-sellers__arrow--next");
    const cards = Array.from(section.querySelectorAll(".top-sellers__card"));

    if (!track || !prevButton || !nextButton || cards.length < 2) {
      return;
    }

    const getScrollStep = () => {
      const firstCard = cards[0];

      if (!firstCard) {
        return track.clientWidth;
      }

      const style = window.getComputedStyle(track);
      const gapValue = style.columnGap || style.gap || "0";
      const gap = Number.parseFloat(gapValue) || 0;
      const cardWidth = firstCard.getBoundingClientRect().width;
      const unit = cardWidth + gap;
      const visibleCount = Math.max(1, Math.round(track.clientWidth / Math.max(unit, 1)));

      return unit * visibleCount;
    };

    const updateArrowState = () => {
      const maxScroll = track.scrollWidth - track.clientWidth;
      prevButton.disabled = track.scrollLeft <= EDGE_TOLERANCE;
      nextButton.disabled = track.scrollLeft >= maxScroll - EDGE_TOLERANCE || maxScroll <= EDGE_TOLERANCE;
    };

    const scrollByDirection = (direction) => {
      track.scrollBy({
        left: getScrollStep() * direction,
        behavior: "smooth",
      });
    };

    prevButton.addEventListener("click", () => {
      scrollByDirection(-1);
    });

    nextButton.addEventListener("click", () => {
      scrollByDirection(1);
    });

    let rafId = null;
    track.addEventListener("scroll", () => {
      if (rafId !== null) {
        return;
      }

      rafId = window.requestAnimationFrame(() => {
        updateArrowState();
        rafId = null;
      });
    });

    window.addEventListener("resize", updateArrowState);
    updateArrowState();
  };

  const boot = () => {
    document.querySelectorAll("[data-top-sellers-carousel]").forEach(initTopSellersCarousel);
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
