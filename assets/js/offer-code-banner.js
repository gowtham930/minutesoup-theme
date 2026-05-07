(() => {
  const formatTimeLeft = (milliseconds) => {
    const totalMinutes = Math.max(0, Math.floor(milliseconds / 60000));
    const days = Math.floor(totalMinutes / (60 * 24));
    const hours = Math.floor((totalMinutes % (60 * 24)) / 60);
    const minutes = totalMinutes % 60;

    if (days > 0) {
      return `${days}d ${hours}h ${minutes}m left`;
    }

    if (hours > 0) {
      return `${hours}h ${minutes}m left`;
    }

    return `${minutes}m left`;
  };

  const fallbackCopy = (value) => {
    const textArea = document.createElement("textarea");
    textArea.value = value;
    textArea.setAttribute("readonly", "readonly");
    textArea.style.position = "fixed";
    textArea.style.opacity = "0";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    let wasCopied = false;

    try {
      wasCopied = document.execCommand("copy");
    } catch (error) {
      wasCopied = false;
    }

    document.body.removeChild(textArea);
    return wasCopied;
  };

  const initCountdown = (banner) => {
    const countdownElement = banner.querySelector("[data-offer-countdown]");
    if (!countdownElement) {
      return;
    }

    const expiryRaw = countdownElement.dataset.expiry || "";
    const expiryTime = new Date(expiryRaw).getTime();

    if (!Number.isFinite(expiryTime)) {
      return;
    }

    const urgencyWindowMs = 48 * 60 * 60 * 1000;

    const updateCountdown = () => {
      const remainingMs = expiryTime - Date.now();

      if (remainingMs <= 0) {
        countdownElement.textContent = "Offer ends today. Redeem your code now.";
        banner.classList.add("offer-code-banner--ending");
        return;
      }

      countdownElement.textContent = `Ends in ${formatTimeLeft(remainingMs)}`;
      banner.classList.toggle("offer-code-banner--ending", remainingMs <= urgencyWindowMs);
    };

    updateCountdown();
    window.setInterval(updateCountdown, 30000);
  };

  const initCopyButton = (banner) => {
    const copyButton = banner.querySelector("[data-offer-copy-button]");
    const codeElement = banner.querySelector("[data-offer-code-value]");
    const statusElement = banner.querySelector("[data-offer-copy-status]");

    if (!copyButton || !codeElement || !statusElement) {
      return;
    }

    const defaultButtonLabel = copyButton.textContent;

    const setStatus = (message, isError = false) => {
      statusElement.textContent = message;
      statusElement.classList.toggle("is-error", isError);
    };

    copyButton.addEventListener("click", async () => {
      const offerCode = (codeElement.textContent || "").trim();
      if (!offerCode) {
        setStatus("Coupon unavailable. Please refresh and try again.", true);
        return;
      }

      let copied = false;

      if (navigator.clipboard && typeof navigator.clipboard.writeText === "function") {
        try {
          await navigator.clipboard.writeText(offerCode);
          copied = true;
        } catch (error) {
          copied = fallbackCopy(offerCode);
        }
      } else {
        copied = fallbackCopy(offerCode);
      }

      if (!copied) {
        setStatus("Copy failed. Select the code manually and copy it.", true);
        return;
      }

      copyButton.textContent = "Copied";
      copyButton.classList.add("is-copied");
      setStatus("Code copied. Paste it at checkout to claim the offer.");

      window.setTimeout(() => {
        copyButton.textContent = defaultButtonLabel;
        copyButton.classList.remove("is-copied");
      }, 1800);
    });
  };

  const initOfferBanner = (banner) => {
    initCountdown(banner);
    initCopyButton(banner);
  };

  const boot = () => {
    document.querySelectorAll(".offer-code-banner").forEach(initOfferBanner);
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
