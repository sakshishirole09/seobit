<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEOBit — Professional SEO Audit Tool</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>

        /* ══════════════ DARK THEME (default) ══════════════ */
        :root,
        [data-theme="dark"] {
            --bg:            #0d0f2b;
            --surface:       #131640;
            --card:          #181c4a;
            --border:        rgba(13,202,240,.12);
            --border2:       rgba(13,202,240,.22);
            --accent:        #0dcaf0;
            --accent2:       #5b8ef0;
            --warn:          #f59e0b;
            --danger:        #f87171;
            --purple:        #a78bfa;
            --success:       #22d3a5;
            --text:          #e8eaf6;
            --muted:         #8891c8;
            --muted2:        #3d4580;
            --navy:          #1f2471;
            --navy-deep:     #0e1140;
            --topbar-bg:     #1f2471;
            --topbar-text:   #ffffff;
            --topbar-bd:     rgba(13,202,240,.15);
            --hero-bg:       linear-gradient(160deg, #0e1140 0%, #1f2471 60%, #0d1a4a 100%);
            --hero-text:     #ffffff;
            --hero-sub:      rgba(255,255,255,.62);
            --feat-bg:       #0d0f2b;
            --feat-card-bg:  #131640;
            --feat-card-bd:  rgba(13,202,240,.12);
            --feat-h3:       #e8eaf6;
            --feat-p:        #8891c8;
            --feat-tag-bg:   rgba(31,36,113,.5);
            --feat-tag-bd:   rgba(13,202,240,.15);
            --feat-tag-c:    #a0aad4;
            --strip-bg:      #161a57;
            --strip-bd:      rgba(13,202,240,.15);
            --footer-bg:     #1f2471;
            --footer-text:   rgba(255,255,255,.45);
            --search-bg:     rgba(255,255,255,.06);
            --search-text:   #e8eaf6;
            --search-ph:     rgba(255,255,255,.3);
            --search-btn-bg: #0dcaf0;
            --search-btn-c:  #1f2471;
            --ai-box-bg:     rgba(255,255,255,.04);
            --ai-input-bg:   rgba(255,255,255,.05);
            --ai-text-c:     rgba(255,255,255,.5);
            --hint-c:        rgba(255,255,255,.55);
            --hint-bd:       rgba(255,255,255,.12);
            --hint-bg:       rgba(255,255,255,.05);
            --stat-num-c:    #ffffff;
            --stat-lbl-c:    rgba(255,255,255,.45);
            --metric-num-c:  #ffffff;
            --metric-lbl-c:  rgba(255,255,255,.45);
            --dp-text:       rgba(255,255,255,.9);
            --dp-sub:        rgba(255,255,255,.4);
            --dp-muted:      rgba(255,255,255,.45);
            --dp-border:     rgba(255,255,255,.05);
            --dp-bar-bg:     rgba(255,255,255,.07);
            --dp-header-bg:  rgba(255,255,255,.03);
            --dp-body-bg:    rgba(255,255,255,.04);
            --dp-label-c:    rgba(255,255,255,.7);
        }

        /* ══════════════ LIGHT THEME ══════════════ */
        [data-theme="light"] {
            --bg:            #f0f4ff;
            --surface:       #ffffff;
            --card:          #ffffff;
            --border:        rgba(31,36,113,.1);
            --border2:       rgba(31,36,113,.18);
            --accent:        #0a9eb8;
            --accent2:       #2563eb;
            --warn:          #d97706;
            --danger:        #dc2626;
            --purple:        #7c3aed;
            --success:       #16a34a;
            --text:          #1a1d3b;
            --muted:         #5b648c;
            --muted2:        #c7cce8;
            --navy:          #1f2471;
            --navy-deep:     #0e1140;
            --topbar-bg:     #1f2471;
            --topbar-text:   #ffffff;
            --topbar-bd:     rgba(13,202,240,.2);
            --hero-bg:       linear-gradient(160deg, #1a1f6e 0%, #1f2471 55%, #1a2d7a 100%);
            --hero-text:     #ffffff;
            --hero-sub:      rgba(255,255,255,.65);
            --feat-bg:       #f0f4ff;
            --feat-card-bg:  #ffffff;
            --feat-card-bd:  rgba(31,36,113,.1);
            --feat-h3:       #1f2471;
            --feat-p:        #5b648c;
            --feat-tag-bg:   #eef0ff;
            --feat-tag-bd:   rgba(31,36,113,.12);
            --feat-tag-c:    #1f2471;
            --strip-bg:      #1f2471;
            --strip-bd:      rgba(13,202,240,.2);
            --footer-bg:     #1f2471;
            --footer-text:   rgba(255,255,255,.45);
            --search-bg:     #ffffff;
            --search-text:   #1a1d3b;
            --search-ph:     #a0aabf;
            --search-btn-bg: #1f2471;
            --search-btn-c:  #ffffff;
            --ai-box-bg:     rgba(31,36,113,.04);
            --ai-input-bg:   rgba(31,36,113,.04);
            --ai-text-c:     #5b648c;
            --hint-c:        #1f2471;
            --hint-bd:       rgba(31,36,113,.15);
            --hint-bg:       rgba(31,36,113,.05);
            --stat-num-c:    #ffffff;
            --stat-lbl-c:    rgba(255,255,255,.5);
            --metric-num-c:  #ffffff;
            --metric-lbl-c:  rgba(255,255,255,.5);
            --dp-text:       rgba(255,255,255,.9);
            --dp-sub:        rgba(255,255,255,.4);
            --dp-muted:      rgba(255,255,255,.5);
            --dp-border:     rgba(255,255,255,.07);
            --dp-bar-bg:     rgba(255,255,255,.1);
            --dp-header-bg:  rgba(255,255,255,.04);
            --dp-body-bg:    rgba(255,255,255,.06);
            --dp-label-c:    rgba(255,255,255,.75);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            font-size: 14px;
            line-height: 1.6;
            transition: background .3s, color .3s;
        }

        /* ══ TOPBAR ══ */
        .topbar {
            position: sticky; top: 0; z-index: 200;
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--topbar-bd);
            padding: 0 40px;
            display: flex; align-items: center;
            height: 60px; gap: 0;
        }
        .topbar::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent 0%, #0dcaf0 50%, transparent 100%);
            opacity: .8;
        }

        .logo {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; flex-shrink: 0;
        }
        .logo-icon {
            width: 32px; height: 32px;
            background: #0dcaf0;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 900;
            color: #1f2471; font-family: 'Inter', sans-serif;
        }
        .logo-text {
            font-family: 'Inter', sans-serif;
            font-size: 18px; font-weight: 800;
            color: var(--topbar-text); letter-spacing: -.4px;
        }
        .logo-text span { color: #0dcaf0; }
        .logo-badge {
            font-size: 9px; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; color: #1f2471;
            background: #0dcaf0;
            padding: 2px 7px; border-radius: 4px;
            font-family: 'Inter', sans-serif;
        }

        .nav-links {
            display: flex; gap: 2px; margin-left: 28px;
        }
        .nav-link {
            padding: 7px 14px; font-size: 13px; font-weight: 500;
            color: rgba(255,255,255,.6); text-decoration: none;
            border-radius: 7px; transition: all .15s;
            font-family: 'Inter', sans-serif;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,.08); }
        .nav-link.active { color: #0dcaf0; }

        .topbar-right { margin-left: auto; display: flex; gap: 8px; align-items: center; }

        .btn-nav {
            padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
            cursor: pointer; text-decoration: none; font-family: 'Inter', sans-serif;
            display: inline-flex; align-items: center; gap: 6px;
            transition: all .15s; border: none;
        }
        .btn-ghost {
            background: transparent;
            border: 1px solid rgba(255,255,255,.2);
            color: rgba(255,255,255,.75);
        }
        .btn-ghost:hover { border-color: #0dcaf0; color: #0dcaf0; }
        .btn-cyan { background: #0dcaf0; color: #1f2471; font-weight: 700; }
        .btn-cyan:hover { background: #0ab9d8; transform: translateY(-1px); }

        /* ── THEME TOGGLE ── */
        .theme-toggle {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.15);
            color: rgba(255,255,255,.8);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 15px;
            transition: all .2s; flex-shrink: 0;
        }
        .theme-toggle:hover { background: rgba(13,202,240,.15); border-color: #0dcaf0; color: #0dcaf0; }

        /* ══ HERO ══ */
        .hero {
            background: var(--hero-bg);
            padding: 72px 40px 80px;
            position: relative; overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -140px; left: 50%; transform: translateX(-50%);
            width: 860px; height: 480px;
            background: radial-gradient(ellipse at center, rgba(13,202,240,.14) 0%, transparent 65%);
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(13,202,240,.35), transparent);
        }
        .hero-inner {
            max-width: 1180px; margin: 0 auto;
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 60px; align-items: center;
            position: relative; z-index: 1;
        }

        /* ── HERO LEFT ── */
        .hero-badge {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(13,202,240,.1); border: 1px solid rgba(13,202,240,.25);
            color: #0dcaf0; font-size: 11px; font-weight: 600;
            padding: 5px 14px; border-radius: 100px; margin-bottom: 20px;
            letter-spacing: .05em; font-family: 'Inter', sans-serif;
        }
        .hero-badge-dot {
            width: 6px; height: 6px; background: #0dcaf0;
            border-radius: 50%; animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: .55; transform: scale(.8); }
        }

        .hero-left h1 {
            font-family: 'Inter', sans-serif;
            font-size: 46px; font-weight: 800; line-height: 1.1;
            letter-spacing: -2px; margin-bottom: 16px;
            color: var(--hero-text);
        }
        .hero-left h1 .hi { color: #0dcaf0; }

        .hero-left .hero-desc {
            font-size: 15px; color: var(--hero-sub);
            line-height: 1.75; margin-bottom: 30px; font-weight: 400;
        }

        /* ── SEARCH BOX ── */
        .search-wrap {
            background: var(--search-bg);
            border: 1.5px solid var(--border2);
            border-radius: 14px;
            padding: 5px 5px 5px 16px;
            display: flex; align-items: center; gap: 10px;
            transition: border-color .2s, box-shadow .2s;
            box-shadow: 0 8px 40px rgba(13,202,240,.12), 0 2px 12px rgba(0,0,0,.18);
        }
        .search-wrap:focus-within {
            border-color: #0dcaf0;
            box-shadow: 0 0 0 4px rgba(13,202,240,.13), 0 8px 40px rgba(13,202,240,.18);
        }
        .search-icon {
            color: #0dcaf0; font-size: 16px; flex-shrink: 0;
            display: flex; align-items: center;
        }
        .search-input {
            flex: 1; background: transparent; border: none; outline: none;
            font-size: 14px; color: var(--search-text);
            font-family: 'Inter', sans-serif;
            padding: 11px 0;
        }
        .search-input::placeholder { color: var(--search-ph); }

        .search-btn {
            background: var(--search-btn-bg);
            color: var(--search-btn-c);
            border: none;
            padding: 11px 22px; border-radius: 10px;
            font-size: 13px; font-weight: 700; cursor: pointer;
            font-family: 'Inter', sans-serif;
            display: flex; align-items: center; gap: 7px;
            transition: all .2s; white-space: nowrap;
            flex-shrink: 0;
        }
        .search-btn:hover {
            filter: brightness(1.1);
            transform: translateY(-1px);
        }
        .search-btn svg { width: 15px; height: 15px; }

        .search-hints {
            display: flex; gap: 7px; margin-top: 13px;
            flex-wrap: wrap; align-items: center;
        }
        .hint-label { font-size: 11px; color: var(--hint-c); opacity: .7; }
        .hint-chip {
            padding: 3px 11px;
            background: var(--hint-bg);
            border: 1px solid var(--hint-bd);
            border-radius: 100px; font-size: 11px;
            color: var(--hint-c);
            cursor: pointer; transition: all .15s;
            font-family: 'JetBrains Mono', monospace;
        }
        .hint-chip:hover {
            border-color: #0dcaf0; color: #0dcaf0;
            background: rgba(13,202,240,.08);
        }

        /* ── AI KEY BOX ── */
        .ai-key-box {
            margin-top: 14px;
            background: var(--ai-box-bg);
            border: 1px solid rgba(13,202,240,.18);
            border-radius: 12px; padding: 13px 16px;
        }
        .ai-key-toggle {
            display: flex; align-items: center; gap: 9px; cursor: pointer;
            font-size: 12px; font-weight: 600; color: #0dcaf0;
            user-select: none; font-family: 'Inter', sans-serif;
        }
        .ai-key-dot {
            width: 7px; height: 7px; background: #0dcaf0;
            border-radius: 50%; flex-shrink: 0;
        }
        .ai-arrow {
            font-size: 10px; color: rgba(255,255,255,.35);
            margin-left: auto; transition: transform .2s;
        }
        [data-theme="light"] .ai-arrow { color: var(--muted); }
        .ai-arrow.open { transform: rotate(90deg); }
        .ai-key-body { display: none; margin-top: 11px; }
        .ai-key-body.open { display: block; }

        .ai-env-notice {
            display: flex; align-items: flex-start; gap: 9px;
            background: rgba(34,211,165,.08);
            border: 1px solid rgba(34,211,165,.2);
            border-radius: 8px; padding: 10px 13px;
            margin-bottom: 10px;
        }
        .ai-env-notice .notice-icon {
            font-size: 15px; flex-shrink: 0; margin-top: 1px;
        }
        .ai-env-notice .notice-text {
            font-size: 12px; color: #22d3a5; line-height: 1.6;
        }
        [data-theme="light"] .ai-env-notice .notice-text { color: #16a34a; }

        .ai-key-label {
            font-size: 12px; color: var(--ai-text-c);
            margin-bottom: 10px; line-height: 1.65;
        }
        .ai-key-input-wrap {
            display: flex; gap: 8px; align-items: center;
            background: var(--ai-input-bg);
            border: 1px solid rgba(13,202,240,.18);
            border-radius: 8px; padding: 4px 4px 4px 13px;
        }
        .ai-key-input-wrap:focus-within { border-color: #0dcaf0; }
        .ai-key-input {
            flex: 1; background: transparent; border: none; outline: none;
            font-size: 13px; color: var(--text);
            font-family: 'JetBrains Mono', monospace;
            padding: 8px 0; letter-spacing: .04em;
        }
        .ai-key-input::placeholder { color: var(--muted2); letter-spacing: 0; }
        .ai-key-clear {
            padding: 7px 12px; border-radius: 6px; font-size: 11px; font-weight: 600;
            color: var(--muted);
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            cursor: pointer; font-family: 'Inter', sans-serif;
            transition: all .15s; white-space: nowrap;
        }
        [data-theme="light"] .ai-key-clear {
            background: rgba(31,36,113,.05);
            border-color: rgba(31,36,113,.1);
        }
        .ai-key-clear:hover { color: var(--danger); border-color: rgba(248,113,113,.3); }
        .ai-key-note { font-size: 11px; color: var(--muted); margin-top: 8px; }
        .ai-key-note a { color: #0dcaf0; text-decoration: none; }
        .ai-key-note a:hover { text-decoration: underline; }

        /* ── HERO STATS ROW ── */
        .hero-stats {
            display: flex; gap: 28px; margin-top: 30px;
            padding-top: 24px;
            border-top: 1px solid rgba(255,255,255,.1);
            flex-wrap: wrap;
        }
        .hero-stat .num {
            font-family: 'Inter', sans-serif;
            font-size: 24px; font-weight: 800;
            color: var(--stat-num-c);
            letter-spacing: -1px; display: block; line-height: 1;
        }
        .hero-stat .num span { color: #0dcaf0; }
        .hero-stat .lbl {
            font-size: 11px;
            color: var(--stat-lbl-c);
            margin-top: 4px;
        }

        /* ── DASHBOARD PREVIEW (right panel) ── */
        .dashboard-preview {
            background: var(--dp-body-bg);
            border: 1px solid rgba(13,202,240,.2);
            border-radius: 18px; overflow: hidden;
            box-shadow: 0 24px 64px rgba(0,0,0,.28), 0 0 0 1px rgba(13,202,240,.07);
        }
        .dp-topbar {
            background: var(--dp-header-bg);
            border-bottom: 1px solid rgba(13,202,240,.12);
            padding: 11px 16px;
            display: flex; align-items: center; gap: 7px;
        }
        .dp-dot { width: 10px; height: 10px; border-radius: 50%; }
        .dp-winbar-url {
            font-size: 11px; color: var(--dp-sub);
            margin-left: 8px;
            font-family: 'JetBrains Mono', monospace;
        }
        .dp-body { padding: 18px; }
        .dp-header-row {
            display: flex; align-items: center;
            justify-content: space-between; margin-bottom: 14px;
        }
        .dp-header-label {
            font-size: 11px; font-weight: 700;
            color: var(--dp-label-c);
            font-family: 'Inter', sans-serif;
        }
        .dp-url-badge {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px; color: #0dcaf0;
            background: rgba(13,202,240,.1);
            border: 1px solid rgba(13,202,240,.18);
            padding: 3px 10px; border-radius: 6px;
        }
        .dp-score-row {
            display: flex; align-items: center;
            gap: 14px; margin-bottom: 16px;
        }
        .dp-score-circle {
            width: 66px; height: 66px; border-radius: 50%;
            border: 4px solid #0dcaf0;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            flex-shrink: 0;
            background: rgba(13,202,240,.07);
        }
        .dp-score-circle .sc-n {
            font-family: 'Inter', sans-serif;
            font-size: 21px; font-weight: 800;
            color: #0dcaf0; line-height: 1;
        }
        .dp-score-circle .sc-l {
            font-size: 8px; color: var(--dp-sub);
            text-transform: uppercase; letter-spacing: .06em;
        }
        .dp-score-info h3 {
            font-size: 13px; font-weight: 700;
            margin-bottom: 2px; color: var(--dp-text);
        }
        .dp-score-info p {
            font-size: 10px; color: var(--dp-sub);
            font-family: 'JetBrains Mono', monospace;
        }
        .dp-pills { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 7px; }
        .dp-pill {
            font-size: 9px; font-weight: 700; padding: 2px 8px;
            border-radius: 4px; letter-spacing: .04em; text-transform: uppercase;
        }
        .dp-pill.green  { background: rgba(22,163,74,.18);  color: #4ade80; }
        .dp-pill.orange { background: rgba(217,119,6,.18);  color: #fbbf24; }
        .dp-pill.cyan   { background: rgba(13,202,240,.14); color: #0dcaf0; }
        .dp-divider {
            height: 1px; background: var(--dp-border);
            margin: 12px 0;
        }
        .dp-bars { margin-bottom: 12px; }
        .dp-bar-row {
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 7px; font-size: 10px;
        }
        .dp-bar-label { color: var(--dp-muted); min-width: 82px; }
        .dp-bar-track {
            flex: 1; height: 5px;
            background: var(--dp-bar-bg);
            border-radius: 99px; overflow: hidden;
        }
        .dp-bar-fill { height: 100%; border-radius: 99px; }
        .dp-bar-val {
            color: var(--dp-label-c);
            font-family: 'JetBrains Mono', monospace;
            min-width: 24px; text-align: right; font-size: 10px;
        }
        .dp-issue {
            display: flex; align-items: flex-start; gap: 7px;
            padding: 7px 0; border-bottom: 1px solid var(--dp-border);
            font-size: 10px;
        }
        .dp-issue:last-child { border-bottom: none; }
        .dp-issue-badge {
            padding: 1px 6px; border-radius: 3px;
            font-size: 8px; font-weight: 700;
            text-transform: uppercase; flex-shrink: 0; margin-top: 1px;
        }
        .dp-issue-badge.warn   { background: rgba(217,119,6,.2);  color: #fbbf24; }
        .dp-issue-badge.info   { background: rgba(13,202,240,.14); color: #0dcaf0; }
        .dp-issue-badge.danger { background: rgba(220,38,38,.18);  color: #f87171; }
        .dp-issue-text { color: var(--dp-muted); line-height: 1.45; }

        /* ══ METRICS STRIP ══ */
        .metrics-strip {
            background: var(--strip-bg);
            border-top: 1px solid var(--strip-bd);
            border-bottom: 1px solid var(--strip-bd);
            padding: 28px 40px;
            display: flex; justify-content: space-around;
            align-items: center; flex-wrap: wrap; gap: 20px;
        }
        .metric-item { text-align: center; }
        .metric-num {
            font-family: 'Inter', sans-serif;
            font-size: 28px; font-weight: 800;
            letter-spacing: -1px; color: var(--metric-num-c);
        }
        .metric-num span { color: #0dcaf0; }
        .metric-lbl {
            font-size: 11px;
            color: var(--metric-lbl-c);
            margin-top: 4px;
        }

        /* ══ FEATURES SECTION ══ */
        .features-section { background: var(--feat-bg); }
        .features-inner {
            max-width: 1180px; margin: 0 auto;
            padding: 64px 40px 80px;
        }
        .section-eyebrow {
            font-family: 'Inter', sans-serif;
            font-size: 11px; font-weight: 700; letter-spacing: .18em;
            text-transform: uppercase; color: #0dcaf0;
            background: rgba(13,202,240,.1);
            border: 1px solid rgba(13,202,240,.2);
            display: inline-block;
            padding: 4px 13px; border-radius: 100px;
            margin-bottom: 16px;
        }
        .section-title {
            font-family: 'Inter', sans-serif;
            font-size: 34px; font-weight: 800;
            letter-spacing: -1.2px; margin-bottom: 12px;
            color: var(--feat-h3); line-height: 1.15;
        }
        .section-sub {
            font-size: 15px; color: var(--muted);
            margin-bottom: 48px; line-height: 1.72;
            max-width: 620px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        .feature-card {
            background: var(--feat-card-bg);
            border: 1px solid var(--feat-card-bd);
            border-radius: 16px; padding: 26px;
            transition: border-color .2s, transform .2s, box-shadow .2s;
            position: relative; overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 100%; height: 3px;
            background: linear-gradient(90deg, #1f2471, #0dcaf0);
            opacity: 0; transition: opacity .2s;
        }
        .feature-card:hover {
            border-color: rgba(13,202,240,.32);
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(13,202,240,.09);
        }
        .feature-card:hover::before { opacity: 1; }
        .feature-icon {
            width: 44px; height: 44px; border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 16px;
        }
        .feature-card h3 {
            font-family: 'Inter', sans-serif;
            font-size: 15px; font-weight: 700;
            margin-bottom: 8px; color: var(--feat-h3);
        }
        .feature-card p {
            font-size: 13px; color: var(--feat-p);
            line-height: 1.65;
        }
        .feature-tags {
            display: flex; flex-wrap: wrap; gap: 5px; margin-top: 14px;
        }
        .feature-tag {
            font-size: 10px; padding: 3px 8px; border-radius: 5px;
            background: var(--feat-tag-bg);
            border: 1px solid var(--feat-tag-bd);
            color: var(--feat-tag-c);
            font-family: 'JetBrains Mono', monospace;
            font-weight: 500;
        }

        /* ══ ERROR BOX ══ */
        .error-box {
            background: rgba(220,38,38,.07);
            border: 1px solid rgba(220,38,38,.2);
            border-radius: 10px; padding: 13px 16px;
            color: var(--danger); font-size: 13px;
            margin-bottom: 16px;
            display: flex; align-items: center; gap: 9px;
        }

        /* ══ FOOTER ══ */
        .footer {
            background: var(--footer-bg);
            border-top: 1px solid rgba(13,202,240,.15);
            padding: 28px 40px;
            display: flex; align-items: center;
            justify-content: space-between;
            flex-wrap: wrap; gap: 10px;
        }
        .footer-logo {
            font-family: 'Inter', sans-serif;
            font-size: 16px; font-weight: 800;
            color: #fff; letter-spacing: -.3px;
        }
        .footer-logo span { color: #0dcaf0; }
        .footer-text  { font-size: 12px; color: var(--footer-text); }
        .footer-credit { font-size: 12px; color: var(--footer-text); }
        .footer-credit a {
            color: #0dcaf0; text-decoration: none; font-weight: 600;
        }
        .footer-credit a:hover { text-decoration: underline; }

        /* ══ LOADING OVERLAY ══ */
        .loading-overlay {
            display: none; position: fixed; inset: 0; z-index: 9999;
            background: rgba(13,15,43,.96);
            align-items: center; justify-content: center;
            flex-direction: column; gap: 16px;
        }
        .loading-overlay.active { display: flex; }
        .loader-ring {
            width: 56px; height: 56px;
            border: 3px solid rgba(13,202,240,.15);
            border-top: 3px solid #0dcaf0;
            border-radius: 50%; animation: spin .85s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loader-brand {
            font-family: 'Inter', sans-serif;
            font-size: 12px; font-weight: 700;
            color: #0dcaf0; letter-spacing: .12em; text-transform: uppercase;
        }
        .loader-domain {
            font-family: 'Inter', sans-serif;
            font-size: 20px; font-weight: 800;
            letter-spacing: -.5px; color: #fff;
        }
        .loader-msg {
            font-size: 13px; color: rgba(255,255,255,.5);
            text-align: center; max-width: 340px;
        }
        .loader-steps { display: flex; gap: 8px; margin-top: 4px; }
        .loader-step {
            width: 8px; height: 8px; border-radius: 50%;
            background: rgba(255,255,255,.1); transition: background .4s;
        }
        .loader-step.active { background: #0dcaf0; }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 980px) {
            .hero { padding: 48px 24px 56px; }
            .hero-inner { grid-template-columns: 1fr; gap: 36px; }
            .dashboard-preview { display: none; }
            .features-grid { grid-template-columns: 1fr 1fr; }
            .features-inner { padding: 48px 24px 60px; }
            .topbar { padding: 0 20px; }
            .nav-links { display: none; }
            .metrics-strip { padding: 24px 20px; }
            .footer { padding: 20px 24px; flex-direction: column; text-align: center; gap: 8px; }
        }
        @media (max-width: 600px) {
            .hero-left h1 { font-size: 34px; letter-spacing: -1px; }
            .features-grid { grid-template-columns: 1fr; }
            .hero-stats { gap: 18px; }
            .section-title { font-size: 26px; }
            .metrics-strip { gap: 16px; }
        }
    </style>
</head>
<body>

<!-- ══ TOPBAR ══ -->
<header class="topbar">
    <a href="<?= site_url('/') ?>" class="logo">
        <div class="logo-icon">S</div>
        <span class="logo-text">SEO<span>Bit</span></span>
        <span class="logo-badge">PRO</span>
    </a>
    
    <div class="topbar-right">
        <button class="theme-toggle" id="themeToggle" title="Toggle light/dark mode" onclick="toggleTheme()">🌙</button>
        
        <a href="#" class="btn-nav btn-cyan">Get Started Free</a>
    </div>
</header>

<!-- ══ LOADING OVERLAY ══ -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loader-ring"></div>
    <div class="loader-brand">SEOBit Analysis</div>
    <div class="loader-domain" id="loaderDomain">Analyzing…</div>
    <div class="loader-msg" id="loaderMsg">Fetching page HTML and metadata…</div>
    <div class="loader-steps">
        <div class="loader-step active" id="step0"></div>
        <div class="loader-step" id="step1"></div>
        <div class="loader-step" id="step2"></div>
        <div class="loader-step" id="step3"></div>
        <div class="loader-step" id="step4"></div>
        <div class="loader-step" id="step5"></div>
    </div>
</div>

<!-- ══ HERO ══ -->
<main>
    <section class="hero">
        <div class="hero-inner">

            <!-- LEFT: Form -->
            <div class="hero-left">
                <div class="hero-badge">
                    <div class="hero-badge-dot"></div>
                    Professional SEO Audit Tool by Codingbit
                </div>

                <h1>Audit, Analyze &amp;<br>Dominate <span class="hi">Search Rankings</span></h1>

                <p class="hero-desc">Get a complete SEO audit of any website — on-page, technical, performance, keywords, backlinks, social signals &amp; AI-powered recommendations — everything you need to outrank the competition.</p>

                <?php if (session()->getFlashdata('error')): ?>
    <div class="error-box">
        ⚠️ <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

                <form method="post" action="<?= site_url('crawler/start') ?>" id="auditForm" onsubmit="return startLoading(this)">

                    <div class="search-wrap">
                        <span class="search-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            name="url"
                            class="search-input"
                            placeholder="Enter domain or URL — e.g. https://example.com"
                            required
                            id="urlInput"
                            autocomplete="url"
                            spellcheck="false"
                        >
                        <button type="submit" class="search-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                            Analyze Site
                        </button>
                    </div>

                                        <!-- ── AI KEY SECTION ── -->
                    
                    <!-- ── /AI KEY SECTION ── -->

                </form>

                
            </div><!-- /hero-left -->

            <!-- RIGHT: Dashboard Preview -->
            <div class="dashboard-preview">
                <div class="dp-topbar">
                    <div class="dp-dot" style="background:#ef4444"></div>
                    <div class="dp-dot" style="background:#f59e0b"></div>
                    <div class="dp-dot" style="background:#22c55e"></div>
                    <span class="dp-winbar-url">seobit.io/audit</span>
                </div>
                <div class="dp-body">
                    <div class="dp-header-row">
                        <span class="dp-header-label">Live SEO Audit</span>
                        <span class="dp-url-badge">stripe.com</span>
                    </div>
                    <div class="dp-score-row">
                        <div class="dp-score-circle">
                            <span class="sc-n">84</span>
                            <span class="sc-l">Score</span>
                        </div>
                        <div class="dp-score-info">
                            <h3>stripe.com</h3>
                            <p>https://stripe.com</p>
                            <div class="dp-pills">
                                <span class="dp-pill green">🔒 HTTPS</span>
                                <span class="dp-pill green">200 OK</span>
                                <span class="dp-pill cyan">Cloudflare CDN</span>
                                <span class="dp-pill green">Schema ✓</span>
                                <span class="dp-pill orange">Missing OG</span>
                            </div>
                        </div>
                    </div>

                    <div class="dp-divider"></div>

                    <div class="dp-bars">
                        <?php
                        $bars = [
                            ['On-Page',      87, '#0dcaf0'],
                            ['Technical',    92, '#4ade80'],
                            ['Performance',  79, '#fbbf24'],
                            ['Social / OG',  68, '#a78bfa'],
                            ['Accessibility',90, '#4ade80'],
                        ];
                        foreach ($bars as [$label, $val, $color]):
                        ?>
                        <div class="dp-bar-row">
                            <div class="dp-bar-label"><?= $label ?></div>
                            <div class="dp-bar-track">
                                <div class="dp-bar-fill" style="width:<?= $val ?>%;background:<?= $color ?>"></div>
                            </div>
                            <div class="dp-bar-val"><?= $val ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="dp-divider"></div>

                    <div>
                        <div class="dp-issue">
                            <span class="dp-issue-badge danger">Critical</span>
                            <span class="dp-issue-text">Meta description too long (178 chars). Keep under 160.</span>
                        </div>
                        <div class="dp-issue">
                            <span class="dp-issue-badge warn">Warning</span>
                            <span class="dp-issue-text">OG image missing — social previews won't display correctly.</span>
                        </div>
                        <div class="dp-issue">
                            <span class="dp-issue-badge info">Info</span>
                            <span class="dp-issue-text">3 images missing ALT attributes — fix for accessibility &amp; SEO.</span>
                        </div>
                        <div class="dp-issue">
                            <span class="dp-issue-badge info">Info</span>
                            <span class="dp-issue-text">No hreflang tags detected — add for multilingual targeting.</span>
                        </div>
                    </div>
                </div>
            </div><!-- /dashboard-preview -->

        </div><!-- /hero-inner -->
    </section>

    <!-- ══ METRICS STRIP ══ -->
    <div class="metrics-strip">
        <div class="metric-item">
            <div class="metric-num">100<span>+</span></div>
            <div class="metric-lbl">SEO Data Points Checked</div>
        </div>
        <div class="metric-item">
            <div class="metric-num"><span>20</span></div>
            <div class="metric-lbl">Internal Pages Crawled</div>
        </div>
        <div class="metric-item">
            <div class="metric-num">Core<span> Vitals</span></div>
            <div class="metric-lbl">FCP · LCP · CLS · TBT</div>
        </div>
        <div class="metric-item">
            <div class="metric-num">Real<span>-Time</span></div>
            <div class="metric-lbl">Live Crawl &amp; Analysis</div>
        </div>
        <div class="metric-item">
            <div class="metric-num">✨ AI<span> Ready</span></div>
            <div class="metric-lbl">GPT-4o Insights</div>
        </div>
    </div>

    <!-- ══ FEATURES ══ -->
    <section class="features-section">
        <div class="features-inner">
            <div class="section-eyebrow">What We Check</div>
            <h2 class="section-title">A Complete SEO Suite,<br>Built for Results</h2>
            <p class="section-sub">SEOBit crawls your site and checks over 100 SEO signals across 6 major categories — delivering a detailed report with actionable, AI-powered fixes you can implement right away.</p>

            <div class="features-grid">
                <?php
                $features = [
                    ['🎯', 'On-Page SEO',           'rgba(13,202,240,.10)',  'Title tags, meta descriptions, heading structure (H1–H6), keyword density, Flesch readability score, canonical tags, thin content &amp; duplicate content detection.',    ['Title', 'Meta Desc', 'Headings', 'Keywords', 'Readability', 'Canonical']],
                    ['⚙️', 'Technical SEO',          'rgba(31,36,113,.08)',   'HTTPS validation, SSL certificate health &amp; expiry, robots.txt, sitemap.xml, schema markup types, viewport, favicon, HTML lang, hreflang tags, and redirect chains.', ['HTTPS', 'SSL', 'Robots.txt', 'Sitemap', 'Schema', 'Redirects']],
                    ['⚡', 'Performance &amp; Speed', 'rgba(245,158,11,.10)', 'Server response time, CDN detection, render-blocking resources, HTML/CSS/JS size analysis, broken image detection, and Google PageSpeed Insights integration.',          ['Response Time', 'CDN', 'Render Blocking', 'PageSpeed', 'HTML Size', 'Images']],
                    ['🔑', 'Keyword Intelligence',   'rgba(22,163,74,.08)',   'Top 15 keywords by frequency and density, presence in title vs body content, anchor text distribution across internal and external links, generic anchor detection.',      ['Top Keywords', 'Density', 'Anchors', 'Presence', 'Distribution']],
                    ['📱', 'Social &amp; Open Graph', 'rgba(167,139,250,.10)','Complete Open Graph audit (og:title, og:description, og:image, og:url, og:type), Twitter Card tags, mobile responsiveness check, and social preview readiness score.',    ['OG Title', 'OG Image', 'OG Desc', 'Twitter Card', 'Mobile Check']],
                    ['✨', 'AI-Powered Insights',    'rgba(13,202,240,.08)',  'GPT-4o powered SEO recommendations, competitor comparison analysis, content improvement tips, quick wins, and a full ranked action plan. Key configured via .env.',       ['GPT-4o', 'Competitor AI', 'Quick Wins', 'Content Tips', 'Action Plan']],
                ];
                foreach ($features as [$icon, $title, $iconBg, $desc, $tags]): ?>
                <div class="feature-card">
                    <div class="feature-icon" style="background:<?= $iconBg ?>"><?= $icon ?></div>
                    <h3><?= $title ?></h3>
                    <p><?= $desc ?></p>
                    <div class="feature-tags">
                        <?php foreach ($tags as $tag): ?>
                        <span class="feature-tag"><?= $tag ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<!-- ══ FOOTER ══ -->
<footer class="footer">
    <a href="<?= site_url('/') ?>" class="logo">
        <div class="logo-icon">S</div>
        <span class="logo-text">SEO<span>Bit</span></span>
        <span class="logo-badge">PRO</span>
    </a>
    <div class="footer-text">
         <div class="footer-credit">
        Designed &amp; Developed by <a href="https://codingbit.com/" target="_blank" rel="noopener">Codingbit IT Solutions</a>
        &nbsp;·&nbsp; © <?= date('Y') ?> SEOBit. All rights reserved.
    </div>
    </div>
    
</footer>

<script>
const steps = [
    'Fetching page HTML and metadata…',
    'Extracting title, meta &amp; heading structure…',
    'Checking robots.txt, sitemap.xml &amp; SSL…',
    'Crawling internal pages (up to 20)…',
    'Analyzing keywords, performance &amp; social signals…',
    'Generating AI-powered insights…'
];

function startLoading(form) {
    const urlVal = document.getElementById('urlInput').value.trim();
    if (!urlVal) return false;

    let domain = urlVal.replace(/^https?:\/\//i, '').split('/')[0];
    document.getElementById('loaderDomain').textContent = domain;

    const hasKey = document.getElementById('openaiKey').value.trim().length > 0;
    if (hasKey) steps[5] = 'Running GPT-4o AI analysis with your key…';

    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.add('active');

    let step = 0;
    document.getElementById('loaderMsg').textContent = steps[0];
    document.getElementById('step0').classList.add('active');

    const interval = setInterval(() => {
        step++;
        if (step >= steps.length) { clearInterval(interval); return; }
        document.getElementById('loaderMsg').textContent = steps[step];
        for (let i = 0; i <= step; i++) {
            const el = document.getElementById('step' + i);
            if (el) el.classList.add('active');
        }
    }, 3000);

    return true;
}

function toggleAIKey(el) {
    const body  = document.getElementById('aiKeyBody');
    const arrow = el.querySelector('.ai-arrow');
    body.classList.toggle('open');
    arrow.classList.toggle('open');
}

/* ── THEME TOGGLE ── */
function toggleTheme() {
    const html = document.documentElement;
    const btn  = document.getElementById('themeToggle');
    const isDark = html.getAttribute('data-theme') === 'dark';
    html.setAttribute('data-theme', isDark ? 'light' : 'dark');
    btn.textContent = isDark ? '☀️' : '🌙';
    localStorage.setItem('seobit-theme', isDark ? 'light' : 'dark');
}


/* Restore saved theme */
(function() {
    const saved = localStorage.getItem('seobit-theme') || 'dark';
    document.documentElement.setAttribute('data-theme', saved);
    const btn = document.getElementById('themeToggle');
    if (btn) btn.textContent = saved === 'light' ? '☀️' : '🌙';
})();
function startLoading(form) {

    const urlInput = document.getElementById('urlInput');
    let urlVal = urlInput.value.trim();

    if (!urlVal) {
        alert('Please enter a URL');
        urlInput.focus();
        return false;
    }

    // ADD HTTPS IF MISSING
    if (!/^https?:\/\//i.test(urlVal)) {
        urlVal = 'https://' + urlVal;
        urlInput.value = urlVal;
    }

    // URL VALIDATION
    const pattern = /^(https?:\/\/)([a-z0-9-]+\.)+[a-z]{2,}(\/.*)?$/i;

    if (!pattern.test(urlVal)) {
        alert('Please enter a valid URL');
        urlInput.focus();
        return false;
    }

    let domain = urlVal.replace(/^https?:\/\//i, '').split('/')[0];

    document.getElementById('loaderDomain').textContent = domain;

    const hasKey = document.getElementById('openaiKey').value.trim().length > 0;

    if (hasKey) {
        steps[5] = 'Running GPT-4o AI analysis with your key…';
    }

    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.add('active');

    let step = 0;

    document.getElementById('loaderMsg').textContent = steps[0];
    document.getElementById('step0').classList.add('active');

    const interval = setInterval(() => {
        step++;

        if (step >= steps.length) {
            clearInterval(interval);
            return;
        }

        document.getElementById('loaderMsg').textContent = steps[step];

        for (let i = 0; i <= step; i++) {
            const el = document.getElementById('step' + i);

            if (el) {
                el.classList.add('active');
            }
        }
    }, 3000);

    return true;
}
</script>

</body>
</html>