import {
    buildProductCardMarkup,
    closeLayer,
    escapeHTML,
    fetchJson,
    initSiteShell,
    openLayer,
    refreshRevealAnimations,
    setSettings,
    stateMarkup,
} from "./site.js";

const heroTrack = document.querySelector("[data-hero-slides]");
const arrivalsTrack = document.querySelector("[data-arrivals-track]");
const productGrid = document.querySelector("[data-product-grid]");
const categoryFilters = document.querySelector("[data-category-filters]");
const instagramTrack = document.querySelector("[data-instagram-track]");
const videoModal = document.querySelector("[data-video-modal]");
const videoModalPlayer = document.querySelector("[data-video-modal-player]");
const videoModalLink = document.querySelector("[data-video-modal-link]");

const state = {
    products: [],
    activeCategory: new URLSearchParams(window.location.search).get("category") || "All",
};

let isLoadingHome = false;
let lastLoadedAt = 0;
let heroSwiper;
let arrivalsSwiper;
let instagramSwiper;
let instagramVideoObserver = null;

function destroySwiper(instance) {
    if (!instance || typeof instance.destroy !== "function") {
        return null;
    }

    instance.destroy(true, true);
    return null;
}

function createSwiper(selector, options) {
    if (typeof window.Swiper !== "function") {
        console.warn("[VALUE STATION] Swiper is unavailable. Using static slider layout instead.", {
            selector,
        });
        return null;
    }

    return new window.Swiper(selector, options);
}

function disconnectInstagramVideoObserver() {
    if (!instagramVideoObserver) {
        return;
    }

    instagramVideoObserver.disconnect();
    instagramVideoObserver = null;
}

function createInstagramVideoObserver(root = instagramTrack) {
    if (instagramVideoObserver || typeof window.IntersectionObserver !== "function") {
        return instagramVideoObserver;
    }

    instagramVideoObserver = new window.IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const video = entry.target;
                if (!(video instanceof HTMLVideoElement)) {
                    return;
                }

                if (videoModal?.classList.contains("is-open")) {
                    video.pause();
                    return;
                }

                if (entry.isIntersecting && entry.intersectionRatio >= 0.55) {
                    video.play().catch(() => {
                        // Autoplay can still fail in some embedded browser contexts.
                    });
                    return;
                }

                video.pause();
            });
        },
        {
            root: root instanceof Element ? root : null,
            threshold: [0.2, 0.55, 0.8],
        }
    );

    return instagramVideoObserver;
}

function setupInstagramVideoPlayback(root = instagramTrack) {
    root?.querySelectorAll("video").forEach((video) => {
        if (!(video instanceof HTMLVideoElement)) {
            return;
        }

        video.muted = true;
        video.defaultMuted = true;
        video.loop = true;
        video.playsInline = true;
        video.autoplay = true;
        video.setAttribute("muted", "");
        video.setAttribute("loop", "");
        video.setAttribute("playsinline", "");
        video.setAttribute("autoplay", "");

        const requestPlayback = () => {
            video.play().catch(() => {
                // Ignore autoplay rejection and let the observer retry when visible.
            });
        };

        if (video.dataset.autoplayBound !== "true") {
            video.dataset.autoplayBound = "true";
            video.addEventListener("loadeddata", requestPlayback);
            video.addEventListener("canplay", requestPlayback);
        }

        const observer = createInstagramVideoObserver(root);
        if (observer) {
            observer.observe(video);
        } else {
            requestPlayback();
        }
    });
}

function heroMediaMarkup(slide) {
    const imageUrl = String(slide.image_url ?? "").trim();
    if (!imageUrl) {
        return `<div class="hero-slide__placeholder"></div>`;
    }

    const imageAlt = slide.title || "VALUE STATION hero slide";
    return `<img class="hero-slide__image" src="${escapeHTML(imageUrl)}" alt="${escapeHTML(imageAlt)}" loading="eager" />`;
}

function heroSlideMarkup(slide) {
    return `
        <div class="swiper-slide">
            <article class="hero-slide">
                <div class="hero-slide__media">
                    ${heroMediaMarkup(slide)}
                </div>
                <div class="hero-slide__content">
                    <p class="hero-slide__eyebrow">VALUE STATION</p>
                    <h1 class="hero-slide__title">${escapeHTML(slide.title)}</h1>
                    <p class="hero-slide__copy">${escapeHTML(slide.subtitle)}</p>
                    <div class="hero-slide__actions">
                        <a class="button" href="${escapeHTML(slide.redirect_link || "#shop")}">${escapeHTML(slide.button_text || "Shop Now")}</a>
                    </div>
                </div>
            </article>
        </div>
    `;
}

function renderHeroSlides(slides) {
    if (!heroTrack) {
        return;
    }

    heroSwiper = destroySwiper(heroSwiper);

    heroTrack.innerHTML = slides.length
        ? slides.map(heroSlideMarkup).join("")
        : `
            <div class="swiper-slide">
                <article class="hero-slide hero-slide--placeholder">
                    <div class="hero-slide__media">
                        <div class="hero-slide__placeholder"></div>
                    </div>
                    <div class="hero-slide__content">
                        <p class="hero-slide__eyebrow">VALUE STATION</p>
                        <h1 class="hero-slide__title">Premium monochrome essentials.</h1>
                        <p class="hero-slide__copy">No active hero slides were returned from the API.</p>
                        <div class="hero-slide__actions">
                            <a class="button" href="#shop">Shop Now</a>
                        </div>
                    </div>
                </article>
            </div>
        `;

    heroSwiper = createSwiper("[data-hero-swiper]", {
        effect: "fade",
        speed: 750,
        loop: slides.length > 1,
        autoplay: slides.length > 1 ? { delay: 4600, disableOnInteraction: false } : false,
        pagination: {
            el: "[data-hero-pagination]",
            clickable: true,
        },
    });
}

function renderArrivals(products) {
    if (!arrivalsTrack) {
        return;
    }

    arrivalsSwiper = destroySwiper(arrivalsSwiper);

    arrivalsTrack.innerHTML = products.length
        ? products.slice(0, 8).map((product) => `<div class="swiper-slide">${buildProductCardMarkup(product)}</div>`).join("")
        : stateMarkup({
              kind: "empty",
              title: "No arrivals yet.",
              copy: "Add products to your catalog and the latest items will appear here automatically.",
          });

    if (!products.length) {
        refreshRevealAnimations();
        return;
    }

    arrivalsSwiper = createSwiper("[data-arrivals-swiper]", {
        speed: 650,
        loop: false,
        grabCursor: true,
        watchOverflow: true,
        allowTouchMove: products.length > 1,
        slidesPerView: 1.2,
        spaceBetween: 16,
        navigation: {
            nextEl: "[data-arrivals-next]",
            prevEl: "[data-arrivals-prev]",
        },
        breakpoints: {
            640: { slidesPerView: 2.25, spaceBetween: 16 },
            900: { slidesPerView: 3.2, spaceBetween: 18 },
            1180: { slidesPerView: 4.2, spaceBetween: 18 },
            1440: { slidesPerView: 5, spaceBetween: 20 },
        },
    });

    refreshRevealAnimations(arrivalsTrack);
}

function renderCategoryFilters(categories) {
    if (!categoryFilters) {
        return;
    }

    const filterList = ["All", ...categories];
    if (!filterList.includes(state.activeCategory)) {
        state.activeCategory = "All";
    }

    categoryFilters.innerHTML = filterList
        .map((category) => {
            const activeClass = category === state.activeCategory ? "is-active" : "";
            return `<button class="category-pill ${activeClass}" type="button" data-category="${escapeHTML(category)}">${escapeHTML(category)}</button>`;
        })
        .join("");
}

function filteredProducts() {
    if (state.activeCategory === "All") {
        return state.products;
    }

    return state.products.filter((product) => product.category === state.activeCategory);
}

function deriveCategories(products) {
    return [...new Set(products.map((product) => product.category).filter(Boolean))];
}

function getCatalogApiEndpoints() {
    const localEndpoint = new URL("./api/products/get_all.php", window.location.href).toString();
    const rootEndpoint = new URL("/api/products/get_all.php", window.location.origin).toString();

    return localEndpoint === rootEndpoint ? [rootEndpoint] : [localEndpoint, rootEndpoint];
}

function renderProductGrid() {
    if (!productGrid) {
        return;
    }

    const products = filteredProducts();
    productGrid.innerHTML = products.length
        ? products.map(buildProductCardMarkup).join("")
        : stateMarkup({
              kind: "empty",
              title: "No products in this category.",
              copy: "Try another collection or add more catalog items to expand the grid.",
          });

    refreshRevealAnimations(productGrid);
}

function instagramCardMarkup(video) {
    const instagramLink = video.instagram_link || "https://www.instagram.com/";
    const reelTitle = video.product_name || "Instagram Reel";
    const videoUrl = String(video.video_url ?? "").trim();
    const posterUrl = String(video.poster_url ?? "").trim();
    const posterAttribute = posterUrl ? ` poster="${escapeHTML(posterUrl)}"` : "";

    return `
        <div class="swiper-slide">
            <article class="instagram-card" data-reveal>
                <a
                    class="instagram-card__button"
                    href="${escapeHTML(instagramLink)}"
                    target="_blank"
                    rel="noreferrer"
                    data-reel-card
                    data-video="${escapeHTML(video.video_url || "")}"
                    data-poster="${escapeHTML(video.poster_url || "")}"
                    data-link="${escapeHTML(instagramLink)}"
                    data-title="${escapeHTML(reelTitle)}"
                >
                    <div class="instagram-card__media">
                        <video src="${escapeHTML(videoUrl)}"${posterAttribute} autoplay muted loop playsinline webkit-playsinline preload="auto"></video>
                        <div class="instagram-card__overlay">
                            <p class="instagram-card__name">${escapeHTML(reelTitle)}</p>
                            <div class="instagram-card__meta">
                                <span>${escapeHTML(video.view_count)} views</span>
                                <span>VALUE STATION</span>
                            </div>
                        </div>
                    </div>
                </a>
            </article>
        </div>
    `;
}

function getReelDataFromNode(node) {
    return {
        video_url: node?.dataset.video?.trim() || "",
        poster_url: node?.dataset.poster?.trim() || "",
        instagram_link: node?.dataset.link?.trim() || "https://www.instagram.com/",
        title: node?.dataset.title?.trim() || "Instagram Reel",
    };
}

function bindReelCards() {
    document.querySelectorAll("[data-reel-card]").forEach((card) => {
        if (card.dataset.reelBound === "true") {
            return;
        }

        card.dataset.reelBound = "true";
        card.addEventListener("click", (event) => {
            const reelData = getReelDataFromNode(card);
            console.log("[VALUE STATION] Reel clicked", reelData);

            if (!reelData.video_url) {
                console.warn("[VALUE STATION] Reel click fallback to Instagram link because video URL is missing.", reelData);
                return;
            }

            event.preventDefault();
            openVideoModal(reelData);
        });
    });
}

function renderInstagram(videos) {
    if (!instagramTrack) {
        return;
    }

    const usableVideos = videos.filter((video) => String(video.video_url ?? "").trim());

    instagramSwiper = destroySwiper(instagramSwiper);
    disconnectInstagramVideoObserver();

    instagramTrack.innerHTML = usableVideos.length
        ? usableVideos.map(instagramCardMarkup).join("")
        : stateMarkup({
              kind: "empty",
              title: "Instagram feed unavailable.",
              copy: "Add custom video rows to the instagram_videos table to power this slider.",
          });

    if (!usableVideos.length) {
        refreshRevealAnimations();
        return;
    }

    bindReelCards();

    instagramSwiper = createSwiper("[data-instagram-swiper]", {
        speed: 650,
        loop: false,
        grabCursor: true,
        watchOverflow: true,
        allowTouchMove: usableVideos.length > 1,
        slidesPerView: 1.25,
        spaceBetween: 16,
        navigation: {
            nextEl: "[data-instagram-next]",
            prevEl: "[data-instagram-prev]",
        },
        breakpoints: {
            640: { slidesPerView: 2.2, spaceBetween: 18 },
            920: { slidesPerView: 3.2, spaceBetween: 18 },
            1240: { slidesPerView: 4.1, spaceBetween: 18 },
            1480: { slidesPerView: 5, spaceBetween: 20 },
        },
    });

    setupInstagramVideoPlayback(instagramTrack);
    refreshRevealAnimations(instagramTrack);
}

function setVideoModalMuted(isMuted) {
    if (!videoModalPlayer) {
        return;
    }

    videoModalPlayer.muted = isMuted;
    videoModalPlayer.defaultMuted = isMuted;

    if (isMuted) {
        videoModalPlayer.setAttribute("muted", "");
        return;
    }

    videoModalPlayer.removeAttribute("muted");
    videoModalPlayer.volume = 1;
}

function openVideoModal(trigger) {
    if (!videoModal || !videoModalPlayer || !videoModalLink) {
        console.warn("[VALUE STATION] Reel modal elements are missing.");
        return;
    }

    const reelData = trigger instanceof Element
        ? getReelDataFromNode(trigger)
        : {
              video_url: String(trigger?.video_url ?? "").trim(),
              poster_url: String(trigger?.poster_url ?? "").trim(),
              instagram_link: String(trigger?.instagram_link ?? "").trim() || "https://www.instagram.com/",
              title: String(trigger?.title ?? "").trim() || "Instagram Reel",
          };

    if (!reelData.video_url) {
        console.warn("[VALUE STATION] Reel modal not opened because video URL is missing.", reelData);
        return;
    }

    console.log("[VALUE STATION] Opening reel modal", reelData);
    disconnectInstagramVideoObserver();
    instagramTrack?.querySelectorAll("video").forEach((video) => {
        video.pause();
    });
    videoModalLink.href = reelData.instagram_link;
    videoModalLink.setAttribute("aria-label", `Open ${reelData.title} in Instagram`);
    videoModalPlayer.pause();
    setVideoModalMuted(false);
    videoModalPlayer.loop = true;
    videoModalPlayer.playsInline = true;
    videoModalPlayer.autoplay = true;
    videoModalPlayer.setAttribute("loop", "");
    videoModalPlayer.setAttribute("playsinline", "");
    videoModalPlayer.setAttribute("autoplay", "");
    videoModalPlayer.setAttribute("webkit-playsinline", "");
    videoModalPlayer.src = reelData.video_url;
    if (reelData.poster_url) {
        videoModalPlayer.setAttribute("poster", reelData.poster_url);
    } else {
        videoModalPlayer.removeAttribute("poster");
    }
    videoModalPlayer.load();
    openLayer(videoModal);
    videoModalPlayer.play().catch(() => {
        // Fall back to requiring a direct interaction if the browser blocks audio autoplay.
    });
}

function closeVideoModal() {
    if (!videoModal || !videoModalPlayer) {
        return;
    }

    videoModalPlayer.pause();
    setVideoModalMuted(true);
    videoModalPlayer.removeAttribute("src");
    videoModalPlayer.removeAttribute("poster");
    videoModalPlayer.load();
    closeLayer(videoModal);
    setupInstagramVideoPlayback(instagramTrack);
}

function bindEvents() {
    categoryFilters?.addEventListener("click", (event) => {
        const button = event.target.closest("[data-category]");
        if (!button) {
            return;
        }

        state.activeCategory = button.dataset.category;
        renderCategoryFilters([...new Set(state.products.map((product) => product.category))]);
        renderProductGrid();
    });

    document.querySelector("[data-video-modal-close]")?.addEventListener("click", closeVideoModal);
    videoModal?.addEventListener("click", (event) => {
        if (event.target === videoModal) {
            closeVideoModal();
        }
    });
}

async function fetchCatalogProducts() {
    const endpoints = getCatalogApiEndpoints();
    let lastError = null;

    for (const endpoint of endpoints) {
        try {
            const payload = await fetchJson(endpoint);
            console.info("[VALUE STATION] Catalog API response", {
                endpoint,
                payload,
            });
            return payload;
        } catch (error) {
            lastError = error;
            console.error("[VALUE STATION] Catalog API request failed", {
                endpoint,
                message: error.message,
            });
        }
    }

    throw lastError || new Error("Catalog API request failed.");
}

async function loadHome() {
    if (isLoadingHome) {
        return;
    }

    isLoadingHome = true;
    const [slidesResult, productsResult, settingsResult, videosResult] = await Promise.allSettled([
        fetchJson("./api/slides.php"),
        fetchCatalogProducts(),
        fetchJson("./api/settings.php"),
        fetchJson("./api/instagram.php"),
    ]);

    try {
        if (settingsResult.status === "fulfilled") {
            setSettings(settingsResult.value.data || {});
        }

        if (slidesResult.status === "fulfilled") {
            renderHeroSlides(slidesResult.value.data || []);
        } else {
            renderHeroSlides([]);
        }

        if (productsResult.status === "fulfilled") {
            const apiResponse = productsResult.value;
            const productsData = Array.isArray(apiResponse.data) ? apiResponse.data : [];
            state.products = productsData;
            renderArrivals(state.products);
            renderCategoryFilters(deriveCategories(state.products));
            if (state.products.length) {
                renderProductGrid();
            } else if (productGrid) {
                productGrid.innerHTML = stateMarkup({
                    kind: "empty",
                    title: "No products found.",
                    copy: "Add products to the database and they will appear here automatically.",
                });
            }
            lastLoadedAt = Date.now();

            console.info("[VALUE STATION] Products refreshed", {
                database: apiResponse.database || null,
                count: state.products.length,
                latestProductId: state.products[0]?.id ?? null,
                latestProductName: state.products[0]?.name ?? null,
                generatedAt: apiResponse.generated_at || null,
                message: apiResponse.message || null,
            });
        } else {
            console.error("[VALUE STATION] Product loading failed", {
                message: productsResult.reason.message,
            });
            arrivalsTrack.innerHTML = stateMarkup({
                kind: "error",
                title: "Products could not be loaded.",
                copy: productsResult.reason.message,
            });
            productGrid.innerHTML = stateMarkup({
                kind: "error",
                title: "Catalog unavailable.",
                copy: productsResult.reason.message,
            });
        }

        if (videosResult.status === "fulfilled") {
            renderInstagram(videosResult.value.data || []);
        } else if (instagramTrack) {
            instagramTrack.innerHTML = stateMarkup({
                kind: "error",
                title: "Instagram slider unavailable.",
                copy: videosResult.reason.message,
            });
        }
    } finally {
        isLoadingHome = false;
    }
}

initSiteShell();
bindEvents();
loadHome();
