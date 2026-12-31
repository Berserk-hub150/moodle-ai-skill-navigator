<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the.
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License.
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * AI Skill Navigator plugin file.
 *
 * @package    local_aiskillnavigator
 * @copyright  2026 Luca Magrini
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_aiskillnavigator\service;

// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded
defined('MOODLE_INTERNAL') || die();

// AISN_SECURITY_HTTP_HARDENING_V2.
// Hardened HTTP client for optional external Search APIs.
/**
 * Web search service implementation.
 */
class web_search_service {
    /** @var string Provider. */
    private string $provider;
    /** @var string Apikey. */
    private string $apikey;
    /** @var string Endpoint. */
    private string $endpoint;

    /**
     * Construct helper.
     */
    public function __construct() {
        $this->provider = strtolower(trim((string) get_config('local_aiskillnavigator', 'searchprovider')));
        $this->apikey = trim((string) get_config('local_aiskillnavigator', 'searchapikey'));
        $this->endpoint = trim((string) get_config('local_aiskillnavigator', 'searchendpoint'));
    }

    /**
     * Is enabled helper.
     */
    public function is_enabled(): bool {
        return $this->provider !== ''
            && $this->provider !== 'none'
            && $this->apikey !== '';
    }

    /**
     * Provider name helper.
     */
    public function provider_name(): string {
        return $this->provider !== '' ? $this->provider : 'none';
    }

    /**
     * Search helper.
     *
     * @param string $query Query.
     * @param int $limit Limit.
     */
    public function search(string $query, int $limit = 5): array {
        $query = trim($query);
        $limit = max(1, min(10, $limit));

        if (!$this->is_enabled() || $query === '') {
            return [];
        }

        if ($this->provider === 'tavily') {
            return $this->search_tavily($query, $limit);
        }

        if ($this->provider === 'brave') {
            return $this->search_brave($query, $limit);
        }

        if ($this->provider === 'serpapi') {
            return $this->search_serpapi($query, $limit);
        }

        if ($this->provider === 'keenable') {
            return $this->search_keenable($query, $limit);
        }

        if ($this->provider === 'tinysearch') {
            return $this->search_tinysearch($query, $limit);
        }

        return [];
    }

    /**
     * Search tavily helper.
     *
     * @param string $query Query.
     * @param int $limit Limit.
     */
    private function search_tavily(string $query, int $limit): array {
        $endpoint = $this->endpoint !== '' ? $this->endpoint : 'https://api.tavily.com/search';

        $payload = [
            'query' => $query,
            'search_depth' => 'basic',
            'max_results' => $limit,
            'include_answer' => false,
            'include_raw_content' => false,
            'topic' => 'general',
        ];

        $response = $this->post_json($endpoint, $payload, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apikey,
        ]);

        if (empty($response['ok']) || empty($response['json']['results']) || !is_array($response['json']['results'])) {
            return [];
        }

        $out = [];

        foreach ($response['json']['results'] as $row) {
            $out[] = [
                'title' => trim((string)($row['title'] ?? 'Untitled')),
                'url' => trim((string)($row['url'] ?? '')),
                'snippet' => trim((string)($row['content'] ?? '')),
                'source' => 'tavily',
            ];
        }

        return $this->clean_results($out, $limit);
    }

    /**
     * Search keenable helper.
     *
     * @param string $query Query.
     * @param int $limit Limit.
     */
    private function search_keenable(string $query, int $limit): array {
        $endpoint = $this->endpoint !== '' ? $this->endpoint : 'https://api.keenable.ai/v1/search';

        $response = $this->post_json($endpoint, [
            'query' => $query,
            'max_results' => $limit,
        ], [
            'Content-Type: application/json',
            'X-API-Key: ' . $this->apikey,
        ]);

        if (empty($response['ok']) || empty($response['json']['results']) || !is_array($response['json']['results'])) {
            return [];
        }

        $out = [];

        foreach ($response['json']['results'] as $row) {
            $out[] = [
                'title' => trim((string)($row['title'] ?? 'Untitled')),
                'url' => trim((string)($row['url'] ?? '')),
                'snippet' => trim((string)($row['snippet'] ?? '')),
                'source' => 'keenable',
            ];
        }

        return $this->clean_results($out, $limit);
    }

    /**
     * Search TinySearch helper.
     *
     * @param string $query Query.
     * @param int $limit Limit.
     */
    private function search_tinysearch(string $query, int $limit): array {
        // TinySearch rejects queries longer than 2000 characters.
        if (\core_text::strlen($query) > 2000) {
            debugging('AI Skill Navigator TinySearch query exceeds 2000 characters.', DEBUG_DEVELOPER);
            return [];
        }

        $endpoint = $this->endpoint !== '' ? $this->endpoint : 'https://api.search.tinyfish.ai';

        $url = $endpoint . '?' . http_build_query(['query' => $query]);

        $response = $this->get_json($url, [
            'Accept: application/json',
            'X-API-Key: ' . $this->apikey,
            'X-TF-Client-Name: moodle-ai-skill-navigator',
        ]);

        if (empty($response['ok']) || empty($response['json']['results']) || !is_array($response['json']['results'])) {
            return [];
        }

        $out = [];

        foreach ($response['json']['results'] as $row) {
            $out[] = [
                'title' => trim((string)($row['title'] ?? 'Untitled')),
                'url' => trim((string)($row['url'] ?? '')),
                'snippet' => trim((string)($row['snippet'] ?? '')),
                'source' => 'tinysearch',
            ];
        }

        return $this->clean_results($out, $limit);
    }

    /**
     * Search brave helper.
     *
     * @param string $query Query.
     * @param int $limit Limit.
     */
    private function search_brave(string $query, int $limit): array {
        $endpoint = $this->endpoint !== '' ? $this->endpoint : 'https://api.search.brave.com/res/v1/web/search';

        $url = $endpoint . '?' . http_build_query([
            'q' => $query,
            'count' => $limit,
            'safesearch' => 'moderate',
        ]);

        $response = $this->get_json($url, [
            'Accept: application/json',
            'X-Subscription-Token: ' . $this->apikey,
        ]);

        // phpcs:ignore moodle.Files.LineLength
        if (empty($response['ok']) || empty($response['json']['web']['results']) || !is_array($response['json']['web']['results'])) {
            return [];
        }

        $out = [];

        foreach ($response['json']['web']['results'] as $row) {
            $out[] = [
                'title' => trim((string)($row['title'] ?? 'Untitled')),
                'url' => trim((string)($row['url'] ?? '')),
                'snippet' => trim((string)($row['description'] ?? '')),
                'source' => 'brave',
            ];
        }

        return $this->clean_results($out, $limit);
    }

    /**
     * Search serpapi helper.
     *
     * @param string $query Query.
     * @param int $limit Limit.
     */
    private function search_serpapi(string $query, int $limit): array {
        $endpoint = $this->endpoint !== '' ? $this->endpoint : 'https://serpapi.com/search.json';

        $url = $endpoint . '?' . http_build_query([
            'engine' => 'google',
            'q' => $query,
            'api_key' => $this->apikey,
            'num' => $limit,
        ]);

        $response = $this->get_json($url, [
            'Accept: application/json',
        ]);

        // phpcs:ignore moodle.Files.LineLength
        if (empty($response['ok']) || empty($response['json']['organic_results']) || !is_array($response['json']['organic_results'])) {
            return [];
        }

        $out = [];

        foreach ($response['json']['organic_results'] as $row) {
            $out[] = [
                'title' => trim((string)($row['title'] ?? 'Untitled')),
                'url' => trim((string)($row['link'] ?? '')),
                'snippet' => trim((string)($row['snippet'] ?? '')),
                'source' => 'serpapi',
            ];
        }

        return $this->clean_results($out, $limit);
    }

    /**
     * Post json helper.
     *
     * @param string $url Url.
     * @param array $payload Payload.
     * @param array $headers Headers.
     */
    private function post_json(string $url, array $payload, array $headers): array {
        $validation = $this->validate_url($url);

        if ($validation !== '') {
            debugging('AI Skill Navigator search endpoint blocked: ' . $validation, DEBUG_DEVELOPER);
            return ['ok' => false, 'error' => $validation];
        }

        if (!function_exists('curl_init')) {
            return ['ok' => false, 'error' => 'PHP cURL extension is not available.'];
        }

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            return ['ok' => false, 'error' => 'Cannot encode JSON payload.'];
        }

        $curl = curl_init($url);

        if ($curl === false) {
            return ['ok' => false, 'error' => 'Cannot initialize cURL.'];
        }

        $headers = $this->normalise_headers($headers, true);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => 12,
            CURLOPT_TIMEOUT => 35,
            CURLOPT_USERAGENT => 'Moodle local_aiskillnavigator web_search_service',
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS => 0,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        return $this->exec_json($curl);
    }

    /**
     * Get json helper.
     *
     * @param string $url Url.
     * @param array $headers Headers.
     */
    private function get_json(string $url, array $headers): array {
        $validation = $this->validate_url($url);

        if ($validation !== '') {
            debugging('AI Skill Navigator search endpoint blocked: ' . $validation, DEBUG_DEVELOPER);
            return ['ok' => false, 'error' => $validation];
        }

        if (!function_exists('curl_init')) {
            return ['ok' => false, 'error' => 'PHP cURL extension is not available.'];
        }

        $curl = curl_init($url);

        if ($curl === false) {
            return ['ok' => false, 'error' => 'Cannot initialize cURL.'];
        }

        $headers = $this->normalise_headers($headers, false);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => 12,
            CURLOPT_TIMEOUT => 35,
            CURLOPT_USERAGENT => 'Moodle local_aiskillnavigator web_search_service',
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS => 0,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        return $this->exec_json($curl);
    }

    /**
     * Exec json helper.
     *
     * @param mixed $curl Curl.
     */
    private function exec_json($curl): array {
        $raw = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($raw === false) {
            $error = curl_error($curl);
            curl_close($curl);
            return ['ok' => false, 'status' => $status, 'error' => $error];
        }

        curl_close($curl);

        if ($status < 200 || $status >= 300) {
            return ['ok' => false, 'status' => $status, 'error' => 'HTTP error.'];
        }

        $json = json_decode((string)$raw, true);

        if (!is_array($json)) {
            return ['ok' => false, 'status' => $status, 'error' => 'Invalid JSON response.'];
        }

        return [
            'ok' => true,
            'status' => $status,
            'json' => $json,
        ];
    }

    /**
     * Normalise headers helper.
     *
     * @param array $headers Headers.
     * @param bool $jsonbody Jsonbody.
     */
    private function normalise_headers(array $headers, bool $jsonbody): array {
        $out = [];
        $hascontenttype = false;

        foreach ($headers as $header) {
            $header = trim((string)$header);

            if ($header === '') {
                continue;
            }

            if (stripos($header, 'Content-Type:') === 0) {
                $hascontenttype = true;
            }

            $out[] = $header;
        }

        if ($jsonbody && !$hascontenttype) {
            $out[] = 'Content-Type: application/json';
        }

        return $out;
    }

    /**
     * Validate url helper.
     *
     * @param string $url Url.
     */
    private function validate_url(string $url): string {
        $url = trim($url);

        if ($url === '') {
            return 'Endpoint URL is empty.';
        }

        $parts = parse_url($url);

        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return 'Invalid endpoint URL.';
        }

        $scheme = strtolower((string)$parts['scheme']);
        $host = strtolower((string)$parts['host']);

        if ($scheme !== 'https') {
            return 'Only HTTPS search endpoints are allowed.';
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return $this->is_public_ip($host) ? '' : 'Private, reserved or internal IP endpoints are not allowed.';
        }

        $resolved = @gethostbynamel($host);

        if (is_array($resolved)) {
            foreach ($resolved as $ip) {
                if (!$this->is_public_ip((string)$ip)) {
                    return 'Endpoint resolves to a private, reserved or internal IP.';
                }
            }
        }

        return '';
    }

    /**
     * Is public ip helper.
     *
     * @param string $ip Ip.
     */
    private function is_public_ip(string $ip): bool {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false;
    }

    /**
     * Clean results helper.
     *
     * @param array $rows Rows.
     * @param int $limit Limit.
     */
    private function clean_results(array $rows, int $limit): array {
        $clean = [];
        $seen = [];

        foreach ($rows as $row) {
            $url = trim((string)($row['url'] ?? ''));

            if (!$this->is_safe_result_url($url) || isset($seen[$url])) {
                continue;
            }

            $seen[$url] = true;

            $title = trim((string)($row['title'] ?? 'Untitled'));
            $snippet = trim((string)($row['snippet'] ?? ''));

            if (\core_text::strlen($snippet) > 500) {
                $snippet = \core_text::substr($snippet, 0, 500) . '...';
            }

            $clean[] = [
                'title' => $title !== '' ? $title : 'Untitled',
                'url' => $url,
                'snippet' => $snippet,
                'source' => (string)($row['source'] ?? $this->provider),
            ];

            if (count($clean) >= $limit) {
                break;
            }
        }

        return $clean;
    }

    /**
     * Is safe result url helper.
     *
     * @param string $url Url.
     */
    private function is_safe_result_url(string $url): bool {
        $parts = parse_url(trim($url));

        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }

        return in_array(strtolower((string)$parts['scheme']), ['https', 'http'], true);
    }
}
