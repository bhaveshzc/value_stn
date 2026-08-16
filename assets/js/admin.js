import { escapeHTML, fetchJson } from "./site.js";

const endpoint = "../api/admin/hero-slides.php";
const form = document.querySelector("[data-slide-form]");
const resetButton = document.querySelector("[data-form-reset]");
const banner = document.querySelector("[data-admin-banner]");
const tableBody = document.querySelector("[data-slides-table]");
const submitButton = document.querySelector("[data-form-submit]");
<<<<<<< HEAD
const ADMIN_TOKEN_STORAGE_KEY = "value_station_admin_api_token";
=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8

const state = {
    slides: [],
    demoMode: false,
};

function setBanner(message = "", type = "info") {
    if (!banner) {
        return;
    }

    if (!message) {
        banner.hidden = true;
        banner.textContent = "";
        banner.classList.remove("is-error");
        return;
    }

    banner.hidden = false;
    banner.textContent = message;
    banner.classList.toggle("is-error", type === "error");
}

<<<<<<< HEAD
function getStoredAdminToken() {
    return window.localStorage.getItem(ADMIN_TOKEN_STORAGE_KEY) || "";
}

function storeAdminToken(token) {
    const normalized = String(token || "").trim();
    if (normalized) {
        window.localStorage.setItem(ADMIN_TOKEN_STORAGE_KEY, normalized);
    } else {
        window.localStorage.removeItem(ADMIN_TOKEN_STORAGE_KEY);
    }
}

function withAdminTokenHeaders(headers = {}) {
    const token = getStoredAdminToken();
    return token
        ? {
              ...headers,
              "X-Admin-Token": token,
          }
        : headers;
}

async function adminFetchJson(url, options = {}) {
    const requestOptions = {
        ...options,
        headers: withAdminTokenHeaders(options.headers || {}),
    };

    try {
        return await fetchJson(url, requestOptions);
    } catch (error) {
        if (error.message !== "Unauthorized.") {
            throw error;
        }

        const token = window.prompt("Enter the admin API token for this site:");
        if (token === null) {
            throw error;
        }

        storeAdminToken(token);
        return fetchJson(url, {
            ...options,
            headers: withAdminTokenHeaders(options.headers || {}),
        });
    }
}

=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
function resetForm() {
    form.reset();
    form.slide_id.value = "";
    form.button_text.value = "Shop Now";
    form.redirect_link.value = "./index.php#shop";
    form.is_active.checked = true;
    submitButton.textContent = "Save slide";
}

function populateForm(slide) {
    form.slide_id.value = slide.id;
    form.title.value = slide.title;
    form.subtitle.value = slide.subtitle;
    form.image_url.value = slide.image_url;
    form.button_text.value = slide.button_text;
    form.redirect_link.value = slide.redirect_link;
    form.is_active.checked = Boolean(Number(slide.is_active));
    submitButton.textContent = "Update slide";
    window.scrollTo({ top: 0, behavior: "smooth" });
}

function tableRowMarkup(slide) {
    return `
        <tr>
            <td>#${escapeHTML(slide.id)}</td>
            <td>
                <strong>${escapeHTML(slide.title)}</strong>
                <div>${escapeHTML(slide.subtitle)}</div>
            </td>
            <td>${escapeHTML(slide.button_text)}</td>
            <td>${escapeHTML(slide.redirect_link)}</td>
            <td>
                <span class="status-pill ${Number(slide.is_active) ? "is-active" : ""}">
                    ${Number(slide.is_active) ? "Active" : "Inactive"}
                </span>
            </td>
            <td>
                <div class="table-actions">
                    <button type="button" data-edit-slide="${escapeHTML(slide.id)}">Edit</button>
                    <button type="button" data-delete-slide="${escapeHTML(slide.id)}">Delete</button>
                </div>
            </td>
        </tr>
    `;
}

function renderTable() {
    tableBody.innerHTML = state.slides.length
        ? state.slides.map(tableRowMarkup).join("")
        : `<tr><td colspan="6">No slides found.</td></tr>`;
}

function currentPayload() {
    return {
        title: form.title.value.trim(),
        subtitle: form.subtitle.value.trim(),
        image_url: form.image_url.value.trim(),
        button_text: form.button_text.value.trim(),
        redirect_link: form.redirect_link.value.trim(),
        is_active: form.is_active.checked,
    };
}

async function loadSlides() {
    try {
        const response = await fetchJson(endpoint);
        state.slides = response.data || [];
        state.demoMode = Boolean(response.demo_mode);
        renderTable();

        if (state.demoMode) {
            setBanner("Live hero slides are unavailable until the database connection and hero_slides table are ready. Saves stay disabled until that schema is restored.", "info");
        } else {
            setBanner("");
        }
    } catch (error) {
        setBanner(error.message, "error");
    }
}

async function saveSlide(event) {
    event.preventDefault();

    const slideId = form.slide_id.value.trim();
    const method = slideId ? "PUT" : "POST";
    const url = slideId ? `${endpoint}?id=${slideId}` : endpoint;

    try {
<<<<<<< HEAD
        await adminFetchJson(url, {
=======
        await fetchJson(url, {
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
            method,
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify(currentPayload()),
        });

        setBanner(slideId ? "Slide updated successfully." : "Slide created successfully.");
        resetForm();
        loadSlides();
    } catch (error) {
        setBanner(error.message, "error");
    }
}

async function deleteSlide(slideId) {
    const confirmed = window.confirm("Delete this hero slide?");
    if (!confirmed) {
        return;
    }

    try {
<<<<<<< HEAD
        await adminFetchJson(`${endpoint}?id=${slideId}`, {
=======
        await fetchJson(`${endpoint}?id=${slideId}`, {
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
            method: "DELETE",
        });
        setBanner("Slide deleted successfully.");
        loadSlides();
    } catch (error) {
        setBanner(error.message, "error");
    }
}

function bindEvents() {
    form.addEventListener("submit", saveSlide);
    resetButton.addEventListener("click", () => {
        resetForm();
        setBanner("");
    });

    tableBody.addEventListener("click", (event) => {
        const editButton = event.target.closest("[data-edit-slide]");
        if (editButton) {
            const slide = state.slides.find((item) => String(item.id) === editButton.dataset.editSlide);
            if (slide) {
                populateForm(slide);
            }
            return;
        }

        const deleteButton = event.target.closest("[data-delete-slide]");
        if (deleteButton) {
            deleteSlide(deleteButton.dataset.deleteSlide);
        }
    });
}

resetForm();
bindEvents();
loadSlides();
