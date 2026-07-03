<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DataVista Mahasiswa')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --bg: #f7f8fa;
            --panel: #ffffff;
            --ink: #111827;
            --muted: #6b7280;
            --line: #e5e7eb;
            --teal: #0f766e;
            --teal-soft: #eef7f6;
            --blue: #2563eb;
            --blue-soft: #eef4ff;
            --amber: #b45309;
            --amber-soft: #fff7ed;
            --red: #dc2626;
            --red-soft: #fef2f2;
            --shadow: 0 1px 2px rgba(17, 24, 39, 0.04);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            letter-spacing: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .shell {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
            padding: 24px 0 56px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 30px;
            padding: 12px 14px;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
        }

        .brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 8px;
            background: var(--teal);
            color: #ffffff;
            font-weight: 800;
        }

        .topbar-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .page-head h1 {
            margin: 3px 0 0;
            font-size: clamp(30px, 4vw, 40px);
            line-height: 1.1;
            font-weight: 750;
        }

        .eyebrow {
            margin: 0;
            color: var(--teal);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .alert {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: var(--panel);
            box-shadow: var(--shadow);
            font-weight: 700;
        }

        .alert.success {
            background: var(--teal-soft);
            border-color: #b7e3dc;
            color: #0d5f58;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .stat-card,
        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .stat-card {
            padding: 16px;
        }

        .stat-label {
            display: block;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .stat-card strong {
            display: block;
            margin-top: 8px;
            font-size: 26px;
            line-height: 1;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            align-items: start;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .chart-panel.wide-chart {
            grid-column: span 2;
        }

        .chart-box {
            position: relative;
            height: 240px;
            padding: 16px;
        }

        .panel {
            overflow: hidden;
        }

        .panel.wide {
            grid-column: 1 / -1;
            grid-row: auto;
        }

        .panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 16px;
            border-bottom: 1px solid var(--line);
        }

        .panel-head.compact {
            align-items: center;
        }

        .panel-head h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 750;
        }

        .filters {
            display: grid;
            grid-template-columns: minmax(230px, 1.25fr) minmax(130px, 0.6fr) minmax(170px, 0.8fr) auto auto;
            gap: 8px;
            align-items: end;
        }

        label {
            display: grid;
            gap: 7px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            width: 100%;
            min-height: 40px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            color: var(--ink);
            padding: 8px 11px;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }

        textarea {
            min-height: 128px;
            resize: vertical;
        }

        .button,
        .icon-button,
        .page-link {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 8px;
            border: 1px solid transparent;
            padding: 8px 12px;
            font-size: 14px;
            font-weight: 800;
            line-height: 1;
            white-space: nowrap;
        }

        .button.primary {
            background: var(--teal);
            color: #ffffff;
        }

        .button.secondary {
            background: var(--blue);
            color: #ffffff;
        }

        .button.ghost,
        .page-link,
        .icon-button {
            background: #ffffff;
            border-color: var(--line);
            color: var(--ink);
        }

        .button:hover,
        .icon-button:hover,
        .page-link:hover {
            border-color: #cfd8d4;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1040px;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: middle;
            font-size: 14px;
        }

        th {
            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #fbfdfc;
        }

        td strong {
            display: block;
        }

        .mono {
            font-family: "SFMono-Regular", Consolas, "Liberation Mono", monospace;
            font-weight: 700;
        }

        .subtext,
        .muted {
            display: block;
            color: var(--muted);
            font-size: 13px;
        }

        .text-preview {
            max-width: 280px;
        }

        .search-summary {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--line);
            background: #fbfdfc;
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
        }

        .search-summary strong {
            color: var(--teal);
            font-size: 18px;
        }

        .actions-col {
            width: 210px;
        }

        .row-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .icon-button {
            min-height: 34px;
            padding: 7px 10px;
            font-size: 12px;
        }

        .icon-button.danger {
            background: var(--red-soft);
            border-color: #f7c5c5;
            color: var(--red);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            border-radius: 999px;
            padding: 5px 10px;
            background: #eef1ef;
            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
        }

        .badge.success {
            background: var(--teal-soft);
            color: var(--teal);
        }

        .badge.warning {
            background: var(--amber-soft);
            color: var(--amber);
        }

        .badge.info {
            background: var(--blue-soft);
            color: var(--blue);
        }

        .badge.danger {
            background: var(--red-soft);
            color: var(--red);
        }

        .empty-state {
            display: grid;
            place-items: center;
            gap: 12px;
            min-height: 180px;
            color: var(--muted);
            text-align: center;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 16px;
        }

        .page-link.disabled {
            cursor: not-allowed;
            opacity: 0.45;
        }

        .page-meta {
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .status-list,
        .recent-list {
            display: grid;
            gap: 0;
        }

        .status-row,
        .recent-list a,
        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 13px 16px;
            border-bottom: 1px solid var(--line);
        }

        .status-row:last-child,
        .recent-list a:last-child,
        .detail-row:last-child {
            border-bottom: 0;
        }

        .recent-list a {
            display: grid;
            justify-content: stretch;
        }

        .recent-list a:hover {
            background: #fbfdfc;
        }

        .form-panel {
            max-width: 900px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            padding: 16px;
        }

        .field-full {
            grid-column: 1 / -1;
        }

        .error {
            color: var(--red);
            font-size: 12px;
            font-weight: 700;
        }

        .form-actions,
        .detail-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 16px;
            border-top: 1px solid var(--line);
        }

        .detail-panel {
            max-width: 760px;
        }

        .detail-list {
            display: grid;
        }

        .detail-row span:first-child {
            color: var(--muted);
            font-weight: 700;
        }

        .detail-row strong,
        .detail-row span:last-child {
            text-align: right;
        }

        .detail-row.stacked {
            display: grid;
            justify-content: stretch;
        }

        .detail-row.stacked p {
            margin: 4px 0 0;
            color: var(--ink);
            line-height: 1.6;
            text-align: left;
            white-space: pre-line;
        }

        @media (max-width: 980px) {
            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .panel.wide {
                grid-row: auto;
            }

            .panel-head {
                align-items: stretch;
                flex-direction: column;
            }

            .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .shell {
                width: min(100% - 24px, 1180px);
                padding-top: 12px;
            }

            .topbar,
            .page-head {
                align-items: stretch;
                flex-direction: column;
            }

            .stat-grid,
            .chart-grid,
            .filters,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .chart-panel.wide-chart {
                grid-column: auto;
            }

            .pagination {
                flex-direction: column;
            }

            .button,
            .page-link {
                width: 100%;
            }

            .detail-row {
                display: grid;
            }

            .detail-row strong,
            .detail-row span:last-child {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">DV</span>
                <span>DataVista</span>
            </a>
            <span class="topbar-label">Dashboard</span>
        </header>

        <main>
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
