import {
    addToCart,
    buildProductPlaceholderImage,
    buildWhatsAppUrl,
    closeLayer,
    escapeHTML,
    fetchJson,
    fillCustomerForm,
    formatCurrency,
    getColorSwatch,
    initSiteShell,
    messageGenerator,
    openCart,
    openLayer,
    rememberCustomerDetails,
    setSettings,
    showToast,
    stateMarkup,
    validateForm,
} from "./site.js";

const breadcrumbs = document.querySelector("[data-product-breadcrumbs]");
const mainImage = document.querySelector("[data-product-main-image]");
const thumbnails = document.querySelector("[data-product-thumbnails]");
const productName = document.querySelector("[data-product-name]");
const productPrice = document.querySelector("[data-product-price]");
const productCategory = document.querySelector("[data-product-category]");
const productDescription = document.querySelector("[data-product-description]");
const sizeOptions = document.querySelector("[data-size-options]");
const colorOptions = document.querySelector("[data-color-options]");
const selectionNote = document.querySelector("[data-selection-note]");
const stockPill = document.querySelector("[data-stock-pill]");
const addToCartButton = document.querySelector("[data-add-to-cart]");
const orderWhatsAppButton = document.querySelector("[data-order-whatsapp]");
const productView = document.querySelector("[data-product-view]");
const productOrderModal = document.querySelector("[data-product-order-modal]");
const productOrderForm = document.querySelector("[data-product-order-form]");
const productOrderClose = document.querySelector("[data-product-order-close]");
const productOrderName = document.querySelector("[data-product-order-name]");
const productOrderSize = document.querySelector("[data-product-order-size]");
const productOrderColor = document.querySelector("[data-product-order-color]");
const productOrderLink = document.querySelector("[data-product-order-link]");
const productOrderImage = document.querySelector("[data-product-order-image]");

const state = {
    product: null,
    activeImage: "",
    selectedSize: "",
    selectedColor: "",
};

function getProductId() {
    const id = Number(new URLSearchParams(window.location.search).get("id"));
    return Number.isFinite(id) && id > 0 ? id : null;
}

function getCurrentProductUrl() {
    return window.location.href;
}

function getGalleryImages() {
    return (state.product?.images || []).filter((image) => String(image?.image_url ?? "").trim());
}

function getResolvedProductImage() {
    if (!state.product) {
        return buildProductPlaceholderImage();
    }

    return state.activeImage || state.product.primary_image || getGalleryImages()[0]?.image_url || buildProductPlaceholderImage(state.product.name);
}

function uniqueValues(field) {
    return [...new Set((state.product?.variants || []).map((variant) => variant[field]))];
}

function hasVariant(predicate) {
    return (state.product?.variants || []).some((variant) => Number(variant.stock) > 0 && predicate(variant));
}

function isSizeAvailable(size) {
    return hasVariant((variant) => variant.size === size && (!state.selectedColor || variant.color === state.selectedColor));
}

function isColorAvailable(color) {
    return hasVariant((variant) => variant.color === color && (!state.selectedSize || variant.size === state.selectedSize));
}

function getSelectedVariant() {
    return (state.product?.variants || []).find(
        (variant) => variant.size === state.selectedSize && variant.color === state.selectedColor
    );
}

function getSelectionState() {
    const variant = getSelectedVariant();

    if (!state.product || !state.selectedSize || !state.selectedColor || !variant) {
        return {
            isReady: false,
            message: "Please select a size and color.",
            variant: null,
        };
    }

    if (Number(variant.stock) < 1) {
        return {
            isReady: false,
            message: "This variant is currently out of stock.",
            variant,
        };
    }

    return {
        isReady: true,
        message: "",
        variant,
    };
}

function syncSelections() {
    if (state.selectedSize && !isSizeAvailable(state.selectedSize)) {
        state.selectedSize = "";
    }

    if (state.selectedColor && !isColorAvailable(state.selectedColor)) {
        state.selectedColor = "";
    }
}

function renderBreadcrumbs() {
    if (!breadcrumbs || !state.product) {
        return;
    }

    breadcrumbs.innerHTML = `
        <a href="./index.php">Home</a>
        <span>/</span>
        <a href="./index.php?category=${encodeURIComponent(state.product.category)}#shop">${escapeHTML(state.product.category)}</a>
        <span>/</span>
        <span>${escapeHTML(state.product.name)}</span>
    `;
}

function renderMainImage() {
    if (!mainImage || !state.product) {
        return;
    }

    mainImage.src = getResolvedProductImage();
    mainImage.alt = state.product.name;
}

function renderThumbnails() {
    if (!thumbnails || !state.product) {
        return;
    }

    const galleryImages = getGalleryImages();
    if (!galleryImages.length) {
        thumbnails.innerHTML = '<p class="mini-copy">Gallery images will appear after product_images records are added.</p>';
        return;
    }

    thumbnails.innerHTML = galleryImages
        .map((image) => {
            const activeClass = image.image_url === state.activeImage ? "is-active" : "";
            return `
                <button class="thumbnail-button ${activeClass}" type="button" data-image-url="${escapeHTML(image.image_url)}">
                    <img src="${escapeHTML(image.image_url)}" alt="${escapeHTML(state.product.name)} thumbnail" loading="lazy" />
                </button>
            `;
        })
        .join("");
}

function renderOptions() {
    if (!state.product) {
        return;
    }

    syncSelections();

    const sizes = uniqueValues("size");
    const colors = uniqueValues("color");

    sizeOptions.innerHTML = sizes.length
        ? sizes
              .map((size) => {
                  const selectedClass = state.selectedSize === size ? "is-selected" : "";
                  const disabled = !isSizeAvailable(size);
                  return `
                      <button
                          class="option-button ${selectedClass} ${disabled ? "is-disabled" : ""}"
                          type="button"
                          data-size="${escapeHTML(size)}"
                          ${disabled ? "disabled" : ""}
                      >
                          ${escapeHTML(size)}
                      </button>
                  `;
              })
              .join("")
        : '<p class="mini-copy">Sizes will appear after variants are added.</p>';

    colorOptions.innerHTML = colors.length
        ? colors
              .map((color) => {
                  const selectedClass = state.selectedColor === color ? "is-selected" : "";
                  const disabled = !isColorAvailable(color);
                  return `
                      <button
                          class="option-button option-button--tone ${selectedClass} ${disabled ? "is-disabled" : ""}"
                          type="button"
                          data-color="${escapeHTML(color)}"
                          style="--swatch: ${getColorSwatch(color)};"
                          ${disabled ? "disabled" : ""}
                      >
                          ${escapeHTML(color)}
                      </button>
                  `;
              })
              .join("")
        : '<p class="mini-copy">Colors will appear after variants are added.</p>';

    renderSelectionState();
}

function renderSelectionState() {
    const variants = state.product?.variants || [];
    const hasVariantOptions = variants.length > 0;
    const hasPurchasableVariants = variants.some((variant) => Number(variant.stock) > 0);
    const { variant } = getSelectionState();
    const hasSelections = Boolean(state.selectedSize && state.selectedColor && variant);
    const isInStock = hasSelections && Number(variant.stock) > 0;

    if (!hasVariantOptions) {
        selectionNote.textContent = "Size and color options will appear after variants are added for this product.";
        stockPill.textContent = "Variants pending";
    } else if (!hasSelections) {
        selectionNote.textContent = "Please select a size and color before continuing.";
        stockPill.textContent = "Choose a variant to check stock";
    } else if (isInStock) {
        selectionNote.textContent = `${variant.stock} units available for this combination.`;
        stockPill.textContent = `In stock: ${variant.stock}`;
    } else {
        selectionNote.textContent = "This variant is currently out of stock.";
        stockPill.textContent = "Out of stock";
    }

    addToCartButton.disabled = !state.product || !hasPurchasableVariants;
    orderWhatsAppButton.disabled = !state.product || !hasPurchasableVariants;
}

function renderProductDetails() {
    if (!state.product) {
        return;
    }

    document.title = `VALUE STATION | ${state.product.name}`;
    productName.textContent = state.product.name;
    productPrice.textContent = formatCurrency(state.product.price);
    productCategory.textContent = state.product.category;
    productDescription.textContent = state.product.description;
    renderBreadcrumbs();
    renderMainImage();
    renderThumbnails();
    renderOptions();
}

function renderMissingProduct(title, copy) {
    if (productView) {
        productView.innerHTML = stateMarkup({
            kind: "error",
            title,
            copy,
        });
    }

    if (thumbnails) {
        thumbnails.innerHTML = "";
    }

    if (breadcrumbs) {
        breadcrumbs.innerHTML = `
            <a href="./index.php">Home</a>
            <span>/</span>
            <span>Product unavailable</span>
        `;
    }
}

function resetProductOrderErrors() {
    if (!productOrderForm) {
        return;
    }

    productOrderForm.querySelectorAll("[data-field-group]").forEach((group) => {
        group.classList.remove("has-error");
    });

    productOrderForm.querySelectorAll("[data-field-error]").forEach((field) => {
        field.textContent = "";
    });
}

function updateProductOrderPreview() {
    if (!state.product || !productOrderName || !productOrderSize || !productOrderColor || !productOrderLink || !productOrderImage) {
        return;
    }

    productOrderName.textContent = state.product.name;
    productOrderSize.textContent = `Size: ${state.selectedSize}`;
    productOrderColor.textContent = `Color: ${state.selectedColor}`;
    productOrderLink.href = getCurrentProductUrl();
    productOrderImage.src = getResolvedProductImage();
    productOrderImage.alt = state.product.name;
}

function openProductOrderModal() {
    const selection = getSelectionState();
    if (!selection.isReady) {
        showToast(selection.message || "Please select a size and color.");
        return;
    }

    updateProductOrderPreview();
    resetProductOrderErrors();
    fillCustomerForm(productOrderForm);
    openLayer(productOrderModal);
}

function closeProductOrderModal() {
    closeLayer(productOrderModal);
}

function handleAddToCart() {
    const selection = getSelectionState();
    if (!selection.isReady || !state.product) {
        showToast(selection.message || "Please select an available size and color.");
        return;
    }

    addToCart({
        id: state.product.id,
        name: state.product.name,
        price: state.product.price,
        image: getResolvedProductImage(),
        selected_size: state.selectedSize,
        selected_color: state.selectedColor,
        quantity: 1,
        product_link: getCurrentProductUrl(),
    });

    showToast("Added to cart.");
    openCart();
}

function handleProductOrderSubmit(event) {
    event.preventDefault();

    const selection = getSelectionState();
    if (!selection.isReady || !state.product) {
        showToast(selection.message || "Please select a valid size and color.");
        closeProductOrderModal();
        return;
    }

    const validation = validateForm(event.currentTarget);
    if (!validation.isValid) {
        showToast("Please complete the required customer details.");
        return;
    }

    rememberCustomerDetails(validation.values);

    const message = messageGenerator({
        type: "product",
        customer: validation.values,
        product: {
            name: state.product.name,
            size: state.selectedSize,
            color: state.selectedColor,
            link: getCurrentProductUrl(),
        },
    });

    window.location.assign(buildWhatsAppUrl(message));
}

function bindEvents() {
    thumbnails?.addEventListener("click", (event) => {
        const button = event.target.closest("[data-image-url]");
        if (!button) {
            return;
        }

        state.activeImage = button.dataset.imageUrl;
        renderMainImage();
        renderThumbnails();
        updateProductOrderPreview();
    });

    sizeOptions?.addEventListener("click", (event) => {
        const button = event.target.closest("[data-size]");
        if (!button) {
            return;
        }

        state.selectedSize = button.dataset.size;
        renderOptions();
        updateProductOrderPreview();
    });

    colorOptions?.addEventListener("click", (event) => {
        const button = event.target.closest("[data-color]");
        if (!button) {
            return;
        }

        state.selectedColor = button.dataset.color;
        renderOptions();
        updateProductOrderPreview();
    });

    addToCartButton?.addEventListener("click", handleAddToCart);
    orderWhatsAppButton?.addEventListener("click", openProductOrderModal);
    productOrderForm?.addEventListener("submit", handleProductOrderSubmit);
    productOrderClose?.addEventListener("click", closeProductOrderModal);
    productOrderModal?.addEventListener("click", (event) => {
        if (event.target === productOrderModal) {
            closeProductOrderModal();
        }
    });
}

async function loadProduct() {
    const productId = getProductId();
    if (!productId) {
        renderMissingProduct("Product not found.", "This link does not include a valid product ID.");
        return;
    }

    const [productResult, settingsResult] = await Promise.allSettled([
        fetchJson(`./api/product.php?id=${productId}`),
        fetchJson("./api/settings.php"),
    ]);

    if (settingsResult.status === "fulfilled") {
        setSettings(settingsResult.value.data || {});
    }

    if (productResult.status !== "fulfilled") {
        renderMissingProduct("Product unavailable.", productResult.reason.message);
        return;
    }

    console.info("[VALUE STATION] Product loaded", {
        id: productResult.value.data?.id ?? null,
        name: productResult.value.data?.name ?? null,
        source: productResult.value.source,
        database: productResult.value.database || null,
        variantCount: productResult.value.data?.variants?.length ?? 0,
        imageCount: productResult.value.data?.images?.length ?? 0,
    });

    state.product = productResult.value.data;
    state.activeImage = state.product.primary_image || getGalleryImages()[0]?.image_url || "";
    renderProductDetails();
    updateProductOrderPreview();
}

initSiteShell();
bindEvents();
loadProduct();
