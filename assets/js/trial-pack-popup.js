(() => {
  const storageKey = "deepwebstudioTrialPopupDismissed";
  const openClass = "is-open";
  const bodyOpenClass = "dws-trial-popup-open";

  const getDelay = (root) => {
    const rawDelay = Number.parseInt(root.dataset.delayMs || "4000", 10);
    if (!Number.isFinite(rawDelay) || rawDelay < 0) {
      return 4000;
    }

    return Math.min(rawDelay, 15000);
  };

  const hasDismissedInSession = () => {
    try {
      return window.sessionStorage.getItem(storageKey) === "1";
    } catch (error) {
      return false;
    }
  };

  const markDismissedInSession = () => {
    try {
      window.sessionStorage.setItem(storageKey, "1");
    } catch (error) {
      // Ignore storage failures and keep popup functional.
    }
  };

  const initTrialPopup = () => {
    const root = document.querySelector("[data-trial-popup-root]");
    if (!root || hasDismissedInSession()) {
      return;
    }

    const overlay = root.querySelector(".trial-pack-popup__overlay");
    const closeButtons = root.querySelectorAll("[data-trial-popup-close]");
    const cta = root.querySelector(".trial-pack-popup__cta");

    if (!overlay || closeButtons.length < 1) {
      return;
    }

    let openTimer = null;
    let hideTimer = null;

    const openPopup = () => {
      root.hidden = false;
      document.body.classList.add(bodyOpenClass);

      window.requestAnimationFrame(() => {
        root.classList.add(openClass);
      });
    };

    const closePopup = () => {
      markDismissedInSession();
      root.classList.remove(openClass);
      document.body.classList.remove(bodyOpenClass);

      if (hideTimer) {
        window.clearTimeout(hideTimer);
      }

      hideTimer = window.setTimeout(() => {
        root.hidden = true;
      }, 240);
    };

    closeButtons.forEach((button) => {
      button.addEventListener("click", closePopup);
    });

    root.addEventListener("click", (event) => {
      if (event.target === overlay) {
        closePopup();
      }
    });

    if (cta) {
      cta.addEventListener("click", () => {
        markDismissedInSession();
      });
    }

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && root.classList.contains(openClass)) {
        closePopup();
      }
    });

    openTimer = window.setTimeout(openPopup, getDelay(root));

    window.addEventListener("beforeunload", () => {
      if (openTimer) {
        window.clearTimeout(openTimer);
        openTimer = null;
      }

      if (hideTimer) {
        window.clearTimeout(hideTimer);
        hideTimer = null;
      }
    });
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initTrialPopup);
  } else {
    initTrialPopup();
  }
})();
