<?php

namespace App\Controllers;

use App\Models\MasterModel;

class Crawler extends BaseController
{
    // ================= API KEYS — REPLACE WITH YOUR REAL KEYS =================
    private string $pageSpeedKey = 'your key';
    private string $openAiKey = 'your key';
    public function __construct()
    {

        $this->pageSpeedKey = env('PAGESPEED_API_KEY');
        $this->openAiKey = env('OPENAI_API_KEY');
    }


    public function index()
    {
        return view('crawler_form');
    }

    // ================= START =================
    public function start()
    {
        set_time_limit(600);
        ini_set('max_execution_time', 600);

        $url = trim($this->request->getPost('url'));

        // VALIDATION
        if (empty($url)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter a URL');
        }

        // ADD HTTPS IF MISSING
        if (!preg_match("~^https?://~i", $url)) {
            $url = "https://" . $url;
        }

        // VALID URL
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter a valid URL');
        }

        // DOMAIN CHECK
        $host = parse_url($url, PHP_URL_HOST);

        if (!$host || !checkdnsrr($host, 'A')) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Domain does not exist or is unreachable');
        }

        // FETCH HTML
        $html = $this->fetchHTML($url);

        if (!$html) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to fetch URL');
        }

        // MAIN SEO ANALYSIS
        $seoData = $this->extractFullSEO($html, $url);

        // CRAWL INTERNAL PAGES
        $otherPages = $this->crawlInternalPages($url, 20);

        // DUPLICATE META DETECTION
        $seoData['duplicate_meta_issues'] = $this->detectDuplicateMeta($otherPages);

        // PAGESPEED
        $seoData = $this->applyPageSpeedData($seoData, $url);

        // AI SUGGESTIONS
        $seoData['ai_suggestions'] = $this->getAiSeoSuggestions($seoData, $html);

        // KEYWORD DENSITY
        $seoData['keyword_density_analysis'] =
            $this->getKeywordDensityAnalysis(
                $html,
                $seoData['top_keywords'] ?? []
            );

        // MOBILE CHECK
        $seoData['mobile_check'] =
            $this->checkMobileResponsiveness($html, $url);

        // BACKLINK ANALYSIS
        $seoData['backlink_data'] =
            $this->analyzeBacklinks($html, $url);

        // BROKEN LINKS
        $seoData['broken_link_details'] =
            $this->getBrokenLinkDetails($html, $url);

        $seoData['broken_links'] =
            $seoData['broken_link_details']['broken_count'] ?? 0;

        // COMPETITOR COMPARISON
        $seoData['competitor_comparison'] =
            $this->getCompetitorComparison($seoData, $url);

        // SEO HEALTH TREND
        $this->storeSeoHealthTrend(
            $url,
            $seoData['seo_score'] ?? 0
        );

        $seoData['seo_health_trend'] =
            $this->getSeoHealthTrend($url);

        // SAVE TO DATABASE
        try {

            $model = new MasterModel();

            $visitorIp = $this->request->getIPAddress();
            $visitorBrowser = $this->detectBrowser();

            $seoData['visitor_ip'] = $visitorIp;
            $seoData['visitor_browser'] = $visitorBrowser;
            $seoData['url_hit_count'] =
                $model->getHitCount($visitorIp, $url) + 1;

            $model->saveCrawlData($seoData); // or saveCrawlData()

        } catch (\Throwable $e) {

            log_message(
                'error',
                'Crawler DB Error: ' . $e->getMessage()
            );
        }

        // SAVE SESSION HISTORY
        $history = session()->get('crawl_history') ?? [];

        $history[] = [
            'mainPage' => $seoData,
            'otherPages' => $otherPages
        ];

        session()->set('crawl_history', $history);

        // SHOW RESULTS
        return view('results', [
            'mainPage' => $seoData,
            'otherPages' => $otherPages,
            'history' => $history
        ]);
    }

    // ================= ANALYZE AGAIN =================
    public function analyze()
    {
        set_time_limit(600);
        ini_set('max_execution_time', 600);

        $url = trim($this->request->getGet('url'));
        if (!$url)
            return "URL Missing";
        if (!preg_match("~^https?://~", $url))
            $url = "https://" . $url;

        $html = $this->fetchHTML($url);
        if (!$html)
            return "Unable to fetch URL";

        $seoData = $this->extractFullSEO($html, $url);
        $otherPages = $this->crawlInternalPages($url, 20);
        $seoData['duplicate_meta_issues'] = $this->detectDuplicateMeta($otherPages);

        $seoData = $this->applyPageSpeedData($seoData, $url);
        $seoData['ai_suggestions'] = $this->getAiSeoSuggestions($seoData, $html);
        $seoData['keyword_density_analysis'] = $this->getKeywordDensityAnalysis($html, $seoData['top_keywords']);
        $seoData['mobile_check'] = $this->checkMobileResponsiveness($html, $url);
        $seoData['backlink_data'] = $this->analyzeBacklinks($html, $url);
        $seoData['broken_link_details'] = $this->getBrokenLinkDetails($html, $url);
        $seoData['broken_links'] = $seoData['broken_link_details']['broken_count'] ?? 0;
        $seoData['seo_health_trend'] = $this->getSeoHealthTrend($url);
        $seoData['competitor_comparison'] = $this->getCompetitorComparison($seoData, $url);

        session()->push('crawl_history', [['mainPage' => $seoData, 'otherPages' => $otherPages]]);

        return view('results', [
            'mainPage' => $seoData,
            'otherPages' => $otherPages,
            'history' => session()->get('crawl_history')
        ]);
    }

    // ================= PDF EXPORT =================
    public function exportPdf()
    {
        $history = session()->get('crawl_history');
        if (empty($history))
            return redirect()->to('/');
        $latest = end($history);
        $mainPage = $latest[0]['mainPage'] ?? [];
        $otherPages = $latest[0]['otherPages'] ?? [];
        $generated = date('Y-m-d H:i:s');
        $html = $this->buildPdfHtml($mainPage, $otherPages, $generated);
        return $this->response->setHeader('Content-Type', 'text/html; charset=UTF-8')->setBody($html);
    }

    private function buildPdfHtml($data, $otherPages, $generated)
    {
        $score = (int) ($data['seo_score'] ?? 0);
        $scoreColor = $score >= 75 ? '#00e5a0' : ($score >= 50 ? '#ffb700' : '#ff4559');
        $issues = $data['issues'] ?? [];

        ob_start(); ?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <title>SEO Report — <?= htmlspecialchars($data['url'] ?? '') ?></title>
            <style>
                @page {
                    margin: 18mm 15mm
                }

                * {
                    box-sizing: border-box;
                    margin: 0;
                    padding: 0
                }

                body {
                    font-family: 'Segoe UI', Arial, sans-serif;
                    font-size: 12px;
                    color: #111;
                    background: #fff;
                    line-height: 1.5
                }

                .cover {
                    text-align: center;
                    padding: 40px 20px 30px;
                    border-bottom: 3px solid #00e5a0;
                    margin-bottom: 28px
                }

                .cover h1 {
                    font-size: 28px;
                    font-weight: 800;
                    color: #0a0c10;
                    margin-bottom: 6px
                }

                .cover .url {
                    font-size: 13px;
                    color: #555;
                    word-break: break-all;
                    margin-bottom: 14px
                }

                .cover .score-big {
                    font-size: 56px;
                    font-weight: 900;
                    color:
                        <?= $scoreColor ?>
                    ;
                    line-height: 1
                }

                .cover .score-lbl {
                    font-size: 13px;
                    color: #777;
                    margin-top: 4px
                }

                .cover .meta {
                    font-size: 11px;
                    color: #999;
                    margin-top: 12px
                }

                h2 {
                    font-size: 15px;
                    font-weight: 700;
                    color: #0a0c10;
                    margin-bottom: 10px;
                    margin-top: 22px;
                    padding-bottom: 5px;
                    border-bottom: 1px solid #eee
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 14px;
                    font-size: 11px
                }

                th {
                    background: #f0f2f5;
                    padding: 6px 10px;
                    text-align: left;
                    font-size: 10px;
                    text-transform: uppercase;
                    letter-spacing: .04em;
                    border: 1px solid #dde;
                    color: #555
                }

                td {
                    padding: 6px 10px;
                    border: 1px solid #eee;
                    vertical-align: top
                }

                tr:nth-child(even) td {
                    background: #fafafa
                }

                .tag {
                    display: inline-block;
                    padding: 1px 7px;
                    border-radius: 4px;
                    font-size: 10px;
                    font-weight: 600
                }

                .tag-green {
                    background: #e6faf3;
                    color: #007a52
                }

                .tag-red {
                    background: #fdedf0;
                    color: #c0122a
                }

                .tag-yellow {
                    background: #fff8e1;
                    color: #9a6e00
                }

                .issue-critical {
                    background: #fdedf0;
                    border-left: 3px solid #ff4559;
                    padding: 5px 10px;
                    margin-bottom: 4px;
                    font-size: 11px;
                    border-radius: 3px
                }

                .issue-warning {
                    background: #fff8e1;
                    border-left: 3px solid #ffb700;
                    padding: 5px 10px;
                    margin-bottom: 4px;
                    font-size: 11px;
                    border-radius: 3px
                }

                .issue-info {
                    background: #e8f1ff;
                    border-left: 3px solid #0095ff;
                    padding: 5px 10px;
                    margin-bottom: 4px;
                    font-size: 11px;
                    border-radius: 3px
                }

                .section {
                    page-break-inside: avoid;
                    margin-bottom: 24px
                }

                .broken-url {
                    font-family: monospace;
                    font-size: 10px;
                    word-break: break-all;
                    color: #c0122a
                }

                .score-bar-wrap {
                    display: flex;
                    align-items: center;
                    gap: 8px
                }

                .score-bar {
                    flex: 1;
                    height: 8px;
                    background: #eee;
                    border-radius: 99px;
                    overflow: hidden
                }

                .score-fill {
                    height: 100%;
                    border-radius: 99px
                }

                .print-btn {
                    position: fixed;
                    top: 14px;
                    right: 14px;
                    background: #00e5a0;
                    color: #000;
                    font-weight: 700;
                    padding: 9px 18px;
                    border: none;
                    border-radius: 7px;
                    cursor: pointer;
                    font-size: 13px;
                    z-index: 9999
                }

                @media print {
                    body {
                        font-size: 11px;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact
                    }

                    .print-btn {
                        display: none !important
                    }
                }
            </style>
        </head>

        <body>
            <button class="print-btn" onclick="window.print()">🖨 Print / Save PDF</button>
            <div class="cover">
                <h1>SEO Audit Report</h1>
                <div class="url"><?= htmlspecialchars($data['url'] ?? '') ?></div>
                <div class="score-big"><?= $score ?></div>
                <div class="score-lbl">SEO Score / 100</div>
                <div class="meta">Generated: <?= htmlspecialchars($generated) ?> &nbsp;|&nbsp; CrawlIQ</div>
            </div>

            <div class="section">
                <h2>📊 Score Breakdown</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Score</th>
                            <th>Max</th>
                            <th>Visual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cats = [
                            ['On-Page SEO', $data['score_onpage'] ?? 0, 30, '#00e5a0'],
                            ['Technical SEO', $data['score_technical'] ?? 0, 25, '#0095ff'],
                            ['Performance', $data['score_performance'] ?? 0, 20, '#ffb700'],
                            ['Social / OG', $data['score_social'] ?? 0, 15, '#a064ff'],
                            ['Accessibility', $data['score_accessibility'] ?? 0, 10, '#ff7f50'],
                        ];
                        foreach ($cats as [$lbl, $got, $max, $clr]):
                            $pct = $max > 0 ? round(($got / $max) * 100) : 0; ?>
                            <tr>
                                <td><?= $lbl ?></td>
                                <td><strong><?= $got ?></strong></td>
                                <td><?= $max ?></td>
                                <td>
                                    <div class="score-bar-wrap">
                                        <div class="score-bar">
                                            <div class="score-fill" style="width:<?= $pct ?>%;background:<?= $clr ?>"></div>
                                        </div><span><?= $pct ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($issues)): ?>
                <div class="section">
                    <h2>⚠ Issues Found (<?= count($issues) ?>)</h2>
                    <?php foreach ($issues as $issue): ?>
                        <div class="issue-<?= htmlspecialchars($issue['level']) ?>"><?= htmlspecialchars($issue['msg']) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="section">
                <h2>⚡ PageSpeed Insights (Real)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Metric</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ps = [
                            ['PageSpeed Score (Mobile)', ($data['pagespeed_score_mobile'] ?? 'N/A') . '/100'],
                            ['PageSpeed Score (Desktop)', ($data['pagespeed_score_desktop'] ?? 'N/A') . '/100'],
                            ['First Contentful Paint', $data['fcp'] ?? 'N/A'],
                            ['Largest Contentful Paint', $data['lcp'] ?? 'N/A'],
                            ['Cumulative Layout Shift', $data['cls'] ?? 'N/A'],
                            ['Total Blocking Time', $data['tbt'] ?? 'N/A'],
                            ['Speed Index', $data['speed_index'] ?? 'N/A'],
                            ['Time to Interactive', $data['tti'] ?? 'N/A'],
                        ];
                        foreach ($ps as [$k, $v]): ?>
                            <tr>
                                <td><?= htmlspecialchars($k) ?></td>
                                <td><?= htmlspecialchars((string) $v) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php $bld = $data['broken_link_details'] ?? [];
            if (!empty($bld['broken'])): ?>
                <div class="section">
                    <h2>🚫 Broken Links (<?= count($bld['broken']) ?>)</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>URL</th>
                                <th>Anchor</th>
                                <th>Status</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bld['broken'] as $bl): ?>
                                <tr>
                                    <td class="broken-url"><?= htmlspecialchars($bl['url']) ?></td>
                                    <td><?= htmlspecialchars($bl['anchor']) ?></td>
                                    <td><span class="tag tag-red"><?= htmlspecialchars((string) $bl['status']) ?></span></td>
                                    <td><?= htmlspecialchars($bl['type']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php if (!empty($data['top_keywords'])): ?>
                <div class="section">
                    <h2>📈 Top Keywords</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Keyword</th>
                                <th>Count</th>
                                <th>Density</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($data['top_keywords'], 0, 15) as $ki => $kw): ?>
                                <tr>
                                    <td><?= $ki + 1 ?></td>
                                    <td><?= htmlspecialchars($kw['word']) ?></td>
                                    <td><?= $kw['count'] ?></td>
                                    <td><?= $kw['density'] ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php if (!empty($data['ai_suggestions'])): ?>
                <div class="section">
                    <h2>✨ AI SEO Suggestions</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Priority</th>
                                <th>Category</th>
                                <th>Issue</th>
                                <th>Suggestion</th>
                                <th>Impact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['ai_suggestions'] as $sug): ?>
                                <tr>
                                    <td><?= htmlspecialchars(ucfirst($sug['priority'] ?? '')) ?></td>
                                    <td><?= htmlspecialchars($sug['category'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($sug['issue'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($sug['suggestion'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($sug['impact'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php if (!empty($otherPages)): ?>
                <div class="section">
                    <h2>🕷 Crawled Pages (<?= count($otherPages) ?>)</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>URL</th>
                                <th>Title</th>
                                <th>Words</th>
                                <th>H1</th>
                                <th>Thin</th>
                                <th>Canonical</th>
                                <th>Schema</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($otherPages as $pi => $page): ?>
                                <tr>
                                    <td><?= $pi + 1 ?></td>
                                    <td style="font-family:monospace;font-size:9px;word-break:break-all;max-width:160px">
                                        <?= htmlspecialchars($page['url']) ?>
                                    </td>
                                    <td style="max-width:120px"><?= htmlspecialchars(mb_substr($page['title'] ?? 'Missing', 0, 50)) ?>
                                    </td>
                                    <td><?= number_format($page['word_count'] ?? 0) ?></td>
                                    <td><?= $page['h1_count'] ?? 0 ?></td>
                                    <td><?= ($page['thin_content'] ?? 'No') === 'Yes' ? 'Thin' : 'OK' ?></td>
                                    <td><?= ($page['canonical'] ?? 'Missing') !== 'Missing' ? 'Set' : 'Missing' ?></td>
                                    <td><?= ($page['schema_data'] ?? 'Missing') !== 'Missing' ? 'Yes' : 'No' ?></td>
                                    <td><?= htmlspecialchars((string) ($page['status_code'] ?? '—')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div style="margin-top:30px;padding-top:14px;border-top:1px solid #dde;font-size:10px;color:#aaa;text-align:center">
                CrawlIQ SEO Audit · <?= htmlspecialchars($generated) ?> · <?= htmlspecialchars($data['url'] ?? "") ?>
            </div>
            <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 800); });</script>
        </body>

        </html>
        <?php
        return ob_get_clean();
    }

    // ═══════════════════════════════════════════════════════════════════
//  REAL PAGESPEED INSIGHTS (Google PageSpeed API)
// ═══════════════════════════════════════════════════════════════════

    private function applyPageSpeedData(array $seoData, string $url): array
    {
        $mobile = $this->fetchPageSpeedData($url, 'mobile');
        $desktop = $this->fetchPageSpeedData($url, 'desktop');

        // PRIMARY SCORE
        $seoData['pagespeed_score'] =
            $mobile['score']
            ?? $this->estimatePagespeed(
                (float) ($seoData['response_time'] ?? 5),
                $seoData
            );

        // MOBILE SCORE
        $seoData['pagespeed_score_mobile'] =
            $mobile['score'] ?? 0;

        // DESKTOP SCORE
        $seoData['pagespeed_score_desktop'] =
            $desktop['score'] ?? 0;

        // MOBILE METRICS
        $seoData['mobile_metrics'] = [
            'fcp' => $mobile['metrics']['fcp'] ?? 'N/A',
            'lcp' => $mobile['metrics']['lcp'] ?? 'N/A',
            'cls' => $mobile['metrics']['cls'] ?? 'N/A',
            'tbt' => $mobile['metrics']['tbt'] ?? 'N/A',
            'speed_index' => $mobile['metrics']['speed_index'] ?? 'N/A',
            'tti' => $mobile['metrics']['tti'] ?? 'N/A',
        ];

        // DESKTOP METRICS
        $seoData['desktop_metrics'] = [
            'fcp' => $desktop['metrics']['fcp'] ?? 'N/A',
            'lcp' => $desktop['metrics']['lcp'] ?? 'N/A',
            'cls' => $desktop['metrics']['cls'] ?? 'N/A',
            'tbt' => $desktop['metrics']['tbt'] ?? 'N/A',
            'speed_index' => $desktop['metrics']['speed_index'] ?? 'N/A',
            'tti' => $desktop['metrics']['tti'] ?? 'N/A',
        ];

        // SOURCE
        $seoData['pagespeed_source'] =
            (!empty($mobile['metrics']) || !empty($desktop['metrics']))
            ? 'Google API'
            : 'Estimated';

        // OPPORTUNITIES
        $seoData['pagespeed_opportunities'] =
            $mobile['opportunities']
            ?? $desktop['opportunities']
            ?? [];

        // UPDATE SEO SCORE
        $scoreBreakdown = $this->calculateWeightedScore($seoData);

        $seoData['seo_score'] = $scoreBreakdown['total'];
        $seoData['score_onpage'] = $scoreBreakdown['onpage'];
        $seoData['score_technical'] = $scoreBreakdown['technical'];
        $seoData['score_performance'] = $scoreBreakdown['performance'];
        $seoData['score_social'] = $scoreBreakdown['social'];
        $seoData['score_accessibility'] = $scoreBreakdown['accessibility'];

        // ISSUES
        $seoData['issues'] = $this->buildIssueList($seoData);

        return $seoData;
    }

    private function fetchPageSpeedData(string $url, string $strategy = 'mobile'): array
    {
        $empty = ['score' => null, 'metrics' => [], 'opportunities' => []];

        if (empty($this->pageSpeedKey) || $this->pageSpeedKey === '$pagespeed_key') {
            return $empty;
        }

        // ── Run 3 times and median-average, exactly like real PSI ──
        $RUNS = 3;
        $allScores = [];
        $allMetrics = [];
        $lastOpportunities = [];

        for ($i = 0; $i < $RUNS; $i++) {

            // Small jitter so Google doesn't serve the same cached result
            // but also doesn't treat each call as a brand-new cold run.
            // DO NOT use time() — that nukes the CDN cache entirely.
            if ($i > 0) {
                sleep(2); // brief pause between runs
            }

            $params = [
                'url' => $url,
                'key' => $this->pageSpeedKey,
                'strategy' => $strategy,
                'category' => 'performance',
                'locale' => 'en',
                // ✅ REMOVED cacheBuster — let Google use its edge cache
                //    for the static assets; only the Lighthouse run is fresh
            ];

            $apiUrl = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed?'
                . http_build_query($params);

            $result = $this->executePsiRequest($apiUrl);

            if ($result === null) {
                continue; // transient failure — skip this run
            }

            $lhr = $result['lighthouseResult'] ?? [];
            $audits = $lhr['audits'] ?? [];
            $categories = $lhr['categories'] ?? [];

            $score = isset($categories['performance']['score'])
                ? (int) round($categories['performance']['score'] * 100)
                : null;

            if ($score === null)
                continue;

            $allScores[] = $score;

            // Collect numeric metric values (raw ms / unitless) for averaging
            $allMetrics[] = [
                'fcp' => $audits['first-contentful-paint']['numericValue'] ?? null,
                'lcp' => $audits['largest-contentful-paint']['numericValue'] ?? null,
                'cls' => $audits['cumulative-layout-shift']['numericValue'] ?? null,
                'tbt' => $audits['total-blocking-time']['numericValue'] ?? null,
                'speed_index' => $audits['speed-index']['numericValue'] ?? null,
                'tti' => $audits['interactive']['numericValue'] ?? null,
            ];

            // Keep opportunities from the last successful run
            $lastOpportunities = $this->extractOpportunities($audits);
        }

        // ── Need at least 1 successful run ──
        if (empty($allScores)) {
            return $empty;
        }

        // ── Median score (most stable central tendency) ──
        sort($allScores);
        $medianScore = $allScores[(int) floor(count($allScores) / 2)];

        // ── Average each metric across runs, then format ──
        $metrics = $this->averageMetrics($allMetrics);

        return [
            'score' => $medianScore,
            'metrics' => $metrics,
            'opportunities' => $lastOpportunities,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────────
//  Executes a single PSI HTTP request with retry on 5xx / curl errors
// ─────────────────────────────────────────────────────────────────────────────
    private function executePsiRequest(string $apiUrl, int $maxRetries = 2): ?array
    {
        for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {

            if ($attempt > 0) {
                sleep(3 * $attempt); // back-off: 3s, 6s
            }

            $ch = curl_init($apiUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 180,       // ✅ raised for slow pages
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_ENCODING => 'gzip',    // ✅ faster response transfer
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_errno($ch);
            curl_close($ch);

            // Retry on curl error or 5xx server error
            if ($curlErr || $httpCode >= 500) {
                continue;
            }

            // Hard failure (4xx — bad key, quota, etc.) — no point retrying
            if ($httpCode !== 200 || !$response) {
                return null;
            }

            $data = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return null;
            }

            return $data;
        }

        return null;
    }

    // ─────────────────────────────────────────────────────────────────────────────
//  Average raw metric values across runs, then format for display
// ─────────────────────────────────────────────────────────────────────────────
    private function averageMetrics(array $allMetrics): array
    {
        if (empty($allMetrics)) {
            return array_fill_keys(['fcp', 'lcp', 'cls', 'tbt', 'speed_index', 'tti'], 'N/A');
        }

        $keys = ['fcp', 'lcp', 'cls', 'tbt', 'speed_index', 'tti'];
        $averaged = [];

        foreach ($keys as $key) {
            $values = array_filter(
                array_column($allMetrics, $key),
                fn($v) => $v !== null
            );

            $averaged[$key] = empty($values) ? null : array_sum($values) / count($values);
        }

        return [
            'fcp' => $averaged['fcp'] !== null ? round($averaged['fcp'] / 1000, 2) . ' s' : 'N/A',
            'lcp' => $averaged['lcp'] !== null ? round($averaged['lcp'] / 1000, 2) . ' s' : 'N/A',
            'cls' => $averaged['cls'] !== null ? round($averaged['cls'], 3) : 'N/A',
            'tbt' => $averaged['tbt'] !== null ? round($averaged['tbt']) . ' ms' : 'N/A',
            'speed_index' => $averaged['speed_index'] !== null ? round($averaged['speed_index'] / 1000, 2) . ' s' : 'N/A',
            'tti' => $averaged['tti'] !== null ? round($averaged['tti'] / 1000, 2) . ' s' : 'N/A',
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────────
//  Extract & sort opportunities from a single audit set
// ─────────────────────────────────────────────────────────────────────────────
    private function extractOpportunities(array $audits): array
    {
        $opportunities = [];

        foreach ($audits as $audit) {
            if (
                isset($audit['title'])
                && ($audit['details']['type'] ?? '') === 'opportunity'
            ) {
                $savings = '';
                if (isset($audit['details']['overallSavingsMs'])) {
                    $savings = ' (~' . round($audit['details']['overallSavingsMs']) . 'ms savings)';
                }

                $opportunities[] = [
                    'title' => $audit['title'],
                    'description' => mb_substr(strip_tags($audit['description'] ?? ''), 0, 150),
                    'savings' => $savings,
                    'score' => $audit['score'] ?? 0,
                ];
            }
        }

        usort($opportunities, fn($a, $b) => $a['score'] <=> $b['score']);

        return array_slice($opportunities, 0, 8);
    }

    private function getAiSeoSuggestions($seoData, $html = '')
    {
        // Build a compact SEO summary to send to GPT
        $summary = "URL: " . ($seoData['url'] ?? 'N/A') . "\n"
            . "Title: " . ($seoData['title'] ?? 'Missing') . " (" . ($seoData['title_status'] ?? 'N/A') . ", " . ($seoData['title_length'] ?? 0) . " chars)\n"
            . "Meta Description: " . ($seoData['meta_description'] ?? 'Missing') . " (" . ($seoData['meta_status'] ?? 'N/A') . ", " . ($seoData['meta_length'] ?? 0) . " chars)\n"
            . "H1 Count: " . ($seoData['h1_count'] ?? 0) . "\n"
            . "Word Count: " . ($seoData['word_count'] ?? 0) . "\n"
            . "Canonical: " . ($seoData['canonical'] ?? 'Missing') . "\n"
            . "Schema: " . ($seoData['schema_detected'] ?? 'No') . "\n"
            . "HTTPS: " . ($seoData['https'] ?? 'No') . "\n"
            . "Robots.txt: " . ($seoData['robots_txt'] ?? 'Missing') . "\n"
            . "Sitemap: " . ($seoData['sitemap_xml'] ?? 'Missing') . "\n"
            . "PageSpeed Mobile: " . ($seoData['pagespeed_score_mobile'] ?? 'N/A') . "\n"
            . "PageSpeed Desktop: " . ($seoData['pagespeed_score_desktop'] ?? 'N/A') . "\n"
            . "Missing Alt Tags: " . ($seoData['missing_alt'] ?? 0) . "\n"
            . "Broken Links: " . ($seoData['broken_links'] ?? 0) . "\n"
            . "OG Title: " . ($seoData['og_title'] ?? 'Missing') . "\n"
            . "Twitter Card: " . ($seoData['twitter_card'] ?? 'Missing') . "\n"
            . "SEO Score: " . ($seoData['seo_score'] ?? 0) . "/100\n"
            . "Readability: " . ($seoData['readability'] ?? 'N/A') . "\n"
            . "Thin Content: " . ($seoData['thin_content'] ?? 'No') . "\n";

        $prompt = "You are an expert SEO consultant. Based on this SEO audit data, provide exactly 6 prioritised improvement suggestions in valid JSON (no markdown, no prose).\n\n"
            . $summary . "\n"
            . "Return a JSON array of 6 objects, each with: priority (high|medium|low), category (On-Page|Technical|Performance|Content|Social|Accessibility), issue (short title), suggestion (actionable advice, max 2 sentences), impact (expected benefit, max 1 sentence).\n"
            . "Respond with ONLY the JSON array, no extra text.";

        $aiResponse = $this->callOpenAI($prompt, 1000);

        if (!$aiResponse) {
            return $this->fallbackAiSuggestions($seoData);
        }

        // Strip markdown code fences if present
        $clean = trim(preg_replace('/^```(?:json)?\s*|\s*```$/s', '', $aiResponse));

        $parsed = json_decode($clean, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
            return $this->fallbackAiSuggestions($seoData);
        }

        // Validate & normalise each suggestion
        $out = [];
        foreach ($parsed as $item) {
            if (!is_array($item))
                continue;
            $out[] = [
                'priority' => in_array($item['priority'] ?? '', ['high', 'medium', 'low']) ? $item['priority'] : 'low',
                'category' => $item['category'] ?? 'General',
                'issue' => $item['issue'] ?? 'SEO Issue',
                'suggestion' => $item['suggestion'] ?? '',
                'impact' => $item['impact'] ?? '',
            ];
        }

        return !empty($out) ? $out : $this->fallbackAiSuggestions($seoData);
    }

    private function fallbackAiSuggestions($d)
    {
        $out = [];
        if ($d['title_status'] !== 'Optimal')
            $out[] = ['priority' => 'high', 'category' => 'On-Page', 'issue' => 'Title Tag Not Optimal', 'suggestion' => 'Rewrite your title tag to be 50–60 characters, including your primary keyword near the beginning.', 'impact' => 'Better CTR and keyword relevance in SERPs.'];
        if ($d['meta_status'] !== 'Optimal')
            $out[] = ['priority' => 'high', 'category' => 'On-Page', 'issue' => 'Meta Description Issue', 'suggestion' => 'Write a compelling meta description of 130–160 characters with a clear call-to-action.', 'impact' => 'Improved click-through rate from search results.'];
        if (($d['h1_count'] ?? 0) !== 1)
            $out[] = ['priority' => 'high', 'category' => 'On-Page', 'issue' => 'H1 Heading Problem', 'suggestion' => 'Ensure exactly one H1 tag per page containing your primary keyword.', 'impact' => 'Clearer page structure for search engines.'];
        if (($d['schema_detected'] ?? 'No') === 'No')
            $out[] = ['priority' => 'medium', 'category' => 'Technical', 'issue' => 'No Schema Markup', 'suggestion' => 'Add JSON-LD schema markup appropriate to your content type (Article, Product, LocalBusiness, etc.).', 'impact' => 'Eligible for rich results in Google Search.'];
        if (($d['broken_links'] ?? 0) > 0)
            $out[] = ['priority' => 'high', 'category' => 'Technical', 'issue' => 'Broken Links Found', 'suggestion' => 'Fix or remove all broken links. Use 301 redirects for moved content.', 'impact' => 'Prevents crawl errors and improves user experience.'];
        if (($d['missing_alt'] ?? 0) > 0)
            $out[] = ['priority' => 'medium', 'category' => 'On-Page', 'issue' => 'Missing Image Alt Text', 'suggestion' => 'Add descriptive alt attributes to all images, including target keywords where natural.', 'impact' => 'Boosts image SEO and accessibility.'];
        while (count($out) < 6)
            $out[] = ['priority' => 'low', 'category' => 'Performance', 'issue' => 'Improve Core Web Vitals', 'suggestion' => 'Use Google PageSpeed Insights to identify and fix LCP, CLS, and FID issues.', 'impact' => 'Better ranking signal and user experience.'];
        return array_slice($out, 0, 6);
    }

    // ═══════════════════════════════════════════════════════════════════
    //  FEATURE 2 — KEYWORD DENSITY ANALYSIS
    // ═══════════════════════════════════════════════════════════════════
    private function getKeywordDensityAnalysis($html, $topKeywords)
    {
        $text = strtolower(strip_tags($html));
        $totalWords = max(1, str_word_count($text));

        $title = '';
        $metaDesc = '';
        $h1s = [];
        $h2s = [];
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);

        $t = $dom->getElementsByTagName('title');
        if ($t->length > 0)
            $title = strtolower(trim($t->item(0)->nodeValue));
        foreach ($dom->getElementsByTagName('meta') as $m) {
            if (strtolower($m->getAttribute('name')) === 'description')
                $metaDesc = strtolower(trim($m->getAttribute('content')));
        }
        foreach ($dom->getElementsByTagName('h1') as $h)
            $h1s[] = strtolower(trim($h->nodeValue));
        foreach ($dom->getElementsByTagName('h2') as $h)
            $h2s[] = strtolower(trim($h->nodeValue));

        $analysis = [];
        foreach ($topKeywords as $kw) {
            $word = $kw['word'];
            $count = $kw['count'];
            $density = round(($count / $totalWords) * 100, 2);
            $inTitle = strpos($title, $word) !== false;
            $inMeta = strpos($metaDesc, $word) !== false;
            $inH1 = !empty(array_filter($h1s, fn($h) => strpos($h, $word) !== false));
            $inH2 = !empty(array_filter($h2s, fn($h) => strpos($h, $word) !== false));

            if ($density < 0.5)
                $status = 'Under-used';
            elseif ($density <= 2.5)
                $status = 'Optimal';
            elseif ($density <= 4.0)
                $status = 'High';
            else
                $status = 'Stuffed';

            $analysis[] = [
                'keyword' => $word,
                'count' => $count,
                'density' => $density,
                'status' => $status,
                'in_title' => $inTitle,
                'in_meta' => $inMeta,
                'in_h1' => $inH1,
                'in_h2' => $inH2,
                'score' => ($inTitle ? 25 : 0) + ($inMeta ? 25 : 0) + ($inH1 ? 30 : 0) + ($inH2 ? 20 : 0),
            ];
        }
        usort($analysis, fn($a, $b) => $b['density'] <=> $a['density']);
        return $analysis;
    }

    // ═══════════════════════════════════════════════════════════════════
    //  FEATURE 3 — MOBILE RESPONSIVENESS CHECK
    // ═══════════════════════════════════════════════════════════════════
    private function checkMobileResponsiveness($html, $url)
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        $checks = [];
        $score = 0;
        $maxScore = 0;

        // 1. Viewport
        $maxScore += 20;
        $viewport = '';
        foreach ($dom->getElementsByTagName('meta') as $m) {
            if (strtolower($m->getAttribute('name')) === 'viewport')
                $viewport = $m->getAttribute('content');
        }
        $vOk = strpos($viewport, 'width=device-width') !== false;
        $checks[] = ['label' => 'Viewport Meta Tag', 'status' => $vOk ? 'pass' : 'fail', 'detail' => $vOk ? $viewport : 'Missing or incorrect viewport meta tag'];
        if ($vOk)
            $score += 20;

        // 2. Media queries
        $maxScore += 15;
        $hasMQ = (bool) preg_match('/@media\s*\(.*?max-width/is', $html);
        $checks[] = ['label' => 'CSS Media Queries', 'status' => $hasMQ ? 'pass' : 'warn', 'detail' => $hasMQ ? 'Responsive media queries found' : 'No max-width media queries detected'];
        if ($hasMQ)
            $score += 15;

        // 3. Touch icons
        $maxScore += 10;
        $hasTI = false;
        foreach ($dom->getElementsByTagName('link') as $l)
            if (stripos($l->getAttribute('rel'), 'apple-touch-icon') !== false) {
                $hasTI = true;
                break;
            }
        $checks[] = ['label' => 'Apple Touch Icon', 'status' => $hasTI ? 'pass' : 'warn', 'detail' => $hasTI ? 'Touch icon present' : 'No apple-touch-icon found'];
        if ($hasTI)
            $score += 10;

        // 4. Fixed tables
        $maxScore += 15;
        $fixedT = 0;
        foreach ($dom->getElementsByTagName('table') as $tbl) {
            $w = $tbl->getAttribute('width');
            if ($w && is_numeric($w) && (int) $w > 600)
                $fixedT++;
        }
        $checks[] = ['label' => 'Fixed-Width Tables', 'status' => $fixedT === 0 ? 'pass' : 'fail', 'detail' => $fixedT === 0 ? 'No problematic fixed-width tables' : "{$fixedT} table(s) with fixed width > 600px"];
        if ($fixedT === 0)
            $score += 15;

        // 5. Font size
        $maxScore += 10;
        $smallFont = preg_match('/font-size\s*:\s*([0-9]+)px/i', $html, $fm) && isset($fm[1]) && (int) $fm[1] < 14;
        $checks[] = ['label' => 'Font Size', 'status' => !$smallFont ? 'pass' : 'warn', 'detail' => !$smallFont ? 'Font sizes appear readable' : 'Very small font sizes detected (< 14px)'];
        if (!$smallFont)
            $score += 10;

        // 6. Lazy loading
        $maxScore += 10;
        $lazyC = 0;
        $totalI = $dom->getElementsByTagName('img')->length;
        foreach ($dom->getElementsByTagName('img') as $img)
            if (strtolower($img->getAttribute('loading')) === 'lazy')
                $lazyC++;
        $lazyOk = $totalI === 0 || $lazyC > 0;
        $checks[] = ['label' => 'Lazy Loading Images', 'status' => $lazyOk ? 'pass' : 'warn', 'detail' => $lazyOk ? "{$lazyC}/{$totalI} images use lazy loading" : 'No lazy-loaded images found'];
        if ($lazyOk)
            $score += 10;

        // 7. Wide images
        $maxScore += 10;
        $wideI = 0;
        foreach ($dom->getElementsByTagName('img') as $img) {
            $w = $img->getAttribute('width');
            if ($w && is_numeric($w) && (int) $w > 800)
                $wideI++;
        }
        $checks[] = ['label' => 'Fixed-Width Images', 'status' => $wideI === 0 ? 'pass' : 'warn', 'detail' => $wideI === 0 ? 'No overly wide images' : "{$wideI} image(s) wider than 800px"];
        if ($wideI === 0)
            $score += 10;

        // 8. AMP
        $maxScore += 10;
        $hasAmp = false;
        foreach ($dom->getElementsByTagName('link') as $l)
            if ($l->getAttribute('rel') === 'amphtml') {
                $hasAmp = true;
                break;
            }
        $checks[] = ['label' => 'AMP Version', 'status' => $hasAmp ? 'pass' : 'info', 'detail' => $hasAmp ? 'AMP version found' : 'No AMP version detected'];
        if ($hasAmp)
            $score += 10;

        $ms = $maxScore > 0 ? round(($score / $maxScore) * 100) : 0;
        return [
            'score' => $ms,
            'label' => $ms >= 80 ? 'Mobile Friendly' : ($ms >= 50 ? 'Needs Improvement' : 'Not Mobile Friendly'),
            'checks' => $checks,
        ];
    }

    // ═══════════════════════════════════════════════════════════════════
    //  FEATURE 4 — BACKLINK / OUTBOUND LINK ANALYSIS
    // ═══════════════════════════════════════════════════════════════════
    private function analyzeBacklinks($html, $url)
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        $host = parse_url($url, PHP_URL_HOST);

        $externalLinks = [];
        $doFollowCount = 0;
        $noFollowCount = 0;
        $domainMap = [];

        foreach ($dom->getElementsByTagName('a') as $a) {
            $href = trim($a->getAttribute('href'));
            if (!$href)
                continue;
            $normalized = $this->normalizeUrl($href, $url);
            if (!$normalized)
                continue;
            $hrefHost = parse_url($normalized, PHP_URL_HOST);
            if ($hrefHost === $host || !$hrefHost)
                continue;

            $rel = strtolower($a->getAttribute('rel'));
            $nf = stripos($rel, 'nofollow') !== false;
            $anchor = trim($a->nodeValue) ?: '(no text)';
            if ($nf)
                $noFollowCount++;
            else
                $doFollowCount++;
            $domainMap[$hrefHost] = ($domainMap[$hrefHost] ?? 0) + 1;
            if (count($externalLinks) < 30) {
                $externalLinks[] = ['url' => $normalized, 'domain' => $hrefHost, 'anchor' => mb_substr($anchor, 0, 60), 'nofollow' => $nf, 'status' => $this->getStatusCode($normalized)];
            }
        }
        arsort($domainMap);
        return [
            'total_external' => count($externalLinks),
            'dofollow_count' => $doFollowCount,
            'nofollow_count' => $noFollowCount,
            'unique_domains' => count($domainMap),
            'top_domains' => array_slice($domainMap, 0, 10, true),
            'external_links' => $externalLinks,
        ];
    }

    // ═══════════════════════════════════════════════════════════════════
    //  FEATURE 5 — BROKEN LINK DETAILS (accurate, deduplicated)
    // ═══════════════════════════════════════════════════════════════════
    private function getBrokenLinkDetails($html, $url)
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        $host = parse_url($url, PHP_URL_HOST);

        $broken = [];
        $healthy = [];
        $checked = [];
        $limit = 80;

        foreach ($dom->getElementsByTagName('a') as $a) {
            if (count($checked) >= $limit)
                break;

            $href = trim($a->getAttribute('href'));
            if (
                !$href ||
                strpos($href, '#') === 0 ||
                strpos($href, 'javascript:') === 0 ||
                strpos($href, 'mailto:') === 0 ||
                strpos($href, 'tel:') === 0 ||
                strpos($href, 'data:') === 0
            )
                continue;

            $normalized = $this->normalizeUrl($href, $url);
            if (!$normalized)
                continue;
            $cleanNorm = $this->cleanUrl($normalized);

            // Deduplicate by cleaned URL
            if (isset($checked[$cleanNorm]))
                continue;
            $checked[$cleanNorm] = true;

            $status = $this->getStatusCode($cleanNorm);
            $anchor = mb_substr(trim($a->nodeValue) ?: $cleanNorm, 0, 60);
            $isExt = parse_url($cleanNorm, PHP_URL_HOST) !== $host;

            $entry = ['url' => $cleanNorm, 'anchor' => $anchor, 'status' => $status, 'type' => $isExt ? 'external' : 'internal'];

            if (is_numeric($status) && ($status < 200 || $status >= 400)) {
                $broken[] = $entry;
            } else {
                $healthy[] = $entry;
            }
        }

        return [
            'broken' => $broken,
            'healthy' => array_slice($healthy, 0, 20),
            'broken_count' => count($broken),
            'healthy_count' => count($healthy),
            'total_checked' => count($checked),
        ];
    }

    // ═══════════════════════════════════════════════════════════════════
    //  FEATURE 6 — SEO HEALTH TREND
    // ═══════════════════════════════════════════════════════════════════
    private function storeSeoHealthTrend($url, $score)
    {
        $domain = parse_url($url, PHP_URL_HOST);
        $key = 'seo_trend_' . preg_replace('/[^a-z0-9]/', '_', $domain);
        $trend = session()->get($key) ?? [];
        $trend[] = ['date' => date('Y-m-d H:i'), 'score' => (int) $score];
        if (count($trend) > 20)
            $trend = array_slice($trend, -20);
        session()->set($key, $trend);
    }

    private function getSeoHealthTrend($url)
    {
        $domain = parse_url($url, PHP_URL_HOST);
        $key = 'seo_trend_' . preg_replace('/[^a-z0-9]/', '_', $domain);
        return session()->get($key) ?? [];
    }

    // ═══════════════════════════════════════════════════════════════════
    //  FEATURE 7 — COMPETITOR COMPARISON (AI-powered)
    // ═══════════════════════════════════════════════════════════════════
    private function getCompetitorComparison($seoData, $url)
    {
        $domain = parse_url($url, PHP_URL_HOST);
        $prompt = "You are an SEO industry benchmark expert. Based on the website domain '{$domain}' and its SEO metrics, provide realistic industry-average benchmark comparison.

WEBSITE METRICS:
- SEO Score: {$seoData['seo_score']}/100
- Word Count: {$seoData['word_count']}
- Page Speed Score (Mobile): " . ($seoData['pagespeed_score_mobile'] ?? $seoData['pagespeed_score']) . "/100
- Internal Links: {$seoData['internal_links']}
- External Links: {$seoData['external_links']}
- Missing Alt Tags: {$seoData['missing_alt']}
- Readability: {$seoData['readability']}

Return ONLY a JSON object (no markdown) with this exact structure:
{
  \"industry\": \"detected industry name\",
  \"metrics\": [
    {\"name\": \"SEO Score\", \"yours\": {$seoData['seo_score']}, \"industry_avg\": 65, \"top_sites\": 88, \"unit\": \"/100\"},
    {\"name\": \"Word Count\", \"yours\": {$seoData['word_count']}, \"industry_avg\": 1200, \"top_sites\": 2200, \"unit\": \" words\"},
    {\"name\": \"Page Speed\", \"yours\": " . ($seoData['pagespeed_score_mobile'] ?? $seoData['pagespeed_score']) . ", \"industry_avg\": 58, \"top_sites\": 82, \"unit\": \"/100\"},
    {\"name\": \"Internal Links\", \"yours\": {$seoData['internal_links']}, \"industry_avg\": 45, \"top_sites\": 120, \"unit\": \"\"},
    {\"name\": \"Readability\", \"yours\": \"{$seoData['readability']}\", \"industry_avg\": \"Standard\", \"top_sites\": \"Easy\", \"unit\": \"\"}
  ],
  \"overall_position\": \"Above Average|Average|Below Average\",
  \"key_insight\": \"One sentence insight about how this site compares\"
}";

        $response = $this->callOpenAI($prompt, 600);
        if (!$response)
            return $this->fallbackCompetitorData($seoData);

        $clean = preg_replace('/^```(?:json)?\s*/i', '', trim($response));
        $clean = preg_replace('/\s*```$/', '', $clean);
        $json = json_decode($clean, true);

        return (json_last_error() === JSON_ERROR_NONE && isset($json['metrics']))
            ? $json
            : $this->fallbackCompetitorData($seoData);
    }

    private function fallbackCompetitorData($seoData)
    {
        return [
            'industry' => 'General Web',
            'overall_position' => $seoData['seo_score'] >= 70 ? 'Above Average' : ($seoData['seo_score'] >= 50 ? 'Average' : 'Below Average'),
            'key_insight' => 'Connect OpenAI to get AI-powered competitor benchmarks.',
            'metrics' => [
                ['name' => 'SEO Score', 'yours' => $seoData['seo_score'], 'industry_avg' => 65, 'top_sites' => 88, 'unit' => '/100'],
                ['name' => 'Word Count', 'yours' => $seoData['word_count'], 'industry_avg' => 1200, 'top_sites' => 2200, 'unit' => ' words'],
                ['name' => 'Page Speed', 'yours' => $seoData['pagespeed_score'] ?? 0, 'industry_avg' => 58, 'top_sites' => 82, 'unit' => '/100'],
                ['name' => 'Internal Links', 'yours' => $seoData['internal_links'], 'industry_avg' => 45, 'top_sites' => 120, 'unit' => ''],
            ],
        ];
    }

    // ═══════════════════════════════════════════════════════════════════
    //  OPENAI HELPER
    // ═══════════════════════════════════════════════════════════════════
    private function callOpenAI($prompt, $maxTokens = 800)
    {
        if (empty($this->openAiKey))
            return null;

        $payload = json_encode([
            'model' => 'gpt-4o',
            'max_tokens' => $maxTokens,
            'temperature' => 0.3,
            'messages' => [['role' => 'user', 'content' => $prompt]],
        ]);

        $ch = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->openAiKey,
            ],
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response)
            return null;
        $decoded = json_decode($response, true);
        return $decoded['choices'][0]['message']['content'] ?? null;
    }

    // ═══════════════════════════════════════════════════════════════════
    //  CRAWLING
    // ═══════════════════════════════════════════════════════════════════
    private function crawlInternalPages($baseUrl, $limit = 20)
    {
        $visited = [];
        $results = [];
        $queue = [];
        $baseUrl = $this->cleanUrl($baseUrl);
        $queue[] = $baseUrl;
        $host = parse_url($baseUrl, PHP_URL_HOST);

        while (!empty($queue) && count($visited) < $limit) {
            $current = array_shift($queue);
            $current = $this->cleanUrl($current);
            if (!$current || isset($visited[$current]))
                continue;

            $html = $this->fetchHTML($current);
            if (!$html) {
                $results[] = ['url' => $current, 'title' => 'Broken Page', 'meta_description' => '', 'canonical' => '', 'schema_data' => '', 'status_code' => $this->getStatusCode($current), 'word_count' => 0, 'h1_count' => 0];
                $visited[$current] = true;
                continue;
            }

            $visited[$current] = true;
            $seo = $this->extractSEO($html, $current);
            $seo['status_code'] = $this->getStatusCode($current);
            $seo['word_count'] = str_word_count(strtolower(strip_tags($html)));

            libxml_use_internal_errors(true);
            $dom = new \DOMDocument();
            $dom->loadHTML($html);
            for ($i = 1; $i <= 6; $i++)
                $seo["h{$i}_count"] = $dom->getElementsByTagName("h{$i}")->length;
            $seo['thin_content'] = $seo['word_count'] < 300 ? 'Yes' : 'No';
            $results[] = $seo;

            foreach ($dom->getElementsByTagName('a') as $a) {
                $href = trim($a->getAttribute('href'));
                if (
                    !$href ||
                    strpos($href, '#') === 0 ||
                    strpos($href, 'javascript:') === 0 ||
                    strpos($href, 'mailto:') === 0 ||
                    strpos($href, 'tel:') === 0
                )
                    continue;
                $href = $this->normalizeUrl($href, $current);
                if (!$href)
                    continue;
                $href = $this->cleanUrl($href);
                $hrefHost = parse_url($href, PHP_URL_HOST);
                if ($hrefHost === $host && !isset($visited[$href]) && !in_array($href, $queue)) {
                    $queue[] = $href;
                }
            }
        }
        return $results;
    }

    private function extractSEO($html, $url)
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        $title = '';
        $meta = '';
        $canonical = '';
        $schemaTypes = [];

        $t = $dom->getElementsByTagName('title');
        if ($t->length > 0)
            $title = trim($t->item(0)->nodeValue);
        foreach ($dom->getElementsByTagName('meta') as $m)
            if (strtolower($m->getAttribute('name')) === 'description')
                $meta = trim($m->getAttribute('content'));
        foreach ($dom->getElementsByTagName('link') as $l)
            if (strtolower($l->getAttribute('rel')) === 'canonical')
                $canonical = trim($l->getAttribute('href'));
        if (!$canonical)
            $canonical = 'Missing';

        $scripts = $xpath->query('//script[contains(@type,"ld+json")]');
        foreach ($scripts as $script) {
            $json = trim($script->nodeValue);
            $decoded = json_decode($json, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                if (isset($decoded['@type']))
                    $schemaTypes[] = is_array($decoded['@type']) ? implode(',', $decoded['@type']) : $decoded['@type'];
                if (isset($decoded['@graph']))
                    foreach ($decoded['@graph'] as $g)
                        if (isset($g['@type']))
                            $schemaTypes[] = $g['@type'];
            }
        }

        return [
            'url' => $url,
            'title' => $title,
            'meta_description' => $meta,
            'canonical' => $canonical,
            'schema_data' => empty($schemaTypes) ? 'Missing' : implode(',', array_unique($schemaTypes)),
            'schema_detected' => empty($schemaTypes) ? 'No' : 'Yes',
        ];
    }

    private function extractFullSEO($html, $url)
    {
        $data = $this->extractSEO($html, $url);

        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        $text = strtolower(strip_tags($html));

        $totalWords = str_word_count($text);
        $data['word_count'] = $totalWords;

        for ($i = 1; $i <= 6; $i++)
            $data["h{$i}_count"] = $dom->getElementsByTagName("h{$i}")->length;

        $headingStructure = [];
        for ($i = 1; $i <= 6; $i++) {
            $tags = $dom->getElementsByTagName("h{$i}");
            foreach ($tags as $idx => $tag) {
                if ($idx >= 3)
                    break;
                $headingStructure[] = ['level' => $i, 'text' => trim($tag->nodeValue)];
            }
        }
        $data['heading_structure'] = $headingStructure;

        // Title
        $data['title_length'] = mb_strlen($data['title']);
        if ($data['title_length'] === 0)
            $data['title_status'] = 'Missing';
        elseif ($data['title_length'] < 30)
            $data['title_status'] = 'Too Short';
        elseif ($data['title_length'] <= 60)
            $data['title_status'] = 'Optimal';
        else
            $data['title_status'] = 'Too Long';

        // Meta
        $data['meta_length'] = mb_strlen($data['meta_description']);
        if ($data['meta_length'] === 0)
            $data['meta_status'] = 'Missing';
        elseif ($data['meta_length'] < 70)
            $data['meta_status'] = 'Too Short';
        elseif ($data['meta_length'] <= 160)
            $data['meta_status'] = 'Optimal';
        else
            $data['meta_status'] = 'Too Long';

        $data['https'] = strpos($url, 'https://') === 0 ? 'Yes' : 'No';

        $parsed = parse_url($url);
        $base = $parsed['scheme'] . '://' . $parsed['host'];

        $data['robots_txt'] = $this->isValidUrl($base . '/robots.txt') ? 'Present' : 'Missing';
        $data['robots_blocked'] = $this->isBlockedByRobots($base . '/robots.txt', $url);

        $sitemapStatus = $this->parseSitemap($base . '/sitemap.xml', $url);
        $data['sitemap_xml'] = $sitemapStatus['exists'] ? 'Present' : 'Missing';
        $data['sitemap_url_count'] = $sitemapStatus['url_count'];
        $data['sitemap_contains_url'] = $sitemapStatus['contains_url'];
        $data['sitemap_type'] = $sitemapStatus['type'];

        // OG / Twitter
        $data['og_title'] = $this->getMetaProperty($dom, 'og:title');
        $data['og_description'] = $this->getMetaProperty($dom, 'og:description');
        $data['og_image'] = $this->getMetaProperty($dom, 'og:image');
        $data['og_url'] = $this->getMetaProperty($dom, 'og:url');
        $data['og_type'] = $this->getMetaProperty($dom, 'og:type');
        $data['twitter_card'] = $this->getMetaName($dom, 'twitter:card');
        $data['twitter_title'] = $this->getMetaName($dom, 'twitter:title');
        $data['twitter_description'] = $this->getMetaName($dom, 'twitter:description');
        $data['twitter_image'] = $this->getMetaName($dom, 'twitter:image');
        $data['social_preview_ready'] = ($data['og_title'] !== 'Missing' && $data['og_description'] !== 'Missing' && $data['og_image'] !== 'Missing') ? 'Yes' : 'No';

        $robotsMeta = $this->getMetaName($dom, 'robots');
        $data['robots_meta'] = $robotsMeta !== 'Missing' ? $robotsMeta : 'index, follow';
        $data['has_noindex'] = stripos($data['robots_meta'], 'noindex') !== false ? 'Yes' : 'No';
        $data['has_nofollow'] = stripos($data['robots_meta'], 'nofollow') !== false ? 'Yes' : 'No';
        $data['viewport'] = $this->getMetaName($dom, 'viewport') !== 'Missing' ? 'Present' : 'Missing';

        $data['favicon'] = 'Missing';
        foreach ($dom->getElementsByTagName('link') as $l)
            if (stripos($l->getAttribute('rel'), 'icon') !== false) {
                $data['favicon'] = 'Present';
                break;
            }

        $htmlTag = $dom->getElementsByTagName('html')->item(0);
        $data['html_lang'] = $htmlTag ? ($htmlTag->getAttribute('lang') ?: 'Not Set') : 'Not Set';

        $hreflangs = [];
        foreach ($dom->getElementsByTagName('link') as $l)
            if ($l->getAttribute('rel') === 'alternate' && $l->getAttribute('hreflang'))
                $hreflangs[] = $l->getAttribute('hreflang');
        $data['hreflang'] = empty($hreflangs) ? 'Not Set' : implode(', ', $hreflangs);
        $data['hreflang_count'] = count($hreflangs);

        // Analytics
        $data['analytics'] = 'Missing';
        $data['analytics_type'] = 'None';
        foreach ($dom->getElementsByTagName('script') as $script) {
            $src = $script->getAttribute('src');
            $content = $script->nodeValue;
            if (stripos($src, 'googletagmanager') !== false || stripos($content, 'gtag(') !== false || stripos($content, 'GTM-') !== false) {
                $data['analytics'] = 'Present';
                $data['analytics_type'] = 'Google Tag Manager';
                break;
            }
            if (stripos($src, 'google-analytics') !== false || stripos($content, 'ga(') !== false) {
                $data['analytics'] = 'Present';
                $data['analytics_type'] = 'Google Analytics';
                break;
            }
            if (stripos($src, 'clarity') !== false) {
                $data['analytics'] = 'Present';
                $data['analytics_type'] = 'Microsoft Clarity';
                break;
            }
            if (stripos($src, 'hotjar') !== false) {
                $data['analytics'] = 'Present';
                $data['analytics_type'] = 'Hotjar';
                break;
            }
        }

        // Images
        $images = $dom->getElementsByTagName('img');
        $missingAlt = 0;
        $lazyCount = 0;
        $modernFmt = 0;
        $brokenImages = 0;
        foreach ($images as $img) {
            if (!$img->getAttribute('alt'))
                $missingAlt++;
            if (strtolower($img->getAttribute('loading')) === 'lazy')
                $lazyCount++;
            if (preg_match('/\.(webp|avif)/i', $img->getAttribute('src')))
                $modernFmt++;
            if ($brokenImages < 10 && $img->getAttribute('src')) {
                $imgUrl = $this->normalizeUrl(trim($img->getAttribute('src')), $url);
                if ($imgUrl && !$this->isValidUrl($imgUrl))
                    $brokenImages++;
            }
        }
        $data['image_count'] = $images->length;
        $data['image_text_ratio'] = $totalWords > 0 ? round($data['image_count'] / $totalWords, 3) : 0;
        $data['missing_alt'] = $missingAlt;
        $data['lazy_loading'] = $lazyCount > 0 ? "Yes ({$lazyCount} imgs)" : 'No';
        $data['modern_image_formats'] = $modernFmt > 0 ? "Yes ({$modernFmt} WebP/AVIF)" : 'No';
        $data['broken_images'] = $brokenImages;

        // ── ACCURATE INTERNAL / EXTERNAL / BROKEN LINK COUNT ──────────
        $internalUrls = [];  // unique internal navigable links (deduped by cleaned URL)
        $externalUrls = [];  // unique external navigable links
        $anchorTexts = [];
        $nofollowExt = 0;
        $host = parse_url($url, PHP_URL_HOST);

        foreach ($dom->getElementsByTagName('a') as $a) {
            $href = trim($a->getAttribute('href'));
            if (!$href)
                continue;

            // Skip non-navigable schemes
            if (
                strpos($href, '#') === 0 ||
                strpos($href, 'javascript:') === 0 ||
                strpos($href, 'mailto:') === 0 ||
                strpos($href, 'tel:') === 0 ||
                strpos($href, 'data:') === 0
            )
                continue;

            $anchor = trim($a->nodeValue);
            if ($anchor)
                $anchorTexts[] = $anchor;

            $rel = strtolower($a->getAttribute('rel'));
            $hrefN = $this->normalizeUrl($href, $url);
            if (!$hrefN)
                continue;

            $hrefHost = parse_url($hrefN, PHP_URL_HOST);
            $cleanHref = $this->cleanUrl($hrefN);

            if (!$hrefHost)
                continue; // skip malformed

            if ($hrefHost === $host) {
                $internalUrls[$cleanHref] = true;
            } else {
                $externalUrls[$cleanHref] = true;
                if (stripos($rel, 'nofollow') !== false)
                    $nofollowExt++;
            }
        }

        $data['internal_links'] = count($internalUrls);
        $data['external_links'] = count($externalUrls);
        $data['broken_links'] = 0; // Updated after getBrokenLinkDetails
        $data['nofollow_external'] = $nofollowExt;
        $data['anchor_text_analysis'] = !empty($anchorTexts)
            ? implode(', ', array_slice(array_unique($anchorTexts), 0, 20))
            : 'No Anchor Text';

        $genericAnchors = ['click here', 'here', 'read more', 'learn more', 'this', 'link', 'more'];
        $genericCount = 0;
        foreach ($anchorTexts as $at)
            if (in_array(strtolower(trim($at)), $genericAnchors))
                $genericCount++;
        $data['generic_anchor_count'] = $genericCount;

        $path = parse_url($url, PHP_URL_PATH);
        $data['link_depth'] = substr_count(trim($path, '/'), '/');
        $data['status_code'] = $this->getStatusCode($url);

        $redirect = $this->getRedirectInfo($url);
        $data['redirect_status'] = $redirect['status'];
        $data['redirect_url'] = $redirect['location'];
        $data['redirect'] = $redirect['status'];

        $data['duplicate_url'] = (substr_count($url, '//') > 1) ? 'Possible' : 'No';
        $data['orphan_page'] = 'Need Full Site Crawl';
        $data['crawl_errors'] = 'No';
        $data['mixed_content'] = $this->detectMixedContent($html, $url);

        // CSS / JS sizing
        $cssSize = 0;
        $jsSize = 0;
        $renderBlocking = 0;
        foreach ($dom->getElementsByTagName('link') as $l) {
            if (strtolower($l->getAttribute('rel')) === 'stylesheet') {
                $cssUrl = $this->normalizeUrl($l->getAttribute('href'), $url);
                if ($cssUrl) {
                    $c = @file_get_contents($cssUrl, false, stream_context_create(['http' => ['timeout' => 3, 'header' => 'User-Agent: SEO-Crawler'], 'ssl' => ['verify_peer' => false]]));
                    if ($c) {
                        $cssSize += strlen($c);
                        $renderBlocking++;
                    }
                }
            }
        }
        foreach ($dom->getElementsByTagName('script') as $s) {
            $src = $s->getAttribute('src');
            if ($src && !$s->getAttribute('defer') && !$s->getAttribute('async'))
                $renderBlocking++;
            if ($src) {
                $jsUrl = $this->normalizeUrl($src, $url);
                if ($jsUrl) {
                    $c = @file_get_contents($jsUrl, false, stream_context_create(['http' => ['timeout' => 3, 'header' => 'User-Agent: SEO-Crawler'], 'ssl' => ['verify_peer' => false]]));
                    if ($c)
                        $jsSize += strlen($c);
                }
            }
        }
        $data['css_size'] = $cssSize > 0 ? round($cssSize / 1024, 1) . ' KB' : 'N/A';
        $data['js_size'] = $jsSize > 0 ? round($jsSize / 1024, 1) . ' KB' : 'N/A';
        $data['render_blocking'] = $renderBlocking > 0 ? "{$renderBlocking} resource(s)" : 'None';
        $data['html_size'] = round(strlen($html) / 1024, 1) . ' KB';

        $textLen = strlen(strip_tags($html));
        $htmlLen = strlen($html);
        $data['content_html_ratio'] = $htmlLen > 0 ? round(($textLen / $htmlLen) * 100, 1) . '%' : '0%';
        $data['response_time'] = $this->getResponseTime($url);

        // Keyword metrics
        $keywords = explode(' ', strtolower($data['title']));
        $presence = 0;
        $densityCount = 0;
        foreach ($keywords as $kw) {
            if (!$kw)
                continue;
            if (strpos($text, $kw) !== false)
                $presence++;
            $densityCount += substr_count($text, $kw);
        }
        $data['keyword_presence'] = $presence;
        $data['keyword_density'] = $totalWords > 0 ? round(($densityCount / $totalWords) * 100, 2) : 0;
        $data['top_keywords'] = $this->getTopKeywords($html, 15);

        $fleschData = $this->fleschKincaid($text);
        $data['readability'] = $fleschData['label'];
        $data['flesch_score'] = $fleschData['score'];
        $data['avg_sentence_len'] = $fleschData['avg_sentence_len'];
        $data['duplicate_content'] = substr_count($text, substr($text, 0, 100)) > 1 ? 'Yes' : 'No';
        $data['thin_content'] = $totalWords < 300 ? 'Yes' : 'No';

        $sslInfo = $this->getSSLInfo($url);
        $data['ssl_issuer'] = $sslInfo['issuer'];
        $data['ssl_expiry'] = $sslInfo['expiry'];
        $data['ssl_days_left'] = $sslInfo['days_left'];
        $data['ssl_valid'] = $sslInfo['valid'];

        $rt = $data['response_time'];
        $data['server_response_time'] = $rt . ' sec';
        $data['hosting_performance'] = $rt <= 1 ? 'Excellent' : ($rt <= 3 ? 'Good' : ($rt <= 5 ? 'Average' : 'Poor'));

        // Estimates — will be OVERWRITTEN if PageSpeed API key is set
        $data['pagespeed_score'] = $this->estimatePagespeed($rt, $data);
        $data['pagespeed_score_mobile'] = 'N/A';
        $data['pagespeed_score_desktop'] = 'N/A';
        $data['pagespeed_source'] = 'Estimated';
        $data['fcp'] = $rt <= 1 ? round($rt * 1.2, 2) . 's' : round($rt * 0.9, 2) . 's';
        $data['lcp'] = round($rt * 2.1, 2) . 's';
        $data['cls'] = ($missingAlt > 3) ? '0.12' : '0.05';
        $data['tbt'] = ($renderBlocking > 3) ? '320ms' : ($renderBlocking > 0 ? '180ms' : '50ms');
        $data['speed_index'] = 'N/A';
        $data['tti'] = 'N/A';
        $data['pagespeed_opportunities'] = [];

        // CDN / server
        $cdn = 'Not Detected';
        $headers = @get_headers($url, 1);
        if ($headers) {
            $headerText = strtolower(json_encode($headers));
            if (strpos($headerText, 'cloudflare') !== false || strpos($headerText, 'cf-ray') !== false)
                $cdn = 'Cloudflare';
            elseif (strpos($headerText, 'cloudfront') !== false)
                $cdn = 'AWS CloudFront';
            elseif (strpos($headerText, 'fastly') !== false)
                $cdn = 'Fastly';
            elseif (strpos($headerText, 'akamai') !== false)
                $cdn = 'Akamai';
            elseif (strpos($headerText, 'bunnycdn') !== false)
                $cdn = 'BunnyCDN';
            elseif (strpos($headerText, 'x-cache') !== false)
                $cdn = 'Cache Layer Detected';
            $rawHeaders = array_change_key_case($headers, CASE_LOWER);
            $server = $rawHeaders['server'] ?? 'Unknown';
            $data['server_tech'] = is_array($server) ? implode(', ', $server) : $server;
        } else {
            $data['server_tech'] = 'Unknown';
        }
        $data['cdn_detection'] = $cdn;
        $data['cdn'] = $cdn;

        $scoreBreakdown = $this->calculateWeightedScore($data);
        $data['seo_score'] = $scoreBreakdown['total'];
        $data['score_onpage'] = $scoreBreakdown['onpage'];
        $data['score_technical'] = $scoreBreakdown['technical'];
        $data['score_performance'] = $scoreBreakdown['performance'];
        $data['score_social'] = $scoreBreakdown['social'];
        $data['score_accessibility'] = $scoreBreakdown['accessibility'];
        $data['issues'] = $this->buildIssueList($data);

        return $data;
    }

    private function calculateWeightedScore($data)
    {
        // On-Page (max 30)
        $op = 0;
        if (!empty($data['title']) && ($data['title_status'] ?? '') === 'Optimal')
            $op += 8;
        elseif (!empty($data['title']))
            $op += 4;
        if (!empty($data['meta_description']) && ($data['meta_status'] ?? '') === 'Optimal')
            $op += 7;
        elseif (!empty($data['meta_description']))
            $op += 3;
        if (($data['canonical'] ?? 'Missing') !== 'Missing')
            $op += 5;
        if (($data['h1_count'] ?? 0) === 1)
            $op += 5;
        if (($data['word_count'] ?? 0) >= 300)
            $op += 3;
        if (($data['keyword_density'] ?? 0) >= 1 && ($data['keyword_density'] ?? 0) <= 3)
            $op += 2;

        // Technical (max 25)
        $tech = 0;
        if (($data['https'] ?? 'No') === 'Yes')
            $tech += 6;
        if (($data['robots_txt'] ?? 'Missing') === 'Present')
            $tech += 4;
        if (($data['sitemap_xml'] ?? 'Missing') === 'Present')
            $tech += 4;
        if (($data['schema_detected'] ?? 'No') === 'Yes')
            $tech += 5;
        if (($data['favicon'] ?? 'Missing') === 'Present')
            $tech += 2;
        if (($data['viewport'] ?? 'Missing') === 'Present')
            $tech += 2;
        if (($data['has_noindex'] ?? 'No') === 'No')
            $tech += 2;

        // Performance (max 20) — uses REAL pagespeed if available
        $perf = 0;
        $psScore = is_numeric($data['pagespeed_score_mobile'] ?? null)
            ? (int) $data['pagespeed_score_mobile']
            : (int) ($data['pagespeed_score'] ?? 0);

        if ($psScore >= 90)
            $perf += 10;
        elseif ($psScore >= 75)
            $perf += 7;
        elseif ($psScore >= 50)
            $perf += 4;
        else
            $perf += 1;

        $rt = (float) ($data['response_time'] ?? 5);
        if ($rt <= 1)
            $perf += 5;
        elseif ($rt <= 2)
            $perf += 3;
        elseif ($rt <= 3)
            $perf += 1;

        if (($data['cdn_detection'] ?? 'Not Detected') !== 'Not Detected')
            $perf += 3;
        if (($data['broken_links'] ?? 0) === 0)
            $perf += 2;

        // Social (max 15)
        $social = 0;
        if (($data['og_title'] ?? 'Missing') !== 'Missing')
            $social += 4;
        if (($data['og_description'] ?? 'Missing') !== 'Missing')
            $social += 3;
        if (($data['og_image'] ?? 'Missing') !== 'Missing')
            $social += 3;
        if (($data['twitter_card'] ?? 'Missing') !== 'Missing')
            $social += 3;
        if (($data['twitter_image'] ?? 'Missing') !== 'Missing')
            $social += 2;

        // Accessibility (max 10)
        $access = 0;
        if (($data['missing_alt'] ?? 1) === 0)
            $access += 4;
        elseif (($data['missing_alt'] ?? 1) <= 2)
            $access += 2;
        if (($data['html_lang'] ?? 'Not Set') !== 'Not Set')
            $access += 3;
        if (($data['favicon'] ?? 'Missing') === 'Present')
            $access += 2;
        if (($data['analytics'] ?? 'Missing') === 'Present')
            $access += 1;

        return [
            'total' => min(100, $op + $tech + $perf + $social + $access),
            'onpage' => min(30, $op),
            'technical' => min(25, $tech),
            'performance' => min(20, $perf),
            'social' => min(15, $social),
            'accessibility' => min(10, $access),
        ];
    }

    private function buildIssueList($data)
    {
        $issues = [];
        if (empty($data['title']))
            $issues[] = ['level' => 'critical', 'msg' => 'Page title is missing — critical for SEO rankings.'];
        if (($data['https'] ?? 'No') === 'No')
            $issues[] = ['level' => 'critical', 'msg' => 'Site is not served over HTTPS — browsers show security warning.'];
        if (($data['has_noindex'] ?? 'No') === 'Yes')
            $issues[] = ['level' => 'critical', 'msg' => 'Robots meta has "noindex" — page is excluded from search engines!'];
        if (($data['canonical'] ?? 'Missing') === 'Missing')
            $issues[] = ['level' => 'critical', 'msg' => 'No canonical URL tag — risk of duplicate content penalty.'];
        if (($data['broken_links'] ?? 0) > 5)
            $issues[] = ['level' => 'critical', 'msg' => $data['broken_links'] . ' broken links found — fix to avoid crawl errors.'];
        if (($data['h1_count'] ?? 0) === 0)
            $issues[] = ['level' => 'critical', 'msg' => 'No H1 heading found — every page needs exactly one H1.'];
        if (($data['title_status'] ?? '') === 'Too Long')
            $issues[] = ['level' => 'warning', 'msg' => 'Title tag is too long (' . $data['title_length'] . ' chars). Keep it under 60 chars.'];
        if (($data['title_status'] ?? '') === 'Too Short')
            $issues[] = ['level' => 'warning', 'msg' => 'Title tag is too short (' . $data['title_length'] . ' chars). Aim for 50–60 chars.'];
        if (($data['meta_status'] ?? '') === 'Too Long')
            $issues[] = ['level' => 'warning', 'msg' => 'Meta description too long (' . $data['meta_length'] . ' chars). Keep under 160 chars.'];
        if (($data['meta_status'] ?? '') === 'Too Short')
            $issues[] = ['level' => 'warning', 'msg' => 'Meta description too short (' . $data['meta_length'] . ' chars). Aim for 130–160 chars.'];
        if (($data['h1_count'] ?? 0) > 1)
            $issues[] = ['level' => 'warning', 'msg' => 'Multiple H1 tags found (' . $data['h1_count'] . '). Use only one H1 per page.'];
        if (($data['missing_alt'] ?? 0) > 0)
            $issues[] = ['level' => 'warning', 'msg' => $data['missing_alt'] . ' image(s) missing alt text — add descriptive alt attributes.'];
        if (($data['thin_content'] ?? 'No') === 'Yes')
            $issues[] = ['level' => 'warning', 'msg' => 'Thin content detected (' . $data['word_count'] . ' words). Aim for 300+ words.'];
        if (($data['schema_detected'] ?? 'No') === 'No')
            $issues[] = ['level' => 'info', 'msg' => 'No structured data (Schema.org) detected — add JSON-LD schema for rich results.'];
        if (($data['cdn_detection'] ?? 'Not Detected') === 'Not Detected')
            $issues[] = ['level' => 'info', 'msg' => 'No CDN detected — consider using Cloudflare or AWS CloudFront for better performance.'];
        if (($data['analytics'] ?? 'Missing') === 'Missing')
            $issues[] = ['level' => 'info', 'msg' => 'No analytics tracking detected — install Google Analytics or similar.'];

        // PageSpeed-specific issues
        $psScore = is_numeric($data['pagespeed_score_mobile'] ?? null) ? (int) $data['pagespeed_score_mobile'] : (int) ($data['pagespeed_score'] ?? 0);
        if ($psScore > 0 && $psScore < 50)
            $issues[] = ['level' => 'critical', 'msg' => "PageSpeed score is critically low ({$psScore}/100). Optimize performance urgently."];
        elseif ($psScore > 0 && $psScore < 75)
            $issues[] = ['level' => 'warning', 'msg' => "PageSpeed score needs improvement ({$psScore}/100). Check Core Web Vitals."];

        return $issues;
    }

    private function detectDuplicateMeta($pages)
    {
        $titles = [];
        $metas = [];
        $dupTitles = [];
        $dupMetas = [];
        foreach ($pages as $page) {
            $t = $page['title'] ?? '';
            $m = $page['meta_description'] ?? '';
            if ($t) {
                if (isset($titles[$t]))
                    $dupTitles[] = $page['url'];
                else
                    $titles[$t] = $page['url'];
            }
            if ($m) {
                if (isset($metas[$m]))
                    $dupMetas[] = $page['url'];
                else
                    $metas[$m] = $page['url'];
            }
        }
        return ['duplicate_titles' => count($dupTitles), 'duplicate_metas' => count($dupMetas), 'dup_title_urls' => $dupTitles, 'dup_meta_urls' => $dupMetas];
    }

    private function isBlockedByRobots($robotsUrl, $pageUrl)
    {
        $content = @file_get_contents($robotsUrl, false, stream_context_create(['http' => ['timeout' => 5, 'header' => 'User-Agent: SEO-Crawler'], 'ssl' => ['verify_peer' => false]]));
        if (!$content)
            return 'Unknown';
        $path = parse_url($pageUrl, PHP_URL_PATH) ?: '/';
        $active = false;
        $blocked = false;
        foreach (explode("\n", $content) as $line) {
            $line = trim($line);
            if (stripos($line, 'User-agent: *') !== false)
                $active = true;
            if ($active && stripos($line, 'Disallow:') === 0) {
                $rule = trim(substr($line, 9));
                if ($rule && strpos($path, $rule) === 0)
                    $blocked = true;
            }
        }
        return $blocked ? 'Blocked' : 'Allowed';
    }

    private function parseSitemap($sitemapUrl, $pageUrl)
    {
        $result = ['exists' => false, 'url_count' => 0, 'contains_url' => 'No', 'type' => 'None'];
        $base = dirname($sitemapUrl);
        $tryUrls = [$sitemapUrl, $base . '/sitemap_index.xml', $base . '/sitemap-index.xml', $base . '/sitemaps/sitemap.xml'];

        $robotsContent = @file_get_contents($base . '/robots.txt', false, stream_context_create(['http' => ['timeout' => 5, 'header' => 'User-Agent: SEO-Crawler'], 'ssl' => ['verify_peer' => false]]));
        if ($robotsContent && preg_match('/^Sitemap:\s*(https?:\/\/\S+)/im', $robotsContent, $sm))
            array_unshift($tryUrls, trim($sm[1]));

        $content = null;
        foreach (array_unique($tryUrls) as $tryUrl) {
            $content = @file_get_contents($tryUrl, false, stream_context_create(['http' => ['timeout' => 5, 'header' => 'User-Agent: SEO-Crawler'], 'ssl' => ['verify_peer' => false]]));
            if ($content)
                break;
        }
        if (!$content)
            return $result;
        $result['exists'] = true;
        if (stripos($content, '<sitemapindex') !== false) {
            $result['type'] = 'Sitemap Index';
            preg_match_all('/<sitemap>/i', $content, $m);
            $result['url_count'] = count($m[0]);
        } else {
            $result['type'] = 'URL Sitemap';
            preg_match_all('/<url>/i', $content, $m);
            $result['url_count'] = count($m[0]);
        }
        $result['contains_url'] = (stripos($content, rtrim($pageUrl, '/')) !== false) ? 'Yes' : 'No';
        return $result;
    }

    private function getSSLInfo($url)
    {
        $result = ['issuer' => 'N/A', 'expiry' => 'N/A', 'days_left' => 'N/A', 'valid' => 'Unknown'];
        if (strpos($url, 'https://') !== 0)
            return $result;
        $host = parse_url($url, PHP_URL_HOST);
        $ctx = stream_context_create(['ssl' => ['capture_peer_cert' => true, 'verify_peer' => false, 'verify_peer_name' => false]]);
        $sock = @stream_socket_client("ssl://{$host}:443", $errno, $errstr, 5, STREAM_CLIENT_CONNECT, $ctx);
        if (!$sock)
            return $result;
        $params = stream_context_get_params($sock);
        $cert = $params['options']['ssl']['peer_certificate'] ?? null;
        if (!$cert)
            return $result;
        $ci = openssl_x509_parse($cert);
        if (!$ci)
            return $result;
        $expiry = $ci['validTo_time_t'] ?? 0;
        $daysLeft = $expiry > 0 ? (int) (($expiry - time()) / 86400) : 0;
        fclose($sock);
        return ['issuer' => $ci['issuer']['O'] ?? 'Unknown', 'expiry' => $expiry > 0 ? date('Y-m-d', $expiry) : 'N/A', 'days_left' => $daysLeft, 'valid' => ($expiry > time()) ? 'Valid' : 'Expired'];
    }

    private function fleschKincaid($text)
    {
        $sentences = preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $numSent = max(1, count($sentences));
        $numWords = max(1, count($words));
        $syllables = 0;
        foreach ($words as $w) {
            $w = strtolower(preg_replace('/[^a-z]/i', '', $w));
            $count = preg_match_all('/[aeiouy]+/', $w, $m);
            $syllables += max(1, $count);
        }
        $score = 206.835 - 1.015 * ($numWords / $numSent) - 84.6 * ($syllables / $numWords);
        $score = round(max(0, min(100, $score)), 1);
        if ($score >= 90)
            $label = 'Very Easy';
        elseif ($score >= 70)
            $label = 'Easy';
        elseif ($score >= 60)
            $label = 'Standard';
        elseif ($score >= 50)
            $label = 'Fairly Difficult';
        elseif ($score >= 30)
            $label = 'Difficult';
        else
            $label = 'Very Difficult';
        return ['score' => $score, 'label' => $label, 'avg_sentence_len' => round($numWords / $numSent, 1)];
    }

    private function getTopKeywords($html, $limit = 15)
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        foreach (['script', 'style', 'nav', 'footer', 'header', 'noscript'] as $tag) {
            $nodes = $dom->getElementsByTagName($tag);
            while ($nodes->length > 0) {
                $node = $nodes->item(0);
                $node->parentNode->removeChild($node);
            }
        }
        $text = strtolower(strip_tags($dom->saveHTML()));
        $text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $stopwords = ['the', 'and', 'for', 'with', 'this', 'that', 'from', 'your', 'have', 'will', 'into', 'about', 'there', 'their', 'them', 'they', 'been', 'were', 'then', 'when', 'where', 'what', 'which', 'while', 'would', 'could', 'should', 'click', 'here', 'home', 'menu', 'read', 'more', 'login', 'signup', 'privacy', 'policy', 'terms', 'cookies', 'contact', 'page', 'pages', 'https', 'http', 'www', 'com'];
        $counts = [];
        foreach ($words as $word) {
            $word = trim($word);
            if (strlen($word) < 4 || is_numeric($word) || in_array($word, $stopwords))
                continue;
            $counts[$word] = ($counts[$word] ?? 0) + 1;
        }
        foreach ($counts as $word => $count)
            if ($count < 2)
                unset($counts[$word]);
        arsort($counts);
        $total = array_sum($counts) ?: 1;
        $results = [];
        foreach (array_slice($counts, 0, $limit, true) as $word => $count)
            $results[] = ['word' => $word, 'count' => $count, 'density' => round(($count / $total) * 100, 2)];
        return $results;
    }

    private function detectMixedContent($html, $url)
    {
        if (strpos($url, 'https://') !== 0)
            return 'N/A';
        if (preg_match('/src=["\']http:\/\//i', $html) || preg_match('/href=["\']http:\/\//i', $html))
            return 'Yes';
        return 'No';
    }

    private function estimatePagespeed($responseTime, $data)
    {
        $score = 100;
        if ($responseTime > 1)
            $score -= 10;
        if ($responseTime > 2)
            $score -= 10;
        if ($responseTime > 3)
            $score -= 15;
        if (($data['render_blocking'] ?? 'None') !== 'None')
            $score -= 10;
        if (($data['broken_images'] ?? 0) > 0)
            $score -= 5;
        if (($data['missing_alt'] ?? 0) > 5)
            $score -= 5;
        if (($data['cdn_detection'] ?? 'Not Detected') === 'Not Detected')
            $score -= 5;
        if ((float) ($data['html_size'] ?? '0 KB') > 200)
            $score -= 10;
        return max(10, min(100, $score));
    }

    private function normalizeUrl($url, $base)
    {
        if (empty($url) || strpos($url, '#') === 0 || strpos($url, 'javascript:') === 0 || strpos($url, 'mailto:') === 0 || strpos($url, 'tel:') === 0)
            return null;
        if (filter_var($url, FILTER_VALIDATE_URL))
            return rtrim($url, '/');
        $parsed = parse_url($base);
        if (!isset($parsed['scheme'], $parsed['host']))
            return null;
        if (strpos($url, '//') === 0)
            return $parsed['scheme'] . ':' . rtrim($url, '/');
        if (strpos($url, '/') === 0)
            return $parsed['scheme'] . '://' . $parsed['host'] . $url;
        $path = dirname($parsed['path'] ?? '');
        return $parsed['scheme'] . '://' . $parsed['host'] . $path . '/' . ltrim($url, '/');
    }

    private function fetchHTML($url)
    {
        $context = stream_context_create([
            "http" => ["method" => "GET", "header" => "User-Agent: Mozilla/5.0 (compatible; SEO-Crawler/2.0)\r\nAccept: text/html\r\n", "timeout" => 15, "follow_location" => 1, "max_redirects" => 5],
            "ssl" => ["verify_peer" => false, "verify_peer_name" => false]
        ]);
        return @file_get_contents($url, false, $context);
    }

    private function cleanUrl($url)
    {
        $url = trim($url);
        $url = explode('#', $url)[0];
        $url = explode('?', $url)[0];
        return rtrim($url, '/');
    }

    private function isValidUrl($url)
    {
        if (!filter_var($url, FILTER_VALIDATE_URL))
            return false;
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_NOBODY => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5, CURLOPT_FOLLOWLOCATION => true, CURLOPT_SSL_VERIFYPEER => false, CURLOPT_USERAGENT => 'SEO-Crawler']);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($code >= 200 && $code < 400);
    }

    private function getStatusCode($url)
    {
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL))
            return 'Invalid';
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_NOBODY => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 5, CURLOPT_SSL_VERIFYPEER => false, CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; SEO-Crawler/2.0)']);
        curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $status ?: 'Timeout';
    }

    private function getRedirectInfo($url)
    {
        $ch = curl_init();
        curl_setopt_array($ch, [CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_NOBODY => false, CURLOPT_TIMEOUT => 15, CURLOPT_SSL_VERIFYPEER => false, CURLOPT_USERAGENT => 'Mozilla/5.0']);
        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $redirectUrl = curl_getinfo($ch, CURLINFO_REDIRECT_URL);
        if (!$redirectUrl && $response) {
            preg_match('/Location:\s*(.*?)\s/i', $response, $matches);
            if (!empty($matches[1]))
                $redirectUrl = trim($matches[1]);
        }
        curl_close($ch);
        return ['status' => in_array($status, [301, 302, 307, 308]) ? 'Redirected' : 'No Redirect', 'location' => $redirectUrl ?: 'N/A'];
    }

    private function getResponseTime($url)
    {
        $start = microtime(true);
        $this->fetchHTML($url);
        return round(microtime(true) - $start, 3);
    }

    private function getMetaProperty($dom, $property)
    {
        foreach ($dom->getElementsByTagName('meta') as $meta)
            if ($meta->getAttribute('property') == $property)
                return trim($meta->getAttribute('content'));
        return 'Missing';
    }

    private function getMetaName($dom, $name)
    {
        foreach ($dom->getElementsByTagName('meta') as $meta)
            if (strtolower($meta->getAttribute('name')) == strtolower($name))
                return trim($meta->getAttribute('content'));
        return 'Missing';
    }
    private function detectBrowser()
    {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        if (str_contains($ua, 'Edg'))
            return 'Microsoft Edge';
        if (str_contains($ua, 'OPR'))
            return 'Opera';
        if (str_contains($ua, 'Chrome'))
            return 'Chrome';
        if (str_contains($ua, 'Firefox'))
            return 'Firefox';
        if (str_contains($ua, 'Safari'))
            return 'Safari';
        if (str_contains($ua, 'MSIE') || str_contains($ua, 'Trident'))
            return 'Internet Explorer';
        return 'Unknown';
    }
}
