<style>
/* ============================================================
   VELORA ADMIN THEME - MODERN, BRIGHT & VIBRANT LIGHT MODE
   ============================================================ */

/* Bright Ambient Mesh Background for Login */
.fi-simple-layout {
    background:
        radial-gradient(circle at 12% 18%, rgba(99, 102, 241, 0.16) 0%, transparent 42%),
        radial-gradient(circle at 88% 15%, rgba(168, 85, 247, 0.14) 0%, transparent 42%),
        radial-gradient(circle at 82% 84%, rgba(236, 72, 153, 0.11) 0%, transparent 42%),
        radial-gradient(circle at 18% 85%, rgba(14, 165, 233, 0.14) 0%, transparent 42%),
        linear-gradient(135deg, #f8fafc 0%, #eef2ff 50%, #f5f3ff 100%) !important;
    min-height: 100vh !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
}

.fi-simple-main-ctn {
    display: flex !important;
    flex-grow: 1 !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    padding: 1.5rem !important;
}

/* Single Unified Light Glassmorphism Card */
.fi-simple-main {
    background: rgba(255, 255, 255, 0.94) !important;
    backdrop-filter: blur(24px) !important;
    -webkit-backdrop-filter: blur(24px) !important;
    border: 1px solid rgba(226, 232, 240, 0.9) !important;
    border-radius: 1.5rem !important;
    box-shadow: 0 25px 50px -12px rgba(79, 70, 229, 0.12), 0 0 0 1px rgba(99, 102, 241, 0.04) !important;
    max-width: 28rem !important;
    width: 100% !important;
    padding: 2.25rem 2rem !important;
    margin: 0 auto !important;
    box-sizing: border-box !important;
}

.fi-simple-page {
    width: 100% !important;
}

.fi-simple-page-content {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    padding: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 1.25rem !important;
    row-gap: 1.25rem !important;
    width: 100% !important;
}

.fi-simple-page-content > div.fi-grid {
    display: flex !important;
    flex-direction: column !important;
    gap: 1rem !important;
    width: 100% !important;
}

/* Header & Logo Alignment */
.fi-simple-header {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    margin-bottom: 0.5rem !important;
    text-align: center !important;
}

.fi-simple-header .fi-logo {
    height: auto !important;
    margin-bottom: 0.5rem !important;
    display: flex !important;
    justify-content: center !important;
    text-align: center !important;
}

.fi-simple-header .velora-brand-wrapper {
    justify-content: center !important;
}

.fi-simple-header-heading {
    font-size: 1.15rem !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    margin-top: 0.35rem !important;
    letter-spacing: -0.01em !important;
    text-align: center !important;
}

/* Polished Light Form Inputs on Login */
.fi-simple-layout input {
    border-radius: 0.75rem !important;
    background: #ffffff !important;
    border: 1px solid #cbd5e1 !important;
    color: #0f172a !important;
    padding-top: 0.65rem !important;
    padding-bottom: 0.65rem !important;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.fi-simple-layout input:focus {
    border-color: #4f46e5 !important;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.16) !important;
}

/* Primary Submit Button */
.fi-simple-layout button[type="submit"],
.fi-btn-color-primary.fi-color-primary {
    border-radius: 0.75rem !important;
    font-weight: 700 !important;
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;
    box-shadow: 0 6px 18px -4px rgba(79, 70, 229, 0.4) !important;
    border: none !important;
    color: #ffffff !important;
    transition: all 0.2s ease !important;
}

.fi-simple-layout button[type="submit"]:hover,
.fi-btn-color-primary.fi-color-primary:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 10px 24px -4px rgba(79, 70, 229, 0.5) !important;
    filter: brightness(1.06) !important;
}

/* ============================================================
   INSIDE ADMIN PANEL - MODERN BRIGHT DASHBOARD STYLING
   ============================================================ */

.fi-body {
    background:
        radial-gradient(circle at 90% 0%, rgba(99, 102, 241, 0.06) 0%, transparent 35%),
        radial-gradient(circle at 20% 0%, rgba(168, 85, 247, 0.05) 0%, transparent 35%),
        #f8fafc !important;
}

.fi-sidebar {
    background-color: #ffffff !important;
    border-right: 1px solid #e2e8f0 !important;
    box-shadow: 4px 0 24px -12px rgba(15, 23, 42, 0.05) !important;
}

.fi-sidebar-header {
    padding: 1.25rem 1.35rem !important;
    border-bottom: 1px solid #f1f5f9 !important;
}

.fi-sidebar-nav-groups {
    gap: 0.5rem !important;
}

.fi-sidebar-group-items {
    gap: 0.45rem !important;
}

.fi-sidebar-item-btn {
    border-radius: 0.9rem !important;
    padding: 0.9rem 1.15rem !important;
    gap: 0.95rem !important;
    font-weight: 600 !important;
    transition: all 0.2s ease !important;
}

.fi-sidebar-item-btn:hover {
    background: #f1f5f9 !important;
    transform: translateX(3px) !important;
}

.fi-sidebar-item-label {
    font-size: 1.15rem !important;
    line-height: 1.65rem !important;
    font-weight: 600 !important;
    letter-spacing: -0.01em !important;
    color: #334155 !important;
}

.fi-sidebar-item-icon {
    width: 1.55rem !important;
    height: 1.55rem !important;
    color: #64748b !important;
}

.fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
    background: linear-gradient(135deg, #4f46e5 0%, #6d28d9 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 8px 18px -4px rgba(79, 70, 229, 0.38) !important;
}

.fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
.fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon {
    color: #ffffff !important;
    font-weight: 700 !important;
}

.fi-topbar {
    background: rgba(255, 255, 255, 0.85) !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
    border-bottom: 1px solid #e2e8f0 !important;
}

.fi-main {
    padding-inline: 2rem !important;
}

.fi-header-heading {
    font-size: 1.875rem !important;
    line-height: 2.25rem !important;
    font-weight: 800 !important;
    letter-spacing: -0.025em !important;
    color: #0f172a !important;
}

/* Modern Elevated Cards for Stats, Charts & Tables */
.fi-wi-stats-overview-stat {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-top-width: 4px !important;
    border-radius: 1.125rem !important;
    padding: 1.35rem 1.5rem !important;
    box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05) !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease !important;
}

.fi-wi-stats-overview-stat:nth-child(1) {
    border-top-color: #10b981 !important;
    background: linear-gradient(180deg, rgba(16, 185, 129, 0.04) 0%, #ffffff 35%) !important;
}

.fi-wi-stats-overview-stat:nth-child(2) {
    border-top-color: #f43f5e !important;
    background: linear-gradient(180deg, rgba(244, 63, 94, 0.04) 0%, #ffffff 35%) !important;
}

.fi-wi-stats-overview-stat:nth-child(3) {
    border-top-color: #4f46e5 !important;
    background: linear-gradient(180deg, rgba(79, 70, 229, 0.05) 0%, #ffffff 35%) !important;
}

.fi-wi-stats-overview-stat:nth-child(4) {
    border-top-color: #0ea5e9 !important;
    background: linear-gradient(180deg, rgba(14, 165, 233, 0.04) 0%, #ffffff 35%) !important;
}

.fi-wi-stats-overview-stat:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 12px 28px -6px rgba(79, 70, 229, 0.12) !important;
}

.fi-wi-stats-overview-stat-label {
    font-size: 1rem !important;
    font-weight: 600 !important;
    color: #475569 !important;
}

.fi-wi-stats-overview-stat-value {
    font-size: 2.1rem !important;
    line-height: 2.5rem !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    margin-top: 0.35rem !important;
}

.fi-wi-stats-overview-stat-description {
    font-size: 0.925rem !important;
    font-weight: 500 !important;
    margin-top: 0.4rem !important;
}

.fi-section,
.fi-ta-ctn,
.fi-wi-chart {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 1.25rem !important;
    box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05) !important;
    overflow: hidden !important;
}

.fi-section-header-heading,
.fi-ta-header-heading {
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    color: #0f172a !important;
}

.fi-section-header-description,
.fi-ta-header-description {
    font-size: 0.925rem !important;
    color: #64748b !important;
    margin-top: 0.2rem !important;
}

/* Marketplace-grade Readable Table Typography */
.fi-ta-header-cell-label {
    font-size: 0.85rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.03em !important;
    color: #475569 !important;
}

.fi-ta-text-item-label,
.fi-ta-text {
    font-size: 1rem !important;
    line-height: 1.5 !important;
}

.fi-ta-text-description {
    font-size: 0.9rem !important;
    color: #64748b !important;
}

.fi-ta-cell > :not(input[type="checkbox"]):not(.fi-checkbox-input) {
    padding-top: 0.85rem !important;
    padding-bottom: 0.85rem !important;
}

.fi-checkbox-input,
.fi-ta-table input[type="checkbox"] {
    width: 1.15rem !important;
    height: 1.15rem !important;
    min-width: 1.15rem !important;
    min-height: 1.15rem !important;
    padding: 0 !important;
    border-radius: 0.35rem !important;
    background-repeat: no-repeat !important;
    background-position: center !important;
    background-size: 100% 100% !important;
    cursor: pointer !important;
}

.fi-ta-actions .fi-link,
.fi-ta-actions .fi-btn {
    font-size: 0.9rem !important;
    font-weight: 600 !important;
}

.fi-badge {
    border-radius: 9999px !important;
    font-size: 0.8125rem !important;
    padding: 0.25rem 0.65rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.02em !important;
}

/* ============================================================
   FORM INPUTS, LABELS & ACTION BUTTONS (BUAT PESANAN/PRODUK/KATEGORI)
   ============================================================ */

.fi-breadcrumbs-item-label {
    font-size: 0.95rem !important;
    font-weight: 600 !important;
}

.fi-fo-field-label-content {
    font-size: 1rem !important;
    line-height: 1.5rem !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    margin-bottom: 0.25rem !important;
}

.fi-input-wrp {
    border-radius: 0.75rem !important;
    min-height: 2.95rem !important;
    border-color: #cbd5e1 !important;
    background-color: #ffffff !important;
}

.fi-input-wrp:focus-within {
    border-color: #4f46e5 !important;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
}

.fi-input,
.fi-select-input,
.fi-textarea {
    font-size: 1rem !important;
    line-height: 1.5rem !important;
    padding-top: 0.65rem !important;
    padding-bottom: 0.65rem !important;
    color: #0f172a !important;
}

.fi-input-wrp-label,
.fi-input-wrp-prefix,
.fi-input-wrp-suffix {
    font-size: 0.95rem !important;
    font-weight: 600 !important;
}

.fi-fo-field-wrp-helper-text {
    font-size: 0.875rem !important;
    line-height: 1.35rem !important;
    color: #64748b !important;
    margin-top: 0.35rem !important;
}

.fi-fo-field-wrp-error-message {
    font-size: 0.875rem !important;
    font-weight: 600 !important;
}

.fi-section-content {
    padding: 1.75rem !important;
}

.fi-form-actions .fi-btn,
.fi-header-actions .fi-btn {
    font-size: 0.975rem !important;
    font-weight: 700 !important;
    padding: 0.65rem 1.35rem !important;
    border-radius: 0.75rem !important;
}

/* Smooth horizontal table scroll on smaller screens */
.fi-ta-content {
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
}

/* ============================================================
   MOBILE RESPONSIVE OVERRIDES (< 640px)
   ============================================================ */
@media (max-width: 640px) {
    .fi-main {
        padding-inline: 0.75rem !important;
    }

    .fi-header-heading {
        font-size: 1.45rem !important;
        line-height: 1.9rem !important;
    }

    .fi-wi-stats-overview-stat {
        padding: 1.05rem 1.15rem !important;
    }

    .fi-wi-stats-overview-stat-value {
        font-size: 1.6rem !important;
        line-height: 2rem !important;
    }

    .fi-section-content {
        padding: 1rem !important;
    }

    .fi-section-header-heading,
    .fi-ta-header-heading {
        font-size: 1.1rem !important;
    }

    .fi-simple-main-ctn {
        padding: 0.85rem !important;
    }

    .fi-simple-main {
        padding: 1.5rem 1.25rem !important;
        border-radius: 1.25rem !important;
    }

    .fi-form-actions {
        flex-wrap: wrap !important;
        gap: 0.5rem !important;
    }

    .fi-form-actions .fi-btn,
    .fi-header-actions .fi-btn {
        font-size: 0.9rem !important;
        padding: 0.6rem 1rem !important;
    }

    .fi-topbar .velora-brand-wrapper > div:first-child {
        width: 34px !important;
        height: 34px !important;
        border-radius: 10px !important;
    }

    .fi-topbar .velora-brand-wrapper span {
        font-size: 18px !important;
    }

    .fi-topbar .velora-brand-wrapper > div:last-child > span {
        font-size: 8.5px !important;
    }

    .fi-ta-header-toolbar {
        flex-wrap: wrap !important;
        gap: 0.65rem !important;
    }

    .fi-ta-search-field {
        width: 100% !important;
    }
}
</style>
