<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    // ═══════════════════════════════════════════════════════════════════
    //  MAIN SAVE — writes to all 5 tables in one call
    // ═══════════════════════════════════════════════════════════════════
   public function saveCrawlData(array $data): int
    {
        // ── 1. crawl_sessions ──────────────────────────────────────────
        $this->db->table('crawl_sessions')->insert([
            'url'       => $data['url']       ?? null,
            'seo_score' => $data['seo_score'] ?? null,
            'scan_time' => $data['scan_time'] ?? null,
            'is_main'   => $data['is_main']   ?? 0,
        ]);
        $sessionId = $this->db->insertID();

        // ── 2. page_onpage ─────────────────────────────────────────────
        $this->db->table('page_onpage')->insert([
            'session_id'           => $sessionId,
            'title'                => $data['title']                ?? null,
            'meta_description'     => $data['meta_description']     ?? null,
            'canonical'            => $data['canonical']            ?? null,
            'schema_data'          => is_array($data['schema_data'] ?? null)
                                        ? json_encode($data['schema_data'])
                                        : ($data['schema_data'] ?? null),
            'h1_count'             => $data['h1_count']             ?? null,
            'word_count'           => $data['word_count']           ?? null,
            'image_count'          => $data['image_count']          ?? null,
            'missing_alt'          => $data['missing_alt']          ?? null,
            'anchor_text_analysis' => is_array($data['anchor_text_analysis'] ?? null)
                                        ? json_encode($data['anchor_text_analysis'])
                                        : ($data['anchor_text_analysis'] ?? null),
            'duplicate_url'        => $data['duplicate_url']        ?? null,
            'orphan_page'          => $data['orphan_page']          ?? null,
            'crawl_errors'         => $data['crawl_errors']         ?? null,
        ]);

        // ── 3. page_technical ──────────────────────────────────────────
        $this->db->table('page_technical')->insert([
            'session_id'       => $sessionId,
            'https'            => $data['https']            ?? null,
            'robots'           => $data['robots']           ?? null,
            'robots_txt'       => $data['robots_txt']       ?? null,
            'sitemap'          => $data['sitemap']          ?? null,
            'sitemap_xml'      => $data['sitemap_xml']      ?? null,
            'internal_links'   => $data['internal_links']   ?? null,
            'external_links'   => $data['external_links']   ?? null,
            'response_time'    => $data['response_time']    ?? null,
            'status_code'      => $data['status_code']      ?? null,
            'redirect_status'  => $data['redirect_status']  ?? null,
            'redirect_url'     => $data['redirect_url']     ?? null,
            'viewport'         => $data['viewport']         ?? null,
            'analytics'        => $data['analytics']        ?? null,
            'image_text_ratio' => $data['image_text_ratio'] ?? null,
        ]);

        // ── 4. page_social ─────────────────────────────────────────────
        $this->db->table('page_social')->insert([
            'session_id'           => $sessionId,
            'og_title'             => $data['og_title']             ?? null,
            'og_description'       => $data['og_description']       ?? null,
            'og_image'             => $data['og_image']             ?? null,
            'og_url'               => $data['og_url']               ?? null,
            'twitter_card'         => $data['twitter_card']         ?? null,
            'twitter_title'        => $data['twitter_title']        ?? null,
            'twitter_description'  => $data['twitter_description']  ?? null,
            'twitter_image'        => $data['twitter_image']        ?? null,
            'social_preview_ready' => $data['social_preview_ready'] ?? null,
        ]);

        // ── 5. visitor_tracking ────────────────────────────────────────
        if (!empty($data['visitor_ip'])) {
            $this->db->table('visitor_tracking')->insert([
                'session_id' => $sessionId,
                'ip_address' => $data['visitor_ip'],
                'browser'    => $data['visitor_browser'] ?? 'Unknown',
                'hit_count'  => $data['url_hit_count']  ?? 1,
            ]);
        }

        return $sessionId;
    }

    // ═══════════════════════════════════════════════════════════════════
    //  HIT COUNT — how many times has this IP submitted this URL before
    // ═══════════════════════════════════════════════════════════════════
    public function getHitCount(string $ip, string $url): int
    {
        $row = $this->db
            ->table('visitor_tracking vt')
            ->join('crawl_sessions cs', 'cs.id = vt.session_id')
            ->selectMax('vt.hit_count', 'max_hits')
            ->where('vt.ip_address', $ip)
            ->where('cs.url', $url)
            ->get()
            ->getRowArray();

        return (int) ($row['max_hits'] ?? 0);
    }

    // ═══════════════════════════════════════════════════════════════════
    //  READ HELPERS — fetch a full crawl by session_id (JOIN all tables)
    // ═══════════════════════════════════════════════════════════════════

    /**
     * Returns one merged array with all columns from all 5 tables
     * for a given session_id.
     */
    public function getSessionFull(int $sessionId): array
    {
        $session = $this->db->table('crawl_sessions')
            ->where('id', $sessionId)
            ->get()->getRowArray();

        if (!$session) {
            return [];
        }

        $onpage = $this->db->table('page_onpage')
            ->where('session_id', $sessionId)
            ->get()->getRowArray() ?? [];

        $technical = $this->db->table('page_technical')
            ->where('session_id', $sessionId)
            ->get()->getRowArray() ?? [];

        $social = $this->db->table('page_social')
            ->where('session_id', $sessionId)
            ->get()->getRowArray() ?? [];

        $visitor = $this->db->table('visitor_tracking')
            ->where('session_id', $sessionId)
            ->get()->getRowArray() ?? [];

        // Remove duplicate id/session_id keys from child rows
        unset($onpage['id'],    $onpage['session_id']);
        unset($technical['id'], $technical['session_id']);
        unset($social['id'],    $social['session_id']);
        unset($visitor['id'],   $visitor['session_id']);

        return array_merge($session, $onpage, $technical, $social, $visitor);
    }

    /**
     * Returns all sessions for a given URL, most recent first,
     * each merged with its child table data.
     */
    public function getByUrl(string $url): array
    {
        $sessions = $this->db->table('crawl_sessions')
            ->where('url', $url)
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        return array_map(
            fn($s) => $this->getSessionFull((int) $s['id']),
            $sessions
        );
    }

    /**
     * Returns the latest session row merged with all child data.
     * Useful when the controller just needs the most recent crawl.
     */
    public function getLatest(): array
    {
        $session = $this->db->table('crawl_sessions')
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        return $session ? $this->getSessionFull((int) $session['id']) : [];
    }
}