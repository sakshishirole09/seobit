<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Audit — CrawlIQ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #0a0c10;
            --surface: #111318;
            --card: #161920;
            --border: #1e2230;
            --border2: #252a38;
            --accent: #00e5a0;
            --accent2: #0095ff;
            --warn: #ffb700;
            --danger: #ff4559;
            --text: #e8eaf0;
            --muted: #6b7290;
            --muted2: #3d4460;
            --score-good: #00e5a0;
            --score-mid: #ffb700;
            --score-bad: #ff4559;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            font-size: 14px;
            line-height: 1.6;
        }

        /* ── TOPBAR ───────────────────────────────── */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(10, 12, 16, .92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            display: flex;
            align-items: center;
            height: 58px;
            gap: 24px;
        }

        .logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -.5px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .logo-dot {
            width: 8px;
            height: 8px;
            background: var(--accent);
            border-radius: 50%;
            display: inline-block;
        }

        .topbar-url {
            flex: 1;
            font-family: 'DM Mono', monospace;
            font-size: 12px;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-actions {
            display: flex;
            gap: 10px;
            margin-left: auto;
        }

        .btn-sm {
            padding: 7px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            transition: all .15s;
            font-family: 'DM Sans', sans-serif;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border2);
            color: var(--muted);
        }

        .btn-outline:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-primary {
            background: var(--accent);
            color: #000;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #00ffb3;
        }

        /* ── LAYOUT ───────────────────────────────── */
        .shell {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 32px 80px;
        }

        /* ── HERO SCORE ───────────────────────────── */
        .hero {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 32px;
            align-items: center;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px 40px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 229, 160, .08) 0%, transparent 70%);
            pointer-events: none;
        }

        .score-ring {
            position: relative;
            width: 130px;
            height: 130px;
            flex-shrink: 0;
        }

        .score-ring svg {
            transform: rotate(-90deg);
        }

        .score-ring .ring-bg {
            fill: none;
            stroke: var(--border2);
            stroke-width: 8;
        }

        .score-ring .ring-fill {
            fill: none;
            stroke-width: 8;
            stroke-linecap: round;
            transition: stroke-dashoffset .8s cubic-bezier(.4, 0, .2, 1);
        }

        .score-num {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
        }

        .score-num .n {
            font-size: 34px;
            font-weight: 800;
            line-height: 1;
        }

        .score-num .label {
            font-size: 10px;
            color: var(--muted);
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .hero-meta h1 {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .hero-meta .url-link {
            font-family: 'DM Mono', monospace;
            font-size: 12px;
            color: var(--accent2);
            text-decoration: none;
            word-break: break-all;
        }

        .hero-meta .url-link:hover {
            text-decoration: underline;
        }

        .hero-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
        }

        .pill {
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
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
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        /* ── STAT ROW ─────────────────────────────── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .stat-card .st-label {
            font-size: 11px;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .stat-card .st-val {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .st-sub {
            font-size: 11px;
            color: var(--muted);
        }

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

        .c-text {
            color: var(--text);
        }

        /* ── SECTION GRID ─────────────────────────── */
        .section-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .section-grid.three {
            grid-template-columns: 1fr 1fr 1fr;
        }

        .section-grid.full {
            grid-template-columns: 1fr;
        }

        /* ── CARD ─────────────────────────────────── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .card-head {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-head .icon {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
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
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: -.2px;
        }

        .card-head .badge-count {
            margin-left: auto;
            font-size: 11px;
            color: var(--muted);
            background: var(--border2);
            padding: 2px 8px;
            border-radius: 100px;
        }

        .card-body {
            padding: 0;
        }

        /* ── ROWS ─────────────────────────────────── */
        .row {
            display: flex;
            align-items: flex-start;
            padding: 12px 22px;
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
            font-family: 'DM Mono', monospace;
            font-size: 11px;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 10px;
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

        /* ── PROGRESS BAR ─────────────────────────── */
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

        /* ── PERF GAUGES ──────────────────────────── */
        .perf-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: var(--border);
        }

        .perf-cell {
            background: var(--card);
            padding: 18px 20px;
            text-align: center;
        }

        .perf-cell .pc-val {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 700;
        }

        .perf-cell .pc-label {
            font-size: 10px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-top: 4px;
        }

        /* ── CRAWLED PAGES TABLE ──────────────────── */
        .pages-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pages-table th {
            padding: 10px 16px;
            text-align: left;
            font-size: 11px;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            font-weight: 500;
        }

        .pages-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
            vertical-align: top;
        }

        .pages-table tr:last-child td {
            border-bottom: none;
        }

        .pages-table tr:hover td {
            background: rgba(255, 255, 255, .018);
        }

        .pages-table .url-cell {
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            color: var(--muted);
            max-width: 260px;
        }

        .pages-table .url-cell a {
            color: var(--accent2);
            text-decoration: none;
            display: block;
            font-family: 'DM Sans', sans-serif;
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
            max-width: 240px;
            display: block;
        }

        .status-code {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-family: 'DM Mono', monospace;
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

        .analyze-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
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

        /* ── HISTORY ──────────────────────────────── */
        .history-list {
            display: flex;
            flex-direction: column;
        }

        .history-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 22px;
            border-bottom: 1px solid var(--border);
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-item .h-num {
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            color: var(--muted);
            width: 18px;
            text-align: right;
        }

        .history-item .h-url {
            flex: 1;
            font-size: 12px;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .history-item .h-score {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
        }

        /* ── SECTION TITLE ────────────────────────── */
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 12px;
            margin-top: 32px;
        }

        .section-title:first-of-type {
            margin-top: 0;
        }

        /* ── SCROLLABLE TABLE WRAP ────────────────── */
        .table-scroll {
            overflow-x: auto;
        }

        /* ── MISSING ──────────────────────────────── */
        .missing {
            color: var(--danger);
            font-weight: 500;
        }

        .present {
            color: var(--accent);
        }

        /* ── LOADING SPINNER ──────────────────────── */
        .bar-anim {
            animation: barGrow .6s ease forwards;
        }

        @keyframes barGrow {
            from {
                width: 0
            }
        }

        /* ── MOBILE ───────────────────────────────── */
        @media (max-width: 900px) {
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .section-grid,
            .section-grid.three {
                grid-template-columns: 1fr;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .perf-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .shell {
                padding: 16px 16px 60px;
            }
        }
    </style>
</head>

<body>

    <?php
    $data = isset($mainPage) ? $mainPage : ($data ?? []);
    ?>

    <!-- ── TOPBAR ──────────────────────────────────────── -->
    <header class="topbar">
        <a class="logo" href="/">
            <span class="logo-dot"></span>SeoBit
        </a>
        <?php if (!empty($data['url'])): ?>
            <div class="topbar-url"><?= esc($data['url']) ?></div>
        <?php endif; ?>
        <div class="topbar-actions">
            <a href="/" class="btn-sm btn-outline">← New Audit</a>
            <?php if (!empty($data['url'])): ?>
                <a href="<?= site_url('crawler/analyze?url=' . urlencode($data['url'])) ?>" class="btn-sm btn-primary">↻
                    Re-Scan</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="shell">

        <?php if (!empty($data)): ?>

            <?php
            /* ── helpers ── */
            $score = (int) ($data['seo_score'] ?? 0);
            $scoreColor = $score >= 75 ? 'var(--score-good)' : ($score >= 50 ? 'var(--score-mid)' : 'var(--score-bad)');
            $scoreClass = $score >= 75 ? 'c-green' : ($score >= 50 ? 'c-warn' : 'c-red');
            $circ = 2 * M_PI * 52;
            $dash = $circ * (1 - $score / 100);

            function statusTag($val, $goodVal = 'Yes', $badClass = 'tag-red', $goodClass = 'tag-green')
            {
                $v = strtolower(trim($val));
                $good = strtolower($goodVal);
                $cls = ($v === $good || $v === 'present' || $v === 'found') ? $goodClass : $badClass;
                return "<span class=\"tag $cls\">$val</span>";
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
                    return "<span class=\"status-code s200\">$code</span>";
                if ($c >= 300 && $c < 400)
                    return "<span class=\"status-code s301\">$code</span>";
                if ($c >= 400 && $c < 500)
                    return "<span class=\"status-code s404\">$code</span>";
                return "<span class=\"status-code s500\">$code</span>";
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
            [$grade, $gradeClass] = scoreGrade($score);
            ?>

            <!-- ── HERO ─────────────────────────────────────────── -->
            <div class="hero">
                <!-- Score Ring -->
                <div class="score-ring">
                    <svg width="130" height="130" viewBox="0 0 120 120">
                        <circle class="ring-bg" cx="60" cy="60" r="52" />
                        <circle class="ring-fill" cx="60" cy="60" r="52" stroke="<?= $scoreColor ?>"
                            stroke-dasharray="<?= $circ ?>" stroke-dashoffset="<?= $dash ?>" />
                    </svg>
                    <div class="score-num">
                        <span class="n <?= $scoreClass ?>"><?= $score ?></span>
                        <span class="label">SEO Score</span>
                    </div>
                </div>

                <!-- Meta -->
                <div class="hero-meta">
                    <h1><?= esc($data['title'] ?: 'Untitled Page') ?></h1>
                    <a class="url-link" href="<?= esc($data['url']) ?>" target="_blank" rel="noopener">
                        <?= esc($data['url']) ?> ↗
                    </a>
                    <div class="hero-pills">
                        <span class="pill <?= ($data['https'] ?? '') === 'Yes' ? 'pill-green' : 'pill-red' ?>">
                            <span class="pill-dot"></span>
                            <?= ($data['https'] ?? '') === 'Yes' ? 'HTTPS Secure' : 'No HTTPS' ?>
                        </span>
                        <span class="pill <?= ($data['robots_txt'] ?? '') === 'Present' ? 'pill-green' : 'pill-yellow' ?>">
                            <span class="pill-dot"></span>
                            Robots <?= $data['robots_txt'] ?? 'Unknown' ?>
                        </span>
                        <span class="pill <?= ($data['sitemap_xml'] ?? '') === 'Present' ? 'pill-green' : 'pill-yellow' ?>">
                            <span class="pill-dot"></span>
                            Sitemap <?= $data['sitemap_xml'] ?? 'Unknown' ?>
                        </span>
                        <span class="pill pill-blue">
                            <span class="pill-dot"></span>
                            <?= $data['response_time'] ?? '—' ?>s Response
                        </span>
                        <span
                            class="pill <?= $grade === 'F' ? 'pill-red' : ($grade === 'A' || $grade === 'B' ? 'pill-green' : 'pill-yellow') ?>">
                            Grade: <?= $grade ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- ── QUICK STATS ────────────────────────────────────── -->
            <div class="stat-grid">
                <div class="stat-card">
                    <div class="st-label">Word Count</div>
                    <div class="st-val c-text"><?= number_format((int) ($data['word_count'] ?? 0)) ?></div>
                    <div class="st-sub">words on page</div>
                </div>
                <div class="stat-card">
                    <div class="st-label">Images</div>
                    <div class="st-val c-blue"><?= $data['image_count'] ?? 0 ?></div>
                    <div class="st-sub"><?= $data['missing_alt'] ?? 0 ?> missing ALT</div>
                </div>
                <div class="stat-card">
                    <div class="st-label">Internal Links</div>
                    <div class="st-val c-green"><?= $data['internal_links'] ?? 0 ?></div>
                    <div class="st-sub">links found</div>
                </div>
                <div class="stat-card">
                    <div class="st-label">External Links</div>
                    <div class="st-val c-text"><?= $data['external_links'] ?? 0 ?></div>
                    <div class="st-sub">outbound links</div>
                </div>
                <div class="stat-card">
                    <div class="st-label">H1 Tags</div>
                    <?php $h1 = (int) ($data['h1_count'] ?? 0); ?>
                    <div class="st-val <?= $h1 === 1 ? 'c-green' : ($h1 === 0 ? 'c-red' : 'c-warn') ?>"><?= $h1 ?></div>
                    <div class="st-sub"><?= $h1 === 1 ? 'optimal' : ($h1 === 0 ? 'missing!' : 'too many') ?></div>
                </div>
            </div>

            <!-- ── ON-PAGE + TECHNICAL ───────────────────────────── -->
            <div class="section-title">On-Page &amp; Technical</div>
            <div class="section-grid">

                <!-- On-Page SEO -->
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
                                    <?= esc($data['title']) ?>
                                    <div style="margin-top:4px;">
                                        <?php $tl = mb_strlen($data['title']); ?>
                                        <div class="progress-wrap">
                                            <div class="progress-bar" style="width:140px">
                                                <div class="progress-fill bar-anim"
                                                    style="width:<?= min(100, ($tl / 70) * 100) ?>%;background:<?= ($tl >= 50 && $tl <= 60) ? 'var(--accent)' : ($tl < 30 ? 'var(--danger)' : 'var(--warn)') ?>">
                                                </div>
                                            </div>
                                            <span style="font-size:11px;color:var(--muted)"><?= $tl ?> chars</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="missing">Missing</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">Meta Description</div>
                            <div class="row-val">
                                <?php if (!empty($data['meta_description'])): ?>
                                    <?= esc($data['meta_description']) ?>
                                    <div style="margin-top:4px;">
                                        <?php $ml = mb_strlen($data['meta_description']); ?>
                                        <div class="progress-wrap">
                                            <div class="progress-bar" style="width:140px">
                                                <div class="progress-fill bar-anim"
                                                    style="width:<?= min(100, ($ml / 160) * 100) ?>%;background:<?= ($ml >= 120 && $ml <= 155) ? 'var(--accent)' : ($ml < 60 ? 'var(--danger)' : 'var(--warn)') ?>">
                                                </div>
                                            </div>
                                            <span style="font-size:11px;color:var(--muted)"><?= $ml ?> chars</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="missing">Missing</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">Canonical URL</div>
                            <div class="row-val mono">
                                <?= ($data['canonical'] ?? 'Missing') === 'Missing' ? '<span class="missing">Missing</span>' : esc($data['canonical']) ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">Status Code</div>
                            <div class="row-val"><?= statusCodeTag($data['status_code'] ?? 200) ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Keyword Density</div>
                            <div class="row-val"><?= ($data['keyword_density'] ?? 0) ?>%</div>
                        </div>
                        <div class="row">
                            <div class="row-key">Readability</div>
                            <div class="row-val"><?= esc($data['readability'] ?? '—') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Duplicate Content</div>
                            <div class="row-val">
                                <?= statusTag($data['duplicate_content'] ?? 'No', 'No', 'tag-red', 'tag-green') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Technical SEO -->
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
                            <div class="row-key">Robots.txt</div>
                            <div class="row-val"><?= statusTag($data['robots_txt'] ?? 'Missing', 'Present') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Sitemap.xml</div>
                            <div class="row-val"><?= statusTag($data['sitemap_xml'] ?? 'Missing', 'Present') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Schema Markup</div>
                            <div class="row-val">
                                <?php if (!empty($data['schema_data']) && $data['schema_data'] !== 'Missing'): ?>
                                    <span class="tag tag-green">Detected</span>
                                    <span
                                        style="font-size:11px;color:var(--muted);margin-left:6px;"><?= esc($data['schema_data']) ?></span>
                                <?php else: ?>
                                    <span class="tag tag-red">Missing</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">Viewport Meta</div>
                            <div class="row-val"><?= statusTag($data['viewport'] ?? 'Missing', 'Present') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Analytics</div>
                            <div class="row-val"><?= statusTag($data['analytics'] ?? 'Missing', 'Present') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Redirect</div>
                            <div class="row-val"><?= esc($data['redirect'] ?? 'No Redirect') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Response Time</div>
                            <div class="row-val">
                                <?php $rt = (float) ($data['response_time'] ?? 0); ?>
                                <span
                                    class="<?= $rt <= 1 ? 'c-green' : ($rt <= 3 ? 'c-warn' : 'c-red') ?>"><?= $rt ?>s</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ── IMAGES + LINKS + KEYWORDS ─────────────────────── -->
            <div class="section-title">Content Analysis</div>
            <div class="section-grid three">

                <!-- Images -->
                <div class="card">
                    <div class="card-head">
                        <div class="icon icon-yellow">🖼</div>
                        <h2>Images</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="row-key">Total Images</div>
                            <div class="row-val c-blue"><?= $data['image_count'] ?? 0 ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Missing ALT</div>
                            <div class="row-val <?= ($data['missing_alt'] ?? 0) > 0 ? 'c-red' : 'c-green' ?>">
                                <?= $data['missing_alt'] ?? 0 ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">Broken Images</div>
                            <div class="row-val <?= ($data['broken_images'] ?? 0) > 0 ? 'c-red' : 'c-green' ?>">
                                <?= $data['broken_images'] ?? 0 ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">Image/Text Ratio</div>
                            <div class="row-val"><?= $data['image_text_ratio'] ?? '—' ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Lazy Loading</div>
                            <div class="row-val"><?= esc($data['lazy_loading'] ?? '—') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Links -->
                <div class="card">
                    <div class="card-head">
                        <div class="icon icon-blue">🔗</div>
                        <h2>Links</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="row-key">Internal Links</div>
                            <div class="row-val c-green"><?= $data['internal_links'] ?? 0 ?></div>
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
                            <div class="row-key">Link Depth</div>
                            <div class="row-val"><?= $data['link_depth'] ?? '—' ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Anchor Text</div>
                            <div class="row-val" style="font-size:11px;color:var(--muted)">
                                <?= esc($data['anchor_text_analysis'] ?? '—') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keywords -->
                <div class="card">
                    <div class="card-head">
                        <div class="icon icon-purple">🔍</div>
                        <h2>Keywords</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="row-key">Keyword Presence</div>
                            <div class="row-val"><?= esc($data['keyword_presence'] ?? '—') ?></div>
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
                            <div class="row-val"><?= esc($data['readability'] ?? '—') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Duplicate Content</div>
                            <div class="row-val">
                                <?= statusTag($data['duplicate_content'] ?? 'No', 'No', 'tag-red', 'tag-green') ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ── SOCIAL + PERFORMANCE ──────────────────────────── -->
            <div class="section-title">Social &amp; Performance</div>
            <div class="section-grid">

                <!-- Social Meta -->
                <div class="card">
                    <div class="card-head">
                        <div class="icon icon-blue">📣</div>
                        <h2>Social Meta Tags</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="row-key">OG Title</div>
                            <div class="row-val">
                                <?= !empty($data['og_title']) && $data['og_title'] !== 'Missing' ? esc($data['og_title']) : '<span class="tag tag-red">Missing</span>' ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">OG Description</div>
                            <div class="row-val">
                                <?= !empty($data['og_description']) && $data['og_description'] !== 'Missing' ? esc(substr($data['og_description'], 0, 120)) . '…' : '<span class="tag tag-red">Missing</span>' ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">OG Image</div>
                            <div class="row-val mono"><?= missingOrVal($data['og_image'] ?? '') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">OG URL</div>
                            <div class="row-val mono"><?= missingOrVal($data['og_url'] ?? '') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Twitter Card</div>
                            <div class="row-val">
                                <?= !empty($data['twitter_card']) && $data['twitter_card'] !== 'Missing' ? '<span class="tag tag-green">' . esc($data['twitter_card']) . '</span>' : '<span class="tag tag-red">Missing</span>' ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="row-key">Twitter Title</div>
                            <div class="row-val"><?= missingOrVal($data['twitter_title'] ?? '') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Twitter Image</div>
                            <div class="row-val"><?= missingOrVal($data['twitter_image'] ?? '') ?></div>
                        </div>
                        <div class="row">
                            <div class="row-key">Social Preview</div>
                            <div class="row-val"><?= statusTag($data['social_preview_ready'] ?? 'No') ?></div>
                        </div>
                    </div>
                </div>



                <!-- Performance -->
                <div class="card">
                    <div class="card-head">
                        <div class="icon icon-red">⚡</div>
                        <h2>Performance & Server</h2>
                    </div>

                    <div class="card-body">

                        <div class="row">
                            <div class="row-key">Page Speed Score</div>
                            <div class="row-val">
                                <?php
                                $ps = (int) ($data['pagespeed_score'] ?? 0);

                                $psClass =
                                    $ps >= 90 ? 'tag-green' :
                                    ($ps >= 50 ? 'tag-yellow' : 'tag-red');
                                ?>

                                <span class="tag <?= $psClass ?>">
                                    <?= $ps ?>/100
                                </span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">First Contentful Paint</div>
                            <div class="row-val">
                                <?= esc($data['fcp'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Largest Contentful Paint</div>
                            <div class="row-val">
                                <?= esc($data['lcp'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">CLS</div>
                            <div class="row-val">
                                <?= esc($data['cls'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Total Blocking Time</div>
                            <div class="row-val">
                                <?= esc($data['tbt'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Render Blocking</div>
                            <div class="row-val">
                                <?= esc($data['render_blocking'] ?? 'Not Detected') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">CSS Size</div>
                            <div class="row-val">
                                <?= esc($data['css_size'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">JS Size</div>
                            <div class="row-val">
                                <?= esc($data['js_size'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Server Response</div>
                            <div class="row-val">
                                <?= esc($data['server_response_time'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">CDN</div>
                            <div class="row-val">
                                <?php
                                $cdn = $data['cdn'] ?? 'Not Detected';

                                if ($cdn !== 'Not Detected') {
                                    echo '<span class="tag tag-green">' . esc($cdn) . '</span>';
                                } else {
                                    echo '<span class="tag tag-red">Not Detected</span>';
                                }
                                ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="row-key">Hosting</div>
                            <div class="row-val">
                                <?= esc($data['hosting_performance'] ?? 'Unknown') ?>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        <?php endif; ?>

        <!-- ── CRAWLED PAGES ──────────────────────────────────── -->
        <?php if (!empty($otherPages)): ?>
            <div class="section-title">Crawled Pages</div>
            <div class="card" style="margin-bottom:20px">
                <div class="card-head">
                    <div class="icon icon-green">🕷</div>
                    <h2>Top Crawled Pages</h2>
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
                                <th>Canonical</th>
                                <th>Schema</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($otherPages as $i => $page): ?>
                                <tr>
                                    <td style="color:var(--muted);font-family:'DM Mono',monospace;font-size:11px">
                                        <?= $i + 1 ?>
                                    </td>
                                    <td class="url-cell">
                                        <a href="<?= esc($page['url']) ?>" target="_blank" rel="noopener">↗ Open</a>
                                        <span class="url-raw"><?= esc($page['url']) ?></span>
                                    </td>
                                    <td style="max-width:160px;font-size:12px">
                                        <?= $page['title'] ? esc(mb_substr($page['title'], 0, 60)) : '<span class="missing">Missing</span>' ?>
                                    </td>
                                    <td style="max-width:180px;font-size:11px;color:var(--muted)">
                                        <?= $page['meta_description'] ? esc(mb_substr($page['meta_description'], 0, 90)) . '…' : '<span class="missing">Missing</span>' ?>
                                    </td>
                                    <td>
                                        <?= ($page['canonical'] ?? 'Missing') !== 'Missing'
                                            ? '<span class="tag tag-green">Set</span>'
                                            : '<span class="tag tag-red">Missing</span>' ?>
                                    </td>
                                    <td>
                                        <?= ($page['schema_data'] ?? 'Missing') !== 'Missing'
                                            ? '<span class="tag tag-green">Found</span>'
                                            : '<span class="tag tag-gray">None</span>' ?>
                                    </td>
                                    <td><?= statusCodeTag($page['status_code'] ?? 200) ?></td>
                                    <td>
                                        <a class="analyze-link"
                                            href="<?= site_url('crawler/analyze?url=' . urlencode($page['url'])) ?>">
                                            🔍 Analyze
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- ── HISTORY ────────────────────────────────────────── -->
        <?php if (!empty($history)): ?>
            <div class="section-title">Crawl History</div>
            <div class="card">
                <div class="card-head">
                    <div class="icon icon-purple">🕓</div>
                    <h2>Previous Audits</h2>
                    <span class="badge-count"><?= count($history) ?> sessions</span>
                </div>
                <div class="history-list">
                    <?php foreach (array_reverse($history) as $k => $h): ?>
                        <?php
                        $hs = (int) ($h['mainPage']['seo_score'] ?? 0);
                        $hc = $hs >= 75 ? 'c-green' : ($hs >= 50 ? 'c-warn' : 'c-red');
                        ?>
                        <div class="history-item">
                            <span class="h-num"><?= $k + 1 ?></span>
                            <span class="h-url"><?= esc($h['mainPage']['url'] ?? '—') ?></span>
                            <span class="h-score <?= $hc ?>"><?= $hs ?><span
                                    style="font-size:11px;font-family:'DM Sans',sans-serif;color:var(--muted);font-weight:400">/100</span></span>
                            <a class="analyze-link"
                                href="<?= site_url('crawler/analyze?url=' . urlencode($h['mainPage']['url'])) ?>">Open</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div><!-- /shell -->
</body>

</html>