@php
    $primary = e($theme['primary_color'] ?? '#0F1E3D');
    $secondary = e($theme['secondary_color'] ?? $theme['accent_color'] ?? '#C9A25A');
    $processBg = e($theme['process_btn_bg'] ?? $primary);
    $processHoverBg = e($theme['process_btn_hover_bg'] ?? '#0A1429');
    $cancelBg = e($theme['cancel_btn_bg'] ?? 'rgba(255, 255, 255, 0.35)');
    $cancelHoverBg = e($theme['cancel_btn_hover_bg'] ?? 'rgba(255, 255, 255, 0.55)');
    $cancelText = e($theme['cancel_btn_text'] ?? $primary);
    $dropdownActiveText = e($theme['dropdown_active_text'] ?? $primary);
    $dropdownActiveBg = e($theme['dropdown_active_bg'] ?? 'rgba(15, 30, 61, 0.08)');
    $subtabActiveBg = e($theme['subtab_active_bg'] ?? $primary);
    $subtabActiveText = e($theme['subtab_active_text'] ?? '#ffffff');
    $sidebarBg = e($theme['sidebar_bg_color'] ?? 'rgba(255, 255, 255, 0.35)');
    $sidebarText = e($theme['sidebar_text_color'] ?? '#3c3c43');
    $sidebarIcon = e($theme['sidebar_icon_color'] ?? '#C9A25A');
    $sidebarActive = e($theme['sidebar_active_color'] ?? $primary);
    $sidebarHover = e($theme['sidebar_hover_color'] ?? 'rgba(0, 0, 0, 0.04)');
    $headerBg = e($theme['header_bg_color'] ?? 'rgba(255, 255, 255, 0.35)');
    $headerText = e($theme['header_text_color'] ?? $primary);
    $iconColor = e($theme['icon_color'] ?? '#C9A25A');
    $iconEdit = e($theme['icon_color_edit'] ?? '#0284C7');
    $iconDelete = e($theme['icon_color_delete'] ?? '#C9A25A');
    $shadowColor = e($theme['shadow_color'] ?? '#0F1E3D');
    $mode = e($theme['default_theme_mode'] ?? 'light');
    $faviconPath = $branding['favicon_path'] ?? null;
    $faviconUrl = ! empty($faviconPath) ? asset('storage/' . ltrim($faviconPath, '/')) . '?v=' . md5($faviconPath) : null;
@endphp

@if ($faviconUrl)
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
@endif

<script>
    (function() {
        var mode = '{{ $mode }}';
        function syncMode() {
            if (mode === 'light') {
                localStorage.setItem('theme', 'light');
                document.documentElement.classList.remove('dark');
            } else if (mode === 'dark') {
                localStorage.setItem('theme', 'dark');
                document.documentElement.classList.add('dark');
            } else {
                localStorage.setItem('theme', 'system');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', prefersDark);
            }
        }
        syncMode();
        document.addEventListener('DOMContentLoaded', syncMode);
        document.addEventListener('livewire:navigated', syncMode);
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function() {
                if (mode === 'system') syncMode();
            });
        }
    })();
</script>

<style>
    :root {
        --jc-primary: {{ $primary }};
        --jc-secondary: {{ $secondary }};
        --jc-process-bg: {{ $processBg }};
        --jc-process-hover-bg: {{ $processHoverBg }};
        --jc-cancel-bg: {{ $cancelBg }};
        --jc-cancel-hover-bg: {{ $cancelHoverBg }};
        --jc-cancel-text: {{ $cancelText }};
        --jc-dropdown-active-text: {{ $dropdownActiveText }};
        --jc-dropdown-active-bg: {{ $dropdownActiveBg }};
        --jc-subtab-active-bg: {{ $subtabActiveBg }};
        --jc-subtab-active-text: {{ $subtabActiveText }};
        --jc-sidebar-bg: {{ $sidebarBg }};
        --jc-sidebar-text: {{ $sidebarText }};
        --jc-sidebar-icon: {{ $sidebarIcon }};
        --jc-sidebar-active: {{ $sidebarActive }};
        --jc-sidebar-hover: {{ $sidebarHover }};
        --jc-header-bg: {{ $headerBg }};
        --jc-header-text: {{ $headerText }};
        --jc-icon-color: {{ $iconColor }};
        --jc-icon-edit: {{ $iconEdit }};
        --jc-icon-delete: {{ $iconDelete }};
        --jc-shadow-color: {{ $shadowColor }};
    }

    /* Image 1 & 3 Soft Periwinkle-Slate Light Gradient Canvas */
    html:not(.dark),
    html:not(.dark) body,
    html:not(.dark) .fi-body,
    html:not(.dark) .fi-layout,
    html:not(.dark) .fi-main,
    html:not(.dark) .fi-main-ctn {
        background: linear-gradient(135deg, #E8ECF8 0%, #EFF2FA 28%, #F4F6FB 65%, #F7F8FC 100%) fixed !important;
        color: #0F1E3D !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }

    html.dark,
    html.dark body,
    html.dark .fi-body,
    html.dark .fi-layout,
    html.dark .fi-main,
    html.dark .fi-main-ctn {
        background: #0B1120 !important;
        color: #F1F5F9 !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }

    /* Sidebar (Image 1 & Image 3) */
    .fi-sidebar {
        background-color: var(--jc-sidebar-bg) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        color: var(--jc-sidebar-text) !important;
        border-right: 1px solid rgba(15, 30, 61, 0.08) !important;
        position: relative !important;
    }
    html.dark .fi-sidebar {
        background-color: rgba(15, 23, 42, 0.92) !important;
        color: #E2E8F0 !important;
        border-right: 1px solid rgba(148, 163, 184, 0.16) !important;
    }
    @media (min-width: 1024px) {
        .fi-sidebar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            bottom: 0 !important;
            height: 100vh !important;
            width: 16.5rem !important;
            z-index: 35 !important;
            display: flex !important;
            flex-direction: column !important;
        }
        .fi-main-ctn {
            margin-left: 16.5rem !important;
            transition: margin-left 0.2s ease !important;
        }
        .fi-body-has-topbar .fi-sidebar-header-ctn,
        .fi-body-has-topbar .fi-sidebar-header-logo-ctn {
            display: flex !important;
        }
        .fi-topbar-ctn {
            padding-left: 16.5rem !important;
            transition: padding-left 0.2s ease !important;
        }
        body.sms-sidebar-collapsed .fi-sidebar {
            width: 4.5rem !important;
        }
        body.sms-sidebar-collapsed .fi-main-ctn {
            margin-left: 4.5rem !important;
        }
        body.sms-sidebar-collapsed .fi-topbar-ctn {
            padding-left: 4.5rem !important;
        }
        body.sms-sidebar-collapsed .fi-sidebar-group-label,
        body.sms-sidebar-collapsed .fi-sidebar-item-label,
        body.sms-sidebar-collapsed .fi-sidebar-group-collapse-btn,
        body.sms-sidebar-collapsed .sms-sidebar-footer span,
        body.sms-sidebar-collapsed .sms-brand-title,
        body.sms-sidebar-collapsed .sms-brand-title + div {
            display: none !important;
        }
        body.sms-sidebar-collapsed .fi-sidebar-nav {
            padding: 6px 4px 16px !important;
        }
        body.sms-sidebar-collapsed .fi-sidebar-item-btn {
            width: 42px !important;
            height: 42px !important;
            justify-content: center !important;
            align-items: center !important;
            padding: 0 !important;
            margin: 3px auto !important;
            border-radius: 9999px !important;
        }
        body.sms-sidebar-collapsed .fi-sidebar-item-btn::after {
            display: none !important;
        }
        body.sms-sidebar-collapsed .sms-sidebar-footer {
            padding: 10px 6px !important;
        }
        body.sms-sidebar-collapsed .sms-sidebar-footer button {
            justify-content: center !important;
            padding: 10px 0 !important;
        }
        body.sms-sidebar-collapsed .sms-sidebar-collapse-fab svg {
            transform: rotate(180deg);
        }
        body.sms-sidebar-collapsed:has(.fi-sidebar:hover) [data-tippy-root] {
            display: none !important;
        }
        .sms-collapsed-tooltip {
            position: fixed;
            z-index: 999;
            background: #0F1E3D;
            color: #FFFFFF;
            padding: 7px 12px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(15, 30, 61, 0.25);
            pointer-events: none;
            white-space: nowrap;
            display: none;
        }
        .sms-collapsed-tooltip-group {
            font-size: 10.5px;
            font-weight: 500;
            color: #C9A25A;
            margin-bottom: 1px;
        }
        .fi-topbar-start {
            display: none !important;
        }
    }
    .fi-sidebar-header {
        background: transparent !important;
        border-bottom: none !important;
        padding: 16px 16px 12px !important;
        flex-shrink: 0 !important;
    }
    .fi-sidebar-nav {
        padding: 6px 8px 16px !important;
        flex: 1 1 auto !important;
        overflow-y: auto !important;
        scrollbar-width: thin !important;
        scrollbar-color: rgba(15, 30, 61, 0.16) transparent !important;
    }
    .fi-sidebar-nav::-webkit-scrollbar {
        width: 5px;
    }
    .fi-sidebar-nav::-webkit-scrollbar-thumb {
        background: rgba(15, 30, 61, 0.16);
        border-radius: 9999px;
    }
    .fi-sidebar .fi-sidebar-group-label {
        font-size: 11px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        color: #94A3B8 !important;
        padding-left: 12px !important;
    }
    .fi-sidebar .fi-sidebar-item-btn {
        border-radius: 9999px !important;
        padding: 8px 14px !important;
        margin: 1px 4px !important;
        transition: background-color 0.15s ease, color 0.15s ease !important;
    }
    .fi-sidebar .fi-sidebar-item-label {
        color: var(--jc-sidebar-text) !important;
        font-size: 13.5px !important;
        font-weight: 500 !important;
    }
    .fi-sidebar .fi-sidebar-item-icon {
        color: var(--jc-sidebar-icon) !important;
        width: 18px !important;
        height: 18px !important;
    }
    .fi-sidebar .fi-sidebar-item-btn:hover {
        background-color: var(--jc-sidebar-hover) !important;
    }

    /* Active Sidebar Menu Item — Exact Image 1 Navy Pill + Gold Dot */
    .fi-sidebar .fi-sidebar-item.fi-active > a.fi-sidebar-item-btn,
    .fi-sidebar .fi-sidebar-item-active > a.fi-sidebar-item-btn,
    .fi-sidebar a[aria-current="page"].fi-sidebar-item-btn {
        background-color: var(--jc-sidebar-active) !important;
        color: #ffffff !important;
        border-radius: 9999px !important;
        box-shadow: 0 4px 14px rgba(15, 30, 61, 0.22) !important;
    }
    .fi-sidebar .fi-sidebar-item.fi-active > a.fi-sidebar-item-btn *,
    .fi-sidebar .fi-sidebar-item-active > a.fi-sidebar-item-btn *,
    .fi-sidebar a[aria-current="page"].fi-sidebar-item-btn * {
        color: #ffffff !important;
        font-weight: 600 !important;
    }
    .fi-sidebar .fi-sidebar-item.fi-active > a.fi-sidebar-item-btn::after,
    .fi-sidebar .fi-sidebar-item-active > a.fi-sidebar-item-btn::after,
    .fi-sidebar a[aria-current="page"].fi-sidebar-item-btn::after {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: var(--jc-secondary);
        margin-left: auto;
        flex-shrink: 0;
    }

    /* Sidebar Collapse Circle Button (<) — Red Box #1 in Image 1 */
    .sms-sidebar-collapse-fab {
        position: absolute;
        top: 64px;
        right: -14px;
        z-index: 40;
        width: 28px;
        height: 28px;
        border-radius: 9999px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        box-shadow: 0 2px 8px rgba(15, 30, 61, 0.10);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3C3C43;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .sms-sidebar-collapse-fab:hover {
        box-shadow: 0 4px 12px rgba(15, 30, 61, 0.16);
    }

    /* Top Header Bar (Image 1) */
    .fi-topbar,
    .fi-topbar > nav {
        background-color: var(--jc-header-bg) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        color: var(--jc-header-text) !important;
        border-bottom: 1px solid rgba(15, 30, 61, 0.07) !important;
        box-shadow: none !important;
    }
    .sms-topbar-back-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 9999px;
        background: rgba(15, 30, 61, 0.07);
        color: #3C3C43;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
    }
    .sms-topbar-back-pill:hover {
        background: rgba(15, 30, 61, 0.12);
    }
    .fi-global-search-field .fi-input-wrp {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
        min-width: 280px;
        box-shadow: 0 1px 3px rgba(15, 30, 61, 0.04) !important;
    }
    .fi-global-search-field svg {
        color: var(--jc-icon-color) !important;
    }
    .fi-topbar .fi-user-menu-trigger {
        background: rgba(255, 255, 255, 0.85) !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
        padding: 4px 12px !important;
    }
    .fi-topbar .fi-icon-btn svg {
        color: var(--jc-icon-color) !important;
    }

    /* Connected Page Tab + Main White Card (Image 1 Red Box #5) */
    .fi-page {
        padding-top: 12px !important;
    }
    .fi-page > .fi-page-header-main-ctn {
        gap: 0 !important;
        row-gap: 0 !important;
    }
    .fi-header {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
        align-items: flex-end !important;
    }
    .fi-header-heading {
        display: inline-flex !important;
        align-items: center !important;
        background: #FFFFFF !important;
        color: #0F1E3D !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        padding: 10px 24px !important;
        border: 1px solid #E5E7EB !important;
        border-bottom: 1px solid #FFFFFF !important;
        border-radius: 14px 14px 0 0 !important;
        margin-bottom: -1px !important;
        position: relative !important;
        z-index: 3 !important;
        box-shadow: 0 -2px 10px rgba(15, 30, 61, 0.02) !important;
    }
    .fi-breadcrumbs {
        display: none !important;
    }
    .fi-page-main {
        background: #FFFFFF !important;
        border: 1px solid #E5E7EB !important;
        border-radius: 0 18px 18px 18px !important;
        padding: 20px 22px !important;
        box-shadow: 0 8px 28px rgba(15, 30, 61, 0.05) !important;
    }
    @media (min-width: 768px) {
        .fi-page:has(.fi-header-actions-ctn) .fi-header-actions-ctn {
            margin-bottom: -56px;
            padding-right: 22px;
            padding-top: 16px;
            position: relative;
            z-index: 4;
        }
        .fi-page:has(.fi-header-actions-ctn):not(:has(.fi-tabs)) .fi-page-main {
            padding-top: 68px !important;
        }
    }

    /* Primary & Cancel Pill Buttons (Image 1 & Image 3) */
    .fi-btn.fi-color-primary,
    .fi-btn.fi-color-primary *,
    button[type="submit"].fi-btn,
    button[type="submit"].fi-btn * {
        color: #ffffff !important;
    }
    .fi-btn.fi-color-primary,
    button[type="submit"].fi-btn {
        background-color: var(--jc-process-bg) !important;
        border-color: var(--jc-process-bg) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        padding-left: 1.25rem !important;
        padding-right: 1.25rem !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 8px rgba(15, 30, 61, 0.14) !important;
    }
    .fi-btn.fi-color-primary:hover,
    button[type="submit"].fi-btn:hover {
        background-color: var(--jc-process-hover-bg) !important;
    }
    .fi-btn.fi-color-gray {
        background-color: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        color: var(--jc-cancel-text) !important;
        border-radius: 10px !important;
    }

    /* Filter Sub-tabs Pill Container (Left-aligned in Green Box) */
    .fi-sc-tabs,
    .fi-page-main > .fi-sc > .fi-sc-component:has(.fi-tabs) {
        display: flex !important;
        justify-content: flex-start !important;
        width: 100% !important;
    }
    .fi-tabs {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        padding: 4px !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 9999px !important;
        background: #FFFFFF !important;
        box-shadow: none !important;
        margin-left: 0 !important;
        margin-right: auto !important;
    }
    .fi-tabs-item {
        border-radius: 9999px !important;
        padding: 6px 15px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #3C3C43 !important;
    }
    .fi-tabs-item.fi-active,
    .fi-tabs-item.fi-active *,
    .fi-tabs-item[aria-selected="true"],
    .fi-tabs-item[aria-selected="true"] * {
        background-color: var(--jc-subtab-active-bg) !important;
        color: var(--jc-subtab-active-text, #ffffff) !important;
        font-weight: 600 !important;
    }

    /* Dropdown Active Item & Choices.js Select Menu (Image 1 & Image 3) */
    .fi-dropdown-list-item.fi-active,
    .fi-select-input-ctn .choices__list--dropdown .choices__item--selectable.is-highlighted,
    .fi-select-input-ctn .choices__list--dropdown .choices__item--selectable.is-selected,
    [role="option"][aria-selected="true"],
    [role="option"]:hover {
        color: var(--jc-dropdown-active-text, #0F1E3D) !important;
        background-color: var(--jc-dropdown-active-bg, rgba(15, 30, 61, 0.08)) !important;
        font-weight: 600 !important;
    }
    .fi-select-input-ctn .choices__list--dropdown,
    .fi-dropdown-panel {
        border-radius: 12px !important;
        border: 1px solid #E5E7EB !important;
        box-shadow: 0 10px 28px rgba(15, 30, 61, 0.12) !important;
    }

    /* Multi-Step Wizard Stepper (Images 5 & 6) */
    .fi-fo-wizard {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        max-width: 920px;
        margin: 0 auto;
    }
    .fi-fo-wizard-header {
        background: #F8FAFC !important;
        border: 1px solid #E5E7EB !important;
        border-radius: 16px !important;
        padding: 14px 24px !important;
        margin-bottom: 18px !important;
        box-shadow: none !important;
    }
    .fi-fo-wizard-header-step-indicator {
        background-color: #FFFFFF !important;
        color: #64748B !important;
        border: 1.5px solid #CBD5E1 !important;
    }
    .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-indicator {
        background-color: var(--jc-primary, #0F1E3D) !important;
        border-color: var(--jc-primary, #0F1E3D) !important;
        color: #FFFFFF !important;
    }
    .fi-fo-wizard-header-step.fi-completed .fi-fo-wizard-header-step-indicator {
        background-color: #22C55E !important;
        border-color: #22C55E !important;
        color: #FFFFFF !important;
    }
    .fi-fo-wizard-header-step-label {
        font-size: 13px !important;
        font-weight: 600 !important;
    }
    .fi-fo-wizard-step {
        background: transparent !important;
        border: none !important;
        padding: 4px 0 12px !important;
    }
    .fi-fo-wizard-footer {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding-top: 14px !important;
        border-top: 1px solid #F1F5F9 !important;
    }
    html.dark .fi-fo-wizard-header {
        background: #1E293B !important;
        border-color: #334155 !important;
    }

    /* Inner Table Card (Image 1 Red Boxes #7 - #12) */
    .fi-ta-ctn,
    .fi-section {
        background-color: #ffffff !important;
        border-radius: 14px !important;
        border: 1px solid #E5E7EB !important;
        box-shadow: none !important;
        overflow: visible !important;
    }
    .fi-ta-header-toolbar {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 14px 18px !important;
        border-bottom: 1px solid #F1F5F9 !important;
        background: #FFFFFF !important;
        gap: 8px !important;
        flex-wrap: nowrap !important;
    }
    .fi-ta-header-toolbar > div:empty {
        display: none !important;
    }
    .fi-ta-header-toolbar > div:has(.fi-ta-search-field) {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex: 1 1 auto !important;
        width: auto !important;
        gap: 8px !important;
        flex-wrap: nowrap !important;
    }
    .sms-ta-toolbar-controls {
        flex-shrink: 0 !important;
    }
    .fi-ta-search-field {
        order: -1 !important;
        margin-right: auto !important;
        min-width: 260px !important;
    }
    .fi-ta-search-field .fi-input-wrp {
        border-radius: 10px !important;
        border: 1px solid #E2E8F0 !important;
        background: #FFFFFF !important;
    }
    .fi-ta-search-field svg {
        color: var(--jc-icon-color) !important;
    }
    .fi-ta-header-toolbar .fi-icon-btn:not(.fi-hidden),
    .fi-ta-header-toolbar .fi-btn:not(.fi-hidden) {
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
        background: #FFFFFF !important;
        height: 36px !important;
        padding: 0 12px !important;
        gap: 6px !important;
    }
    @media (min-width: 1024px) {
        .fi-ta-header-toolbar .fi-ta-actions .fi-icon-btn,
        .fi-ta-header-toolbar .fi-dropdown-trigger > .fi-icon-btn {
            display: none !important;
        }
    }
    .fi-ta-header-toolbar .fi-ta-col-manager-trigger-btn,
    .fi-ta-header-toolbar button[title="Columns"] {
        width: auto !important;
    }
    .fi-ta-header-toolbar .fi-icon-btn .fi-sr-only {
        position: static !important;
        width: auto !important;
        height: auto !important;
        clip: auto !important;
        clip-path: none !important;
        overflow: visible !important;
        white-space: nowrap !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #3C3C43 !important;
    }
    .fi-ta-header-toolbar .fi-icon-btn svg,
    .fi-ta-header-toolbar .fi-btn svg {
        color: var(--jc-icon-color) !important;
    }
    /* Columns Dropdown (Image 2) */
    .fi-ta-col-manager-dropdown-panel,
    .fi-dropdown-panel:has(.fi-ta-col-manager-items) {
        border-radius: 14px !important;
        border: 1px solid #E5E7EB !important;
        box-shadow: 0 10px 30px rgba(15, 30, 61, 0.12) !important;
        padding: 10px 14px !important;
        min-width: 210px !important;
        max-height: 300px !important;
        overflow-y: auto !important;
        z-index: 50 !important;
    }
    .fi-ta-col-manager-header {
        font-size: 12px !important;
        font-weight: 600 !important;
        color: #64748B !important;
        padding-bottom: 6px !important;
    }
    .fi-ta-col-manager-items {
        gap: 6px !important;
    }
    .fi-ta-col-manager-label {
        font-size: 13.5px !important;
        font-weight: 500 !important;
        color: #1E293B !important;
        gap: 10px !important;
    }
    .fi-checkbox-input:checked {
        background-color: var(--jc-primary) !important;
        border-color: var(--jc-primary) !important;
    }

    /* Dashed FileUpload Dropzone (Image 1 -> School Logo & Browser Favicon) */
    .fi-fo-file-upload .filepond--panel-root {
        background-color: #FFFFFF !important;
        border: 1.5px dashed #CBD5E1 !important;
        border-radius: 14px !important;
    }
    .fi-fo-file-upload .filepond--drop-label {
        color: #64748B !important;
        font-size: 13.5px !important;
    }
    .fi-fo-file-upload .filepond--label-action {
        color: #0F1E3D !important;
        font-weight: 600 !important;
        text-decoration: underline !important;
    }
    html.dark .fi-fo-file-upload .filepond--panel-root {
        background-color: #1E293B !important;
        border-color: #475569 !important;
    }
    html.dark .fi-fo-file-upload .filepond--drop-label,
    html.dark .fi-fo-file-upload .filepond--label-action {
        color: #E2E8F0 !important;
    }

    /* Add / Edit Form Cards, Inputs & Modals */
    .fi-fo-section,
    .fi-section {
        background: #FFFFFF !important;
        border: 1px solid #E5E7EB !important;
        border-radius: 16px !important;
        box-shadow: 0 2px 10px rgba(15, 30, 61, 0.03) !important;
    }
    .fi-section-header-heading {
        color: #0F1E3D !important;
        font-weight: 600 !important;
        font-size: 15px !important;
    }
    .fi-fo-field-wrp-label label {
        color: #3C3C43 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
    }
    .fi-input-wrp {
        border-radius: 10px !important;
        border: 1px solid #E2E8F0 !important;
        background: #FFFFFF !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
    }
    .fi-input-wrp:focus-within {
        border-color: var(--jc-primary, #0F1E3D) !important;
        box-shadow: 0 0 0 3px rgba(15, 30, 61, 0.08) !important;
    }
    .fi-modal-window {
        border-radius: 18px !important;
        border: 1px solid #E5E7EB !important;
        box-shadow: 0 20px 50px rgba(15, 30, 61, 0.18) !important;
    }
    html.dark .fi-fo-section,
    html.dark .fi-section,
    html.dark .fi-modal-window {
        background: #111827 !important;
        border-color: #1F2937 !important;
    }
    html.dark .fi-section-header-heading,
    html.dark .fi-fo-field-wrp-label label {
        color: #F1F5F9 !important;
    }
    html.dark .fi-input-wrp {
        background: #1E293B !important;
        border-color: #334155 !important;
    }

    /* Toast Notifications (Image 3) */
    .fi-no-notification {
        background-color: #FFFFFF !important;
        border: 1px solid #E5E7EB !important;
        border-radius: 16px !important;
        box-shadow: 0 12px 32px rgba(15, 30, 61, 0.12) !important;
        padding: 14px 18px !important;
    }
    .fi-no-notification-title {
        color: #0F1E3D !important;
        font-size: 14px !important;
        font-weight: 500 !important;
    }
    .fi-no-notification-body {
        color: #475569 !important;
        font-size: 13px !important;
    }
    .fi-no-notification-close-btn {
        color: #64748B !important;
    }
    html.dark .fi-no-notification {
        background-color: #111827 !important;
        border-color: #1F2937 !important;
    }
    html.dark .fi-no-notification-title {
        color: #F8FAFC !important;
    }
    html.dark .fi-no-notification-body {
        color: #CBD5E1 !important;
    }
    .fi-ta-header-cell {
        background-color: #F9FAFB !important;
        color: #475569 !important;
        font-weight: 600 !important;
        font-size: 12.5px !important;
    }
    .fi-ta-cell,
    .fi-ta-col,
    .fi-ta-text,
    .fi-ta-text-item,
    .fi-ta-text-item-label {
        color: #1E293B !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    /* Sticky Actions Column on Horizontal Scroll + Circular Edit & Delete Row Actions */
    .fi-ta-table thead th:last-child {
        position: sticky !important;
        right: 0 !important;
        z-index: 3 !important;
        background-color: #F9FAFB !important;
        box-shadow: -6px 0 12px rgba(15, 30, 61, 0.04) !important;
        text-align: right !important;
        padding-right: 18px !important;
    }
    .fi-ta-table:has(tbody td:last-child .fi-ta-actions) thead th:last-child:empty::after {
        content: 'Actions';
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
    }
    .fi-ta-table tbody td:last-child:has(.fi-ta-actions) {
        position: sticky !important;
        right: 0 !important;
        z-index: 2 !important;
        background-color: #FFFFFF !important;
        box-shadow: -6px 0 12px rgba(15, 30, 61, 0.05) !important;
        padding-left: 12px !important;
        padding-right: 14px !important;
    }
    html.dark .fi-ta-table thead th:last-child {
        background-color: #1E293B !important;
    }
    html.dark .fi-ta-table:has(tbody td:last-child .fi-ta-actions) thead th:last-child:empty::after {
        color: #CBD5E1;
    }
    html.dark .fi-ta-table tbody td:last-child:has(.fi-ta-actions) {
        background-color: #111827 !important;
    }
    .fi-ta-actions {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        justify-content: flex-end !important;
        flex-wrap: nowrap !important;
    }
    .fi-ta-actions > * {
        flex-shrink: 0 !important;
    }
    .fi-ta-actions .fi-link,
    .fi-ta-actions .fi-icon-btn {
        border-radius: 9999px !important;
        width: 34px !important;
        height: 34px !important;
        margin: 0 !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #E6F4FE !important;
        color: #0284C7 !important;
        border: none !important;
    }
    .fi-ta-actions .fi-link .fi-link-label {
        display: none !important;
    }
    .fi-ta-actions .fi-color-danger,
    .fi-ta-actions .fi-color-danger svg {
        background-color: #FDF5E6 !important;
        color: #C9A25A !important;
    }

    /* Pagination (Image 1 Red Boxes #11 & #12) */
    .fi-pagination,
    .sms-pagination {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 12px 18px !important;
        border-top: 1px solid #F1F5F9 !important;
        background: #FFFFFF !important;
    }
    .sms-pagination-summary,
    .fi-pagination-overview {
        color: #64748B !important;
        font-size: 13px !important;
    }
    .sms-pagination-controls {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .sms-pg-numbers {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .sms-pg-nav-btn {
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #3C3C43;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
    }
    .sms-pg-nav-btn.is-disabled {
        color: #94A3B8;
        background: #F8FAFC;
        cursor: not-allowed;
    }
    .sms-pg-num-btn {
        min-width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #3C3C43;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .sms-pg-num-btn.is-active {
        background-color: var(--jc-primary) !important;
        border-color: var(--jc-primary) !important;
        color: #FFFFFF !important;
    }

    /* Table Toolbar Controls: Show: 10 | Sort: Date | ↓ */
    .sms-ta-toolbar-controls {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .sms-ta-select-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0 10px;
        height: 36px;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        background: #FFFFFF;
        font-size: 13px;
        color: #3C3C43;
        cursor: pointer;
    }
    .sms-ta-select-prefix {
        color: #64748B;
        font-weight: 500;
    }
    .sms-ta-native-select {
        border: none !important;
        background: transparent !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #0F1E3D !important;
        padding: 0 18px 0 2px !important;
        outline: none !important;
        box-shadow: none !important;
        cursor: pointer;
    }
    .sms-ta-sort-dir-btn {
        width: 36px;
        height: 36px;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        background: #FFFFFF;
        color: #3C3C43;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .sms-ta-sort-dir-btn:hover,
    .sms-ta-select-pill:hover {
        background: #F8FAFC;
    }
    .sms-custom-dropdown {
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        z-index: 50;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(15, 30, 61, 0.14);
        padding: 5px;
        display: flex;
        flex-direction: column;
        gap: 2px;
        max-height: 260px;
        overflow-y: auto;
    }
    .sms-custom-dropdown-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
        text-align: left;
        padding: 7px 11px;
        border: none;
        border-radius: 8px;
        background: transparent;
        font-size: 13px;
        font-weight: 500;
        color: #3C3C43;
        cursor: pointer;
    }
    .sms-custom-dropdown-item:hover,
    .sms-custom-dropdown-item.is-active {
        background-color: var(--jc-dropdown-active-bg, rgba(15, 30, 61, 0.08));
        color: var(--jc-dropdown-active-text, #0F1E3D);
        font-weight: 600;
    }
    html.dark .sms-custom-dropdown {
        background: #1E293B;
        border-color: #334155;
    }
    html.dark .sms-custom-dropdown-item {
        color: #E2E8F0;
    }
    html.dark .sms-custom-dropdown-item:hover,
    html.dark .sms-custom-dropdown-item.is-active {
        background-color: rgba(201, 162, 90, 0.16);
        color: #FFFFFF;
    }

    /* In-Sidebar Customize Menu Cards (Image 2) */
    .sms-cm-wrap {
        padding: 6px 8px 14px;
    }
    .sms-cm-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 4px 4px 10px;
    }
    .sms-cm-title {
        font-size: 12px;
        font-weight: 700;
        color: #0F1E3D;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .sms-cm-actions {
        display: flex;
        gap: 6px;
    }
    .sms-cm-btn {
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #3C3C43;
    }
    .sms-cm-btn.is-primary {
        background: #0F1E3D;
        border-color: #0F1E3D;
        color: #FFFFFF;
    }
    .sms-cm-item {
        display: flex;
        align-items: center;
        gap: 7px;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        padding: 9px 10px;
        margin-bottom: 6px;
        box-shadow: 0 1px 2px rgba(15, 30, 61, 0.03);
        cursor: grab;
        user-select: none;
    }
    .sms-cm-item.is-hidden {
        opacity: 0.52;
        background: #F8FAFC;
    }
    .sms-cm-drag {
        color: #94A3B8;
        flex-shrink: 0;
        display: flex;
        align-items: center;
    }
    .sms-cm-icon {
        color: #64748B;
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sms-cm-icon svg {
        width: 16px;
        height: 16px;
    }
    .sms-cm-label {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 13px;
        font-weight: 500;
        color: #3C3C43;
    }
    .sms-cm-ctrl {
        border: none;
        background: transparent;
        padding: 2px;
        cursor: pointer;
        color: #64748B;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
    }
    .sms-cm-ctrl:hover {
        background: #F1F5F9;
        color: #0F1E3D;
    }

    /* Dark Mode Support (html.dark) */
    .sms-brand-title {
        color: #0F1E3D;
    }
    html.dark .sms-brand-title {
        color: #F8FAFC !important;
    }
    html.dark .fi-sidebar .fi-sidebar-item-label,
    html.dark .fi-sidebar .fi-sidebar-group-label {
        color: #E2E8F0 !important;
    }
    html.dark .fi-topbar,
    html.dark .fi-topbar > nav {
        background-color: rgba(15, 23, 42, 0.88) !important;
        color: #F8FAFC !important;
        border-bottom: 1px solid rgba(148, 163, 184, 0.16) !important;
    }
    html.dark .fi-header-heading {
        background: #111827 !important;
        color: #F8FAFC !important;
        border-color: #1F2937 !important;
        border-bottom-color: #111827 !important;
    }
    html.dark .fi-page-main,
    html.dark .fi-ta-ctn,
    html.dark .fi-section,
    html.dark .sms-tc-wrap,
    html.dark .sms-tc-topbar,
    html.dark .sms-tc-preset-card {
        background-color: #111827 !important;
        border-color: #1F2937 !important;
        color: #F1F5F9 !important;
    }
    html.dark .fi-ta-header-toolbar,
    html.dark .fi-pagination,
    html.dark .sms-pagination {
        background-color: #111827 !important;
        border-color: #1F2937 !important;
    }
    html.dark .fi-ta-header-cell {
        background-color: #1E293B !important;
        color: #CBD5E1 !important;
        border-color: #334155 !important;
    }
    html.dark .fi-ta-cell,
    html.dark .fi-ta-col,
    html.dark .fi-ta-text,
    html.dark .fi-ta-text-item,
    html.dark .fi-ta-text-item-label,
    html.dark .sms-tc-title,
    html.dark .sms-tc-row-label,
    html.dark .sms-tc-preset-label {
        color: #F1F5F9 !important;
    }
    html.dark .fi-ta-search-field .fi-input-wrp,
    html.dark .fi-global-search-field .fi-input-wrp,
    html.dark .sms-ta-select-pill,
    html.dark .sms-ta-sort-dir-btn,
    html.dark .fi-ta-header-toolbar .fi-icon-btn,
    html.dark .fi-ta-header-toolbar .fi-btn,
    html.dark .sms-pg-nav-btn,
    html.dark .sms-pg-num-btn:not(.is-active),
    html.dark .sms-tc-preset-select,
    html.dark .sms-tc-rgba-input,
    html.dark .sms-tc-outline-btn,
    html.dark .sms-tc-appearance-btn:not(.is-active),
    html.dark .fi-tabs {
        background: #1E293B !important;
        border-color: #334155 !important;
        color: #E2E8F0 !important;
    }
    html.dark .sms-ta-native-select,
    html.dark .fi-ta-header-toolbar .fi-icon-btn .fi-sr-only,
    html.dark .fi-tabs-item:not(.fi-active) {
        color: #E2E8F0 !important;
    }
    html.dark .sms-pagination-summary {
        color: #94A3B8 !important;
    }
</style>
