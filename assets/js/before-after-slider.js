(() => {
  const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

  const initBeforeAfterSlider = (root) => {
    const beforeLayer = root.querySelector("[data-before-layer]");
    const handle = root.querySelector("[data-handle]");

    if (!beforeLayer || !handle) {
      return;
    }

    let position = 50;
    let dragging = false;
    let activePointerId = null;

    const setPosition = (nextPosition) => {
      position = clamp(nextPosition, 0, 100);
      beforeLayer.style.clipPath = `inset(0 ${100 - position}% 0 0)`;
      handle.style.left = `${position}%`;
      handle.setAttribute("aria-valuenow", Math.round(position).toString());
    };

    const setPositionFromClientX = (clientX) => {
      const bounds = root.getBoundingClientRect();
      const percent = ((clientX - bounds.left) / bounds.width) * 100;
      setPosition(percent);
    };

    const endDrag = () => {
      dragging = false;
      activePointerId = null;
    };

    root.addEventListener("pointerdown", (event) => {
      dragging = true;
      activePointerId = event.pointerId;
      root.setPointerCapture(activePointerId);
      setPositionFromClientX(event.clientX);
    });

    root.addEventListener("pointermove", (event) => {
      if (!dragging || event.pointerId !== activePointerId) {
        return;
      }

      setPositionFromClientX(event.clientX);
    });

    root.addEventListener("pointerup", (event) => {
      if (event.pointerId !== activePointerId) {
        return;
      }

      if (root.hasPointerCapture(activePointerId)) {
        root.releasePointerCapture(activePointerId);
      }

      endDrag();
    });

    root.addEventListener("pointercancel", endDrag);

    handle.addEventListener("keydown", (event) => {
      const step = event.shiftKey ? 10 : 3;

      if (event.key === "ArrowLeft") {
        event.preventDefault();
        setPosition(position - step);
      } else if (event.key === "ArrowRight") {
        event.preventDefault();
        setPosition(position + step);
      } else if (event.key === "Home") {
        event.preventDefault();
        setPosition(0);
      } else if (event.key === "End") {
        event.preventDefault();
        setPosition(100);
      }
    });

    setPosition(position);
  };

  const boot = () => {
    document.querySelectorAll("[data-before-after]").forEach(initBeforeAfterSlider);
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
