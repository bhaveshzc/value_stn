const CART_KEY = "value_station_cart";
const CUSTOMER_KEY = "value_station_checkout_profile";
const BRAND_INSTAGRAM_URL = "https://www.instagram.com/value_station2/";
const DEFAULT_SETTINGS = {
    whatsapp_number: "916398854475",
    instagram_url: BRAND_INSTAGRAM_URL,
    contact_email: "hello@valuestation.com",
    contact_phone: "+91 99999 99999",
    about_text: "Elevated monochrome dressing designed around structure, comfort, and clean proportions.",
};
const PRODUCT_PLACEHOLDER_URL = new URL("../media/no-image.svg", import.meta.url).toString();

const COLOR_SWATCHES = {
    Black: "#111111",
    "Jet Black": "#111111",
    Graphite: "#515151",
    Charcoal: "#353535",
    "Midnight Grey": "#5a5a5a",
    Bone: "#e3ddd2",
    "Off White": "#f1efe7",
    White: "#f8f8f8",
    Stone: "#cdc8bb",
};

const BODY_LOCK_CLASS = "no-scroll";
let settingsState = { ...DEFAULT_SETTINGS };
let toastTimer = 0;
let revealObserver = null;

export function buildProductPlaceholderImage(label = "VALUE STATION") {
    return PRODUCT_PLACEHOLDER_URL;
}

function syncBodyLock() {
    const openLayers = document.querySelectorAll(".sidebar.is-open, .cart-drawer.is-open, .modal.is-open");
    const isLocked = openLayers.length > 0;

    document.documentElement.classList.toggle(BODY_LOCK_CLASS, isLocked);
    document.body.classList.toggle(BODY_LOCK_CLASS, isLocked);
    document.body.classList.toggle("is-locked", isLocked);
    document.documentElement.style.overflow = isLocked ? "hidden" : "auto";
    document.body.style.overflow = isLocked ? "hidden" : "auto";

    if (!isLocked) {
        document.querySelectorAll(".backdrop.is-open").forEach((element) => {
            element.classList.remove("is-open");
        });
    }
}

export function openLayer(element) {
    if (!element) {
        return;
    }

    element.classList.add("is-open");
    if (element.matches("[data-modal]")) {
        element.setAttribute("aria-hidden", "false");
    }
    syncBodyLock();
}

export function closeLayer(element) {
    if (!element) {
        return;
    }

    element.classList.remove("is-open");
    if (element.matches("[data-modal]")) {
        element.setAttribute("aria-hidden", "true");
    }
    syncBodyLock();
}

function toAbsoluteUrl(value, fallback = window.location.href) {
    const raw = String(value ?? "").trim();
    if (!raw) {
        return fallback;
    }

    try {
        return new URL(raw, window.location.origin).toString();
    } catch (error) {
        return fallback;
    }
}

function cartLineId(item) {
    return [item.id, item.selected_size, item.selected_color].map((value) => String(value ?? "").trim()).join("::");
}

function normalizeCartItem(item) {
    const name = String(item.name ?? "").trim();

    const normalized = {
        id: Number(item.id),
        name,
        price: Number(item.price ?? 0),
        image: String(item.image ?? "").trim() || buildProductPlaceholderImage(name || "VALUE STATION"),
        selected_size: String(item.selected_size ?? "").trim(),
        selected_color: String(item.selected_color ?? "").trim(),
        quantity: Math.max(1, Number(item.quantity ?? 1)),
        product_link: toAbsoluteUrl(item.product_link ?? `./product.php?id=${item.id}`, window.location.origin),
    };

    return {
        ...normalized,
        line_id: cartLineId(normalized),
    };
}

function readCart() {
    try {
        const raw = window.localStorage.getItem(CART_KEY);
        if (!raw) {
            return [];
        }

        const parsed = JSON.parse(raw);
        if (!Array.isArray(parsed)) {
            return [];
        }

        return parsed
            .map(normalizeCartItem)
            .filter((item) => item.id && item.name && item.selected_size && item.selected_color && item.product_link);
    } catch (error) {
        return [];
    }
}

function writeCart(items) {
    const normalized = items.map(normalizeCartItem);
    window.localStorage.setItem(CART_KEY, JSON.stringify(normalized));
    window.dispatchEvent(new CustomEvent("cart:updated", { detail: normalized }));
}

export function getCartData() {
    return readCart();
}

export function getCart() {
    return getCartData();
}

export function addToCart(item) {
    const normalized = normalizeCartItem(item);
    const cart = readCart();
    const existing = cart.find((entry) => entry.line_id === normalized.line_id);

    if (existing) {
        existing.quantity += normalized.quantity;
    } else {
        cart.unshift(normalized);
    }

    writeCart(cart);
}

export function getStoredCustomerDetails() {
    try {
        const raw = window.localStorage.getItem(CUSTOMER_KEY);
        if (!raw) {
            return {
                name: "",
                phone: "",
                address: "",
            };
        }

        const parsed = JSON.parse(raw);
        return {
            name: String(parsed.name ?? "").trim(),
            phone: String(parsed.phone ?? "").trim(),
            address: String(parsed.address ?? "").trim(),
        };
    } catch (error) {
        return {
            name: "",
            phone: "",
            address: "",
        };
    }
}

export function rememberCustomerDetails(values) {
    window.localStorage.setItem(CUSTOMER_KEY, JSON.stringify(values));
}

export function fillCustomerForm(form, values = getStoredCustomerDetails()) {
    if (!form) {
        return;
    }

    ["name", "phone", "address"].forEach((fieldName) => {
        const field = form.elements.namedItem(fieldName);
        if (field && "value" in field && !field.value.trim()) {
            field.value = values[fieldName] ?? "";
        }
    });
}

export function openCart() {
    const drawer = document.querySelector("[data-cart-drawer]");
    const backdrop = document.querySelector("[data-cart-backdrop]");

    openLayer(drawer);
    backdrop?.classList.add("is-open");
}

function closeCart() {
    const drawer = document.querySelector("[data-cart-drawer]");
    const backdrop = document.querySelector("[data-cart-backdrop]");

    closeLayer(drawer);
    backdrop?.classList.remove("is-open");
}

function openSidebar() {
    const sidebar = document.querySelector("[data-sidebar]");
    const backdrop = document.querySelector("[data-sidebar-backdrop]");

    openLayer(sidebar);
    backdrop?.classList.add("is-open");
}

function closeSidebar() {
    const sidebar = document.querySelector("[data-sidebar]");
    const backdrop = document.querySelector("[data-sidebar-backdrop]");

    closeLayer(sidebar);
    backdrop?.classList.remove("is-open");
}

function updateCartItemQuantity(lineId, nextQuantity) {
    const cart = readCart()
        .map((item) => {
            if (item.line_id !== lineId) {
                return item;
            }

            return {
                ...item,
                quantity: Math.max(1, nextQuantity),
            };
        })
        .filter(Boolean);

    writeCart(cart);
}

function removeCartItem(lineId) {
    const cart = readCart().filter((item) => item.line_id !== lineId);
    writeCart(cart);
}

function updateCartCount() {
    const count = readCart().reduce((total, item) => total + item.quantity, 0);
    document.querySelectorAll("[data-cart-count]").forEach((element) => {
        element.textContent = String(count);
    });
}

function cartItemMarkup(item) {
    const lineId = escapeHTML(item.line_id);
    const productLink = escapeHTML(item.product_link);

    return `
        <article class="cart-item">
            <a class="cart-item__image" href="${productLink}">
                <img src="${escapeHTML(item.image)}" alt="${escapeHTML(item.name)}" loading="lazy" />
            </a>
            <div class="cart-item__content">
                <div>
                    <h3 class="cart-item__title">${escapeHTML(item.name)}</h3>
                    <p class="cart-item__meta">${escapeHTML(item.selected_size)} / ${escapeHTML(item.selected_color)}</p>
                </div>
                <div class="cart-item__row">
                    <strong>${formatCurrency(item.price)}</strong>
                    <div class="quantity-control" data-line-id="${lineId}">
                        <button type="button" data-quantity-action="decrease">-</button>
                        <span>${item.quantity}</span>
                        <button type="button" data-quantity-action="increase">+</button>
                    </div>
                </div>
                <div class="cart-item__row">
                    <button class="cart-item__remove" type="button" data-line-id="${lineId}" data-remove-item>Remove</button>
                    <strong>${formatCurrency(item.price * item.quantity)}</strong>
                </div>
                <a class="checkout-preview__link" href="${productLink}" target="_blank" rel="noreferrer">View product</a>
            </div>
        </article>
    `;
}

function renderCart() {
    const itemsContainer = document.querySelector("[data-cart-items]");
    const subtotalElement = document.querySelector("[data-cart-subtotal]");
    const checkoutForm = document.querySelector("[data-cart-checkout-form]");
    const submitButton = document.querySelector("[data-cart-submit]");
    const items = getCartData();
    const subtotal = items.reduce((sum, item) => sum + item.price * item.quantity, 0);

    if (itemsContainer) {
        itemsContainer.innerHTML = items.length
            ? items.map(cartItemMarkup).join("")
            : stateMarkup({
                  kind: "empty",
                  title: "Your cart is empty.",
                  copy: "Build your edit from the product page and it will stay saved in your browser.",
              });
    }

    if (subtotalElement) {
        subtotalElement.textContent = formatCurrency(subtotal);
    }

    if (checkoutForm && submitButton) {
        submitButton.disabled = items.length === 0;
    }

    updateCartCount();
}

function handleCartEvents(event) {
    const quantityButton = event.target.closest("[data-quantity-action]");
    if (quantityButton) {
        const control = quantityButton.closest("[data-line-id]");
        const lineId = control?.dataset.lineId;
        const item = readCart().find((entry) => entry.line_id === lineId);

        if (!item || !lineId) {
            return;
        }

        const nextQuantity = quantityButton.dataset.quantityAction === "increase" ? item.quantity + 1 : item.quantity - 1;
        if (nextQuantity < 1) {
            removeCartItem(lineId);
        } else {
            updateCartItemQuantity(lineId, nextQuantity);
        }
        return;
    }

    const removeButton = event.target.closest("[data-remove-item]");
    if (removeButton?.dataset.lineId) {
        removeCartItem(removeButton.dataset.lineId);
    }
}

function clearFormErrors(form) {
    form.querySelectorAll("[data-field-group]").forEach((group) => {
        group.classList.remove("has-error");
    });

    form.querySelectorAll("[data-field-error]").forEach((errorNode) => {
        errorNode.textContent = "";
    });
}

function setFieldError(form, fieldName, message) {
    const group = form.querySelector(`[data-field-group="${fieldName}"]`);
    const errorNode = form.querySelector(`[data-field-error="${fieldName}"]`);

    group?.classList.add("has-error");
    if (errorNode) {
        errorNode.textContent = message;
    }
}

function clearFieldError(form, fieldName) {
    const group = form.querySelector(`[data-field-group="${fieldName}"]`);
    const errorNode = form.querySelector(`[data-field-error="${fieldName}"]`);

    group?.classList.remove("has-error");
    if (errorNode) {
        errorNode.textContent = "";
    }
}

function normalizeCustomerDetails(source) {
    const readValue = (key) => {
        if (source instanceof FormData) {
            return source.get(key);
        }

        return source?.[key];
    };

    return {
        name: String(readValue("name") ?? "").trim().replace(/\s+/g, " "),
        phone: String(readValue("phone") ?? "").trim().replace(/\s+/g, " "),
        address: String(readValue("address") ?? "").trim(),
    };
}

export function validateForm(form) {
    const formData = new FormData(form);
    const values = normalizeCustomerDetails(formData);
    const errors = {};
    const phoneDigits = values.phone.replace(/\D/g, "");
    const addressLength = values.address.replace(/\s+/g, " ").trim().length;

    clearFormErrors(form);

    if (values.name.length < 2) {
        errors.name = "Enter your full name.";
    }

    if (phoneDigits.length < 10 || phoneDigits.length > 15) {
        errors.phone = "Enter a valid phone number.";
    }

    if (addressLength < 8) {
        errors.address = "Enter a complete delivery address.";
    }

    Object.entries(errors).forEach(([fieldName, message]) => {
        setFieldError(form, fieldName, message);
    });

    if (Object.keys(errors).length) {
        const firstInvalid = form.querySelector(".has-error input, .has-error textarea");
        firstInvalid?.focus();
    }

    return {
        isValid: Object.keys(errors).length === 0,
        values,
        errors,
    };
}

export function generateOrderId() {
    const minimum = 100000;
    const range = 900000;

    if (window.crypto?.getRandomValues) {
        const buffer = new Uint32Array(1);
        window.crypto.getRandomValues(buffer);
        return `VS-${minimum + (buffer[0] % range)}`;
    }

    return `VS-${minimum + Math.floor(Math.random() * range)}`;
}

export function messageGenerator({ type, customer, product, cartItems, orderId }) {
    if (type === "product") {
        return [
            "Hello VALUE STATION,",
            "",
            "I want to purchase the following item:",
            "",
            `Product: ${product.name}`,
            `Size: ${product.size}`,
            `Color: ${product.color}`,
            "",
            "Product Link:",
            toAbsoluteUrl(product.link),
            "",
            "Customer Details:",
            `Name: ${customer.name}`,
            `Phone: ${customer.phone}`,
            `Address: ${customer.address}`,
            "",
            "Please confirm availability and payment details.",
        ].join("\n");
    }

    const items = cartItems.map((item, index) => {
        return [
            `${index + 1}. Product: ${item.name}`,
            `   Size: ${item.selected_size}`,
            `   Color: ${item.selected_color}`,
            `   Quantity: ${item.quantity}`,
            `   Product Link: ${toAbsoluteUrl(item.product_link, window.location.origin)}`,
        ].join("\n");
    });

    return [
        "Hello VALUE STATION,",
        "",
        `Order ID: ${orderId}`,
        "",
        "Customer Details:",
        `Name: ${customer.name}`,
        `Phone: ${customer.phone}`,
        `Address: ${customer.address}`,
        "",
        "Order Details:",
        "",
        ...items,
        "",
        "Please confirm total amount and payment details.",
    ].join("\n");
}

function handleCheckoutSubmit(event) {
    event.preventDefault();

    const form = event.currentTarget;
    const cartItems = getCartData();
    if (!cartItems.length) {
        showToast("Add a product before checkout.");
        return;
    }

    const validation = validateForm(form);
    if (!validation.isValid) {
        showToast("Please complete the checkout form.");
        return;
    }

    rememberCustomerDetails(validation.values);

    const message = messageGenerator({
        type: "cart",
        customer: validation.values,
        cartItems,
        orderId: generateOrderId(),
    });

    window.location.assign(buildWhatsAppUrl(message));
}

function applySettingsToDom() {
    const instagramUrl = BRAND_INSTAGRAM_URL;
    const whatsappUrl = `https://wa.me/${getWhatsappNumber()}`;

    document.querySelectorAll("[data-instagram-link]").forEach((element) => {
        element.setAttribute("href", instagramUrl);
        element.setAttribute("target", "_blank");
        element.setAttribute("rel", "noreferrer");
        element.setAttribute("aria-label", "Instagram");
    });

    document.querySelectorAll("[data-whatsapp-link]").forEach((element) => {
        element.setAttribute("href", whatsappUrl);
    });
}

export function setSettings(settings = {}) {
    settingsState = { ...DEFAULT_SETTINGS, ...settings };
    applySettingsToDom();
}

export function getSettings() {
    return settingsState;
}

export function getWhatsappNumber() {
    const cleaned = String(settingsState.whatsapp_number || DEFAULT_SETTINGS.whatsapp_number).replace(/\D/g, "");
    return cleaned || DEFAULT_SETTINGS.whatsapp_number;
}

export function buildWhatsAppUrl(message) {
    return `https://wa.me/${getWhatsappNumber()}?text=${encodeURIComponent(message)}`;
}

function withCacheBustedUrl(url, options = {}) {
    const method = String(options.method || "GET").toUpperCase();
    if (method !== "GET" && method !== "HEAD") {
        return url;
    }

    const separator = url.includes("?") ? "&" : "?";
    return `${url}${separator}_=${Date.now()}`;
}

export async function fetchJson(url, options = {}) {
    const requestUrl = withCacheBustedUrl(url, options);
    const response = await fetch(requestUrl, {
        cache: "no-store",
        ...options,
        headers: {
            Accept: "application/json",
            "Cache-Control": "no-cache",
            Pragma: "no-cache",
            ...(options.headers || {}),
        },
    });

    const raw = await response.text();
    let payload = {};

    try {
        payload = raw ? JSON.parse(raw) : {};
    } catch (error) {
        throw new Error(raw || "Invalid server response.");
    }

    if (!response.ok || payload.success === false) {
        throw new Error(payload.message || "Request failed.");
    }

    return payload;
}

export function formatCurrency(value) {
    return new Intl.NumberFormat("en-IN", {
        style: "currency",
        currency: "INR",
        maximumFractionDigits: 0,
    }).format(Number(value || 0));
}

export function escapeHTML(value) {
    return String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

export function nl2br(value) {
    return escapeHTML(value).replace(/\n/g, "<br>");
}

function policyIconMarkup(kind) {
    switch (kind) {
        case "browse":
            return `
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M5 6.5h14M5 12h14M5 17.5h8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.6" />
                </svg>
            `;
        case "whatsapp":
            return `
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M12 4a8 8 0 0 0-6.9 12l-1.1 4.1 4.2-1A8 8 0 1 0 12 4z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.5" />
                    <path d="M9.4 9.2c.2-.4.4-.4.6-.4h.5c.2 0 .4 0 .5.4l.5 1.5c.1.3 0 .5-.1.7l-.4.5c-.1.1-.2.3-.1.5.4.8 1.2 1.6 2 2 .2.1.4.1.6-.1l.5-.4c.2-.1.4-.2.7-.1l1.5.5c.3.1.4.3.4.5v.5c0 .2 0 .4-.4.6-.4.2-1 .3-1.5.2-1.1-.2-2.4-.9-3.6-2.1-1.2-1.2-1.9-2.5-2.1-3.6-.1-.5 0-1.1.2-1.5z" fill="currentColor" />
                </svg>
            `;
        case "details":
            return `
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M7 5.5h10M7 10.5h10M7 15.5h6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.6" />
                    <rect x="4.5" y="3.5" width="15" height="17" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.5" />
                </svg>
            `;
        case "confirm":
            return `
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M6.5 12.5l3.2 3.2 7.8-7.9" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                    <circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.5" />
                </svg>
            `;
        default:
            return "";
    }
}

function buildOrderProcessMarkup() {
    const steps = [
        {
            number: "1",
            title: "Browse Product",
            copy: "Explore the collection, compare styles, and open the product you want to order.",
            icon: "browse",
        },
        {
            number: "2",
            title: "Click Buy on WhatsApp",
            copy: "Use the polished WhatsApp action button to start an order with your selected item.",
            icon: "whatsapp",
        },
        {
            number: "3",
            title: "Fill Details",
            copy: "Enter your name, phone number, and delivery address so the message is ready to send.",
            icon: "details",
        },
        {
            number: "4",
            title: "Confirm Order",
            copy: "Review the order summary and send the prefilled WhatsApp message for final confirmation.",
            icon: "confirm",
        },
    ];
    const shopUrl = new URL("./index.php#shop", window.location.href).toString();

    return `
        <div class="policy-card">
            <p class="policy-card__intro">
                A smooth four-step checkout flow designed to keep ordering fast, clear, and premium from first click to final confirmation.
            </p>
            <div class="policy-flow">
                ${steps
                    .map(
                        (step) => `
                            <article class="policy-step">
                                <div class="policy-step__top">
                                    <span class="policy-step__number">${escapeHTML(step.number)}</span>
                                    <span class="policy-step__icon">${policyIconMarkup(step.icon)}</span>
                                </div>
                                <div class="policy-step__body">
                                    <h3 class="policy-step__title">${escapeHTML(step.title)}</h3>
                                    <p class="policy-step__copy">${escapeHTML(step.copy)}</p>
                                </div>
                            </article>
                        `
                    )
                    .join("")}
            </div>
            <a class="button button--secondary policy-card__cta" href="${escapeHTML(shopUrl)}" data-policy-start-shopping>
                Start Shopping
            </a>
        </div>
    `;
}

function buildStoreLocationMarkup() {
    return `
        <div class="policy-card policy-card--location">
            <p class="policy-card__intro">Visit VALUE STATION in Khatima for in-person shopping and assistance.</p>
            <div class="policy-location">
                <p class="policy-location__eyebrow">Address</p>
                <p class="policy-location__address">Value Station, Khatima, Uttarakhand, India</p>
            </div>
            <a
                class="button button--secondary policy-card__cta"
                href="https://www.google.com/maps/place/Value+Station+Khatima/@28.921074,79.9582024,17z/data=!3m1!4b1!4m6!3m5!1s0x39a051007e62c5f7:0x6d2568b3883bcf3b!8m2!3d28.921074!4d79.9607773!16s%2Fg%2F11xcrp__0f"
                target="_blank"
                rel="noreferrer"
            >
                Open in Google Maps
            </a>
        </div>
    `;
}

function buildPolicyContent(key, content) {
    if (key === "order_process") {
        return {
            eyebrow: "Order Flow",
            html: buildOrderProcessMarkup(),
        };
    }

    if (key === "store_locations") {
        return {
            eyebrow: "Location",
            html: buildStoreLocationMarkup(),
        };
    }

    return {
        eyebrow: "Information",
        html: `<p class="policy-copy">${nl2br(content)}</p>`,
    };
}

function getRevealTargets(root = document) {
    const targets = [];

    if (root instanceof Element && root.matches("[data-reveal]")) {
        targets.push(root);
    }

    if ("querySelectorAll" in root) {
        targets.push(...root.querySelectorAll("[data-reveal]"));
    }

    return targets;
}

function getRevealObserver() {
    const prefersReducedMotion = typeof window.matchMedia === "function"
        ? window.matchMedia("(prefers-reduced-motion: reduce)").matches
        : false;
    if (prefersReducedMotion || typeof window.IntersectionObserver !== "function") {
        return null;
    }

    if (!revealObserver) {
        revealObserver = new window.IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add("is-revealed");
                    observer.unobserve(entry.target);
                });
            },
            {
                threshold: 0.16,
                rootMargin: "0px 0px -40px 0px",
            }
        );
    }

    return revealObserver;
}

export function refreshRevealAnimations(root = document) {
    const observer = getRevealObserver();

    getRevealTargets(root).forEach((element) => {
        if (element.dataset.revealBound === "true") {
            return;
        }

        element.dataset.revealBound = "true";

        if (!observer) {
            element.classList.add("is-revealed");
            return;
        }

        element.classList.add("reveal-ready");
        observer.observe(element);
    });
}

export function stateMarkup({ kind = "empty", title, copy }) {
    const className = kind === "error" ? "error-state" : "empty-state";

    return `
        <div class="${className}">
            <h3>${escapeHTML(title)}</h3>
            <p>${escapeHTML(copy)}</p>
        </div>
    `;
}

export function showToast(message) {
    let toast = document.querySelector(".toast");
    if (!toast) {
        toast = document.createElement("div");
        toast.className = "toast";
        document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.classList.add("is-visible");
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
        toast.classList.remove("is-visible");
    }, 2200);
}

export function buildProductCardMarkup(product) {
    const placeholderImage = buildProductPlaceholderImage(product.name || "VALUE STATION");
    const primaryImage = product.image_url || product.primary_image || product.secondary_image || placeholderImage;
    const secondaryImage = product.secondary_image || product.image_url || product.primary_image || placeholderImage;
    const primaryImageMarkup = `<img class="product-card__image product-card__image--primary" src="${escapeHTML(primaryImage)}" alt="${escapeHTML(product.name)}" loading="lazy" decoding="async" />`;
    const secondaryImageMarkup = `<img class="product-card__image product-card__image--secondary" src="${escapeHTML(secondaryImage)}" alt="${escapeHTML(product.name)} alternate view" loading="lazy" decoding="async" />`;

    return `
        <article class="product-card" data-reveal>
            <a class="product-card__link" href="./product.php?id=${escapeHTML(product.id)}">
                <div class="product-card__media">
                    ${primaryImageMarkup}
                    ${secondaryImageMarkup}
                    <span class="product-card__tag">${escapeHTML(product.category)}</span>
                </div>
                <div class="product-card__content">
                    <div>
                        <h3 class="product-card__name">${escapeHTML(product.name)}</h3>
                        <p class="product-card__meta">${escapeHTML(product.category)}</p>
                    </div>
                    <div class="product-card__footer">
                        <strong class="product-card__price">${formatCurrency(product.price)}</strong>
                        <span class="product-card__cta">View Product</span>
                    </div>
                </div>
            </a>
        </article>
    `;
}

export function getColorSwatch(colorName) {
    return COLOR_SWATCHES[colorName] || "#111111";
}

export function initSiteShell() {
    const header = document.querySelector("[data-site-header]");
    const navToggle = document.querySelector("[data-nav-toggle]");
    const navClose = document.querySelector("[data-nav-close]");
    const cartToggle = document.querySelector("[data-cart-toggle]");
    const cartClose = document.querySelector("[data-cart-close]");
    const sidebarBackdrop = document.querySelector("[data-sidebar-backdrop]");
    const cartBackdrop = document.querySelector("[data-cart-backdrop]");
    const policyModal = document.querySelector("[data-policy-modal]");
    const policyModalClose = document.querySelector("[data-policy-modal-close]");

    function updateHeaderState() {
        header?.classList.toggle("is-scrolled", window.scrollY > 16);
    }

    updateHeaderState();
    window.addEventListener("scroll", updateHeaderState, { passive: true });

    navToggle?.addEventListener("click", openSidebar);
    navClose?.addEventListener("click", closeSidebar);
    sidebarBackdrop?.addEventListener("click", closeSidebar);

    cartToggle?.addEventListener("click", openCart);
    cartClose?.addEventListener("click", closeCart);
    cartBackdrop?.addEventListener("click", closeCart);

    document.querySelector("[data-cart-items]")?.addEventListener("click", handleCartEvents);
    document.querySelector("[data-cart-checkout-form]")?.addEventListener("submit", handleCheckoutSubmit);
    document.querySelectorAll("[data-cart-checkout-form], [data-product-order-form]").forEach((form) => {
        fillCustomerForm(form);
        form.addEventListener("input", (event) => {
            const field = event.target;
            if (!(field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement) || !field.name) {
                return;
            }

            clearFieldError(form, field.name);
        });
    });

    window.addEventListener("cart:updated", renderCart);
    window.addEventListener("storage", renderCart);
    window.addEventListener("pageshow", syncBodyLock);
    renderCart();
    applySettingsToDom();
    syncBodyLock();
    refreshRevealAnimations();

    document.addEventListener("click", (event) => {
        const policyTrigger = event.target.closest("[data-policy-link]");
        if (!policyTrigger || !policyModal) {
            return;
        }

        event.preventDefault();

        const key = policyTrigger.dataset.policyLink;
        const title = policyTrigger.dataset.policyTitle || policyTrigger.textContent.trim();
        const content = settingsState[key] || "This policy content has not been configured yet.";
        const rendered = buildPolicyContent(key, content);
        const eyebrowNode = policyModal.querySelector("[data-policy-modal-eyebrow]");
        const titleNode = policyModal.querySelector("[data-policy-modal-title]");
        const contentNode = policyModal.querySelector("[data-policy-modal-content]");

        if (eyebrowNode) {
            eyebrowNode.textContent = rendered.eyebrow;
        }

        if (titleNode) {
            titleNode.textContent = title;
        }

        if (contentNode) {
            contentNode.innerHTML = rendered.html;
        }

        openLayer(policyModal);
    });

    document.addEventListener("click", (event) => {
        const startShoppingTrigger = event.target.closest("[data-policy-start-shopping]");
        if (startShoppingTrigger && policyModal?.contains(startShoppingTrigger)) {
            closeLayer(policyModal);
        }
    });

    policyModalClose?.addEventListener("click", () => closeLayer(policyModal));
    policyModal?.addEventListener("click", (event) => {
        if (event.target === policyModal) {
            closeLayer(policyModal);
        }
    });

    document.addEventListener("click", (event) => {
        const sidebarLink = event.target.closest(".sidebar__nav a");
        if (sidebarLink) {
            closeSidebar();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") {
            return;
        }

        closeSidebar();
        closeCart();
        document.querySelectorAll(".modal.is-open").forEach((element) => closeLayer(element));
    });
}
