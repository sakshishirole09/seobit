<?php

namespace App\Controllers;

use App\Models\MasterModel;

class SeoCrawler extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new MasterModel();
    }

    public function index()
    {
        return view('seo_crawler');
    }

    // START CRAWL
    public function startCrawl()
    {
        $url   = $this->request->getPost('url');
        $depth = (int)$this->request->getPost('depth');

        if (!str_starts_with($url, 'http')) {
            $url = 'https://' . $url;
        }

        // clear old data
        $this->model->truncate();

        // run crawler in background-like way
        ignore_user_abort(true);
        set_time_limit(0);

        $this->crawl($url, $depth);

        return $this->response->setJSON(['status' => 'started']);
    }

    private function crawl($baseUrl, $maxDepth)
    {
        $visited = [];
        $queue = [[$baseUrl, 0]];
        $domain = parse_url($baseUrl, PHP_URL_HOST);

        while (!empty($queue)) {
            [$url, $depth] = array_shift($queue);

            if (isset($visited[$url]) || $depth > $maxDepth) {
                continue;
            }

            $visited[$url] = true;

            try {
                $context = stream_context_create([
                    'http' => [
                        'method' => "GET",
                        'header' => "User-Agent: Mozilla/5.0"
                    ]
                ]);

                $html = @file_get_contents($url, false, $context);

                $status = '200';
                if (isset($http_response_header[0])) {
                    $status = $http_response_header[0];
                }

                $title = '';
                $meta  = '';

                if ($html) {
                    libxml_use_internal_errors(true);
                    $dom = new \DOMDocument();
                    @$dom->loadHTML($html);

                    // TITLE
                    $titles = $dom->getElementsByTagName('title');
                    if ($titles->length > 0) {
                        $title = trim($titles->item(0)->nodeValue);
                    }

                    // META
                    foreach ($dom->getElementsByTagName('meta') as $m) {
                        if (strtolower($m->getAttribute('name')) === 'description') {
                            $meta = $m->getAttribute('content');
                        }
                    }

                    // LINKS
                    foreach ($dom->getElementsByTagName('a') as $link) {
                        $href = $link->getAttribute('href');

                        if (!$href) continue;

                        $full = $this->makeAbsolute($href, $baseUrl);

                        if (!$full) continue;

                        // same domain only
                        if (parse_url($full, PHP_URL_HOST) === $domain) {
                            $queue[] = [$full, $depth + 1];
                        }
                    }
                }

                // SAVE
                $this->model->insert([
                    'url' => $url,
                    'title' => $title,
                    'meta_description' => $meta,
                    'status_code' => $status,
                    'depth' => $depth
                ]);

            } catch (\Exception $e) {
                continue;
            }
        }
    }

    private function makeAbsolute($url, $base)
    {
        if (parse_url($url, PHP_URL_SCHEME) != '') return $url;

        if (str_starts_with($url, '//')) {
            return 'https:' . $url;
        }

        if ($url[0] == '/') {
            return parse_url($base, PHP_URL_SCHEME) . '://' .
                   parse_url($base, PHP_URL_HOST) . $url;
        }

        return rtrim($base, '/') . '/' . $url;
    }

    // FETCH RESULTS
    public function getResults()
    {
        $data = $this->model
            ->orderBy('id', 'DESC')
            ->findAll();

        return $this->response->setJSON($data);
    }
}