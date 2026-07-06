<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Audit — SEOBit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <style>
        /* ══════════════ DARK THEME (default) ══════════════ */
        :root,
        [data-theme="dark"] {
            --bg:       #0d0f2b;
            --surface:  #131640;
            --card:     #181c4a;
            --border:   rgba(13,202,240,.12);
            --border2:  rgba(13,202,240,.2);
            --accent:   #0dcaf0;
            --accent2:  #5b8ef0;
            --warn:     #f59e0b;
            --danger:   #f87171;
            --purple:   #a78bfa;
            --text:     #e8eaf6;
            --muted:    #8891c8;
            --muted2:   #3d4580;
            --score-good: #22d3a5;
            --score-mid:  #f59e0b;
            --score-bad:  #f87171;
            --sidebar-w:  220px;
            --topbar-h:   54px;

            /* topbar */
            --topbar-bg:   #1f2471;
            --topbar-text: #ffffff;
            --topbar-bd:   rgba(13,202,240,.15);

            /* sidebar */
            --sidebar-bg:  #131640;
            --sidebar-bd:  rgba(13,202,240,.1);

            /* nav active */
            --nav-active-bg: rgba(13,202,240,.1);
            --nav-active-c:  #0dcaf0;

            /* table hover */
            --table-hover: rgba(13,202,240,.03);

            /* chart colors */
            --chart-line: #0dcaf0;
            --chart-fill: rgba(13,202,240,0.08);
            --chart-grid: rgba(255,255,255,0.05);
            --chart-tick: #64748b;
            --chart-tooltip-bg:  #181c4a;
            --chart-tooltip-bd:  rgba(13,202,240,.2);
            --chart-tooltip-ttl: #e8eaf6;
            --chart-tooltip-val: #0dcaf0;
        }

        /* ══════════════ LIGHT THEME ══════════════ */
        [data-theme="light"] {
            --bg:       #f0f4ff;
            --surface:  #ffffff;
            --card:     #ffffff;
            --border:   rgba(31,36,113,.1);
            --border2:  rgba(31,36,113,.18);
            --accent:   #0a9eb8;
            --accent2:  #2563eb;
            --warn:     #d97706;
            --danger:   #dc2626;
            --purple:   #7c3aed;
            --text:     #1a1d3b;
            --muted:    #5b648c;
            --muted2:   #c7cce8;
            --score-good: #16a34a;
            --score-mid:  #d97706;
            --score-bad:  #dc2626;
            --sidebar-w:  220px;
            --topbar-h:   54px;

            --topbar-bg:   #1f2471;
            --topbar-text: #ffffff;
            --topbar-bd:   rgba(13,202,240,.2);

            --sidebar-bg:  #ffffff;
            --sidebar-bd:  rgba(31,36,113,.08);

            --nav-active-bg: rgba(31,36,113,.08);
            --nav-active-c:  #1f2471;

            --table-hover: rgba(31,36,113,.03);

            --chart-line: #1f2471;
            --chart-fill: rgba(31,36,113,0.06);
            --chart-grid: rgba(0,0,0,0.05);
            --chart-tick: #8891c8;
            --chart-tooltip-bg:  #ffffff;
            --chart-tooltip-bd:  rgba(31,36,113,.15);
            --chart-tooltip-ttl: #1a1d3b;
            --chart-tooltip-val: #1f2471;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            font-size: 14px;
            line-height: 1.6;
            transition: background .3s, color .3s;
        }

        /* ── TOPBAR ── */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 200;
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--topbar-bd);
            padding: 0 24px 0 0;
            display: flex;
            align-items: center;
            height: var(--topbar-h);
            gap: 0;
        }

        .topbar-brand {
            width: var(--sidebar-w);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 20px;
            border-right: 1px solid rgba(13,202,240,.15);
            height: 100%;
        }

        .logo {
            font-family: 'Inter', sans-serif;
            font-weight: 800;
            font-size: 17px;
            letter-spacing: -.5px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .logo-icon {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: #0dcaf0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #1f2471;
            font-weight: 900;
            flex-shrink: 0;
        }

        /* ── THEME TOGGLE (topbar) ── */
        .theme-toggle {
            width: 34px; height: 34px;
            border-radius: 8px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            color: rgba(255,255,255,.8);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 14px;
            transition: all .2s; flex-shrink: 0;
            margin-right: 4px;
        }
        .theme-toggle:hover {
            background: rgba(13,202,240,.2);
            border-color: #0dcaf0;
            color: #0dcaf0;
        }

        .topbar-center {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 20px;
        }

        .topbar-url-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 12px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: var(--muted);
            max-width: 420px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar-url-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #0dcaf0;
            flex-shrink: 0;
        }

        .topbar-actions {
            display: flex;
            gap: 8px;
            margin-left: auto;
        }

        .btn-sm {
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            transition: all .15s;
            font-family: 'Inter', sans-serif;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid rgba(255,255,255,.25);
            color: rgba(255,255,255,.75);
        }

        .btn-outline:hover {
            border-color: #0dcaf0;
            color: #0dcaf0;
        }

        .btn-primary {
            background: #0dcaf0;
            color: #1f2471;
            font-weight: 700;
        }

        .btn-primary:hover {
            background: #0ab9d8;
        }

        .btn-purple {
            background: var(--purple);
            color: #fff;
            font-weight: 600;
        }

        /* ── APP SHELL ── */
        .app-shell {
            display: flex;
            padding-top: var(--topbar-h);
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            position: fixed;
            top: var(--topbar-h);
            left: 0;
            bottom: 0;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-bd);
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--border2);
            border-radius: 4px;
        }

        /* Score mini in sidebar */
        .sidebar-score {
            padding: 18px 16px 14px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-score-ring {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mini-ring {
            position: relative;
            width: 52px;
            height: 52px;
            flex-shrink: 0;
        }

        .mini-ring svg {
            transform: rotate(-90deg);
        }

        .mini-ring .ring-bg {
            fill: none;
            stroke: var(--border2);
            stroke-width: 5;
        }

        .mini-ring .ring-fill {
            fill: none;
            stroke-width: 5;
            stroke-linecap: round;
        }

        .mini-ring-num {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 800;
        }

        .sidebar-score-info {}

        .sidebar-score-info .score-label {
            font-size: 10px;
            color: var(--muted);
            letter-spacing: .07em;
            text-transform: uppercase;
        }

        .sidebar-score-info .score-val {
            font-family: 'Inter', sans-serif;
            font-size: 20px;
            font-weight: 800;
            line-height: 1.1;
        }

        .sidebar-score-info .score-grade {
            font-size: 11px;
            color: var(--muted);
        }

        /* Sidebar nav */
        .sidebar-section {
            padding: 10px 10px 4px;
        }

        .sidebar-section-label {
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--muted2);
            padding: 0 8px;
            margin-bottom: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            transition: all .15s;
            position: relative;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, .04);
            color: var(--text);
        }

        .nav-item.active {
            background: var(--nav-active-bg);
            color: var(--nav-active-c);
            font-weight: 600;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            bottom: 20%;
            width: 3px;
            border-radius: 0 2px 2px 0;
            background: var(--nav-active-c);
        }

        .nav-icon {
            font-size: 15px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-badge {
            margin-left: auto;
            font-size: 9px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 100px;
        }

        .nav-badge.red {
            background: rgba(255, 69, 89, .18);
            color: var(--danger);
        }

        .nav-badge.green {
            background: rgba(0, 229, 160, .15);
            color: var(--accent);
        }

        .nav-badge.blue {
            background: rgba(0, 149, 255, .15);
            color: var(--accent2);
        }

        .nav-badge.purple {
            background: rgba(160, 100, 255, .15);
            color: var(--purple);
        }

        /* Sidebar footer */
        .sidebar-footer {
            margin-top: auto;
            padding: 14px 12px;
            border-top: 1px solid var(--border);
        }

        .sidebar-footer-stat {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .sidebar-footer-stat:last-child {
            margin-bottom: 0;
        }

        .sidebar-footer-stat .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* ── MAIN CONTENT ── */
        .main-content {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-width: 0;
            padding: 28px 32px 80px;
            max-width: calc(1280px - var(--sidebar-w));
        }

        /* ── PAGE HEADER (replaces hero) ── */
        .page-header {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        .page-header-text {
            flex: 1;
            min-width: 0;
        }

        .page-header-text h1 {
            font-family: 'Inter', sans-serif;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .page-header-text .url-link {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: var(--accent2);
            text-decoration: none;
            word-break: break-all;
        }

        .page-header-text .url-link:hover {
            text-decoration: underline;
        }

        .hero-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
        }

        .pill {
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            letter-spacing: .02em;
        }

        .pill-green {
            background: rgba(0, 229, 160, .12);
            color: var(--accent);
            border: 1px solid rgba(0, 229, 160, .2);
        }

        .pill-red {
            background: rgba(255, 69, 89, .12);
            color: var(--danger);
            border: 1px solid rgba(255, 69, 89, .2);
        }

        .pill-yellow {
            background: rgba(255, 183, 0, .12);
            color: var(--warn);
            border: 1px solid rgba(255, 183, 0, .2);
        }

        .pill-blue {
            background: rgba(0, 149, 255, .12);
            color: var(--accent2);
            border: 1px solid rgba(0, 149, 255, .2);
        }

        .pill-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .page-header-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: flex-end;
            flex-shrink: 0;
        }

        .audit-meta {
            font-size: 11px;
            color: var(--muted);
            text-align: right;
        }

        /* ── STAT GRID ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 18px 16px;
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
            overflow: hidden;
            transition: border-color .2s, transform .2s;
            cursor: default;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 16px 16px 0 0;
        }

        .stat-card:hover {
            border-color: var(--border2);
            transform: translateY(-2px);
        }

        .stat-card .st-icon {
            font-size: 22px;
            margin-bottom: 10px;
            display: block;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, .4));
        }

        .stat-card .st-label {
            font-size: 10px;
            color: var(--muted);
            letter-spacing: .08em;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .stat-card .st-val {
            font-family: 'Inter', sans-serif;
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -1px;
            margin-bottom: 6px;
        }

        .stat-card .st-sub {
            font-size: 11px;
            color: var(--muted);
            margin-top: auto;
        }

        .stat-card .st-glow {
            position: absolute;
            bottom: -20px;
            right: -20px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            opacity: .08;
            pointer-events: none;
        }

        .stat-card-words::before {
            background: linear-gradient(90deg, var(--accent2), #60a5fa);
        }

        .stat-card-words .st-glow {
            background: var(--accent2);
        }

        .stat-card-images::before {
            background: linear-gradient(90deg, var(--purple), #a78bfa);
        }

        .stat-card-images .st-glow {
            background: var(--purple);
        }

        .stat-card-links::before {
            background: linear-gradient(90deg, var(--accent), #fb923c);
        }

        .stat-card-links .st-glow {
            background: var(--accent);
        }

        .stat-card-h1::before {
            background: linear-gradient(90deg, var(--warn), #fde047);
        }

        .stat-card-h1 .st-glow {
            background: var(--warn);
        }

        .stat-card-pages::before {
            background: linear-gradient(90deg, #ff6b6b, var(--danger));
        }

        .stat-card-pages .st-glow {
            background: var(--danger);
        }

        /* ── TAB PANELS ── */
        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
        }

        /* ── PANEL TITLE ── */
        .panel-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title h2 {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            font-weight: 700;
        }

        .panel-title .ptitle-icon {
            font-size: 18px;
        }

        .panel-title .ptitle-desc {
            font-size: 12px;
            color: var(--muted);
            margin-left: auto;
        }

        /* ── SCORE BREAKDOWN BAR ── */
        .score-breakdown {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px 26px;
            margin-bottom: 20px;
        }

        .sbd-title {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--muted);
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .sbd-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 10px;
        }

        .sbd-row:last-child {
            margin-bottom: 0;
        }

        .sbd-label {
            font-size: 12px;
            color: var(--muted);
            min-width: 130px;
        }

        .sbd-bar {
            flex: 1;
            height: 6px;
            background: var(--border2);
            border-radius: 99px;
            overflow: hidden;
        }

        .sbd-fill {
            height: 100%;
            border-radius: 99px;
            transition: width .7s ease;
        }

        .sbd-score {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: var(--text);
            min-width: 48px;
            text-align: right;
        }

        /* ── ISSUE LIST ── */
        .issue-list {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .issue-head {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .issue-head h2 {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 700;
        }

        .issue-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 11px 22px;
            border-bottom: 1px solid var(--border);
        }

        .issue-item:last-child {
            border-bottom: none;
        }

        .issue-badge {
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .badge-critical {
            background: rgba(255, 69, 89, .15);
            color: var(--danger);
        }

        .badge-warning {
            background: rgba(255, 183, 0, .15);
            color: var(--warn);
        }

        .badge-info {
            background: rgba(0, 149, 255, .12);
            color: var(--accent2);
        }

        .issue-text {
            font-size: 13px;
            color: var(--text);
            flex: 1;
        }

        /* ── COLORS ── */
        .c-green {
            color: var(--accent);
        }

        .c-red {
            color: var(--danger);
        }

        .c-warn {
            color: var(--warn);
        }

        .c-blue {
            color: var(--accent2);
        }

        .c-purple {
            color: var(--purple);
        }

        .c-text {
            color: var(--text);
        }

        /* ── SECTION GRID ── */
        .section-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .section-grid.three {
            grid-template-columns: 1fr 1fr 1fr;
        }

        .section-grid.full {
            grid-template-columns: 1fr;
        }

        /* ── CARD ── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .card-head {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-head .icon {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .icon-green {
            background: rgba(0, 229, 160, .15);
        }

        .icon-blue {
            background: rgba(0, 149, 255, .15);
        }

        .icon-yellow {
            background: rgba(255, 183, 0, .15);
        }

        .icon-red {
            background: rgba(255, 69, 89, .15);
        }

        .icon-purple {
            background: rgba(160, 100, 255, .15);
        }

        .card-head h2 {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: -.2px;
        }

        .card-head .badge-count {
            margin-left: auto;
            font-size: 10px;
            color: var(--muted);
            background: var(--border2);
            padding: 2px 7px;
            border-radius: 100px;
        }

        .card-body {
            padding: 0;
        }

        /* ── ROWS ── */
        .row {
            display: flex;
            align-items: flex-start;
            padding: 11px 20px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }

        .row:last-child {
            border-bottom: none;
        }

        .row-key {
            font-size: 12px;
            color: var(--muted);
            min-width: 160px;
            flex-shrink: 0;
            padding-top: 2px;
        }

        .row-val {
            font-size: 13px;
            color: var(--text);
            flex: 1;
            word-break: break-all;
        }

        .row-val.mono {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
        }

        /* ── TAGS ── */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 9px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .03em;
        }

        .tag-green {
            background: rgba(0, 229, 160, .12);
            color: var(--accent);
        }

        .tag-red {
            background: rgba(255, 69, 89, .12);
            color: var(--danger);
        }

        .tag-yellow {
            background: rgba(255, 183, 0, .12);
            color: var(--warn);
        }

        .tag-blue {
            background: rgba(0, 149, 255, .12);
            color: var(--accent2);
        }

        .tag-gray {
            background: var(--border2);
            color: var(--muted);
        }

        .tag-purple {
            background: rgba(160, 100, 255, .12);
            color: var(--purple);
        }

        /* ── PROGRESS BAR ── */
        .progress-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .progress-bar {
            flex: 1;
            height: 5px;
            background: var(--border2);
            border-radius: 99px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 99px;
            transition: width .6s ease;
        }

        /* ── HEADING TREE ── */
        .heading-tree {
            padding: 12px 20px;
        }

        .heading-item {
            display: flex;
            align-items: baseline;
            gap: 8px;
            padding: 4px 0;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }

        .heading-item:last-child {
            border-bottom: none;
        }

        .h-level {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            color: var(--muted);
            min-width: 22px;
        }

        .h-text {
            color: var(--text);
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 340px;
        }

        /* ── KEYWORD TABLE ── */
        .kw-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kw-table th {
            padding: 8px 14px;
            font-size: 10px;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            text-align: left;
        }

        .kw-table td {
            padding: 8px 14px;
            font-size: 12px;
            border-bottom: 1px solid var(--border);
        }

        .kw-table tr:last-child td {
            border-bottom: none;
        }

        .kw-table tr:hover td {
            background: var(--table-hover);
        }

        .kw-bar-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kw-bar {
            flex: 1;
            height: 4px;
            background: var(--border2);
            border-radius: 99px;
            overflow: hidden;
        }

        .kw-fill {
            height: 100%;
            border-radius: 99px;
            background: var(--accent);
        }

        /* ── PAGES TABLE ── */
        .pages-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pages-table th {
            padding: 9px 14px;
            text-align: left;
            font-size: 10px;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            font-weight: 500;
        }

        .pages-table td {
            padding: 10px 14px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
            vertical-align: top;
        }

        .pages-table tr:last-child td {
            border-bottom: none;
        }

        .pages-table tr:hover td {
            background: var(--table-hover);
        }

        .pages-table .url-cell {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: var(--muted);
            max-width: 220px;
        }

        .pages-table .url-cell a {
            color: var(--accent2);
            text-decoration: none;
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            margin-bottom: 2px;
        }

        .pages-table .url-cell a:hover {
            text-decoration: underline;
        }

        .pages-table .url-cell .url-raw {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
            display: block;
        }

        /* ── STATUS CODE ── */
        .status-code {
            display: inline-flex;
            align-items: center;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 11px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 500;
        }

        .s200 {
            background: rgba(0, 229, 160, .1);
            color: var(--accent);
        }

        .s301 {
            background: rgba(255, 183, 0, .1);
            color: var(--warn);
        }

        .s404 {
            background: rgba(255, 69, 89, .1);
            color: var(--danger);
        }

        .s500 {
            background: rgba(255, 69, 89, .1);
            color: var(--danger);
        }

        /* ── ANALYZE LINK ── */
        .analyze-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            background: rgba(0, 149, 255, .12);
            color: var(--accent2);
            border: 1px solid rgba(0, 149, 255, .2);
            text-decoration: none;
            transition: all .15s;
        }

        .analyze-link:hover {
            background: rgba(0, 149, 255, .22);
        }

        /* ── HISTORY ── */
        .history-list {
            display: flex;
            flex-direction: column;
        }

        .history-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 11px 20px;
            border-bottom: 1px solid var(--border);
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-item .h-num {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: var(--muted);
            width: 18px;
            text-align: right;
        }

        .history-item .h-url {
            flex: 1;
            font-size: 11px;
            color: var(--accent2);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: 'JetBrains Mono', monospace;
        }

        .history-item .h-url-wrap {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .history-item .h-title {
            font-size: 11px;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .history-item .h-score {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
        }

        /* ── SECTION TITLE ── */
        .section-title {
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 10px;
            margin-top: 22px;
        }

        .section-title:first-of-type {
            margin-top: 0;
        }

        /* ── TABLE SCROLL ── */
        .table-scroll {
            overflow-x: auto;
        }

        /* ── MISSING ── */
        .missing {
            color: var(--danger);
            font-weight: 500;
        }

        .present {
            color: var(--accent);
        }

        /* ── ANIMATION ── */
        .bar-anim {
            animation: barGrow .6s ease forwards;
        }

        @keyframes barGrow {
            from {
                width: 0
            }
        }

        /* ── SSL CARD ── */
        .ssl-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .ssl-valid {
            background: rgba(0, 229, 160, .12);
            color: var(--accent);
            border: 1px solid rgba(0, 229, 160, .2);
        }

        .ssl-expired {
            background: rgba(255, 69, 89, .12);
            color: var(--danger);
            border: 1px solid rgba(255, 69, 89, .2);
        }

        .ssl-unknown {
            background: var(--border2);
            color: var(--muted);
        }

        /* ── EXPORT BAR ── */
        .export-bar {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .export-bar span {
            font-size: 11px;
            color: var(--muted);
        }

        /* ── AI INSIGHTS ── */
        .ai-block {
            background: linear-gradient(135deg, rgba(160, 100, 255, .06) 0%, rgba(0, 149, 255, .05) 100%);
            border: 1px solid rgba(160, 100, 255, .2);
            border-radius: 14px;
            padding: 26px 30px;
            margin-bottom: 20px;
        }

        .ai-block-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .ai-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--purple), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .ai-block-head h2 {
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 700;
        }

        .ai-block-head .ai-model {
            font-size: 10px;
            color: var(--muted);
            margin-left: auto;
            background: var(--border2);
            padding: 2px 9px;
            border-radius: 100px;
        }

        .ai-section {
            margin-bottom: 20px;
        }

        .ai-section:last-child {
            margin-bottom: 0;
        }

        .ai-section-title {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 700;
            color: var(--purple);
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .ai-text {
            font-size: 13px;
            color: var(--text);
            line-height: 1.75;
        }

        .ai-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .ai-list li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 13px;
            color: var(--text);
            line-height: 1.6;
        }

        .ai-list li::before {
            content: '→';
            color: var(--purple);
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .ai-no-key {
            text-align: center;
            padding: 52px 32px;
            border: 1px dashed var(--border2);
            border-radius: 14px;
        }

        .ai-no-key .big {
            font-size: 36px;
            margin-bottom: 12px;
        }

        .ai-no-key h3 {
            font-family: 'Inter', sans-serif;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .ai-no-key p {
            font-size: 13px;
            color: var(--muted);
            max-width: 420px;
            margin: 0 auto;
        }

        /* ── MOBILE ── */
        @media (max-width:900px) {
            :root {
                --sidebar-w: 0px;
            }

            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 16px 16px 60px;
            }

            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .section-grid,
            .section-grid.three {
                grid-template-columns: 1fr;
            }

            .sbd-row {
                flex-wrap: wrap;
            }

            .topbar-brand {
                display: none;
            }

            /* Mobile: show a slim horizontal nav at bottom */
            .mobile-nav {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 200;
                background: var(--sidebar-bg);
                border-top: 1px solid var(--border);
                overflow-x: auto;
                padding: 4px;
            }

            .mobile-nav-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 2px;
                padding: 6px 12px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 10px;
                color: var(--muted);
                background: transparent;
                border: none;
                white-space: nowrap;
                font-family: 'Inter', sans-serif;
                min-width: 56px;
            }

            .mobile-nav-item.active {
                color: #0dcaf0;
            }

            .mobile-nav-item .mn-icon {
                font-size: 16px;
            }
        }

        @media (min-width:901px) {
            .mobile-nav {
                display: none;
            }
        }

        /* ── AI SUGGESTIONS GRID ── */
        .ai-suggestion-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .ai-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
            transition: border-color .2s;
        }

        .ai-card:hover {
            border-color: var(--border2);
        }

        .ai-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
        }

        .ai-card.priority-high::before {
            background: var(--danger);
        }

        .ai-card.priority-medium::before {
            background: var(--warn);
        }

        .ai-card.priority-low::before {
            background: var(--accent2);
        }

        .ai-card-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .ai-card-cat {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .ai-priority {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 100px;
            margin-left: auto;
        }

        .ai-priority.high {
            background: rgba(255, 69, 89, .15);
            color: var(--danger);
        }

        .ai-priority.medium {
            background: rgba(255, 183, 0, .15);
            color: var(--warn);
        }

        .ai-priority.low {
            background: rgba(0, 149, 255, .15);
            color: var(--accent2);
        }

        .ai-card-issue {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .ai-card-suggestion {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.65;
            margin-bottom: 8px;
        }

        .ai-card-impact {
            font-size: 11px;
            color: var(--accent);
            background: rgba(0, 229, 160, .08);
            padding: 5px 9px;
            border-radius: 6px;
        }

        /* ── KEYWORD DENSITY TABLE ── */
        .kd-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kd-table th {
            padding: 8px 14px;
            font-size: 10px;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            text-align: left;
        }

        .kd-table td {
            padding: 9px 14px;
            font-size: 12px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .kd-table tr:last-child td {
            border-bottom: none;
        }

        .kd-table tr:hover td {
            background: var(--table-hover);
        }

        .kd-status {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 100px;
        }

        .kd-optimal {
            background: rgba(0, 229, 160, .15);
            color: var(--accent);
        }

        .kd-stuffed {
            background: rgba(255, 69, 89, .15);
            color: var(--danger);
        }

        .kd-under {
            background: rgba(255, 183, 0, .15);
            color: var(--warn);
        }

        .kd-high {
            background: rgba(160, 100, 255, .15);
            color: var(--purple);
        }

        .kd-presence {
            display: flex;
            gap: 4px;
        }

        .kd-dot {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .kd-dot.found {
            background: rgba(0, 229, 160, .2);
            color: var(--accent);
        }

        .kd-dot.miss {
            background: var(--border);
            color: var(--muted2);
        }

        /* ── MOBILE CHECK ── */
        .mobile-score-ring {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
            padding: 24px 0;
        }

        .mobile-ring-wrap {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .mobile-ring-wrap svg {
            transform: rotate(-90deg);
        }

        .mobile-ring-num {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .mobile-ring-num .num {
            font-family: 'Inter', sans-serif;
            font-size: 22px;
            font-weight: 800;
        }

        .mobile-ring-num .lbl {
            font-size: 10px;
            color: var(--muted);
        }

        .mobile-checks {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .mobile-check {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 20px;
            border-bottom: 1px solid var(--border);
        }

        .mobile-check:last-child {
            border-bottom: none;
        }

        .mc-icon {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .mc-pass {
            background: rgba(0, 229, 160, .15);
        }

        .mc-fail {
            background: rgba(255, 69, 89, .15);
        }

        .mc-warn {
            background: rgba(255, 183, 0, .15);
        }

        .mc-info {
            background: rgba(0, 149, 255, .15);
        }

        .mc-label {
            font-size: 12px;
            font-weight: 500;
            min-width: 160px;
        }

        .mc-detail {
            font-size: 11px;
            color: var(--muted);
            flex: 1;
        }

        /* ── BACKLINK / LINK VIZ ── */
        .domain-bar-list {
            padding: 14px 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .domain-bar-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
        }

        .domain-name {
            min-width: 160px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .domain-count {
            min-width: 24px;
            text-align: right;
            font-weight: 700;
        }

        .link-table {
            width: 100%;
            border-collapse: collapse;
        }

        .link-table th {
            padding: 7px 12px;
            font-size: 10px;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            text-align: left;
        }

        .link-table td {
            padding: 8px 12px;
            font-size: 11px;
            border-bottom: 1px solid var(--border);
        }

        .link-table tr:last-child td {
            border-bottom: none;
        }

        .link-table tr:hover td {
            background: var(--table-hover);
        }

        .link-url {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            color: var(--accent2);
            text-decoration: none;
            display: block;
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .link-url:hover {
            text-decoration: underline;
        }

        /* ── BROKEN LINK VIZ ── */
        .broken-link-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 10px;
            padding: 14px 20px;
        }

        .broken-link-card {
            background: rgba(255, 69, 89, .06);
            border: 1px solid rgba(255, 69, 89, .2);
            border-radius: 8px;
            padding: 12px 14px;
        }

        .broken-link-card .bl-url {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            color: var(--danger);
            word-break: break-all;
            margin-bottom: 5px;
        }

        .broken-link-card .bl-anchor {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .broken-link-card .bl-meta {
            display: flex;
            gap: 6px;
        }

        .healthy-link-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 8px;
            padding: 14px 20px;
        }

        .healthy-link-card {
            background: rgba(0, 229, 160, .04);
            border: 1px solid rgba(0, 229, 160, .12);
            border-radius: 8px;
            padding: 10px 12px;
        }

        .healthy-link-card .hl-url {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            color: var(--muted);
            word-break: break-all;
        }

        /* ── SEO HEALTH TREND ── */
        .trend-chart {
            padding: 20px;
        }

        .trend-canvas-wrap {
            position: relative;
            height: 200px;
        }

        .trend-empty {
            text-align: center;
            padding: 60px;
            color: var(--muted);
            font-size: 13px;
        }

        /* ── COMPETITOR COMPARISON ── */
        .comp-table {
            width: 100%;
            border-collapse: collapse;
        }

        .comp-table th {
            padding: 10px 16px;
            font-size: 10px;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            text-align: left;
        }

        .comp-table td {
            padding: 11px 16px;
            font-size: 12px;
            border-bottom: 1px solid var(--border);
        }

        .comp-table tr:last-child td {
            border-bottom: none;
        }

        .comp-table tr:hover td {
            background: var(--table-hover);
        }

        .comp-bar-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .comp-yours {
            color: var(--accent);
            font-weight: 700;
        }

        .comp-avg {
            color: var(--warn);
        }

        .comp-top {
            color: var(--accent2);
        }

        .comp-mini-bar {
            flex: 1;
            height: 6px;
            background: var(--border2);
            border-radius: 99px;
            overflow: hidden;
            position: relative;
        }

        .comp-fill {
            height: 100%;
            border-radius: 99px;
            background: var(--accent);
        }

        .comp-avg-mark {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--warn);
        }

        .comp-top-mark {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--accent2);
        }

        .position-badge {
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
        }

        .pos-above {
            background: rgba(0, 229, 160, .15);
            color: var(--accent);
        }

        .pos-average {
            background: rgba(255, 183, 0, .15);
            color: var(--warn);
        }

        .pos-below {
            background: rgba(255, 69, 89, .15);
            color: var(--danger);
        }

        /* ── PDF EXPORT BTN ── */
        .btn-pdf {
            background: linear-gradient(135deg, var(--danger), #ff7700);
            color: #fff;
            font-weight: 700;
        }

        .btn-pdf:hover {
            opacity: .9;
        }

        /* ── HISTORY TAB ── */
        .history-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        /* ── TOPBAR ACCENT LINE ── */
        .topbar::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #0dcaf0 50%, transparent 100%);
            opacity: 0.8;
        }

        /* ── PRINT STYLES ── */
        @media print {

            .topbar,
            .sidebar,
            .mobile-nav {
                display: none !important;
            }

            .app-shell {
                display: block !important;
                padding-top: 0 !important;
            }

            .main-content {
                margin-left: 0 !important;
                padding: 10px !important;
                max-width: 100% !important;
            }

            .tab-panel {
                display: block !important;
                page-break-inside: avoid;
                margin-bottom: 30px;
            }

            .tab-panel::before {
                content: attr(data-print-title);
                font-size: 14px;
                font-weight: 700;
                display: block;
                margin-bottom: 10px;
                padding-bottom: 6px;
                border-bottom: 1px solid #ccc;
            }

            body {
                background: #fff !important;
                color: #000 !important;
                font-size: 11px;
            }

            .card,
            .score-breakdown,
            .issue-list,
            .ai-block {
                border: 1px solid #ccc !important;
                background: #fff !important;
            }

            .row-key,
            .row-val,
            .st-label,
            .st-val,
            .st-sub {
                color: #000 !important;
            }

            .stat-grid {
                grid-template-columns: repeat(3, 1fr) !important;
            }

            .section-grid {
                grid-template-columns: 1fr 1fr !important;
            }

            .sbd-bar {
                background: #eee !important;
            }

            .panel-title {
                display: none;
            }

            a {
                color: #0066cc !important;
            }

            .btn-sm,
            .analyze-link {
                display: none !important;
            }
        }

        .performance-tabs {
            display: flex;
            gap: 10px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }

        .perf-tab {
            background: var(--surface);
            border: 1px solid var(--border2);
            color: var(--text);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .perf-tab:hover {
            border-color: var(--accent);
        }

        .perf-tab.active {
            background: #0dcaf0;
            color: #1f2471;
            border-color: #0dcaf0;
            font-weight: 700;
        }

        .perf-content {
            display: none;
        }

        .perf-content.active {
            display: block;
        }
        /* ── LIGHT MODE OVERRIDES ── */
        [data-theme="light"] .topbar-url-badge {
            
            border-color: rgba(31,36,113,.12);
            color: #1f2471;
        }
        [data-theme="light"] .nav-item:hover {
            background: rgba(31,36,113,.05);
            color: #1f2471;
        }
        [data-theme="light"] .broken-link-card {
            background: rgba(220,38,38,.04);
        }
        [data-theme="light"] .healthy-link-card {
            background: rgba(16,163,74,.04);
        }
        [data-theme="light"] .ai-block {
            background: linear-gradient(135deg, rgba(124,58,237,.04) 0%, rgba(37,99,235,.04) 100%);
            border-color: rgba(124,58,237,.15);
        }
        [data-theme="light"] .perf-tab {
            background: #f0f4ff;
            border-color: rgba(31,36,113,.15);
            color: #1a1d3b;
        }
        [data-theme="light"] .perf-tab:hover { border-color: #1f2471; }

    </style>
</head>

<body>

    <?php
    $data = isset($mainPage) ? $mainPage : ($data ?? []);

    /* ── HELPERS ── */
    function statusTag($val, $goodVal = 'Yes', $badClass = 'tag-red', $goodClass = 'tag-green')
    {
        $v = strtolower(trim($val));
        $good = strtolower($goodVal);
        $cls = ($v === $good || $v === 'present' || $v === 'found' || $v === 'allowed' || $v === 'valid') ? $goodClass : $badClass;
        return "<span class=\"tag $cls\">" . htmlspecialchars($val) . "</span>";
    }

    function missingOrVal($val)
    {
        if (empty($val) || strtolower(trim($val)) === 'missing') {
            return '<span class="tag tag-red">Missing</span>';
        }
        return '<span class="tag tag-green">Present</span>';
    }

    function statusCodeTag($code)
    {
        $c = (int) $code;
        if ($c >= 200 && $c < 300)
            return "<span class=\"status-code s200\">{$code}</span>";
        if ($c >= 300 && $c < 400)
            return "<span class=\"status-code s301\">{$code}</span>";
        if ($c >= 400 && $c < 500)
            return "<span class=\"status-code s404\">{$code}</span>";
        return "<span class=\"status-code s500\">{$code}</span>";
    }

    function scoreGrade($s)
    {
        if ($s >= 90)
            return ['A', 'tag-green'];
        if ($s >= 75)
            return ['B', 'tag-green'];
        if ($s >= 60)
            return ['C', 'tag-yellow'];
        if ($s >= 40)
            return ['D', 'tag-yellow'];
        return ['F', 'tag-red'];
    }
    ?>

    <!-- ════════════ TOPBAR ════════════ -->
    <header class="topbar">
        <div class="topbar-brand">
            <a class="logo" href="/"><span class="logo-icon">📊</span>SEOBit</a>
        </div>
        <?php if (!empty($data['url'])): ?>
            <div class="topbar-center">
                <div class="topbar-url-badge">
                    <span class="dot"></span>
                    <?= htmlspecialchars($data['url']) ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="topbar-actions">
            <button class="theme-toggle" id="themeToggle" title="Toggle light/dark mode" onclick="toggleTheme()">🌙</button>
            <a href="<?= site_url('/') ?>" class="btn-sm btn-primary">＋ New Audit</a>
            <?php if (!empty($data['url'])): ?>
                <a href="<?= site_url('crawler/analyze?url=' . urlencode($data['url'])) ?>" class="btn-sm btn-outline"
                    onclick="this.innerHTML='⏳ Scanning…';this.style.pointerEvents='none'">↻ Re-Scan</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="app-shell">

        <?php if (!empty($data)): ?>
            <?php
            $score = (int) ($data['seo_score'] ?? 0);
            $scoreColor = $score >= 75 ? 'var(--score-good)' : ($score >= 50 ? 'var(--score-mid)' : 'var(--score-bad)');
            $scoreClass = $score >= 75 ? 'c-green' : ($score >= 50 ? 'c-warn' : 'c-red');
            $circ = 2 * M_PI * 22; /* smaller ring for sidebar */
            $dash = $circ * (1 - $score / 100);
            $circFull = 2 * M_PI * 52;
            $dashFull = $circFull * (1 - $score / 100);
            [$grade, $gradeClass] = scoreGrade($score);

            $issues = $data['issues'] ?? [];
            $critical = array_filter($issues, fn($i) => $i['level'] === 'critical');
            $warnings = array_filter($issues, fn($i) => $i['level'] === 'warning');
            $infos = array_filter($issues, fn($i) => $i['level'] === 'info');
            $hasAI = !empty($data['ai_insights']);
            ?>

            <!-- ════════════ SIDEBAR ════════════ -->
            <aside class="sidebar">

                <!-- Mini score ring -->
                <div class="sidebar-score">
                    <div class="sidebar-score-ring">
                        <div class="mini-ring">
                            <svg width="52" height="52" viewBox="0 0 52 52">
                                <circle class="ring-bg" cx="26" cy="26" r="22" />
                                <circle class="ring-fill" cx="26" cy="26" r="22" stroke="<?= $scoreColor ?>"
                                    stroke-dasharray="<?= $circ ?>" stroke-dashoffset="<?= $dash ?>" />
                            </svg>
                            <div class="mini-ring-num <?= $scoreClass ?>"><?= $score ?></div>
                        </div>
                        <div class="sidebar-score-info">
                            <div class="score-label">SEO Score</div>
                            <div class="score-val <?= $scoreClass ?>"><?= $score ?><span
                                    style="font-size:12px;font-weight:400;color:var(--muted)">/100</span></div>
                            <div class="score-grade">Grade: <strong><?= $grade ?></strong>
                                <?php if (count($critical) > 0): ?>
                                    &middot; <span style="color:var(--danger)"><?= count($critical) ?> critical</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nav: Main -->
                <div class="sidebar-section">
                    <div class="sidebar-section-label">Analysis</div>
                    <button class="nav-item active" onclick="switchTab('overview',this)" data-tab="overview">
                        <span class="nav-icon">📊</span> Overview
                        <?php if (count($critical) > 0): ?><span
                                class="nav-badge red"><?= count($critical) ?></span><?php endif; ?>
                    </button>
                    <button class="nav-item" onclick="switchTab('onpage',this)" data-tab="onpage">
                        <span class="nav-icon">📄</span> On-Page SEO
                    </button>
                    <button class="nav-item" onclick="switchTab('technical',this)" data-tab="technical">
                        <span class="nav-icon">⚙️</span> Technical
                    </button>
                    <button class="nav-item" onclick="switchTab('performance',this)" data-tab="performance">
                        <span class="nav-icon">⚡</span> Performance
                    </button>
                    <button class="nav-item" onclick="switchTab('social',this)" data-tab="social">
                        <span class="nav-icon">📣</span> Social / OG
                    </button>
                </div>

                <!-- Nav: Site -->
                <div class="sidebar-section">
                    <div class="sidebar-section-label">Site</div>
                    <button class="nav-item" onclick="switchTab('pages',this)" data-tab="pages">
                        <span class="nav-icon">🕷</span> Crawled Pages
                        <?php if (!empty($otherPages)): ?><span
                                class="nav-badge blue"><?= count($otherPages) ?></span><?php endif; ?>
                    </button>
                    <button class="nav-item" onclick="switchTab('ai',this)" data-tab="ai">
                        <span class="nav-icon">✨</span> AI Insights
                        <span class="nav-badge purple">GPT-4o</span>
                    </button>
                    <button class="nav-item" onclick="switchTab('keywords',this)" data-tab="keywords">
                        <span class="nav-icon">📈</span> Keyword Density
                    </button>
                    <button class="nav-item" onclick="switchTab('mobile',this)" data-tab="mobile">
                        <span class="nav-icon">📱</span> Mobile Check
                    </button>
                    <button class="nav-item" onclick="switchTab('backlinks',this)" data-tab="backlinks">
                        <span class="nav-icon">🔗</span> Backlinks
                    </button>
                    <button class="nav-item" onclick="switchTab('brokenlinks',this)" data-tab="brokenlinks">
                        <span class="nav-icon">🚫</span> Broken Links
                        <?php $blCount = count($data['broken_link_details']['broken'] ?? []);
                        if ($blCount > 0): ?><span class="nav-badge red"><?= $blCount ?></span><?php endif; ?>
                    </button>
                    <button class="nav-item" onclick="switchTab('competitor',this)" data-tab="competitor">
                        <span class="nav-icon">🏆</span> Competitor
                    </button>
                    <?php if (!empty($history)): ?>
                        <button class="nav-item" onclick="switchTab('history',this)" data-tab="history">
                            <span class="nav-icon">🕓</span> History
                            <span class="nav-badge green"><?= count($history) ?></span>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Sidebar footer quick stats -->
                <div class="sidebar-footer">
                    <div class="sidebar-footer-stat">
                        <span class="dot"
                            style="background:<?= ($data['https'] ?? '') === 'Yes' ? 'var(--accent)' : 'var(--danger)' ?>"></span>
                        <?= ($data['https'] ?? '') === 'Yes' ? 'HTTPS Secure' : 'No HTTPS' ?>
                    </div>
                    <div class="sidebar-footer-stat">
                        <span class="dot"
                            style="background:<?= ($data['robots_txt'] ?? '') === 'Present' ? 'var(--accent)' : 'var(--warn)' ?>"></span>
                        Robots.txt: <?= $data['robots_txt'] ?? 'Unknown' ?>
                    </div>
                    <div class="sidebar-footer-stat">
                        <span class="dot" style="background:var(--accent2)"></span>
                        <?= $data['response_time'] ?? '—' ?>s Response
                    </div>
                    <div style="margin-top:10px">
                        <a href="javascript:printFullReport()" class="btn-sm btn-outline"
                            style="width:100%;justify-content:center;margin-bottom:6px">🖨 Print Full Report</a>
                        <a id="csvExportBtn" href="#" class="btn-sm btn-outline" style="width:100%;justify-content:center">⬇
                            Export CSV</a>
                    </div>
                    <div style="margin-top:14px;padding-top:10px;border-top:1px solid var(--border);text-align:center">
                        <a href="https://codingbit.com" target="_blank" rel="noopener"
                            style="font-size:10px;color:var(--muted);text-decoration:none;display:flex;align-items:center;justify-content:center;gap:5px">
                            <span
                                style="width:16px;height:16px;border-radius:4px;background:linear-gradient(135deg,#1f2471,#0dcaf0);display:inline-flex;align-items:center;justify-content:center;font-size:8px;flex-shrink:0;color:#fff">CB</span>
                            Built by CodingBit IT Solutions
                        </a>
                    </div>
                </div>
            </aside>

            <!-- ════════════ MAIN CONTENT ════════════ -->
            <main class="main-content">

                <!-- Page header -->
                <div class="page-header">
                    <div class="page-header-text">
                        <h1><?= htmlspecialchars($data['title'] ?: 'Untitled Page') ?></h1>
                        <a class="url-link" href="<?= htmlspecialchars($data['url']) ?>" target="_blank" rel="noopener">
                            <?= htmlspecialchars($data['url']) ?> ↗
                        </a>
                        <div class="hero-pills">
                            <span class="pill <?= ($data['https'] ?? '') === 'Yes' ? 'pill-green' : 'pill-red' ?>">
                                <span class="pill-dot"></span>
                                <?= ($data['https'] ?? '') === 'Yes' ? 'HTTPS Secure' : 'No HTTPS' ?>
                            </span>
                            <span
                                class="pill <?= ($data['robots_txt'] ?? '') === 'Present' ? 'pill-green' : 'pill-yellow' ?>">
                                <span class="pill-dot"></span>Robots <?= $data['robots_txt'] ?? 'Unknown' ?>
                            </span>
                            <span
                                class="pill <?= ($data['sitemap_xml'] ?? '') === 'Present' ? 'pill-green' : 'pill-yellow' ?>">
                                <span class="pill-dot"></span>Sitemap <?= $data['sitemap_xml'] ?? 'Unknown' ?>
                            </span>
                            <span class="pill pill-blue">
                                <span class="pill-dot"></span><?= $data['response_time'] ?? '—' ?>s Response
                            </span>
                            <span
                                class="pill <?= $grade === 'F' ? 'pill-red' : ($grade === 'A' || $grade === 'B' ? 'pill-green' : 'pill-yellow') ?>">
                                Grade: <?= $grade ?>
                            </span>
                            <?php if (count($critical) > 0): ?>
                                <span class="pill pill-red"><span class="pill-dot"></span><?= count($critical) ?> Critical
                                    Issues</span>
                            <?php endif; ?>
                            <?php if ($hasAI): ?>
                                <span class="pill pill-blue"><span class="pill-dot"></span>✨ AI Insights Ready</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="page-header-actions">
                        <div class="audit-meta">Audit · <?= date('d M Y, H:i') ?></div>
                    </div>
                </div>

                <!-- Quick stats -->
                <div class="stat-grid">
                    <div class="stat-card stat-card-words">
                        <span class="st-icon">📝</span>
                        <div class="st-label">Word Count</div>
                        <div class="st-val c-blue"><?= number_format((int) ($data['word_count'] ?? 0)) ?></div>
                        <div class="st-sub">
                            <?= ($data['thin_content'] ?? 'No') === 'Yes' ? '<span class="c-red">⚠ Thin Content</span>' : 'words on page' ?>
                        </div>
                        <div class="st-glow"></div>
                    </div>
                    <div class="stat-card stat-card-images">
                        <span class="st-icon">🖼️</span>
                        <div class="st-label">Images</div>
                        <div class="st-val c-purple"><?= $data['image_count'] ?? 0 ?></div>
                        <div class="st-sub">
                            <?= ($data['missing_alt'] ?? 0) > 0 ? '<span class="c-red">' . ($data['missing_alt'] ?? 0) . ' missing ALT</span>' : '✓ All ALTs present' ?>
                        </div>
                        <div class="st-glow"></div>
                    </div>
                    <div class="stat-card stat-card-links">
                        <span class="st-icon">🔗</span>
                        <div class="st-label">Internal Links</div>
                        <div class="st-val c-green"><?= $data['internal_links'] ?? 0 ?></div>
                        <div class="st-sub">
                            <?= ($data['broken_links'] ?? 0) > 0 ? '<span class="c-red">' . ($data['broken_links'] ?? 0) . ' broken</span>' : '✓ All valid' ?>
                        </div>
                        <div class="st-glow"></div>
                    </div>
                    <div class="stat-card stat-card-h1">
                        <?php $h1 = (int) ($data['h1_count'] ?? 0); ?>
                        <span class="st-icon">H₁</span>
                        <div class="st-label">H1 Tags</div>
                        <div class="st-val <?= $h1 === 1 ? 'c-green' : ($h1 === 0 ? 'c-red' : 'c-warn') ?>"><?= $h1 ?></div>
                        <div class="st-sub"><?= $h1 === 1 ? '✓ Optimal' : ($h1 === 0 ? '⚠ Missing!' : '⚠ Too many') ?></div>
                        <div class="st-glow"></div>
                    </div>
                    <div class="stat-card stat-card-pages">
                        <span class="st-icon">🕷</span>
                        <div class="st-label">Crawled Pages</div>
                        <div class="st-val c-red"><?= count($otherPages ?? []) ?></div>
                        <div class="st-sub">of 20 limit</div>
                        <div class="st-glow"></div>
                    </div>
                </div>

                <!-- ════════════ TAB: OVERVIEW ════════════ -->
                <div id="tab-overview" class="tab-panel active" data-print-title="Overview &amp; Issues">
                    <div class="panel-title">
                        <span class="ptitle-icon">📊</span>
                        <h2>Overview</h2>
                        <span class="ptitle-desc"><?= count($issues) ?> total issues found</span>
                    </div>

                    <div class="score-breakdown">
                        <div class="sbd-title">Score Breakdown (Weighted)</div>
                        <?php
                        $cats = [
                            ['On-Page SEO', $data['score_onpage'] ?? 0, 30, 'var(--accent)'],
                            ['Technical SEO', $data['score_technical'] ?? 0, 25, 'var(--accent2)'],
                            ['Performance', $data['score_performance'] ?? 0, 20, 'var(--warn)'],
                            ['Social / OG', $data['score_social'] ?? 0, 15, 'var(--purple)'],
                            ['Accessibility', $data['score_accessibility'] ?? 0, 10, '#ff7f50'],
                        ];
                        foreach ($cats as [$label, $got, $max, $color]):
                            $pct = $max > 0 ? round(($got / $max) * 100) : 0;
                            ?>
                            <div class="sbd-row">
                                <div class="sbd-label"><?= $label ?></div>
                                <div class="sbd-bar">
                                    <div class="sbd-fill bar-anim" style="width:<?= $pct ?>%;background:<?= $color ?>"></div>
                                </div>
                                <div class="sbd-score"><?= $got ?> / <?= $max ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($issues)): ?>
                        <div class="issue-list">
                            <div class="issue-head">
                                <div class="icon icon-red">⚠</div>
                                <h2>Fix These First — Issue Priority List</h2>
                                <span class="badge-count" style="margin-left:auto;"><?= count($issues) ?> issues</span>
                            </div>
                            <?php foreach ($issues as $issue): ?>
                                <div class="issue-item">
                                    <?php
                                    $badge = match ($issue['level']) {
                                        'critical' => '<span class="issue-badge badge-critical">Critical</span>',
                                        'warning' => '<span class="issue-badge badge-warning">Warning</span>',
                                        default => '<span class="issue-badge badge-info">Info</span>',
                                    };
                                    echo $badge;
                                    ?>
                                    <div class="issue-text"><?= htmlspecialchars($issue['msg']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div><!-- /tab-overview -->

                <!-- ════════════ TAB: ON-PAGE ════════════ -->
                <div id="tab-onpage" class="tab-panel" data-print-title="On-Page SEO">
                    <div class="panel-title">
                        <span class="ptitle-icon">📄</span>
                        <h2>On-Page SEO</h2>
                    </div>

                    <div class="section-grid">
                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-green">📄</div>
                                <h2>On-Page SEO</h2>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="row-key">Title Tag</div>
                                    <div class="row-val">
                                        <?php if (!empty($data['title'])): ?>
                                            <?= htmlspecialchars($data['title']) ?>
                                            <div style="margin-top:5px;display:flex;align-items:center;gap:10px;">
                                                <?php $tl = $data['title_length'] ?? 0; ?>
                                                <div class="progress-wrap" style="flex:1">
                                                    <div class="progress-bar" style="max-width:140px">
                                                        <div class="progress-fill bar-anim"
                                                            style="width:<?= min(100, ($tl / 70) * 100) ?>%;background:<?= ($tl >= 50 && $tl <= 60) ? 'var(--accent)' : ($tl < 30 ? 'var(--danger)' : 'var(--warn)') ?>">
                                                        </div>
                                                    </div>
                                                    <span style="font-size:11px;color:var(--muted)"><?= $tl ?> chars</span>
                                                </div>
                                                <?= statusTag($data['title_status'] ?? '—', 'Optimal', 'tag-yellow', 'tag-green') ?>
                                            </div>
                                        <?php else: ?><span class="missing">Missing</span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Meta Description</div>
                                    <div class="row-val">
                                        <?php if (!empty($data['meta_description'])): ?>
                                            <span
                                                style="font-size:12px;color:var(--muted)"><?= htmlspecialchars(mb_substr($data['meta_description'], 0, 160)) ?></span>
                                            <div style="margin-top:5px;display:flex;align-items:center;gap:10px;">
                                                <?php $ml = $data['meta_length'] ?? 0; ?>
                                                <div class="progress-wrap" style="flex:1">
                                                    <div class="progress-bar" style="max-width:140px">
                                                        <div class="progress-fill bar-anim"
                                                            style="width:<?= min(100, ($ml / 160) * 100) ?>%;background:<?= ($ml >= 120 && $ml <= 160) ? 'var(--accent)' : ($ml < 60 ? 'var(--danger)' : 'var(--warn)') ?>">
                                                        </div>
                                                    </div>
                                                    <span style="font-size:11px;color:var(--muted)"><?= $ml ?> chars</span>
                                                </div>
                                                <?= statusTag($data['meta_status'] ?? '—', 'Optimal', 'tag-yellow', 'tag-green') ?>
                                            </div>
                                        <?php else: ?><span class="missing">Missing</span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Canonical URL</div>
                                    <div class="row-val mono">
                                        <?= ($data['canonical'] ?? 'Missing') === 'Missing' ? '<span class="missing">Missing</span>' : htmlspecialchars($data['canonical']) ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Robots Meta</div>
                                    <div class="row-val"><span
                                            class="tag <?= ($data['has_noindex'] ?? 'No') === 'Yes' ? 'tag-red' : 'tag-green' ?>"><?= htmlspecialchars($data['robots_meta'] ?? 'index, follow') ?></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Thin Content</div>
                                    <div class="row-val">
                                        <?= statusTag($data['thin_content'] ?? 'No', 'No', 'tag-red', 'tag-green') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Duplicate Content</div>
                                    <div class="row-val">
                                        <?= statusTag($data['duplicate_content'] ?? 'No', 'No', 'tag-red', 'tag-green') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Keyword Density</div>
                                    <div class="row-val">
                                        <?php $kd = (float) ($data['keyword_density'] ?? 0); ?>
                                        <div class="progress-wrap">
                                            <div class="progress-bar">
                                                <div class="progress-fill bar-anim"
                                                    style="width:<?= min(100, $kd * 20) ?>%;background:<?= ($kd >= 1 && $kd <= 3) ? 'var(--accent)' : 'var(--warn)' ?>">
                                                </div>
                                            </div>
                                            <span style="font-size:11px;color:var(--muted)"><?= $kd ?>%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Readability</div>
                                    <div class="row-val"><?= htmlspecialchars($data['readability'] ?? '—') ?> <span
                                            style="font-size:11px;color:var(--muted)">Flesch
                                            <?= $data['flesch_score'] ?? '—' ?></span></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Avg Sentence Len</div>
                                    <div class="row-val"><?= htmlspecialchars($data['avg_sentence_len'] ?? '—') ?> words
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-yellow">📑</div>
                                <h2>Heading Structure</h2>
                            </div>
                            <?php if (!empty($data['heading_structure'])): ?>
                                <div class="heading-tree">
                                    <?php foreach ($data['heading_structure'] as $h): ?>
                                        <div class="heading-item" style="padding-left:<?= ($h['level'] - 1) * 14 ?>px">
                                            <span class="h-level">H<?= $h['level'] ?></span>
                                            <span class="h-text"><?= htmlspecialchars($h['text']) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div style="padding:20px 22px;color:var(--muted);font-size:13px">No headings found</div>
                            <?php endif; ?>
                            <div class="card-body" style="border-top:1px solid var(--border)">
                                <?php for ($i = 1; $i <= 6; $i++):
                                    $cnt = (int) ($data["h{$i}_count"] ?? 0);
                                    if (!$cnt)
                                        continue; ?>
                                    <div class="row">
                                        <div class="row-key">H<?= $i ?> Tags</div>
                                        <div
                                            class="row-val <?= $i === 1 ? ($cnt === 1 ? 'c-green' : ($cnt === 0 ? 'c-red' : 'c-warn')) : 'c-text' ?>">
                                            <?= $cnt ?>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>

                    <div class="section-grid">
                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-purple">🔍</div>
                                <h2>Keyword Intelligence</h2>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="row-key">Title Keywords in Page</div>
                                    <div class="row-val"><?= htmlspecialchars($data['keyword_presence'] ?? '—') ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Generic Anchors</div>
                                    <div
                                        class="row-val <?= ($data['generic_anchor_count'] ?? 0) > 2 ? 'c-warn' : 'c-green' ?>">
                                        <?= $data['generic_anchor_count'] ?? 0 ?> found
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Sample Anchor Texts</div>
                                    <div class="row-val" style="font-size:11px;color:var(--muted)">
                                        <?= htmlspecialchars($data['anchor_text_analysis'] ?? '—') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-blue">🖼</div>
                                <h2>Images</h2>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="row-key">Total Images</div>
                                    <div class="row-val"><?= $data['image_count'] ?? 0 ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Missing ALT</div>
                                    <div class="row-val <?= ($data['missing_alt'] ?? 0) > 0 ? 'c-warn' : 'c-green' ?>">
                                        <?= $data['missing_alt'] ?? 0 ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Lazy Loading</div>
                                    <div class="row-val"><?= htmlspecialchars($data['lazy_loading'] ?? 'No') ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Modern Formats</div>
                                    <div class="row-val"><?= htmlspecialchars($data['modern_image_formats'] ?? 'No') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Broken Images</div>
                                    <div class="row-val <?= ($data['broken_images'] ?? 0) > 0 ? 'c-red' : 'c-green' ?>">
                                        <?= $data['broken_images'] ?? 0 ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Img/Text Ratio</div>
                                    <div class="row-val mono"><?= $data['image_text_ratio'] ?? 0 ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($data['top_keywords'])): ?>
                        <div class="card" style="margin-bottom:20px">
                            <div class="card-head">
                                <div class="icon icon-green">📊</div>
                                <h2>Top Keywords on Page</h2>
                                <span class="badge-count"><?= count($data['top_keywords']) ?> terms</span>
                            </div>
                            <div class="table-scroll">
                                <table class="kw-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Keyword</th>
                                            <th>Occurrences</th>
                                            <th>Density</th>
                                            <th>Distribution</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $maxCount = $data['top_keywords'][0]['count'] ?? 1;
                                        foreach ($data['top_keywords'] as $ki => $kw): ?>
                                            <tr>
                                                <td
                                                    style="color:var(--muted);font-family:'JetBrains Mono',monospace;font-size:11px">
                                                    <?= $ki + 1 ?>
                                                </td>
                                                <td style="font-weight:500"><?= htmlspecialchars($kw['word']) ?></td>
                                                <td><?= $kw['count'] ?></td>
                                                <td><?= $kw['density'] ?>%</td>
                                                <td style="min-width:120px">
                                                    <div class="kw-bar-wrap">
                                                        <div class="kw-bar">
                                                            <div class="kw-fill bar-anim"
                                                                style="width:<?= min(100, round(($kw['count'] / $maxCount) * 100)) ?>%">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div><!-- /tab-onpage -->

                <!-- ════════════ TAB: TECHNICAL ════════════ -->
                <div id="tab-technical" class="tab-panel" data-print-title="Technical SEO">
                    <div class="panel-title">
                        <span class="ptitle-icon">⚙️</span>
                        <h2>Technical SEO</h2>
                    </div>

                    <div class="section-grid">
                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-blue">⚙️</div>
                                <h2>Technical SEO</h2>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="row-key">HTTPS</div>
                                    <div class="row-val"><?= statusTag($data['https'] ?? 'No') ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Mixed Content</div>
                                    <div class="row-val">
                                        <?= statusTag($data['mixed_content'] ?? 'No', 'No', 'tag-red', 'tag-green') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">SSL Certificate</div>
                                    <div class="row-val">
                                        <span
                                            class="ssl-badge <?= ($data['ssl_valid'] ?? 'Unknown') === 'Valid' ? 'ssl-valid' : (($data['ssl_valid'] ?? '') === 'Expired' ? 'ssl-expired' : 'ssl-unknown') ?>">
                                            <?= htmlspecialchars($data['ssl_valid'] ?? 'Unknown') ?>
                                        </span>
                                        <?php if (!empty($data['ssl_issuer']) && $data['ssl_issuer'] !== 'N/A'): ?>
                                            <span
                                                style="font-size:11px;color:var(--muted);display:block;margin-top:3px"><?= htmlspecialchars($data['ssl_issuer']) ?>
                                                · Expires <?= htmlspecialchars($data['ssl_expiry']) ?>
                                                (<?= $data['ssl_days_left'] ?> days)</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Robots.txt</div>
                                    <div class="row-val">
                                        <?= statusTag($data['robots_txt'] ?? 'Missing', 'Present') ?>
                                        <?php if (($data['robots_txt'] ?? '') === 'Present'): ?>
                                            <span
                                                class="tag <?= ($data['robots_blocked'] ?? 'Allowed') === 'Blocked' ? 'tag-red' : 'tag-green' ?>"
                                                style="margin-left:6px">Page:
                                                <?= htmlspecialchars($data['robots_blocked'] ?? 'Allowed') ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Sitemap.xml</div>
                                    <div class="row-val">
                                        <?= statusTag($data['sitemap_xml'] ?? 'Missing', 'Present') ?>
                                        <?php if (($data['sitemap_xml'] ?? '') === 'Present'): ?>
                                            <span
                                                style="font-size:11px;color:var(--muted);display:block;margin-top:3px"><?= htmlspecialchars($data['sitemap_type'] ?? '') ?>
                                                · <?= $data['sitemap_url_count'] ?? 0 ?> URLs · In sitemap: <span
                                                    class="<?= ($data['sitemap_contains_url'] ?? 'No') === 'Yes' ? 'c-green' : 'c-warn' ?>"><?= $data['sitemap_contains_url'] ?? 'No' ?></span></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Viewport</div>
                                    <div class="row-val"><?= statusTag($data['viewport'] ?? 'Missing', 'Present') ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Favicon</div>
                                    <div class="row-val"><?= statusTag($data['favicon'] ?? 'Missing', 'Present') ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">HTML Lang</div>
                                    <div class="row-val">
                                        <?= ($data['html_lang'] ?? 'Not Set') === 'Not Set' ? '<span class="tag tag-yellow">Not Set</span>' : '<span class="tag tag-green">' . htmlspecialchars($data['html_lang']) . '</span>' ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Hreflang</div>
                                    <div class="row-val"><?= htmlspecialchars($data['hreflang'] ?? 'Not Set') ?>
                                        <?php if (($data['hreflang_count'] ?? 0) > 0): ?><span
                                                class="tag tag-blue"><?= $data['hreflang_count'] ?> langs</span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Analytics</div>
                                    <div class="row-val">
                                        <?= statusTag($data['analytics'] ?? 'Missing', 'Present') ?>
                                        <?php if (!empty($data['analytics_type']) && $data['analytics_type'] !== 'None'): ?>
                                            <span
                                                style="font-size:11px;color:var(--muted)"><?= htmlspecialchars($data['analytics_type']) ?></span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Schema</div>
                                    <div class="row-val">
                                        <?= statusTag($data['schema_detected'] ?? 'No', 'Yes') ?>
                                        <?php if (!empty($data['schema_data']) && $data['schema_data'] !== 'Missing'): ?>
                                            <span class="tag tag-blue"
                                                style="margin-left:6px"><?= htmlspecialchars($data['schema_data']) ?></span><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-green">🔗</div>
                                <h2>Link Analysis</h2>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="row-key">Internal Links</div>
                                    <div class="row-val"><?= $data['internal_links'] ?? 0 ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">External Links</div>
                                    <div class="row-val"><?= $data['external_links'] ?? 0 ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Broken Links</div>
                                    <div class="row-val <?= ($data['broken_links'] ?? 0) > 0 ? 'c-red' : 'c-green' ?>">
                                        <?= $data['broken_links'] ?? 0 ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Nofollow External</div>
                                    <div class="row-val"><?= $data['nofollow_external'] ?? 0 ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Link Depth</div>
                                    <div class="row-val mono"><?= $data['link_depth'] ?? 0 ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /tab-technical -->

                <!-- ════════════ TAB: PERFORMANCE ════════════ -->
                <div id="tab-performance" class="tab-panel" data-print-title="Performance">
                    <div class="panel-title">
                        <span class="ptitle-icon">⚡</span>
                        <h2>Performance & Core Web Vitals</h2>
                    </div>
                <div class="card">
                    <div class="card-head">
                        <div class="icon icon-yellow">⚡</div>
                        <h2>Core Web Vitals</h2>
                    </div>

                    <!-- PERFORMANCE TABS -->
                    <div class="performance-tabs">
                        <button class="perf-tab active" onclick="showPerfTab('mobile')">
                            📱 Mobile
                        </button>

                        <button class="perf-tab" onclick="showPerfTab('desktop')">
                            🖥 Desktop
                        </button>
                    </div>

                    <!-- MOBILE PERFORMANCE -->
                    <div id="mobilePerf" class="perf-content active">

                        <div class="row">
                            <div class="row-key">PageSpeed Score</div>
                            <div class="row-val">
                                <?php
                                $mps = (int) ($data['pagespeed_score_mobile'] ?? 0);
                                $mpsClass = $mps >= 90 ? 'tag-green' : ($mps >= 50 ? 'tag-yellow' : 'tag-red');
                                ?>
                                <span class="tag <?= $mpsClass ?>">
                                    <?= $mps ?>/100
                                </span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">First Contentful Paint</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['mobile_metrics']['fcp'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Largest Contentful Paint</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['mobile_metrics']['lcp'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Cumulative Layout Shift</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['mobile_metrics']['cls'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Total Blocking Time</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['mobile_metrics']['tbt'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Speed Index</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['mobile_metrics']['speed_index'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Time To Interactive</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['mobile_metrics']['tti'] ?? 'N/A') ?>
                            </div>
                        </div>

                    </div>

                    <!-- DESKTOP PERFORMANCE -->
                    <div id="desktopPerf" class="perf-content">

                        <div class="row">
                            <div class="row-key">PageSpeed Score</div>
                            <div class="row-val">
                                <?php
                                $dps = (int) ($data['pagespeed_score_desktop'] ?? 0);
                                $dpsClass = $dps >= 90 ? 'tag-green' : ($dps >= 50 ? 'tag-yellow' : 'tag-red');
                                ?>
                                <span class="tag <?= $dpsClass ?>">
                                    <?= $dps ?>/100
                                </span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">First Contentful Paint</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['desktop_metrics']['fcp'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Largest Contentful Paint</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['desktop_metrics']['lcp'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Cumulative Layout Shift</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['desktop_metrics']['cls'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Total Blocking Time</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['desktop_metrics']['tbt'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Speed Index</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['desktop_metrics']['speed_index'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Time To Interactive</div>
                            <div class="row-val">
                                <?= htmlspecialchars($data['desktop_metrics']['tti'] ?? 'N/A') ?>
                            </div>
                        </div>

                    </div>
                </div><!-- /cwv card -->
                </div><!-- /tab-performance -->

                <!-- ════════════ TAB: SOCIAL ════════════ -->
                <div id="tab-social" class="tab-panel" data-print-title="Social / Open Graph">
                    <div class="panel-title">
                        <span class="ptitle-icon">📣</span>
                        <h2>Social / Open Graph</h2>
                    </div>

                    <div class="section-grid">
                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-blue">📣</div>
                                <h2>Open Graph Tags</h2>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="row-key">OG Title</div>
                                    <div class="row-val">
                                        <?= !empty($data['og_title']) && $data['og_title'] !== 'Missing' ? htmlspecialchars(mb_substr($data['og_title'], 0, 80)) : '<span class="tag tag-red">Missing</span>' ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">OG Description</div>
                                    <div class="row-val">
                                        <?= !empty($data['og_description']) && $data['og_description'] !== 'Missing' ? htmlspecialchars(mb_substr($data['og_description'], 0, 120)) . '…' : '<span class="tag tag-red">Missing</span>' ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">OG Image</div>
                                    <div class="row-val">
                                        <?= missingOrVal($data['og_image'] ?? '') ?>
                                        <?= !empty($data['og_image']) && $data['og_image'] !== 'Missing' ? '<span style="font-size:10px;color:var(--muted);display:block;margin-top:2px">' . htmlspecialchars($data['og_image']) . '</span>' : '' ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">OG URL</div>
                                    <div class="row-val"><?= missingOrVal($data['og_url'] ?? '') ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">OG Type</div>
                                    <div class="row-val">
                                        <?= !empty($data['og_type']) && $data['og_type'] !== 'Missing' ? '<span class="tag tag-blue">' . htmlspecialchars($data['og_type']) . '</span>' : '<span class="tag tag-gray">Not Set</span>' ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Social Preview Ready</div>
                                    <div class="row-val"><?= statusTag($data['social_preview_ready'] ?? 'No') ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-purple">🐦</div>
                                <h2>Twitter Card Tags</h2>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="row-key">Twitter Card</div>
                                    <div class="row-val">
                                        <?= !empty($data['twitter_card']) && $data['twitter_card'] !== 'Missing' ? '<span class="tag tag-green">' . htmlspecialchars($data['twitter_card']) . '</span>' : '<span class="tag tag-red">Missing</span>' ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Twitter Title</div>
                                    <div class="row-val"><?= missingOrVal($data['twitter_title'] ?? '') ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Twitter Description</div>
                                    <div class="row-val"><?= missingOrVal($data['twitter_description'] ?? '') ?></div>
                                </div>
                                <div class="row">
                                    <div class="row-key">Twitter Image</div>
                                    <div class="row-val"><?= missingOrVal($data['twitter_image'] ?? '') ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /tab-social -->

                <!-- ════════════ TAB: PAGES ════════════ -->
                <div id="tab-pages" class="tab-panel" data-print-title="Crawled Pages">
                    <div class="panel-title">
                        <span class="ptitle-icon">🕷</span>
                        <h2>Crawled Pages</h2>
                        <?php if (!empty($otherPages)): ?><span class="ptitle-desc"><?= count($otherPages) ?> pages
                                found</span><?php endif; ?>
                    </div>

                    <?php if (!empty($otherPages)): ?>
                        <div class="card" style="margin-bottom:20px">
                            <div class="card-head">
                                <div class="icon icon-green">🕷</div>
                                <h2>Crawled Pages</h2>
                                <span class="badge-count"><?= count($otherPages) ?> pages</span>
                            </div>
                            <div class="table-scroll">
                                <table class="pages-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>URL</th>
                                            <th>Title</th>
                                            <th>Meta</th>
                                            <th>Words</th>
                                            <th>Thin</th>
                                            <th>H1</th>
                                            <th>Canonical</th>
                                            <th>Schema</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($otherPages as $i => $page): ?>
                                            <tr>
                                                <td
                                                    style="color:var(--muted);font-family:'JetBrains Mono',monospace;font-size:11px">
                                                    <?= $i + 1 ?>
                                                </td>
                                                <td class="url-cell">
                                                    <a href="<?= htmlspecialchars($page['url']) ?>" target="_blank" rel="noopener">↗
                                                        Open</a>
                                                    <span class="url-raw"><?= htmlspecialchars($page['url']) ?></span>
                                                </td>
                                                <td style="max-width:150px;font-size:12px">
                                                    <?= $page['title'] ? htmlspecialchars(mb_substr($page['title'], 0, 55)) : '<span class="missing">Missing</span>' ?>
                                                </td>
                                                <td style="max-width:160px;font-size:11px;color:var(--muted)">
                                                    <?= $page['meta_description'] ? htmlspecialchars(mb_substr($page['meta_description'], 0, 80)) . '…' : '<span class="missing">Missing</span>' ?>
                                                </td>
                                                <td style="font-family:'JetBrains Mono',monospace;font-size:11px"><span
                                                        class="<?= ($page['word_count'] ?? 0) < 300 ? 'c-warn' : 'c-text' ?>"><?= number_format($page['word_count'] ?? 0) ?></span>
                                                </td>
                                                <td><?= ($page['thin_content'] ?? 'No') === 'Yes' ? '<span class="tag tag-red">Thin</span>' : '<span class="tag tag-green">OK</span>' ?>
                                                </td>
                                                <td><?php $ph1 = (int) ($page['h1_count'] ?? 0); ?><span
                                                        class="<?= $ph1 === 1 ? 'c-green' : ($ph1 === 0 ? 'c-red' : 'c-warn') ?>"><?= $ph1 ?></span>
                                                </td>
                                                <td><?= ($page['canonical'] ?? 'Missing') !== 'Missing' ? '<span class="tag tag-green">Set</span>' : '<span class="tag tag-red">Missing</span>' ?>
                                                </td>
                                                <td><?= ($page['schema_data'] ?? 'Missing') !== 'Missing' ? '<span class="tag tag-green">Found</span>' : '<span class="tag tag-gray">None</span>' ?>
                                                </td>
                                                <td><?= statusCodeTag($page['status_code'] ?? 200) ?></td>
                                                <td><a class="analyze-link"
                                                        href="<?= site_url('crawler/analyze?url=' . urlencode($page['url'])) ?>">🔍
                                                        Analyze</a></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php else: ?>
                        <div style="text-align:center;padding:60px 32px;color:var(--muted)">No crawled pages available.</div>
                    <?php endif; ?>
                </div><!-- /tab-pages -->

                <!-- ════════════ TAB: AI INSIGHTS ════════════ -->
                <div id="tab-ai" class="tab-panel" data-print-title="AI Insights">
                    <div class="panel-title">
                        <span class="ptitle-icon">✨</span>
                        <h2>AI SEO Suggestions</h2>
                        <span class="ptitle-desc">Powered by GPT-4o</span>
                    </div>

                    <?php if (!empty($data['ai_suggestions'])): ?>
                        <div class="ai-suggestion-grid">
                            <?php foreach ($data['ai_suggestions'] as $sug): ?>
                                <div class="ai-card priority-<?= htmlspecialchars($sug['priority'] ?? 'low') ?>">
                                    <div class="ai-card-meta">
                                        <span class="ai-card-cat"><?= htmlspecialchars($sug['category'] ?? '') ?></span>
                                        <span
                                            class="ai-priority <?= htmlspecialchars($sug['priority'] ?? 'low') ?>"><?= ucfirst($sug['priority'] ?? 'low') ?></span>
                                    </div>
                                    <div class="ai-card-issue"><?= htmlspecialchars($sug['issue'] ?? '') ?></div>
                                    <div class="ai-card-suggestion"><?= htmlspecialchars($sug['suggestion'] ?? '') ?></div>
                                    <?php if (!empty($sug['impact'])): ?>
                                        <div class="ai-card-impact">💡 <?= htmlspecialchars($sug['impact']) ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="ai-no-key">
                            <div class="big">✨</div>
                            <h3>AI Suggestions Not Available</h3>
                            <p>Add your OpenAI API key in the controller (<code>$openAiKey</code>) to get GPT-4o powered
                                suggestions.</p>
                        </div>
                    <?php endif; ?>
                </div><!-- /tab-ai -->

                <!-- ════════════ TAB: KEYWORD DENSITY ════════════ -->
                <div id="tab-keywords" class="tab-panel" data-print-title="Keyword Density">
                    <div class="panel-title">
                        <span class="ptitle-icon">📈</span>
                        <h2>Keyword Density Analysis</h2>
                    </div>

                    <?php if (!empty($data['keyword_density_analysis'])): ?>
                        <div class="card" style="margin-bottom:20px">
                            <div class="card-head">
                                <div class="icon icon-purple">📈</div>
                                <h2>Keyword Density Table</h2><span
                                    class="badge-count"><?= count($data['keyword_density_analysis']) ?> keywords</span>
                            </div>
                            <div class="table-scroll">
                                <table class="kd-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Keyword</th>
                                            <th>Count</th>
                                            <th>Density</th>
                                            <th>Status</th>
                                            <th>In Title</th>
                                            <th>In Meta</th>
                                            <th>In H1</th>
                                            <th>In H2</th>
                                            <th>Optimisation Score</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($data['keyword_density_analysis'] as $ki => $kw): ?>
                                            <?php
                                            $statusCls = match ($kw['status'] ?? '') {
                                                'Optimal' => 'kd-optimal',
                                                'Stuffed' => 'kd-stuffed',
                                                'Under-used' => 'kd-under',
                                                'High' => 'kd-high',
                                                default => 'kd-under'
                                            };
                                            ?>
                                            <tr>
                                                <td
                                                    style="color:var(--muted);font-family:'JetBrains Mono',monospace;font-size:11px">
                                                    <?= $ki + 1 ?>
                                                </td>
                                                <td style="font-weight:600"><?= htmlspecialchars($kw['keyword']) ?></td>
                                                <td><?= $kw['count'] ?></td>
                                                <td><span class="kd-status <?= $statusCls ?>"><?= $kw['density'] ?>%</span></td>
                                                <td><span class="kd-status <?= $statusCls ?>"><?= $kw['status'] ?></span></td>
                                                <td>
                                                    <div class="kd-dot <?= $kw['in_title'] ? 'found' : 'miss' ?>">
                                                        <?= $kw['in_title'] ? '✓' : '·' ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="kd-dot <?= $kw['in_meta'] ? 'found' : 'miss' ?>">
                                                        <?= $kw['in_meta'] ? '✓' : '·' ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="kd-dot <?= $kw['in_h1'] ? 'found' : 'miss' ?>">
                                                        <?= $kw['in_h1'] ? '✓' : '·' ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="kd-dot <?= $kw['in_h2'] ? 'found' : 'miss' ?>">
                                                        <?= $kw['in_h2'] ? '✓' : '·' ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="progress-wrap">
                                                        <div class="progress-bar" style="max-width:80px">
                                                            <div class="progress-fill bar-anim"
                                                                style="width:<?= $kw['score'] ?>%;background:<?= $kw['score'] >= 75 ? 'var(--accent)' : ($kw['score'] >= 50 ? 'var(--warn)' : 'var(--danger)') ?>">
                                                            </div>
                                                        </div>
                                                        <span
                                                            style="font-size:11px;color:var(--muted)"><?= $kw['score'] ?>/100</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div><!-- /tab-keywords -->

                <!-- ════════════ TAB: MOBILE CHECK ════════════ -->
                <div id="tab-mobile" class="tab-panel" data-print-title="Mobile Check">
                    <div class="panel-title">
                        <span class="ptitle-icon">📱</span>
                        <h2>Mobile Responsiveness</h2>
                    </div>

                    <?php $mc = $data['mobile_check'] ?? [];
                    $mScore = $mc['score'] ?? 0;
                    $mColor = $mScore >= 80 ? 'var(--accent)' : ($mScore >= 50 ? 'var(--warn)' : 'var(--danger)'); ?>
                    <div class="card" style="margin-bottom:20px">
                        <div class="card-head">
                            <div class="icon icon-blue">📱</div>
                            <h2>Mobile Friendliness</h2>
                            <span class="badge-count" style="margin-left:auto"><?= $mc['label'] ?? 'Unknown' ?></span>
                        </div>
                        <div class="mobile-score-ring">
                            <div class="mobile-ring-wrap">
                                <?php $circM = 2 * M_PI * 42;
                                $dashM = $circM * (1 - $mScore / 100); ?>
                                <svg width="100" height="100" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="var(--border2)" stroke-width="7" />
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="<?= $mColor ?>" stroke-width="7"
                                        stroke-linecap="round" stroke-dasharray="<?= $circM ?>"
                                        stroke-dashoffset="<?= $dashM ?>" />
                                </svg>
                                <div class="mobile-ring-num">
                                    <span class="num" style="color:<?= $mColor ?>"><?= $mScore ?></span>
                                    <span class="lbl">/ 100</span>
                                </div>
                            </div>
                            <div>
                                <div
                                    style="font-family:'Inter',sans-serif;font-size:20px;font-weight:800;color:<?= $mColor ?>">
                                    <?= $mc['label'] ?? 'Unknown' ?>
                                </div>
                                <div style="font-size:12px;color:var(--muted);margin-top:4px">
                                    <?= count(array_filter($mc['checks'] ?? [], fn($c) => $c['status'] === 'pass')) ?> of
                                    <?= count($mc['checks'] ?? []) ?> checks passed
                                </div>
                            </div>
                        </div>
                        <div class="mobile-checks">
                            <?php foreach ($mc['checks'] ?? [] as $chk): ?>
                                <div class="mobile-check">
                                    <div class="mc-icon mc-<?= $chk['status'] ?>">
                                        <?= $chk['status'] === 'pass' ? '✓' : ($chk['status'] === 'fail' ? '✕' : ($chk['status'] === 'warn' ? '!' : 'ℹ')) ?>
                                    </div>
                                    <div class="mc-label"><?= htmlspecialchars($chk['label']) ?></div>
                                    <div class="mc-detail"><?= htmlspecialchars($chk['detail']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div><!-- /tab-mobile -->

                <!-- ════════════ TAB: BACKLINKS ════════════ -->
                <div id="tab-backlinks" class="tab-panel" data-print-title="Backlinks">
                    <div class="panel-title">
                        <span class="ptitle-icon">🔗</span>
                        <h2>Backlink & External Link Analysis</h2>
                    </div>

                    <?php $bl = $data['backlink_data'] ?? []; ?>
                    <div class="stat-grid" style="margin-bottom:20px">
                        <div class="stat-card">
                            <div class="st-label">Total External</div>
                            <div class="st-val c-blue"><?= $bl['total_external'] ?? 0 ?></div>
                            <div class="st-sub">outbound links</div>
                        </div>
                        <div class="stat-card">
                            <div class="st-label">DoFollow</div>
                            <div class="st-val c-green"><?= $bl['dofollow_count'] ?? 0 ?></div>
                            <div class="st-sub">pass link equity</div>
                        </div>
                        <div class="stat-card">
                            <div class="st-label">NoFollow</div>
                            <div class="st-val c-warn"><?= $bl['nofollow_count'] ?? 0 ?></div>
                            <div class="st-sub">blocked links</div>
                        </div>
                        <div class="stat-card">
                            <div class="st-label">Unique Domains</div>
                            <div class="st-val c-purple"><?= $bl['unique_domains'] ?? 0 ?></div>
                            <div class="st-sub">external domains</div>
                        </div>
                    </div>

                    <div class="section-grid">
                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-green">🌐</div>
                                <h2>Top Linked Domains</h2>
                            </div>
                            <?php if (!empty($bl['top_domains'])): ?>
                                <div class="domain-bar-list">
                                    <?php $maxDomainLinks = max(array_values($bl['top_domains']));
                                    foreach ($bl['top_domains'] as $domain => $cnt): ?>
                                        <div class="domain-bar-item">
                                            <div class="domain-name"><?= htmlspecialchars($domain) ?></div>
                                            <div class="kw-bar" style="flex:1">
                                                <div class="kw-fill bar-anim"
                                                    style="width:<?= round(($cnt / $maxDomainLinks) * 100) ?>%"></div>
                                            </div>
                                            <div class="domain-count"><?= $cnt ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div style="padding:24px;color:var(--muted);font-size:13px">No external links found.</div>
                            <?php endif; ?>
                        </div>

                        <div class="card">
                            <div class="card-head">
                                <div class="icon icon-blue">🔗</div>
                                <h2>External Links Detail</h2><span
                                    class="badge-count"><?= count($bl['external_links'] ?? []) ?></span>
                            </div>
                            <?php if (!empty($bl['external_links'])): ?>
                                <div class="table-scroll">
                                    <table class="link-table">
                                        <thead>
                                            <tr>
                                                <th>Domain</th>
                                                <th>Anchor</th>
                                                <th>Type</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($bl['external_links'], 0, 20) as $link): ?>
                                                <tr>
                                                    <td><a class="link-url" href="<?= htmlspecialchars($link['url']) ?>"
                                                            target="_blank"
                                                            rel="noopener"><?= htmlspecialchars($link['domain']) ?></a></td>
                                                    <td style="font-size:11px;color:var(--muted)">
                                                        <?= htmlspecialchars($link['anchor']) ?>
                                                    </td>
                                                    <td><?= $link['nofollow'] ? '<span class="tag tag-yellow">NoFollow</span>' : '<span class="tag tag-green">DoFollow</span>' ?>
                                                    </td>
                                                    <td><?= is_numeric($link['status']) && $link['status'] >= 200 && $link['status'] < 400 ? '<span class="tag tag-green">' . $link['status'] . '</span>' : '<span class="tag tag-red">' . htmlspecialchars($link['status']) . '</span>' ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div><!-- /tab-backlinks -->

                <!-- ════════════ TAB: BROKEN LINKS VIZ ════════════ -->
                <div id="tab-brokenlinks" class="tab-panel" data-print-title="Broken Links">
                    <div class="panel-title">
                        <span class="ptitle-icon">🚫</span>
                        <h2>Broken Link Visualization</h2>
                    </div>

                    <?php $bld = $data['broken_link_details'] ?? []; ?>
                    <div class="stat-grid" style="margin-bottom:20px">
                        <div class="stat-card">
                            <div class="st-label">Checked</div>
                            <div class="st-val c-text"><?= $bld['total_checked'] ?? 0 ?></div>
                            <div class="st-sub">links scanned</div>
                        </div>
                        <div class="stat-card">
                            <div class="st-label">Broken</div>
                            <div class="st-val c-red"><?= $bld['broken_count'] ?? 0 ?></div>
                            <div class="st-sub">need fixing</div>
                        </div>
                        <div class="stat-card">
                            <div class="st-label">Healthy</div>
                            <div class="st-val c-green"><?= $bld['healthy_count'] ?? 0 ?></div>
                            <div class="st-sub">working links</div>
                        </div>
                        <div class="stat-card">
                            <div class="st-label">Health Rate</div>
                            <?php $total = ($bld['total_checked'] ?? 0);
                            $bkn = ($bld['broken_count'] ?? 0);
                            $rate = $total > 0 ? round((($total - $bkn) / $total) * 100) : 100; ?>
                            <div class="st-val <?= $rate >= 90 ? 'c-green' : ($rate >= 70 ? 'c-warn' : 'c-red') ?>">
                                <?= $rate ?>%
                            </div>
                            <div class="st-sub">links healthy</div>
                        </div>
                    </div>

                    <?php if (!empty($bld['broken'])): ?>
                        <div class="card" style="margin-bottom:20px">
                            <div class="card-head">
                                <div class="icon icon-red">🚫</div>
                                <h2>Broken Links</h2><span class="badge-count"
                                    style="color:var(--danger)"><?= count($bld['broken']) ?> broken</span>
                            </div>
                            <div class="broken-link-grid">
                                <?php foreach ($bld['broken'] as $link): ?>
                                    <div class="broken-link-card">
                                        <div class="bl-url"><?= htmlspecialchars($link['url']) ?></div>
                                        <div class="bl-anchor">"<?= htmlspecialchars($link['anchor']) ?>"</div>
                                        <div class="bl-meta">
                                            <span class="tag tag-red"><?= htmlspecialchars($link['status']) ?></span>
                                            <span class="tag tag-gray"><?= htmlspecialchars($link['type']) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="card" style="margin-bottom:20px;text-align:center;padding:40px">
                            <div style="font-size:32px;margin-bottom:10px">✅</div>
                            <div style="font-family:'Inter',sans-serif;font-size:16px;font-weight:700">No Broken Links Found!
                            </div>
                            <div style="font-size:12px;color:var(--muted);margin-top:6px">All <?= $bld['total_checked'] ?? 0 ?>
                                checked links are healthy.</div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($bld['healthy'])): ?>
                        <div class="card" style="margin-bottom:20px">
                            <div class="card-head">
                                <div class="icon icon-green">✅</div>
                                <h2>Healthy Links Sample</h2><span class="badge-count"><?= count($bld['healthy']) ?>
                                    shown</span>
                            </div>
                            <div class="healthy-link-grid">
                                <?php foreach ($bld['healthy'] as $link): ?>
                                    <div class="healthy-link-card">
                                        <div class="hl-url"><?= htmlspecialchars($link['url']) ?></div>
                                        <div style="font-size:10px;color:var(--muted);margin-top:3px;display:flex;gap:5px">
                                            <span class="tag tag-green" style="font-size:9px"><?= $link['status'] ?></span>
                                            <span class="tag tag-gray" style="font-size:9px"><?= $link['type'] ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div><!-- /tab-brokenlinks -->

                <!-- ════════════ TAB: COMPETITOR ════════════ -->
                <div id="tab-competitor" class="tab-panel" data-print-title="Competitor Comparison">
                    <div class="panel-title">
                        <span class="ptitle-icon">🏆</span>
                        <h2>Competitor Comparison</h2>
                        <span class="ptitle-desc">AI Industry Benchmarks</span>
                    </div>

                    <?php $comp = $data['competitor_comparison'] ?? []; ?>
                    <div class="card" style="margin-bottom:20px">
                        <div class="card-head">
                            <div class="icon icon-purple">🏆</div>
                            <h2><?= htmlspecialchars($comp['industry'] ?? 'Industry') ?> Benchmarks</h2>
                            <span class="badge-count" style="margin-left:auto">
                                <span
                                    class="position-badge pos-<?= strtolower(str_replace(' ', '', ($comp['overall_position'] ?? 'average'))) ?>"><?= htmlspecialchars($comp['overall_position'] ?? 'Average') ?></span>
                            </span>
                        </div>
                        <?php if (!empty($comp['key_insight'])): ?>
                            <div
                                style="padding:12px 20px;font-size:12px;color:var(--muted);background:rgba(160,100,255,.04);border-bottom:1px solid var(--border)">
                                💡 <?= htmlspecialchars($comp['key_insight']) ?>
                            </div>
                        <?php endif; ?>
                        <div class="table-scroll">
                            <table class="comp-table">
                                <thead>
                                    <tr>
                                        <th>Metric</th>
                                        <th class="comp-yours">Your Site</th>
                                        <th class="comp-avg">Industry Avg</th>
                                        <th class="comp-top">Top Sites</th>
                                        <th style="min-width:160px">Visual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($comp['metrics'] ?? [] as $metric): ?>
                                        <?php
                                        $yours = is_numeric($metric['yours']) ? (float) $metric['yours'] : 0;
                                        $avg = is_numeric($metric['industry_avg']) ? (float) $metric['industry_avg'] : 0;
                                        $top = is_numeric($metric['top_sites']) ? (float) $metric['top_sites'] : 0;
                                        $maxVal = max($yours, $avg, $top, 1);
                                        $yoursPct = round(($yours / $maxVal) * 100);
                                        $avgPct = round(($avg / $maxVal) * 100);
                                        $topPct = round(($top / $maxVal) * 100);
                                        ?>
                                        <tr>
                                            <td style="font-weight:600"><?= htmlspecialchars($metric['name']) ?></td>
                                            <td><span
                                                    class="comp-yours"><?= is_numeric($metric['yours']) ? number_format((float) $metric['yours']) : htmlspecialchars($metric['yours']) ?><?= htmlspecialchars($metric['unit'] ?? '') ?></span>
                                            </td>
                                            <td><span
                                                    class="comp-avg"><?= is_numeric($metric['industry_avg']) ? number_format((float) $metric['industry_avg']) : htmlspecialchars($metric['industry_avg']) ?><?= htmlspecialchars($metric['unit'] ?? '') ?></span>
                                            </td>
                                            <td><span
                                                    class="comp-top"><?= is_numeric($metric['top_sites']) ? number_format((float) $metric['top_sites']) : htmlspecialchars($metric['top_sites']) ?><?= htmlspecialchars($metric['unit'] ?? '') ?></span>
                                            </td>
                                            <td>
                                                <div class="comp-bar-row">
                                                    <div class="comp-mini-bar">
                                                        <div class="comp-fill bar-anim" style="width:<?= $yoursPct ?>%"></div>
                                                        <?php if ($avgPct > 0): ?>
                                                            <div class="comp-avg-mark" style="left:<?= $avgPct ?>%"></div>
                                                        <?php endif; ?>
                                                        <?php if ($topPct > 0): ?>
                                                            <div class="comp-top-mark" style="left:<?= min(98, $topPct) ?>%"></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div style="font-size:9px;color:var(--muted);margin-top:3px">
                                                    <span style="color:var(--accent)">■</span> You &nbsp;
                                                    <span style="color:var(--warn)">│</span> Avg &nbsp;
                                                    <span style="color:var(--accent2)">│</span> Top
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /tab-competitor -->

                <!-- ════════════ TAB: SEO HEALTH TREND ════════════ -->
                <div id="tab-trend" class="tab-panel" data-print-title="SEO Health Trend">
                    <div class="panel-title">
                        <span class="ptitle-icon">📉</span>
                        <h2>SEO Health Trend</h2>
                        <span class="ptitle-desc">Score over time (session-based)</span>
                    </div>

                    <div class="card" style="margin-bottom:20px">
                        <div class="card-head">
                            <div class="icon icon-green">📉</div>
                            <h2>SEO Score Trend</h2>
                        </div>
                        <?php $trend = $data['seo_health_trend'] ?? []; ?>
                        <?php if (count($trend) >= 2): ?>
                            <div class="trend-chart">
                                <canvas id="trendChart" height="200"></canvas>
                            </div>
                            <div style="padding:0 20px 14px;display:flex;gap:20px;flex-wrap:wrap">
                                <?php foreach (array_slice($trend, -10) as $tp): ?>
                                    <div style="font-size:11px;color:var(--muted)">
                                        <span
                                            style="font-family:'JetBrains Mono',monospace"><?= htmlspecialchars($tp['date']) ?></span>
                                        → <span
                                            style="font-weight:700;color:<?= $tp['score'] >= 75 ? 'var(--accent)' : ($tp['score'] >= 50 ? 'var(--warn)' : 'var(--danger)') ?>"><?= $tp['score'] ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="trend-empty">
                                <div style="font-size:32px;margin-bottom:12px">📈</div>
                                <div style="font-family:'Inter',sans-serif;font-size:15px;font-weight:700;margin-bottom:6px">Not
                                    Enough Data Yet</div>
                                <div>Re-scan the same URL a few times to build a trend chart.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div><!-- /tab-trend -->

                <!-- ════════════ TAB: HISTORY ════════════ -->
                <?php if (!empty($history)): ?>
                    <div id="tab-history" class="tab-panel" data-print-title="Audit History">
                        <div class="panel-title">
                            <span class="ptitle-icon">🕓</span>
                            <h2>Audit History</h2>
                            <span class="ptitle-desc"><?= count($history) ?> audits this session</span>
                        </div>
                        <div class="history-card">
                            <div class="card-head">
                                <div class="icon icon-green">🕓</div>
                                <h2>Previous Audits</h2>
                                <span class="badge-count"><?= count($history) ?> entries</span>
                            </div>
                            <div class="history-list">
                                <?php foreach ($history as $k => $h):
                                    // Support both push structures: $h[0] or $h[0][0]
                                    $historyItem = isset($h[0]['mainPage']) ? $h[0] : ($h[0][0] ?? $h ?? null);
                                    $mainPageData = $historyItem['mainPage'] ?? $historyItem ?? [];
                                    $hs = (int) ($mainPageData['seo_score'] ?? 0);
                                    $hc = $hs >= 75 ? 'c-green' : ($hs >= 50 ? 'c-warn' : 'c-red');
                                    $hcr = count(array_filter(
                                        $mainPageData['issues'] ?? [],
                                        fn($i) => ($i['level'] ?? '') === 'critical'
                                    ));
                                    $historyUrl = $mainPageData['url'] ?? '';
                                    $historyTitle = $mainPageData['title'] ?? '';
                                    ?>
                                    <div class="history-item">
                                        <span class="h-num"><?= $k + 1 ?></span>
                                        <div class="h-url-wrap">
                                            <span class="h-url"><?= htmlspecialchars($historyUrl ?: '—') ?></span>
                                            <?php if ($historyTitle): ?><span
                                                    class="h-title"><?= htmlspecialchars($historyTitle) ?></span><?php endif; ?>
                                        </div>
                                        <?php if ($hcr > 0): ?>
                                            <span class="tag tag-red" style="font-size:10px"><?= $hcr ?> critical</span>
                                        <?php endif; ?>
                                        <span class="h-score <?= $hc ?>"><?= $hs ?><span
                                                style="font-size:11px;font-family:'Inter',sans-serif;color:var(--muted);font-weight:400">
                                                /100</span></span>
                                        <?php if (!empty($historyUrl)): ?>
                                            <a class="analyze-link"
                                                href="<?= site_url('crawler/analyze?url=' . urlencode($historyUrl)) ?>">🔍 Re-Audit</a>
                                        <?php else: ?>
                                            <span class="tag tag-gray">No URL</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div><!-- /tab-history -->
                <?php endif; ?>

            <?php endif; ?>
        </main>

        <!-- Mobile nav -->
        <nav class="mobile-nav">
            <button class="mobile-nav-item active" onclick="switchTab('overview',this)" data-tab="overview"><span
                    class="mn-icon">📊</span>Overview</button>
            <button class="mobile-nav-item" onclick="switchTab('onpage',this)" data-tab="onpage"><span
                    class="mn-icon">📄</span>On-Page</button>
            <button class="mobile-nav-item" onclick="switchTab('technical',this)" data-tab="technical"><span
                    class="mn-icon">⚙️</span>Technical</button>
            <button class="mobile-nav-item" onclick="switchTab('performance',this)" data-tab="performance"><span
                    class="mn-icon">⚡</span>Speed</button>
            <button class="mobile-nav-item" onclick="switchTab('ai',this)" data-tab="ai"><span
                    class="mn-icon">✨</span>AI</button>
            <button class="mobile-nav-item" onclick="switchTab('mobile',this)" data-tab="mobile"><span
                    class="mn-icon">📱</span>Mobile</button>
            <button class="mobile-nav-item" onclick="switchTab('brokenlinks',this)" data-tab="brokenlinks"><span
                    class="mn-icon">🚫</span>Links</button>
        </nav>

    </div><!-- /app-shell -->

    <script>
        // ── TAB SWITCHING ──
        function switchTab(id, btn) {
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.nav-item, .mobile-nav-item').forEach(b => b.classList.remove('active'));
            const panel = document.getElementById('tab-' + id);
            if (panel) panel.classList.add('active');
            document.querySelectorAll('[data-tab="' + id + '"]').forEach(b => b.classList.add('active'));
            // Update URL hash so browser back button restores the tab
            if (history.replaceState) history.replaceState(null, '', '#' + id);
        }

        // ── RESTORE TAB FROM URL HASH (browser back) ──
        (function () {
            const hash = window.location.hash.replace('#', '');
            if (hash && document.getElementById('tab-' + hash)) {
                switchTab(hash, null);
            }
        })();

        // ── PRINT FULL REPORT (all tabs) ──
        function printFullReport() {
            const panels = document.querySelectorAll('.tab-panel');
            // Show all panels
            panels.forEach(p => { p.style.setProperty('display', 'block', 'important'); });
            window.print();
            // Restore after print dialog closes
            setTimeout(function () {
                panels.forEach(p => p.style.removeProperty('display'));
                // Re-activate current tab
                const active = document.querySelector('.nav-item.active, .mobile-nav-item.active');
                const tab = active ? active.getAttribute('data-tab') : 'overview';
                document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
                const activePanel = document.getElementById('tab-' + tab);
                if (activePanel) activePanel.classList.add('active');
            }, 100);
        }

        // ── CSV EXPORT ──
        const csvBtn = document.getElementById('csvExportBtn');
        if (csvBtn) {
            csvBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const rows = document.querySelectorAll('.pages-table tbody tr');
                if (!rows.length) return alert('No crawled pages data to export.');
                let csv = 'URL,Title,Words,Thin Content,H1,Canonical,Schema,Status\n';
                rows.forEach(tr => {
                    const tds = tr.querySelectorAll('td');
                    const url = tds[1]?.querySelector('.url-raw')?.textContent?.trim() || '';
                    const title = tds[2]?.textContent?.trim() || '';
                    const words = tds[4]?.textContent?.trim() || '';
                    const thin = tds[5]?.textContent?.trim() || '';
                    const h1 = tds[6]?.textContent?.trim() || '';
                    const canon = tds[7]?.textContent?.trim() || '';
                    const schema = tds[8]?.textContent?.trim() || '';
                    const status = tds[9]?.textContent?.trim() || '';
                    csv += [url, title, words, thin, h1, canon, schema, status].map(v => '"' + v.replace(/"/g, '""') + '"').join(',') + '\n';
                });
                const blob = new Blob([csv], { type: 'text/csv' });
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = 'seobit-audit.csv';
                a.click();
            });
        }
    </script>
    <script>
        // Performance tabs (Mobile / Desktop)
        function showPerfTab(type) {

            // Remove active class from all buttons
            document.querySelectorAll('.perf-tab').forEach(btn => {
                btn.classList.remove('active');
            });

            // Hide all performance contents
            document.querySelectorAll('.perf-content').forEach(content => {
                content.classList.remove('active');
            });

            // Activate selected tab button
            const activeBtn = Array.from(document.querySelectorAll('.perf-tab'))
                .find(btn => btn.textContent.toLowerCase().includes(type));

            if (activeBtn) {
                activeBtn.classList.add('active');
            }

            // Show selected content
            const target =
                type === 'mobile'
                    ? document.getElementById('mobilePerf')
                    : document.getElementById('desktopPerf');

            if (target) {
                target.classList.add('active');
            }
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        // ── TREND CHART ──
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('trendChart');
            if (!canvas) return;
            <?php $trend = $data['seo_health_trend'] ?? [];
            if (count($trend) >= 2): ?>
                const labels = <?= json_encode(array_column($trend, 'date')) ?>;
                const scores = <?= json_encode(array_column($trend, 'score')) ?>;
                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            label: 'SEO Score',
                            data: scores,
                            borderColor: '#0dcaf0',
                            backgroundColor: 'rgba(13,202,240,0.08)',
                            borderWidth: 2.5,
                            pointBackgroundColor: '#0dcaf0',
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            tension: 0.4,
                            fill: true,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                min: 0, max: 100,
                                grid: { color: 'rgba(13,202,240,0.06)' },
                                ticks: { color: '#8891c8', font: { family: "'JetBrains Mono', monospace", size: 11 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#8891c8', font: { family: "'JetBrains Mono', monospace", size: 10 }, maxRotation: 30 }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#181c4a',
                                borderColor: 'rgba(13,202,240,.2)',
                                borderWidth: 1,
                                titleColor: '#e8eaf6',
                                bodyColor: '#0dcaf0',
                                callbacks: {
                                    label: ctx => ' Score: ' + ctx.parsed.y + '/100'
                                }
                            }
                        }
                    }
                });
            <?php endif; ?>
        });
    </script>

    <script>
        // ── THEME TOGGLE ──
        function toggleTheme() {
            const html = document.documentElement;
            const btn  = document.getElementById('themeToggle');
            const isDark = html.getAttribute('data-theme') === 'dark';
            html.setAttribute('data-theme', isDark ? 'light' : 'dark');
            btn.textContent = isDark ? '☀️' : '🌙';
            localStorage.setItem('seobit-theme', isDark ? 'light' : 'dark');
        }
        // Restore saved theme on page load
        (function() {
            const saved = localStorage.getItem('seobit-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
            const btn = document.getElementById('themeToggle');
            if (btn) btn.textContent = saved === 'light' ? '☀️' : '🌙';
        })();
    </script>

</body>

</html>