(() => {
  const MOBILE_MEDIA_QUERY = "(max-width: 1024px)";

  const initHeaderMenu = () => {
    const header = document.querySelector(".luxury-header");
    const toggle = document.querySelector("[data-header-menu-toggle]");
    const panel = document.querySelector("[data-header-menu-panel]");
    const overlay = document.querySelector("[data-header-menu-overlay]");

    if (!header || !toggle || !panel || !overlay) {
      return;
    }

    const mediaQuery = window.matchMedia(MOBILE_MEDIA_QUERY);

    const applyMobileClosedState = () => {
      header.classList.remove("is-menu-open");
      document.body.classList.remove("deepwebstudio-menu-open");
      toggle.setAttribute("aria-expanded", "false");
      panel.setAttribute("aria-hidden", "true");
      overlay.hidden = true;
    };

    const applyMobileOpenState = () => {
      header.classList.add("is-menu-open");
      document.body.classList.add("deepwebstudio-menu-open");
      toggle.setAttribute("aria-expanded", "true");
      panel.setAttribute("aria-hidden", "false");
      overlay.hidden = false;
    };

    const applyDesktopState = () => {
      header.classList.remove("is-menu-open");
      document.body.classList.remove("deepwebstudio-menu-open");
      toggle.setAttribute("aria-expanded", "false");
      panel.removeAttribute("aria-hidden");
      overlay.hidden = true;
    };

    const closeMenu = () => {
      if (!mediaQuery.matches) {
        applyDesktopState();
        return;
      }

      applyMobileClosedState();
    };

    const openMenu = () => {
      if (!mediaQuery.matches) {
        return;
      }

      applyMobileOpenState();
    };

    const syncViewportState = () => {
      if (mediaQuery.matches) {
        applyMobileClosedState();
      } else {
        applyDesktopState();
      }
    };

    toggle.addEventListener("click", () => {
      if (!mediaQuery.matches) {
        return;
      }

      if (header.classList.contains("is-menu-open")) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    overlay.addEventListener("click", () => {
      closeMenu();
    });

    panel.addEventListener("click", (event) => {
      const target = event.target;
      if (!(target instanceof Element)) {
        return;
      }

      if (target.closest(".luxury-header__menu-links a")) {
        closeMenu();
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape" || !header.classList.contains("is-menu-open")) {
        return;
      }

      closeMenu();
      toggle.focus();
    });

    if (typeof mediaQuery.addEventListener === "function") {
      mediaQuery.addEventListener("change", syncViewportState);
    } else if (typeof mediaQuery.addListener === "function") {
      mediaQuery.addListener(syncViewportState);
    }

    syncViewportState();
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initHeaderMenu);
  } else {
    initHeaderMenu();
  }
})();
