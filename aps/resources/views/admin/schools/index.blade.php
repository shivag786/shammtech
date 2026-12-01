{{-- resources/views/admin/schools/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>EmoIntel — Manage Schools</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <style>
        :root {
            --ink: #0d0f14;
            --ink-2: #3a3d47;
            --ink-3: #7a7e8c;
            --ink-4: #b0b4c2;
            --surface: #f7f6f3;
            --surface-2: #eeecea;
            --surface-3: #e4e1dd;
            --white: #ffffff;
            --accent: #2a5cff;
            --accent-soft: #e8eeff;
            --accent-2: #ff5c35;
            --success: #1aab6d;
            --success-soft: #e3f7ef;
            --warn: #f59e0b;
            --warn-soft: #fef3c7;
            --danger: #ef4444;
            --danger-soft: #fef2f2;
            --radius: 12px;
            --radius-sm: 8px;
            --shadow: 0 1px 3px rgba(0, 0, 0, .06), 0 4px 16px rgba(0, 0, 0, .06);
            --sidebar-width: 260px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            color: var(--ink);
            min-height: 100vh
        }

        .shell {
            display: grid;
            grid-template-columns: var(--sidebar-width) 1fr;
            min-height: 100vh
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 199;
            opacity: 0;
            transition: opacity .25s
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1
        }

        .sidebar {
            background: var(--ink);
            color: var(--white);
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform .28s cubic-bezier(.4, 0, .2, 1);
            z-index: 200
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .08)
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 4px
        }

        .brand-icon {
            width: 32px;
            height: 32px;
            background: var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px
        }

        .brand-name {
            font-family: 'Instrument Serif', serif;
            font-size: 20px;
            letter-spacing: -.02em
        }

        .brand-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, .4);
            letter-spacing: .06em;
            text-transform: uppercase
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            overflow-y: auto
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .3);
            padding: 0 12px;
            margin: 16px 0 6px
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            color: rgba(255, 255, 255, .55);
            cursor: pointer;
            transition: all .2s;
            margin-bottom: 2px;
            text-decoration: none
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, .07);
            color: var(--white)
        }

        .nav-item.active {
            background: rgba(42, 92, 255, .25);
            color: #7fa3ff
        }

        .nav-item .ico {
            width: 18px;
            text-align: center;
            font-size: 14px;
            flex-shrink: 0
        }

        .nav-group {
            margin-bottom: 2px
        }

        .nav-group-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            color: rgba(255, 255, 255, .55);
            cursor: pointer;
            transition: all .2s;
            user-select: none;
            width: 100%;
            background: none;
            border: none;
            font-family: 'DM Sans', sans-serif;
            text-align: left
        }

        .nav-group-toggle:hover {
            background: rgba(255, 255, 255, .07);
            color: var(--white)
        }

        .nav-group-toggle.open {
            background: rgba(255, 255, 255, .05);
            color: var(--white)
        }

        .nav-group-toggle .ico {
            width: 18px;
            text-align: center;
            font-size: 14px;
            flex-shrink: 0
        }

        .nav-group-toggle .nav-label-text {
            flex: 1
        }

        .nav-chevron {
            font-size: 10px;
            transition: transform .2s;
            opacity: .5
        }

        .nav-group-toggle.open .nav-chevron {
            transform: rotate(90deg);
            opacity: 1
        }

        .nav-sub {
            overflow: hidden;
            max-height: 0;
            transition: max-height .25s ease
        }

        .nav-sub.open {
            max-height: 200px
        }

        .nav-sub-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px 7px 40px;
            border-radius: var(--radius-sm);
            font-size: 12.5px;
            color: rgba(255, 255, 255, .45);
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
            margin-bottom: 1px
        }

        .nav-sub-item:hover {
            background: rgba(255, 255, 255, .06);
            color: var(--white)
        }

        .nav-sub-item.active {
            background: rgba(42, 92, 255, .2);
            color: #7fa3ff
        }

        .sidebar-bottom {
            padding: 16px 12px;
            border-top: 1px solid rgba(255, 255, 255, .08)
        }

        .status-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            background: rgba(255, 255, 255, .05);
            border-radius: var(--radius-sm);
            font-size: 12px;
            color: rgba(255, 255, 255, .5)
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--success);
            animation: pulse 2s infinite;
            flex-shrink: 0
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .4
            }
        }

        .main {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow: hidden
        }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--surface-3);
            padding: 0 32px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
            gap: 12px
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .hamburger {
            display: none;
            background: none;
            border: 1px solid var(--surface-3);
            border-radius: var(--radius-sm);
            padding: 6px 9px;
            cursor: pointer;
            font-size: 16px;
            line-height: 1;
            color: var(--ink)
        }

        .breadcrumb {
            font-size: 13px;
            color: var(--ink-3)
        }

        .breadcrumb span {
            color: var(--ink);
            font-weight: 500
        }

        .topbar-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-shrink: 0
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            font-family: 'DM Sans', sans-serif;
            transition: all .2s;
            white-space: nowrap;
            text-decoration: none
        }

        .btn-outline {
            background: transparent;
            color: var(--ink);
            border: 1px solid var(--surface-3)
        }

        .btn-outline:hover {
            border-color: var(--ink-4);
            background: var(--surface)
        }

        .btn-primary {
            background: var(--accent);
            color: #fff
        }

        .btn-primary:hover {
            background: #1a4cef;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(42, 92, 255, .35)
        }

        .btn:disabled {
            opacity: .55;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px
        }

        .content {
            flex: 1;
            padding: 28px 32px
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 16px;
            flex-wrap: wrap
        }

        .page-title {
            font-family: 'Instrument Serif', serif;
            font-size: 26px;
            letter-spacing: -.02em;
            margin-bottom: 4px
        }

        .page-sub {
            font-size: 13.5px;
            color: var(--ink-3)
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--surface-3);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow)
        }

        .stat-label {
            font-size: 11.5px;
            color: var(--ink-3);
            font-weight: 500;
            letter-spacing: .03em;
            margin-bottom: 6px
        }

        .stat-value {
            font-family: 'Instrument Serif', serif;
            font-size: 28px;
            letter-spacing: -.02em;
            color: var(--ink)
        }

        .stat-delta {
            font-size: 11.5px;
            margin-top: 4px
        }

        .delta-green {
            color: var(--success)
        }

        .delta-warn {
            color: var(--warn)
        }

        .delta-gray {
            color: var(--ink-3)
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            flex-wrap: wrap
        }

        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 200px;
            max-width: 300px
        }

        .search-wrap input {
            width: 100%;
            padding: 8px 12px 8px 36px;
            border: 1px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--white);
            outline: none;
            transition: border-color .2s
        }

        .search-wrap input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42, 92, 255, .1)
        }

        .search-ico {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-3);
            font-size: 14px;
            pointer-events: none
        }

        .filter-sel {
            padding: 8px 12px;
            border: 1px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--white);
            outline: none;
            cursor: pointer;
            transition: border-color .2s
        }

        .filter-sel:focus {
            border-color: var(--accent)
        }

        .toolbar-right {
            margin-left: auto;
            display: flex;
            gap: 8px;
            align-items: center
        }

        .count-badge {
            font-size: 12px;
            color: var(--ink-3);
            white-space: nowrap
        }

        .table-card {
            background: var(--white);
            border: 1px solid var(--surface-3);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow)
        }

        .table-scroll {
            overflow-x: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 860px
        }

        thead th {
            background: var(--surface);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: var(--ink-3);
            padding: 10px 16px;
            text-align: left;
            border-bottom: 1px solid var(--surface-3);
            white-space: nowrap
        }

        thead th a {
            color: inherit;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px
        }

        thead th a:hover {
            color: var(--ink-2)
        }

        thead th.sorted a {
            color: var(--accent)
        }

        tbody tr {
            border-bottom: 1px solid var(--surface-2);
            transition: background .12s
        }

        tbody tr:last-child {
            border-bottom: none
        }

        tbody tr:hover {
            background: rgba(42, 92, 255, .018)
        }

        tbody td {
            padding: 12px 16px;
            vertical-align: middle
        }

        .school-cell {
            display: flex;
            align-items: center;
            gap: 10px
        }

        .school-logo {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--surface-2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            overflow: hidden
        }

        .school-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .school-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
            line-height: 1.3;
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis
        }

        .school-slug {
            font-size: 11.5px;
            color: var(--ink-3);
            margin-top: 1px;
            font-family: monospace
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 100px;
            font-size: 11.5px;
            font-weight: 500;
            white-space: nowrap
        }

        .badge-blue {
            background: var(--accent-soft);
            color: var(--accent)
        }

        .badge-green {
            background: var(--success-soft);
            color: var(--success)
        }

        .badge-orange {
            background: #fff4ed;
            color: #c2531a
        }

        .badge-purple {
            background: #f3eeff;
            color: #6b3fcb
        }

        .badge-gray {
            background: var(--surface-2);
            color: var(--ink-3)
        }

        .badge-yellow {
            background: var(--warn-soft);
            color: #92600a
        }

        .badge-red {
            background: var(--danger-soft);
            color: var(--danger)
        }

        .toggle-wrap {
            display: flex;
            align-items: center;
            gap: 8px
        }

        .toggle-track {
            width: 36px;
            height: 20px;
            border-radius: 100px;
            cursor: pointer;
            transition: background .2s;
            position: relative;
            flex-shrink: 0;
            border: none;
            outline: none;
            padding: 0;
            background: var(--surface-3)
        }

        .toggle-track.is-active {
            background: var(--success)
        }

        .toggle-track:focus {
            box-shadow: 0 0 0 3px rgba(26, 171, 109, .2)
        }

        .toggle-thumb {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #fff;
            transition: left .2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
            pointer-events: none
        }

        .toggle-track.is-active .toggle-thumb {
            left: 19px
        }

        .toggle-label {
            font-size: 12px;
            font-weight: 500;
            min-width: 52px
        }

        .toggle-label.is-active {
            color: var(--success)
        }

        .toggle-label.inactive {
            color: var(--ink-3)
        }

        .toggle-track.loading {
            opacity: .6;
            pointer-events: none
        }

        .action-cell {
            display: flex;
            align-items: center;
            gap: 6px
        }

        .act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid var(--surface-3);
            background: transparent;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            color: var(--ink-2);
            transition: all .15s;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            white-space: nowrap
        }

        .act-btn:hover {
            background: var(--accent-soft);
            border-color: rgba(42, 92, 255, .25);
            color: var(--accent)
        }

        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-top: 1px solid var(--surface-2);
            flex-wrap: wrap;
            gap: 10px
        }

        .page-info {
            font-size: 12.5px;
            color: var(--ink-3)
        }

        .page-links {
            display: flex;
            gap: 4px;
            align-items: center
        }

        .page-links a,
        .page-links span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid var(--surface-3);
            font-size: 12.5px;
            color: var(--ink-2);
            text-decoration: none;
            transition: all .15s;
            font-family: 'DM Sans', sans-serif
        }

        .page-links a:hover {
            background: var(--surface);
            border-color: var(--surface-3)
        }

        .page-links span.active {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent)
        }

        .page-links span.disabled {
            opacity: .35;
            cursor: default;
            pointer-events: none
        }

        .empty-state {
            padding: 56px 24px;
            text-align: center
        }

        .empty-ico {
            font-size: 40px;
            margin-bottom: 12px
        }

        .empty-title {
            font-size: 16px;
            font-weight: 500;
            color: var(--ink-2);
            margin-bottom: 6px
        }

        .empty-sub {
            font-size: 13.5px;
            color: var(--ink-3)
        }

        /* ── Edit Drawer ── */
        .drawer-overlay {
            position: fixed;
            inset: 0;
            background: rgba(13, 15, 20, .45);
            z-index: 500;
            display: none;
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px)
        }

        .drawer-overlay.open {
            display: block
        }

        .drawer {
            position: fixed;
            top: 0;
            right: -600px;
            width: 600px;
            max-width: 100vw;
            height: 100vh;
            background: var(--white);
            z-index: 501;
            transition: right .32s cubic-bezier(.4, 0, .2, 1);
            display: flex;
            flex-direction: column;
            border-left: 1px solid var(--surface-3);
            box-shadow: -8px 0 40px rgba(0, 0, 0, .1)
        }

        .drawer.open {
            right: 0
        }

        .drawer-head {
            padding: 16px 20px;
            border-bottom: 1px solid var(--surface-2);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            gap: 12px
        }

        .drawer-title-wrap {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0
        }

        .drawer-title {
            font-family: 'Instrument Serif', serif;
            font-size: 19px;
            letter-spacing: -.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis
        }

        .drawer-subtitle {
            font-size: 11.5px;
            color: var(--ink-3);
            font-family: 'DM Sans', sans-serif
        }

        .drawer-close-btn {
            background: none;
            border: 1px solid var(--surface-3);
            border-radius: 6px;
            width: 32px;
            height: 32px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ink-3);
            transition: all .15s;
            flex-shrink: 0
        }

        .drawer-close-btn:hover {
            background: var(--surface);
            color: var(--ink)
        }

        .drawer-tabs {
            display: flex;
            gap: 0;
            border-bottom: 1px solid var(--surface-2);
            flex-shrink: 0;
            overflow-x: auto;
            padding: 0 20px;
            background: var(--surface)
        }

        .drawer-tab {
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 500;
            color: var(--ink-3);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            white-space: nowrap;
            transition: all .15s;
            border-top: none;
            border-left: none;
            border-right: none;
            background: none;
            font-family: 'DM Sans', sans-serif
        }

        .drawer-tab:hover {
            color: var(--ink-2)
        }

        .drawer-tab.active {
            color: var(--accent);
            border-bottom-color: var(--accent)
        }

        .drawer-body {
            flex: 1;
            overflow-y: auto;
            padding: 0
        }

        .drawer-tab-panel {
            display: none;
            padding: 20px
        }

        .drawer-tab-panel.active {
            display: block
        }

        .dsec {
            margin-bottom: 20px
        }

        .dsec-title {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: var(--ink-4);
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--surface-2)
        }

        .dg2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px
        }

        .dg3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px
        }

        .dg1 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px
        }

        .df {
            display: flex;
            flex-direction: column;
            gap: 4px
        }

        .df.full {
            grid-column: 1/-1
        }

        .df label {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--ink-2);
            letter-spacing: .01em
        }

        .df input,
        .df select,
        .df textarea {
            padding: 8px 12px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-size: 13px;
            color: var(--ink);
            background: var(--white);
            font-family: 'DM Sans', sans-serif;
            outline: none;
            width: 100%;
            transition: border-color .2s, box-shadow .2s
        }

        .df input:focus,
        .df select:focus,
        .df textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42, 92, 255, .1)
        }

        .df textarea {
            resize: vertical;
            min-height: 68px;
            line-height: 1.5
        }

        .df input[readonly] {
            background: var(--surface);
            color: var(--ink-3);
            cursor: default
        }

        .hint {
            font-size: 11px;
            color: var(--ink-4);
            margin-top: 2px
        }

        .req {
            color: var(--accent-2);
            margin-left: 2px
        }

        .d-upload-area {
            border: 2px dashed var(--surface-3);
            border-radius: var(--radius-sm);
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all .2s
        }

        .d-upload-area:hover {
            border-color: var(--accent);
            background: var(--accent-soft)
        }

        .drawer-foot {
            padding: 14px 20px;
            border-top: 1px solid var(--surface-2);
            display: flex;
            gap: 10px;
            flex-shrink: 0;
            background: var(--surface)
        }

        .btn-spinner {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, .4);
            border-top-color: #fff;
            animation: spin .7s linear infinite;
            flex-shrink: 0
        }

        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }

        @media(max-width:900px) {
            .shell {
                grid-template-columns: 1fr
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: var(--sidebar-width);
                transform: translateX(-100%)
            }

            .sidebar.open {
                transform: translateX(0)
            }

            .topbar {
                padding: 0 16px
            }

            .hamburger {
                display: flex;
                align-items: center;
                justify-content: center
            }

            .content {
                padding: 18px 14px
            }

            .stats-row {
                grid-template-columns: 1fr 1fr
            }

            .drawer {
                width: 100%;
                right: -100%
            }

            .drawer.open {
                right: 0
            }

            .topbar-actions .btn-outline {
                display: none
            }

            .dg2,
            .dg3 {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:480px) {
            .stats-row {
                grid-template-columns: 1fr 1fr
            }

            .stat-value {
                font-size: 22px
            }

            .toolbar {
                flex-wrap: wrap
            }

            .search-wrap {
                max-width: 100%;
                flex: 1 1 100%
            }
        }
    </style>
</head>

<body>

    <div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="shell">

        {{-- ══════ SIDEBAR ══════ --}}
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo">
                    <div class="brand-icon">🎓</div>
                    <span class="brand-name">EmoIntel</span>
                </div>
                <div class="brand-sub">School Management</div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-label">Courses</div>
                <div class="nav-group">
                    <a href="{{ url('admin/dashboard') }}"
                        class="nav-sub-item {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}">Dashboard</a>
                    <button class="nav-group-toggle" onclick="toggleNavGroup('courses-sub',this)" type="button">
                        <span class="ico">🎓</span>
                        <span class="nav-label-text">Courses</span>
                        <span class="nav-chevron">▶</span>
                    </button>
                    <div class="nav-sub" id="courses-sub">
                        <a href="{{ route('admin.courses.create') }}"
                            class="nav-sub-item {{ request()->routeIs('admin.courses.create') ? 'active' : '' }}">Add
                            Course</a>
                        <a href="{{ route('admin.courses.index') }}"
                            class="nav-sub-item {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}">Manage
                            Courses</a>
                    </div>
                </div>
                <div class="nav-label">Schools</div>
                <div class="nav-group">
                    <button class="nav-group-toggle" onclick="toggleNavGroup('school-sub',this)" type="button">
                        <span class="ico">🏫</span>
                        <span class="nav-label-text">Schools</span>
                        <span class="nav-chevron">▶</span>
                    </button>
                    <div class="nav-sub" id="school-sub">
                        <a href="{{ route('admin.schools.create') }}"
                            class="nav-sub-item {{ request()->routeIs('admin.schools.create') ? 'active' : '' }}">Add
                            School</a>
                        <a href="{{ route('admin.schools.index') }}"
                            class="nav-sub-item {{ request()->routeIs('admin.schools.index') ? 'active' : '' }}">Manage
                            Schools</a>
                    </div>
                </div>
            </nav>
            <div class="sidebar-bottom">
                <div class="status-pill">
                    <div class="pulse-dot"></div>
                    {{ $schools->where('status', 'approved')->count() }} approved
                    school{{ $schools->where('status', 'approved')->count() != 1 ? 's' : '' }}
                </div>
            </div>
        </aside>

        {{-- ══════ MAIN ══════ --}}
        <div class="main">
            <div class="topbar">
                <div class="topbar-left">
                    <button class="hamburger" onclick="openSidebar()" type="button">☰</button>
                    <div class="breadcrumb">Schools → <span>Manage Schools</span></div>
                </div>
                <div class="topbar-actions">
                    <a href="{{ route('admin.schools.create') }}" class="btn btn-primary">+ Add School</a>
                </div>
            </div>

            <div class="content">

                @if (session('success'))
                    <script>
                        document.addEventListener('DOMContentLoaded', () => Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: '{{ addslashes(session('success')) }}',
                            showConfirmButton: false,
                            timer: 3500,
                            timerProgressBar: true
                        }));
                    </script>
                @endif
                @if (session('error'))
                    <script>
                        document.addEventListener('DOMContentLoaded', () => Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: '{{ addslashes(session('error')) }}',
                            showConfirmButton: false,
                            timer: 4000
                        }));
                    </script>
                @endif

                <div class="page-header">
                    <div>
                        <div class="page-title">All Schools</div>
                        <div class="page-sub">{{ $totalCount }} school{{ $totalCount != 1 ? 's' : '' }} registered
                        </div>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-label">Total Schools</div>
                        <div class="stat-value">{{ $totalCount }}</div>
                        <div class="stat-delta delta-gray">All registered</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Approved</div>
                        <div class="stat-value">{{ $approvedCount }}</div>
                        <div class="stat-delta delta-green">Active & live</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Pending / Inactive</div>
                        <div class="stat-value">{{ $pendingCount }}</div>
                        <div class="stat-delta delta-warn">Needs review</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Featured Schools</div>
                        <div class="stat-value">{{ $featuredCount }}</div>
                        <div class="stat-delta delta-green">On homepage</div>
                    </div>
                </div>

                {{-- Toolbar --}}
                <form method="GET" action="{{ route('admin.schools.index') }}" id="filter-form">
                    <div class="toolbar">
                        <div class="search-wrap">
                            <span class="search-ico">🔍</span>
                            <input type="text" name="q" value="{{ request('q') }}"
                                placeholder="Search schools, city…" autocomplete="off" oninput="debounceSubmit()" />
                        </div>
                        <select class="filter-sel" name="type"
                            onchange="document.getElementById('filter-form').submit()">
                            <option value="">All Types</option>
                            <option value="public" {{ request('type') === 'public' ? 'selected' : '' }}>🏛
                                Public</option>
                            <option value="private" {{ request('type') === 'private' ? 'selected' : '' }}>🏢
                                Private</option>
                            <option value="international" {{ request('type') === 'international' ? 'selected' : '' }}>
                                🌐 International</option>
                            <option value="coaching" {{ request('type') === 'coaching' ? 'selected' : '' }}>📖
                                Coaching</option>
                        </select>
                        <select class="filter-sel" name="status"
                            onchange="document.getElementById('filter-form').submit()">
                            <option value="">All Statuses</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>🟢
                                Approved</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>🟡
                                Pending</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>🔴
                                Rejected</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>⏸
                                Inactive</option>
                        </select>
                        <select class="filter-sel" name="featured"
                            onchange="document.getElementById('filter-form').submit()">
                            <option value="">Featured?</option>
                            <option value="1" {{ request('featured') === '1' ? 'selected' : '' }}>⭐ Featured
                            </option>
                            <option value="0" {{ request('featured') === '0' ? 'selected' : '' }}>Not Featured
                            </option>
                        </select>
                        <input type="hidden" name="sort" value="{{ request('sort', 'created_at') }}" />
                        <input type="hidden" name="direction" value="{{ request('direction', 'desc') }}" />
                        @if (request()->hasAny(['q', 'type', 'status', 'featured']))
                            <a href="{{ route('admin.schools.index') }}" class="btn btn-outline btn-sm">✕ Clear</a>
                        @endif
                        <div class="toolbar-right">
                            <span class="count-badge">{{ $schools->total() }}
                                result{{ $schools->total() != 1 ? 's' : '' }}</span>
                        </div>
                    </div>
                </form>

                {{-- Table --}}
                <div class="table-card">
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th class="{{ request('sort') === 'name' ? 'sorted' : '' }}">
                                        <a
                                            href="{{ route('admin.schools.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => request('sort') === 'name' && request('direction') === 'asc' ? 'desc' : 'asc'])) }}">
                                            School @if (request('sort') === 'name')
                                                {{ request('direction') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                <span style="opacity:.3">↕</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Type</th>
                                    <th class="{{ request('sort') === 'city' ? 'sorted' : '' }}">
                                        <a
                                            href="{{ route('admin.schools.index', array_merge(request()->query(), ['sort' => 'city', 'direction' => request('sort') === 'city' && request('direction') === 'asc' ? 'desc' : 'asc'])) }}">
                                            Location @if (request('sort') === 'city')
                                                {{ request('direction') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                <span style="opacity:.3">↕</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Board</th>
                                    <th class="{{ request('sort') === 'total_students' ? 'sorted' : '' }}">
                                        <a
                                            href="{{ route('admin.schools.index', array_merge(request()->query(), ['sort' => 'total_students', 'direction' => request('sort') === 'total_students' && request('direction') === 'asc' ? 'desc' : 'asc'])) }}">
                                            Students @if (request('sort') === 'total_students')
                                                {{ request('direction') === 'asc' ? '↑' : '↓' }}
                                            @else
                                                <span style="opacity:.3">↕</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schools as $school)
                                    @php
                                        $typeMap = [
                                            'public' => 'badge-blue',
                                            'private' => 'badge-purple',
                                            'international' => 'badge-orange',
                                            'coaching' => 'badge-yellow',
                                        ];
                                        $typeBadge = $typeMap[$school->type] ?? 'badge-gray';
                                        $isApproved = $school->status === 'approved';
                                        $statusMap = [
                                            'approved' => ['cls' => 'badge-green', 'lbl' => '🟢 Approved'],
                                            'pending' => ['cls' => 'badge-yellow', 'lbl' => '🟡 Pending'],
                                            'rejected' => ['cls' => 'badge-red', 'lbl' => '🔴 Rejected'],
                                            'inactive' => ['cls' => 'badge-gray', 'lbl' => '⏸ Inactive'],
                                        ];
                                        $statusInfo = $statusMap[$school->status] ?? [
                                            'cls' => 'badge-gray',
                                            'lbl' => ucfirst($school->status),
                                        ];
                                    @endphp
                                    <tr id="row-{{ $school->id }}">
                                        <td>
                                            <div class="school-cell">
                                                <div class="school-logo">
                                                    @if ($school->logo)
                                                        <img src="{{ Storage::url($school->logo) }}"
                                                            alt="{{ $school->name }}" />
                                                    @else
                                                        🏫
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="school-name" title="{{ $school->name }}">
                                                        {{ $school->name }}
                                                        @if ($school->is_featured)
                                                            <span
                                                                style="color:var(--warn);font-size:11px;margin-left:4px">⭐</span>
                                                        @endif
                                                    </div>
                                                    <div class="school-slug">{{ $school->slug }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span
                                                class="badge {{ $typeBadge }}">{{ ucfirst($school->type) }}</span>
                                        </td>
                                        <td style="font-size:12.5px;color:var(--ink-2)">
                                            {{ $school->city ?? '—' }}
                                            @if ($school->state)
                                                <div style="font-size:11px;color:var(--ink-4)">{{ $school->state }}
                                                </div>
                                            @endif
                                        </td>
                                        <td style="font-size:12.5px;color:var(--ink-2)">{{ $school->board ?? '—' }}
                                        </td>
                                        <td style="font-size:13px;font-weight:500">
                                            {{ $school->total_students ? number_format($school->total_students) : '—' }}
                                        </td>
                                        <td><span
                                                class="badge {{ $statusInfo['cls'] }}">{{ $statusInfo['lbl'] }}</span>
                                        </td>
                                        <td>
                                            <div class="action-cell">
                                                <button class="act-btn" onclick="openEdit({{ $school->id }})"
                                                    type="button">✏️ Edit</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <div class="empty-ico">🏫</div>
                                                <div class="empty-title">No schools found</div>
                                                <div class="empty-sub">
                                                    @if (request()->hasAny(['q', 'type', 'status', 'featured']))
                                                        Try adjusting your filters or <a
                                                            href="{{ route('admin.schools.index') }}"
                                                            style="color:var(--accent)">clear all filters</a>.
                                                    @else
                                                        <a href="{{ route('admin.schools.create') }}"
                                                            style="color:var(--accent)">Add your first school →</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($schools->hasPages())
                        <div class="pagination-wrap">
                            <span class="page-info">Showing {{ $schools->firstItem() }}–{{ $schools->lastItem() }} of
                                {{ $schools->total() }}</span>
                            <div class="page-links">
                                @if ($schools->onFirstPage())
                                    <span class="disabled">‹</span>
                                @else
                                    <a
                                        href="{{ $schools->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}">‹</a>
                                @endif
                                @foreach ($schools->getUrlRange(max(1, $schools->currentPage() - 2), min($schools->lastPage(), $schools->currentPage() + 2)) as $page => $url)
                                    @if ($page === $schools->currentPage())
                                        <span class="active">{{ $page }}</span>
                                    @else
                                        <a
                                            href="{{ $url }}&{{ http_build_query(request()->except('page')) }}">{{ $page }}</a>
                                    @endif
                                @endforeach
                                @if ($schools->hasMorePages())
                                    <a
                                        href="{{ $schools->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}">›</a>
                                @else
                                    <span class="disabled">›</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

            </div>{{-- /content --}}
        </div>{{-- /main --}}
    </div>{{-- /shell --}}

    {{-- ══ EDIT DRAWER ══ --}}
    <div class="drawer-overlay" id="drawer-overlay" onclick="closeDrawer()"></div>
    <div class="drawer" id="edit-drawer">
        <div class="drawer-head">
            <div class="drawer-title-wrap">
                <div class="drawer-title">Edit School</div>
                <div class="drawer-subtitle" id="drawer-subtitle">Loading…</div>
            </div>
            <button class="drawer-close-btn" onclick="closeDrawer()" type="button">✕</button>
        </div>

        <div class="drawer-tabs" id="drawer-tabs">
            <button class="drawer-tab active" onclick="switchTab(0)" type="button">🏫 Basic Info</button>
            <button class="drawer-tab" onclick="switchTab(1)" type="button">📍 Location</button>
            <button class="drawer-tab" onclick="switchTab(2)" type="button">📋 Details</button>
            <button class="drawer-tab" onclick="switchTab(3)" type="button">🖼 Media</button>
            <button class="drawer-tab" onclick="switchTab(4)" type="button">⚙️ Settings</button>
        </div>

        <div class="drawer-body" id="drawer-body">
            <div
                style="display:flex;align-items:center;justify-content:center;height:200px;color:var(--ink-3);font-size:13.5px">
                Loading school data…</div>
        </div>

        <div class="drawer-foot">
            <button class="btn btn-primary" id="drawer-save-btn" onclick="saveEdit()"
                style="flex:1;justify-content:center" type="button">💾 Save Changes</button>
            <button class="btn btn-outline" onclick="closeDrawer()" type="button">Cancel</button>
        </div>
    </div>

    <script>
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;

        /* ── Sidebar ── */
        function openSidebar() {
            document.getElementById('sidebar').classList.add('open');
            document.getElementById('sidebar-overlay').classList.add('show');
            document.body.style.overflow = 'hidden'
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebar-overlay').classList.remove('show');
            document.body.style.overflow = ''
        }

        function toggleNavGroup(id, btn) {
            const sub = document.getElementById(id);
            const open = sub.classList.toggle('open');
            btn.classList.toggle('open', open);
        }
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.nav-sub').forEach(sub => {
                if (sub.querySelector('.active')) {
                    sub.classList.add('open');
                    sub.previousElementSibling?.classList.add('open')
                }
            });
        });

        /* ── Search debounce ── */
        let debTimer;

        function debounceSubmit() {
            clearTimeout(debTimer);
            debTimer = setTimeout(() => document.getElementById('filter-form').submit(), 500)
        }

        /* ═══ TAB SYSTEM ═══ */
        let activeTab = 0;

        function switchTab(idx) {
            activeTab = idx;
            document.querySelectorAll('.drawer-tab').forEach((t, i) => t.classList.toggle('active', i === idx));
            document.querySelectorAll('.drawer-tab-panel').forEach((p, i) => p.classList.toggle('active', i === idx));
        }

        /* ═══ OPEN EDIT DRAWER ═══ */
        let editingId = null;

        async function openEdit(id) {
            editingId = id;
            activeTab = 0;
            document.getElementById('drawer-subtitle').textContent = 'Loading…';
            document.getElementById('drawer-body').innerHTML =
                '<div style="display:flex;align-items:center;justify-content:center;height:200px;color:var(--ink-3);font-size:13.5px">Loading…</div>';
            document.getElementById('drawer-overlay').classList.add('open');
            document.getElementById('edit-drawer').classList.add('open');
            document.querySelectorAll('.drawer-tab').forEach((t, i) => t.classList.toggle('active', i === 0));
            try {
                const res = await fetch(`/admin/schools/${id}/edit-data`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    }
                });
                const d = await res.json();
                if (!res.ok) throw new Error(d.message || 'Failed to load');
                document.getElementById('drawer-subtitle').textContent = d.name;
                renderAllTabs(d);
                switchTab(0);
            } catch (e) {
                document.getElementById('drawer-body').innerHTML =
                    `<div style="padding:24px;color:var(--danger);font-size:13px">⚠ ${e.message}</div>`;
            }
        }

        /* ═══ RENDER ALL TABS ═══ */
        function renderAllTabs(d) {

            /* ── Type options ── */
            const types = ['public', 'private', 'international', 'coaching'];
            const typeOpts = types.map(t =>
                    `<option value="${t}"${d.type===t?' selected':''}>${t.charAt(0).toUpperCase()+t.slice(1)}</option>`)
                .join('');

            /* ── Status options ── */
            const statuses = ['approved', 'pending', 'rejected', 'inactive'];
            const statusLabels = {
                approved: '🟢 Approved',
                pending: '🟡 Pending',
                rejected: '🔴 Rejected',
                inactive: '⏸ Inactive'
            };
            const statusOpts = statuses.map(s =>
                `<option value="${s}"${d.status===s?' selected':''}>${statusLabels[s]}</option>`).join('');

            /* ── Board options ── */
            const boards = ['CBSE', 'ICSE', 'State Board', 'IB', 'IGCSE', 'Other'];
            const boardOpts = `<option value="">Select Board</option>` + boards.map(b =>
                `<option value="${b}"${d.board===b?' selected':''}>${b}</option>`).join('');

            document.getElementById('drawer-body').innerHTML = `
    <!-- TAB 0: BASIC INFO -->
    <div class="drawer-tab-panel active" id="dtab-0">
      <div class="dsec">
        <div class="dsec-title">School Identity</div>
        <div class="dg1">
          <div class="df">
            <label>School Name <span class="req">*</span></label>
            <input type="text" id="d-name" value="${esc(d.name)}" maxlength="255"/>
          </div>
          <div class="df">
            <label>Slug</label>
            <input type="text" id="d-slug" value="${esc(d.slug||'')}" maxlength="255" readonly/>
            <span class="hint">Auto-generated from name</span>
          </div>
        </div>
      </div>
      <div class="dsec">
        <div class="dsec-title">Classification</div>
        <div class="dg2">
          <div class="df">
            <label>School Type <span class="req">*</span></label>
            <select id="d-type">${typeOpts}</select>
          </div>
          <div class="df">
            <label>Affiliated Board</label>
            <select id="d-board">${boardOpts}</select>
          </div>
          <div class="df">
            <label>Established Year</label>
            <input type="number" id="d-established" value="${d.established_year||''}" min="1800" max="${new Date().getFullYear()}" placeholder="${new Date().getFullYear()}"/>
          </div>
          <div class="df">
            <label>Total Students</label>
            <input type="number" id="d-students" value="${d.total_students||''}" min="0"/>
          </div>
        </div>
      </div>
      <div class="dsec">
        <div class="dsec-title">Contact</div>
        <div class="dg2">
          <div class="df">
            <label>Email</label>
            <input type="email" id="d-email" value="${esc(d.email||'')}"/>
          </div>
          <div class="df">
            <label>Phone</label>
            <input type="tel" id="d-phone" value="${esc(d.phone||'')}"/>
          </div>
          <div class="df full">
            <label>Website</label>
            <input type="url" id="d-website" value="${esc(d.website||'')}" placeholder="https://…"/>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 1: LOCATION -->
    <div class="drawer-tab-panel" id="dtab-1">
      <div class="dsec">
        <div class="dsec-title">Address</div>
        <div class="dg1">
          <div class="df">
            <label>Full Address</label>
            <textarea id="d-address" rows="3">${esc(d.address||'')}</textarea>
          </div>
        </div>
        <div class="dg3" style="margin-top:12px">
          <div class="df">
            <label>City</label>
            <input type="text" id="d-city" value="${esc(d.city||'')}" maxlength="100"/>
          </div>
          <div class="df">
            <label>State</label>
            <input type="text" id="d-state" value="${esc(d.state||'')}" maxlength="100"/>
          </div>
          <div class="df">
            <label>Pincode</label>
            <input type="text" id="d-pincode" value="${esc(d.pincode||'')}" maxlength="10"/>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 2: DETAILS -->
    <div class="drawer-tab-panel" id="dtab-2">
      <div class="dsec">
        <div class="dsec-title">About</div>
        <div class="dg1">
          <div class="df">
            <label>Description</label>
            <textarea id="d-description" style="min-height:120px">${esc(d.description||'')}</textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 3: MEDIA -->
    <div class="drawer-tab-panel" id="dtab-3">
      <div class="dsec">
        <div class="dsec-title">Logo</div>
        <div class="dg2">
          <div class="df">
            <label>School Logo</label>
            <div class="d-upload-area" onclick="document.getElementById('d-logo-input').click()">
              <input type="file" id="d-logo-input" accept="image/jpg,image/jpeg,image/png,image/webp" style="display:none" onchange="dPreviewLogo(this)"/>
              <div id="d-upload-ico" style="font-size:24px;margin-bottom:6px">🏫</div>
              <div style="font-size:12.5px;color:var(--ink-2)">Click to upload logo</div>
              <div style="font-size:11px;color:var(--ink-4);margin-top:3px">JPG/PNG/WebP · max 2MB</div>
            </div>
            ${d.logo?`<img src="/storage/${d.logo}" style="width:80px;height:80px;object-fit:cover;border-radius:var(--radius-sm);margin-top:8px"/>`:``}
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 4: SETTINGS -->
    <div class="drawer-tab-panel" id="dtab-4">
      <div class="dsec">
        <div class="dsec-title">Visibility & Status</div>
        <div class="dg2">
          <div class="df">
            <label>Status <span class="req">*</span></label>
            <select id="d-status">${statusOpts}</select>
          </div>
          <div class="df">
            <label>Featured?</label>
            <select id="d-featured">
              <option value="0"${!d.is_featured?' selected':''}>No</option>
              <option value="1"${d.is_featured?' selected':''}>⭐ Yes — homepage</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  `;
        }

        /* ─ Logo preview ─ */
        function dPreviewLogo(inp) {
            if (inp.files && inp.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('d-upload-ico').innerHTML =
                        `<img src="${e.target.result}" style="width:64px;height:64px;object-fit:cover;border-radius:8px"/>`;
                };
                reader.readAsDataURL(inp.files[0]);
            }
        }

        /* ═══ SAVE EDIT ═══ */
        async function saveEdit() {
            const btn = document.getElementById('drawer-save-btn');
            btn.disabled = true;
            btn.innerHTML = '<div class="btn-spinner"></div> Saving…';

            const logoFile = document.getElementById('d-logo-input')?.files?.[0];

            const payload = {
                name: document.getElementById('d-name')?.value,
                type: document.getElementById('d-type')?.value,
                board: document.getElementById('d-board')?.value,
                established_year: document.getElementById('d-established')?.value,
                total_students: document.getElementById('d-students')?.value,
                email: document.getElementById('d-email')?.value,
                phone: document.getElementById('d-phone')?.value,
                website: document.getElementById('d-website')?.value,
                address: document.getElementById('d-address')?.value,
                city: document.getElementById('d-city')?.value,
                state: document.getElementById('d-state')?.value,
                pincode: document.getElementById('d-pincode')?.value,
                description: document.getElementById('d-description')?.value,
                status: document.getElementById('d-status')?.value,
                is_featured: document.getElementById('d-featured')?.value,
            };

            try {
                let res, url = `/admin/schools/${editingId}`;

                if (logoFile) {
                    const fd = new FormData();
                    fd.append('_method', 'PUT');
                    fd.append('logo', logoFile);
                    Object.entries(payload).forEach(([k, v]) => fd.append(k, v ?? ''));
                    res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json'
                        },
                        body: fd
                    });
                } else {
                    res = await fetch(url, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                }

                const json = await res.json().catch(() => null);
                if (!res.ok) throw new Error(json?.message || 'Validation failed');
                if (json && json.success === false) throw new Error(json.message || 'Failed to save');

                closeDrawer();
                showToast('School updated successfully ✓', 'success');
                setTimeout(() => location.reload(), 1000);
            } catch (e) {
                showToast(e.message || 'Something went wrong', 'error');
                btn.disabled = false;
                btn.innerHTML = '💾 Save Changes';
            }
        }

        /* ── Close drawer ── */
        function closeDrawer() {
            document.getElementById('edit-drawer').classList.remove('open');
            document.getElementById('drawer-overlay').classList.remove('open');
            const btn = document.getElementById('drawer-save-btn');
            btn.disabled = false;
            btn.innerHTML = '💾 Save Changes';
            editingId = null;
        }

        /* ── Toast ── */
        function showToast(msg, icon = 'success') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon,
                title: msg,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }

        /* ── Escape helper ── */
        function esc(s) {
            return String(s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g,
                '&gt;')
        }
    </script>
</body>

</html>
