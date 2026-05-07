(() => {
  const DEFAULT_PRODUCT_URL = "/product/";

  const initProductCardNavigation = () => {
    const cardSelector = ".top-sellers__card, .shop-product, .story-bestsellers__card";
    const cards = Array.from(document.querySelectorAll(cardSelector));
    const interactiveSelector = "a, button, input, select, textarea, [role=\"button\"], [role=\"link\"]";

    if (!cards.length) {
      return;
    }

    const navigateToProduct = (card) => {
      const url = card.dataset.productUrl || DEFAULT_PRODUCT_URL;
      window.location.assign(url);
    };

    cards.forEach((card) => {
      if (!card.dataset.productUrl) {
        card.dataset.productUrl = DEFAULT_PRODUCT_URL;
      }

      card.setAttribute("role", "link");
      card.setAttribute("tabindex", "0");

      card.addEventListener("click", (event) => {
        const target = event.target;
        if (target instanceof Element && target !== card && target.closest(interactiveSelector)) {
          return;
        }

        navigateToProduct(card);
      });

      card.addEventListener("keydown", (event) => {
        if (event.key !== "Enter" && event.key !== " ") {
          return;
        }

        const target = event.target;
        if (target instanceof Element && target !== card && target.closest(interactiveSelector)) {
          return;
        }

        event.preventDefault();
        navigateToProduct(card);
      });
    });

    const actionButtons = document.querySelectorAll(".shop-product__button");
    actionButtons.forEach((button) => {
      button.addEventListener("click", (event) => {
        const card = button.closest(cardSelector);
        if (!card) {
          return;
        }

        event.preventDefault();
        event.stopPropagation();

        

        navigateToProduct(card);
      });
    });
  };

  const initBlogCardNavigation = () => {
    const cards = Array.from(document.querySelectorAll(".blog-post-card"));

    if (!cards.length) {
      return;
    }

    const interactiveSelector = "a, button, input, select, textarea, [role=\"button\"], [role=\"link\"]";

    cards.forEach((card) => {
      const link = card.querySelector(".blog-post-card__title a, .blog-post-card__link, .blog-post-card__media");
      const url = link ? link.getAttribute("href") : "";

      if (!url) {
        return;
      }

      card.setAttribute("role", "link");
      card.setAttribute("tabindex", "0");

      const navigateToPost = () => {
        window.location.assign(url);
      };

      card.addEventListener("click", (event) => {
        const target = event.target;

        if (target instanceof Element && target.closest(interactiveSelector)) {
          return;
        }

        navigateToPost();
      });

      card.addEventListener("keydown", (event) => {
        if (event.key !== "Enter" && event.key !== " ") {
          return;
        }

        const target = event.target;
        if (target instanceof Element && target !== card && target.closest(interactiveSelector)) {
          return;
        }

        event.preventDefault();
        navigateToPost();
      });
    });
  };

  const initProductGallery = () => {
    document.querySelectorAll("[data-product-gallery]").forEach((gallery) => {
      // Guard against injected formatting tags that break thumbnail spacing.
      gallery.querySelectorAll("br").forEach((lineBreak) => lineBreak.remove());

      const mainImage = gallery.querySelector("[data-product-main-image]");
      const thumbs = Array.from(gallery.querySelectorAll("[data-product-thumb]"));

      if (!mainImage || !thumbs.length) {
        return;
      }

      const setActiveThumb = (activeThumb) => {
        thumbs.forEach((thumb) => {
          const isActive = thumb === activeThumb;
          thumb.classList.toggle("is-active", isActive);
          thumb.setAttribute("aria-current", isActive ? "true" : "false");
        });
      };

      thumbs.forEach((thumb) => {
        thumb.addEventListener("click", () => {
          const nextSrc = thumb.dataset.image;
          const nextAlt = thumb.dataset.alt;

          if (nextSrc) {
            mainImage.src = nextSrc;
          }

          if (nextAlt) {
            mainImage.alt = nextAlt;
          }

          setActiveThumb(thumb);
        });
      });
    });
  };

  const initQuantityControls = () => {
    document.querySelectorAll("[data-quantity-control]").forEach((control) => {
      const decrement = control.querySelector("[data-qty-decrement]");
      const increment = control.querySelector("[data-qty-increment]");
      const input = control.querySelector("[data-qty-input]");

      if (!decrement || !increment || !input) {
        return;
      }

      const min = Number.parseInt(input.min || "1", 10) || 1;

      const normalize = (value) => {
        if (!Number.isFinite(value)) {
          return min;
        }

        return Math.max(min, Math.floor(value));
      };

      const setValue = (nextValue) => {
        input.value = String(normalize(nextValue));
      };

      decrement.addEventListener("click", () => {
        const current = Number.parseInt(input.value || "", 10);
        setValue(current - 1);
      });

      increment.addEventListener("click", () => {
        const current = Number.parseInt(input.value || "", 10);
        setValue(current + 1);
      });

      input.addEventListener("change", () => {
        const parsed = Number.parseInt(input.value || "", 10);
        setValue(parsed);
      });
    });
  };

  const initShopFilters = () => {
    const filterRoot = document.querySelector("[data-shop-filters]");
    const productGrid = document.querySelector("[data-shop-grid]");
    const sortSelect = document.querySelector('select[name="shop_sort"]');

    if (!filterRoot || !productGrid) {
      return;
    }

    // Guard against auto-injected formatting tags (<p>/<br>) that can create phantom grid gaps.
    const sanitizeShopGridMarkup = () => {
      productGrid.querySelectorAll(":scope > p").forEach((paragraph) => {
        paragraph.remove();
      });

      productGrid.querySelectorAll(".shop-product br").forEach((lineBreak) => {
        lineBreak.remove();
      });

      productGrid.querySelectorAll(".shop-product > p").forEach((paragraph) => {
        const directButton = paragraph.querySelector(":scope > .shop-product__button");

        if (directButton) {
          const actions = document.createElement("div");
          actions.className = "shop-product__actions";
          paragraph.replaceWith(actions);
          actions.appendChild(directButton);
          return;
        }

        if (!paragraph.textContent.trim() && paragraph.children.length === 0) {
          paragraph.remove();
        }
      });

      productGrid.querySelectorAll(".shop-product__rating > p").forEach((paragraph) => {
        if (!paragraph.textContent.trim() && paragraph.children.length === 0) {
          paragraph.remove();
        }
      });
    };

    sanitizeShopGridMarkup();

    const products = Array.from(productGrid.querySelectorAll(".shop-product"));
    const countNode = document.querySelector(".shop-products__count");
    const emptyState = document.querySelector("[data-shop-empty]");
    const filters = Array.from(filterRoot.querySelectorAll("input[type=\"checkbox\"]"));
    const clearFiltersButton = filterRoot.querySelector("[data-shop-clear-filters]");
    const searchInput = filterRoot.querySelector("[data-shop-search]");
    const priceSlider = filterRoot.querySelector("[data-price-slider]");
    const priceRangeNode = filterRoot.querySelector("[data-price-range]");
    const priceMinInput = filterRoot.querySelector("[data-price-min]");
    const priceMaxInput = filterRoot.querySelector("[data-price-max]");
    const priceMinLabel = filterRoot.querySelector("[data-price-min-label]");
    const priceMaxLabel = filterRoot.querySelector("[data-price-max-label]");
    const originalOrderByElement = new Map(products.map((product, index) => [product, index]));
    const validSortValues = new Set(["featured", "price-low-high", "price-high-low", "latest"]);

    if (!products.length) {
      return;
    }

    const parseNumber = (value) => {
      const parsed = Number.parseFloat(String(value || "0"));
      return Number.isFinite(parsed) ? parsed : 0;
    };

    const formatCurrency = (value) => {
      const numeric = parseNumber(value);
      if (window.Intl && typeof window.Intl.NumberFormat === "function") {
        return new Intl.NumberFormat("en-IN", {
          style: "currency",
          currency: "INR",
          minimumFractionDigits: 0,
          maximumFractionDigits: 0,
        }).format(numeric);
      }

      return `\u20B9${Math.round(numeric)}`;
    };

    const normalizeText = (value) =>
      String(value || "")
        .toLowerCase()
        .replace(/\s+/g, " ")
        .trim();

    const catalogPrices = products
      .map((product) => parseNumber(product.dataset.price))
      .filter((price) => Number.isFinite(price));
    const catalogMinPrice = catalogPrices.length ? Math.floor(Math.min(...catalogPrices)) : 0;
    const catalogMaxPrice = catalogPrices.length ? Math.ceil(Math.max(...catalogPrices)) : catalogMinPrice;
    // Use a precise step so exact boundary values (e.g. 299) are always reachable.
    const sliderStep = 1;

    const syncPriceUrl = () => {
      if (!priceMinInput || !priceMaxInput || !window.history || typeof window.history.replaceState !== "function") {
        return;
      }

      const url = new URL(window.location.href);
      const minValue = parseNumber(priceMinInput.value);
      const maxValue = parseNumber(priceMaxInput.value);

      if (minValue > catalogMinPrice) {
        url.searchParams.set("min_price", String(minValue));
      } else {
        url.searchParams.delete("min_price");
      }

      if (maxValue < catalogMaxPrice) {
        url.searchParams.set("max_price", String(maxValue));
      } else {
        url.searchParams.delete("max_price");
      }

      window.history.replaceState({}, document.title, `${url.pathname}${url.search}${url.hash}`);
    };

    const syncSearchUrl = () => {
      if (!searchInput || !window.history || typeof window.history.replaceState !== "function") {
        return;
      }

      const url = new URL(window.location.href);
      const term = normalizeText(searchInput.value);

      if (term) {
        url.searchParams.set("shop_search", term);
      } else {
        url.searchParams.delete("shop_search");
      }

      window.history.replaceState({}, document.title, `${url.pathname}${url.search}${url.hash}`);
    };

    const updatePriceSliderUi = () => {
      if (!priceSlider || !priceMinInput || !priceMaxInput) {
        return;
      }

      const minValue = parseNumber(priceMinInput.value);
      const maxValue = parseNumber(priceMaxInput.value);
      const span = Math.max(catalogMaxPrice - catalogMinPrice, 1);
      const minRatio = Math.min(Math.max((minValue - catalogMinPrice) / span, 0), 1);
      const maxRatio = Math.min(Math.max((maxValue - catalogMinPrice) / span, 0), 1);

      const sliderTrack = priceSlider.querySelector(".shop-price-slider__track");
      const priceSliderStyles = window.getComputedStyle(priceSlider);
      const sliderGutter = Number.parseFloat(priceSliderStyles.getPropertyValue("--price-slider-gutter")) || 0;
      const trackWidth = sliderTrack ? sliderTrack.clientWidth : 0;
      const usableTrackWidth = Math.max(trackWidth - sliderGutter * 2, 1);
      const minX = sliderGutter + minRatio * usableTrackWidth;
      const maxX = sliderGutter + maxRatio * usableTrackWidth;

      if (priceRangeNode) {
        priceRangeNode.style.left = `${minX}px`;
        priceRangeNode.style.width = `${Math.max(maxX - minX, 0)}px`;
      }

      priceSlider.style.setProperty("--price-min-x", `${minX}px`);
      priceSlider.style.setProperty("--price-max-x", `${maxX}px`);
      priceSlider.classList.toggle("is-overlap", maxX - minX < 88);
      priceSlider.classList.toggle("is-min-edge", minRatio < 0.08);
      priceSlider.classList.toggle("is-max-edge", maxRatio > 0.92);

      if (priceMinLabel) {
        priceMinLabel.textContent = formatCurrency(minValue);
      }

      if (priceMaxLabel) {
        priceMaxLabel.textContent = formatCurrency(maxValue);
      }
    };

    const clampPriceRange = (source) => {
      if (!priceMinInput || !priceMaxInput) {
        return;
      }

      let minValue = parseNumber(priceMinInput.value);
      let maxValue = parseNumber(priceMaxInput.value);

      minValue = Math.max(catalogMinPrice, Math.min(minValue, catalogMaxPrice));
      maxValue = Math.max(catalogMinPrice, Math.min(maxValue, catalogMaxPrice));

      if (minValue > maxValue) {
        if (source === "min") {
          maxValue = minValue;
        } else {
          minValue = maxValue;
        }
      }

      priceMinInput.value = String(minValue);
      priceMaxInput.value = String(maxValue);
    };

    const getSelectedPriceRange = () => {
      if (!priceMinInput || !priceMaxInput) {
        return {
          min: catalogMinPrice,
          max: catalogMaxPrice,
        };
      }

      return {
        min: parseNumber(priceMinInput.value),
        max: parseNumber(priceMaxInput.value),
      };
    };

    if (priceMinInput && priceMaxInput) {
      priceMinInput.min = String(catalogMinPrice);
      priceMinInput.max = String(catalogMaxPrice);
      priceMinInput.step = String(sliderStep);

      priceMaxInput.min = String(catalogMinPrice);
      priceMaxInput.max = String(catalogMaxPrice);
      priceMaxInput.step = String(sliderStep);

      const params = new URLSearchParams(window.location.search);
      const minFromUrl = params.get("min_price");
      const maxFromUrl = params.get("max_price");
      const nextMin = minFromUrl !== null ? parseNumber(minFromUrl) : catalogMinPrice;
      const nextMax = maxFromUrl !== null ? parseNumber(maxFromUrl) : catalogMaxPrice;

      priceMinInput.value = String(nextMin);
      priceMaxInput.value = String(nextMax);
      clampPriceRange("max");
      const hasRange = catalogMaxPrice > catalogMinPrice;
      priceMinInput.disabled = !hasRange;
      priceMaxInput.disabled = !hasRange;
      if (priceSlider) {
        priceSlider.classList.toggle("is-disabled", !hasRange);
      }
      updatePriceSliderUi();
      window.addEventListener("resize", () => {
        window.requestAnimationFrame(updatePriceSliderUi);
      });
    }

    if (searchInput) {
      const params = new URLSearchParams(window.location.search);
      const searchFromUrl = params.get("shop_search");

      if (searchFromUrl) {
        searchInput.value = searchFromUrl;
      }
    }

    const applySort = () => {
      if (!sortSelect) {
        return;
      }

      const selectedSort = validSortValues.has(sortSelect.value) ? sortSelect.value : "featured";
      const sortedProducts = [...products].sort((productA, productB) => {
        const priceA = parseNumber(productA.dataset.price);
        const priceB = parseNumber(productB.dataset.price);
        const createdA = parseNumber(productA.dataset.createdAt);
        const createdB = parseNumber(productB.dataset.createdAt);
        const fallbackIndexA = originalOrderByElement.get(productA) ?? 0;
        const fallbackIndexB = originalOrderByElement.get(productB) ?? 0;

        if (selectedSort === "price-low-high") {
          if (priceA !== priceB) {
            return priceA - priceB;
          }

          return fallbackIndexA - fallbackIndexB;
        }

        if (selectedSort === "price-high-low") {
          if (priceA !== priceB) {
            return priceB - priceA;
          }

          return fallbackIndexA - fallbackIndexB;
        }

        if (selectedSort === "latest") {
          if (createdA !== createdB) {
            return createdB - createdA;
          }

          return fallbackIndexA - fallbackIndexB;
        }

        return fallbackIndexA - fallbackIndexB;
      });

      sortedProducts.forEach((product) => {
        productGrid.appendChild(product);
      });
    };

    const syncSortInUrl = () => {
      if (!sortSelect || !window.history || typeof window.history.replaceState !== "function") {
        return;
      }

      const url = new URL(window.location.href);
      const selectedSort = validSortValues.has(sortSelect.value) ? sortSelect.value : "featured";

      if (selectedSort === "featured") {
        url.searchParams.delete("shop_sort");
      } else {
        url.searchParams.set("shop_sort", selectedSort);
      }

      window.history.replaceState({}, document.title, `${url.pathname}${url.search}${url.hash}`);
    };

    if (sortSelect) {
      const params = new URLSearchParams(window.location.search);
      const urlSort = params.get("shop_sort");

      if (urlSort && validSortValues.has(urlSort)) {
        sortSelect.value = urlSort;
      }
    }

    const selectedValuesByName = () => {
      const selected = {
        category: [],
        product_type: [],
        availability: [],
      };

      filters.forEach((filterInput) => {
        if (!filterInput.checked) {
          return;
        }

        if (selected[filterInput.name]) {
          selected[filterInput.name].push(filterInput.value);
        }
      });

      return selected;
    };

    const matchesListFilter = (value, selectedList) => {
      if (!selectedList.length) {
        return true;
      }

      return selectedList.includes(value);
    };

    const matchesMultiValueFilter = (csvValues, selectedList) => {
      if (!selectedList.length) {
        return true;
      }

      const values = String(csvValues || "")
        .split(",")
        .map((value) => value.trim())
        .filter(Boolean);

      if (!values.length) {
        return false;
      }

      return selectedList.some((selectedValue) => values.includes(selectedValue));
    };

    const matchesSearchFilter = (product, searchTerm) => {
      if (!searchTerm) {
        return true;
      }

      const productName =
        normalizeText(product.dataset.productName) ||
        normalizeText(product.querySelector(".shop-product__title")?.textContent);

      return productName.includes(searchTerm);
    };

    const clearSidebarFilters = () => {
      filters.forEach((filterInput) => {
        filterInput.checked = false;
      });

      if (searchInput) {
        searchInput.value = "";
      }

      if (priceMinInput && priceMaxInput) {
        priceMinInput.value = String(catalogMinPrice);
        priceMaxInput.value = String(catalogMaxPrice);
        clampPriceRange("max");
        updatePriceSliderUi();
      }

      syncSearchUrl();
      syncPriceUrl();
      applyFilters();
    };

    const applyFilters = () => {
      const selected = selectedValuesByName();
      const selectedPrice = getSelectedPriceRange();
      const searchTerm = normalizeText(searchInput ? searchInput.value : "");
      let visibleCount = 0;

      products.forEach((product) => {
        const productPrice = Number.parseFloat(product.dataset.price || "0");
        const productCategories = product.dataset.category || "";
        const productType = product.dataset.productType || "";
        const availability = product.dataset.availability || "";

        const matches =
          productPrice >= selectedPrice.min &&
          productPrice <= selectedPrice.max &&
          matchesSearchFilter(product, searchTerm) &&
          matchesMultiValueFilter(productCategories, selected.category) &&
          matchesListFilter(productType, selected.product_type) &&
          matchesListFilter(availability, selected.availability);

        product.hidden = !matches;
        product.classList.toggle("is-hidden", !matches);

        if (matches) {
          visibleCount += 1;
        }
      });

      if (countNode) {
        const productLabel = visibleCount === 1 ? "product" : "products";
        countNode.textContent = `Showing ${visibleCount} ${productLabel}`;
      }

      if (emptyState) {
        emptyState.hidden = visibleCount > 0;
      }

      applySort();
    };

    filters.forEach((filterInput) => {
      filterInput.addEventListener("change", applyFilters);
    });

    if (priceMinInput && priceMaxInput) {
      const handlePriceInput = (source) => {
        clampPriceRange(source);
        updatePriceSliderUi();
        syncPriceUrl();
        applyFilters();
      };

      priceMinInput.addEventListener("input", () => handlePriceInput("min"));
      priceMaxInput.addEventListener("input", () => handlePriceInput("max"));
      priceMinInput.addEventListener("change", () => handlePriceInput("min"));
      priceMaxInput.addEventListener("change", () => handlePriceInput("max"));
    }

    if (sortSelect) {
      sortSelect.addEventListener("change", () => {
        applySort();
        syncSortInUrl();
      });
    }

    if (searchInput) {
      searchInput.addEventListener("input", () => {
        syncSearchUrl();
        applyFilters();
      });
    }

    if (clearFiltersButton) {
      clearFiltersButton.addEventListener("click", (event) => {
        event.preventDefault();
        clearSidebarFilters();
      });
    }

    applyFilters();
  };

  const initMiniCart = () => {
    const cartConfig = window.deepwebstudioCart;
    const root = document.querySelector("[data-mini-cart-root]");

    if (!cartConfig || !cartConfig.ajaxUrl || !root) {
      return;
    }

    const drawer = root.querySelector(".dws-mini-cart__drawer");
    const content = root.querySelector("[data-mini-cart-content]");
    const subtotal = root.querySelector("[data-mini-cart-subtotal]");
    const count = root.querySelector("[data-mini-cart-count]");
    const closeButtons = root.querySelectorAll("[data-mini-cart-close]");
    const cartTrigger = document.querySelector('.luxury-header__icons a[aria-label="Cart"]');

    if (!drawer || !content || !subtotal || !count) {
      return;
    }

    let hideTimer = null;

    const ensureHeaderBadge = () => {
      if (!cartTrigger) {
        return null;
      }

      let badge = cartTrigger.querySelector(".luxury-header__cart-count");
      if (!badge) {
        badge = document.createElement("span");
        badge.className = "luxury-header__cart-count";
        badge.setAttribute("data-mini-cart-badge", "true");
        badge.textContent = "0";
        cartTrigger.appendChild(badge);
      }

      const currentCount = Number.parseInt(count.textContent || "0", 10) || 0;
      badge.hidden = currentCount < 1;
      badge.textContent = String(currentCount);

      cartTrigger.setAttribute("data-mini-cart-open", "true");
      cartTrigger.setAttribute("role", "button");
      return badge;
    };

    const headerBadge = ensureHeaderBadge();

    const openCart = () => {
      if (hideTimer) {
        window.clearTimeout(hideTimer);
        hideTimer = null;
      }

      root.hidden = false;
      document.body.classList.add("dws-mini-cart-open");

      window.requestAnimationFrame(() => {
        root.classList.add("is-open");
      });
    };

    const closeCart = () => {
      root.classList.remove("is-open");
      document.body.classList.remove("dws-mini-cart-open");
      hideTimer = window.setTimeout(() => {
        root.hidden = true;
      }, 280);
    };

    const renderState = (state) => {
      if (!state) {
        return;
      }

      const nextCount = Number.parseInt(state.count, 10) || 0;
      const countText = String(nextCount);

      count.textContent = countText;
      subtotal.innerHTML = state.subtotal || "";
      content.innerHTML = state.items_html || "";

      if (headerBadge) {
        headerBadge.textContent = countText;
        headerBadge.hidden = nextCount < 1;
      }
    };

    const post = async (action, payload = {}) => {
      const params = new URLSearchParams();
      params.set("action", action);
      params.set("nonce", cartConfig.nonce);

      Object.entries(payload).forEach(([key, value]) => {
        params.set(key, String(value));
      });

      const response = await fetch(cartConfig.ajaxUrl, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
        },
        body: params.toString(),
      });

      return response.json();
    };

    const refreshCart = async () => {
      try {
        const response = await post("deepwebstudio_get_mini_cart");
        if (response && response.success) {
          renderState(response.data);
        }
      } catch (error) {
        // Keep UI stable; cart page/checkout remain available as fallback.
      }
    };

    const getCartItemKeyFromLink = (link) => {
      if (!(link instanceof Element)) {
        return "";
      }

      const attrKey =
        link.getAttribute("data-cart_item_key") || link.getAttribute("data-cart-item-key") || "";
      if (attrKey) {
        return attrKey;
      }

      const href = link.getAttribute("href") || "";
      if (!href) {
        return "";
      }

      try {
        const url = new URL(href, window.location.origin);
        return url.searchParams.get("remove_item") || "";
      } catch (error) {
        return "";
      }
    };

    closeButtons.forEach((button) => {
      button.addEventListener("click", closeCart);
    });

    root.addEventListener("click", (event) => {
      if (event.target === root.querySelector(".dws-mini-cart__overlay")) {
        closeCart();
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && root.classList.contains("is-open")) {
        closeCart();
      }
    });

    if (cartTrigger) {
      cartTrigger.addEventListener("click", async (event) => {
        event.preventDefault();
        await refreshCart();
        openCart();
      });
    }

    root.addEventListener("click", async (event) => {
      const target = event.target;
      if (!(target instanceof Element)) {
        return;
      }
      const quantityButton = target.closest("[data-mini-cart-qty-step]");
      if (quantityButton instanceof HTMLButtonElement && content.contains(quantityButton)) {
        event.preventDefault();
        event.stopPropagation();

        if (quantityButton.disabled) {
          return;
        }

        const control = quantityButton.closest("[data-mini-cart-qty-control]");
        const input = control ? control.querySelector("input") : null;
        const cartItemKey = control ? control.getAttribute("data-cart-item-key") || "" : "";

        if (!(control instanceof Element) || !(input instanceof HTMLInputElement) || !cartItemKey) {
          await refreshCart();
          return;
        }

        const step = Number.parseInt(quantityButton.getAttribute("data-mini-cart-qty-step") || "0", 10);
        const minQuantity = Number.parseInt(input.min || "1", 10) || 1;
        const parsedMaxQuantity = Number.parseInt(input.max || "", 10);
        const maxQuantity =
          Number.isFinite(parsedMaxQuantity) && parsedMaxQuantity > 0 ? parsedMaxQuantity : null;
        const currentQuantity = Number.parseInt(input.value || "", 10) || minQuantity;
        let nextQuantity = currentQuantity + step;

        nextQuantity = Math.max(minQuantity, nextQuantity);
        if (typeof maxQuantity === "number") {
          nextQuantity = Math.min(maxQuantity, nextQuantity);
        }

        if (nextQuantity === currentQuantity) {
          return;
        }

        const buttons = Array.from(control.querySelectorAll("button")).filter(
          (button) => button instanceof HTMLButtonElement
        );
        const buttonStates = buttons.map((button) => button.disabled);
        const inputWasDisabled = input.disabled;

        control.classList.add("is-loading");
        buttons.forEach((button) => {
          button.disabled = true;
        });
        input.disabled = true;

        try {
          const response = await post("deepwebstudio_update_cart_item_quantity", {
            cart_item_key: cartItemKey,
            quantity: nextQuantity,
          });

          if (!response || !response.success) {
            throw new Error("Cart quantity update failed");
          }

          renderState(response.data);
          openCart();
        } catch (error) {
          await refreshCart();
        } finally {
          if (control.isConnected) {
            control.classList.remove("is-loading");
            buttons.forEach((button, index) => {
              button.disabled = buttonStates[index];
            });
          }

          if (input.isConnected) {
            input.disabled = inputWasDisabled;
          }
        }

        return;
      }
      const removeLink = target.closest(".woocommerce-mini-cart-item .remove, .woocommerce-mini-cart-item .remove_from_cart_button");
      if (!(removeLink instanceof HTMLAnchorElement) || !content.contains(removeLink)) {
        return;
      }

      event.preventDefault();
      event.stopPropagation();

      if (removeLink.getAttribute("aria-disabled") === "true") {
        return;
      }

      const cartItemKey = getCartItemKeyFromLink(removeLink);
      if (!cartItemKey) {
        const fallbackUrl = removeLink.getAttribute("href");
        if (fallbackUrl) {
          window.location.assign(fallbackUrl);
        }
        return;
      }

      removeLink.setAttribute("aria-disabled", "true");
      removeLink.classList.add("loading");

      try {
        const response = await post("deepwebstudio_remove_from_cart", {
          cart_item_key: cartItemKey,
        });

        if (!response || !response.success) {
          throw new Error("Cart remove failed");
        }

        renderState(response.data);
        openCart();
      } catch (error) {
        const fallbackUrl = removeLink.getAttribute("href");
        if (fallbackUrl) {
          window.location.assign(fallbackUrl);
        }
      } finally {
        removeLink.classList.remove("loading");
        removeLink.removeAttribute("aria-disabled");
      }
   
    });

    document.querySelectorAll(".product-detail__cart-form").forEach((form) => {
      form.addEventListener("submit", async (event) => {
        event.preventDefault();

        const submitButton = form.querySelector(".product-detail__cta");
        const productInput = form.querySelector('input[name="add-to-cart"]');
        const quantityInput = form.querySelector('input[name="quantity"]');
        const productId = productInput ? Number.parseInt(productInput.value || "0", 10) : 0;
        const quantity = quantityInput ? Number.parseInt(quantityInput.value || "1", 10) : 1;

        if (!productId) {
          form.submit();
          return;
        }

        const originalLabel = submitButton ? submitButton.textContent : "";
        if (submitButton) {
          submitButton.disabled = true;
          submitButton.textContent = cartConfig.i18n?.adding || "Adding...";
        }

        try {
          const response = await post("deepwebstudio_add_to_cart", {
            product_id: productId,
            quantity: Math.max(1, quantity),
          });

          if (!response || !response.success) {
            throw new Error("Cart add failed");
          }

          renderState(response.data);
          openCart();
        } catch (error) {
          form.submit();
          return;
        } finally {
          if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = originalLabel;
          }
        }
      });
    });

    refreshCart();
  };

  const initNewsletterSubscriptionStatus = () => {
    const form = document.querySelector(".luxury-footer__form");

    if (!form) {
      return;
    }

    const params = new URLSearchParams(window.location.search);
    const status = params.get("newsletter");

    if (!status) {
      return;
    }

    const statusMessages = {
      success: "Thanks for subscribing. You are on our list.",
      exists: "This email is already subscribed.",
      invalid: "Please enter a valid email address.",
      error: "Unable to subscribe right now. Please try again.",
    };

    const message = statusMessages[status];
    if (message) {
      const statusNode = document.createElement("p");
      statusNode.className = `luxury-footer__status luxury-footer__status--${status}`;
      statusNode.textContent = message;
      form.insertAdjacentElement("afterend", statusNode);
    }

    const url = new URL(window.location.href);
    url.searchParams.delete("newsletter");
    window.history.replaceState({}, document.title, `${url.pathname}${url.search}${url.hash}`);
  };

  const boot = () => {
    initProductCardNavigation();
    initBlogCardNavigation();
    initProductGallery();
    initQuantityControls();
    initShopFilters();
    initMiniCart();
    initNewsletterSubscriptionStatus();
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
