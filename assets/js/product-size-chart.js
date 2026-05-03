import { closeLayer, escapeHTML, fetchJson, openLayer } from "./site.js";

const sizeGuideTrigger = document.querySelector("[data-size-guide-trigger]");
const sizeChartModal = document.querySelector("[data-size-chart-modal]");
const sizeChartTitle = document.querySelector("[data-size-chart-title]");
const sizeChartStatus = document.querySelector("[data-size-chart-status]");
const sizeChartTable = document.querySelector("[data-size-chart-table]");
const sizeChartPrimaryNote = document.querySelector("[data-size-chart-note-primary]");
const sizeChartSecondaryNote = document.querySelector("[data-size-chart-note-secondary]");
const sizeChartCloseButtons = document.querySelectorAll("[data-size-chart-close]");

const DEFAULT_NOTES = [
    "Model is 5'10 wearing size M",
    "For loose fit, go one size up",
];

const chartCache = new Map();

function getProductId() {
    const id = Number(new URLSearchParams(window.location.search).get("id"));
    return Number.isFinite(id) && id > 0 ? id : null;
}

function getProductLabel() {
    const label = document.querySelector("[data-product-name]")?.textContent?.trim() || "";
    return label ? `${label} Size Guide` : "Size Guide";
}

function renderStatus(message) {
    if (!sizeChartStatus) {
        return;
    }

    sizeChartStatus.hidden = false;
    sizeChartStatus.textContent = message;
}

function hideStatus() {
    if (!sizeChartStatus) {
        return;
    }

    sizeChartStatus.hidden = true;
    sizeChartStatus.textContent = "";
}

function applyNotes(notes = []) {
    const normalized = [...new Set(notes.map((note) => String(note ?? "").trim()).filter(Boolean))];
    const primary = normalized[0] || DEFAULT_NOTES[0];
    const secondary = normalized[1] || DEFAULT_NOTES[1];

    if (sizeChartPrimaryNote) {
        sizeChartPrimaryNote.textContent = primary;
    }

    if (sizeChartSecondaryNote) {
        sizeChartSecondaryNote.textContent = secondary;
        sizeChartSecondaryNote.hidden = secondary === "";
    }
}

function renderTableRows(rows) {
    if (!sizeChartTable) {
        return;
    }

    const showShoulder = rows.some((row) => String(row?.shoulder ?? "").trim());
    const headers = ["Size", "Chest", "Length"];

    if (showShoulder) {
        headers.push("Shoulder");
    }

    const headMarkup = headers.map((header) => `<th scope="col">${escapeHTML(header)}</th>`).join("");
    const bodyMarkup = rows
        .map((row) => {
            const cells = [
                escapeHTML(row.size_label),
                escapeHTML(row.chest),
                escapeHTML(row.length),
            ];

            if (showShoulder) {
                cells.push(escapeHTML(row.shoulder || "-"));
            }

            return `<tr>${cells.map((cell) => `<td>${cell}</td>`).join("")}</tr>`;
        })
        .join("");

    sizeChartTable.innerHTML = `
        <thead>
            <tr>${headMarkup}</tr>
        </thead>
        <tbody>${bodyMarkup}</tbody>
    `;
}

function clearTable() {
    if (sizeChartTable) {
        sizeChartTable.innerHTML = "";
    }
}

function getSizeChartEndpoint(productId) {
    return new URL(`./api/get_size_chart.php?product_id=${encodeURIComponent(String(productId))}`, window.location.href).toString();
}

async function fetchSizeChart(productId) {
    if (chartCache.has(productId)) {
        return chartCache.get(productId);
    }

    const payload = await fetchJson(getSizeChartEndpoint(productId));
    const normalized = {
        rows: Array.isArray(payload.data?.rows) ? payload.data.rows : [],
        notes: Array.isArray(payload.data?.notes) ? payload.data.notes : [],
        available: Boolean(payload.data?.available),
        message: String(payload.message || "").trim(),
    };

    chartCache.set(productId, normalized);

    return normalized;
}

async function openSizeChartModal() {
    if (!sizeGuideTrigger || !sizeChartModal || !sizeChartTable) {
        return;
    }

    const productId = getProductId();

    if (sizeChartTitle) {
        sizeChartTitle.textContent = getProductLabel();
    }

    clearTable();
    applyNotes([]);
    renderStatus("Loading size guide...");
    openLayer(sizeChartModal);

    if (!productId) {
        renderStatus("Size guide is unavailable for this product.");
        return;
    }

    try {
        const chart = await fetchSizeChart(productId);

        if (!chart.available || !chart.rows.length) {
            clearTable();
            applyNotes(chart.notes);
            renderStatus(chart.message || "Size guide is not available for this product yet.");
            return;
        }

        hideStatus();
        renderTableRows(chart.rows);
        applyNotes(chart.notes);
    } catch (error) {
        clearTable();
        applyNotes([]);
        renderStatus(error.message || "Size guide could not be loaded right now.");
    }
}

function closeSizeChartModal() {
    if (!sizeChartModal) {
        return;
    }

    closeLayer(sizeChartModal);
}

function bindSizeChartModal() {
    if (!sizeGuideTrigger || !sizeChartModal) {
        return;
    }

    sizeGuideTrigger.addEventListener("click", openSizeChartModal);

    sizeChartCloseButtons.forEach((button) => {
        button.addEventListener("click", closeSizeChartModal);
    });

    sizeChartModal.addEventListener("click", (event) => {
        if (event.target === sizeChartModal) {
            closeSizeChartModal();
        }
    });
}

bindSizeChartModal();
