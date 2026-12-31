<?php
/** Standalone check for the optional TinySearch provider. */
namespace local_aiskillnavigator\service {
    function curl_init($url) {
        $GLOBALS['lasturl'] = $url;
        return true;
    }
    function curl_setopt_array($curl, $options) {
        $GLOBALS['lastoptions'] = $options;
        return true;
    }
    function curl_exec($curl) {
        $GLOBALS['curlcalls'] = ($GLOBALS['curlcalls'] ?? 0) + 1;
        if (!empty($GLOBALS['curl_fail'])) {
            return false;
        }
        return $GLOBALS['curl_body'];
    }
    function curl_getinfo($curl, $option) {
        return $GLOBALS['curl_status'] ?? 200;
    }
    function curl_close($curl) {}
    function curl_error($curl) { return ''; }
    function curl_errno($curl) { return 0; }
}
namespace {
    define('MOODLE_INTERNAL', true);
    define('DEBUG_DEVELOPER', 0);
    $testconfig = [];
    function get_config($component, $name) {
        return $GLOBALS['testconfig'][$name] ?? false;
    }
    function debugging($message, $level = 0) {}
    class core_text {
        public static function strlen($text) { return mb_strlen($text); }
        public static function substr($text, $start, $length = null) { return mb_substr($text, $start, $length); }
    }

    require_once(__DIR__ . '/../plugins/aiskillnavigator/classes/service/web_search_service.php');

    function check($expected, $actual, $message) {
        if ($expected !== $actual) {
            throw new RuntimeException($message . ': ' . var_export($actual, true));
        }
    }

    $GLOBALS['curl_body'] = json_encode([
        'query' => 'topic',
        'results' => [
            ['position' => 1, 'site_name' => 'Example', 'title' => 'TinySearch result',
                'url' => 'https://example.com/a', 'snippet' => 'A snippet'],
            ['position' => 2, 'site_name' => 'Example', 'title' => 'Second result',
                'url' => 'https://example.com/b', 'snippet' => 'Another snippet'],
        ],
        'total_results' => 2,
        'page' => 0,
    ]);
    $GLOBALS['curl_status'] = 200;

    $testconfig = ['searchprovider' => 'tinysearch', 'searchapikey' => ''];
    $svc = new local_aiskillnavigator\service\web_search_service();
    check(false, $svc->is_enabled(), 'TinySearch stays off without a key');
    check([], $svc->search('topic'), 'No key means no results');

    $testconfig = ['searchprovider' => 'tinysearch', 'searchapikey' => 'secret-key'];
    $svc = new local_aiskillnavigator\service\web_search_service();
    check(true, $svc->is_enabled(), 'TinySearch is enabled with a key');
    $rows = $svc->search('moodle quiz', 1);
    check('https://api.search.tinyfish.ai?query=moodle+quiz', $GLOBALS['lasturl'], 'TinySearch GET URL');
    check(true, $GLOBALS['lastoptions'][CURLOPT_HTTPGET], 'Request is a GET');
    check(false, isset($GLOBALS['lastoptions'][CURLOPT_POSTFIELDS]), 'No request body');
    $headers = $GLOBALS['lastoptions'][CURLOPT_HTTPHEADER];
    check(true, in_array('X-API-Key: secret-key', $headers, true), 'Key is sent in X-API-Key');
    check(true, in_array('X-TF-Client-Name: moodle-ai-skill-navigator', $headers, true), 'Client name header');
    check(false, str_contains($GLOBALS['lasturl'], 'secret-key'), 'Key stays out of the URL');
    check(1, count($rows), 'Results are capped at the limit');
    check('TinySearch result', $rows[0]['title'], 'Title');
    check('https://example.com/a', $rows[0]['url'], 'URL');
    check('A snippet', $rows[0]['snippet'], 'Snippet');
    check('tinysearch', $rows[0]['source'], 'Source');

    $GLOBALS['curl_status'] = 401;
    $GLOBALS['curl_body'] = json_encode(['error' => ['code' => 'INVALID_API_KEY', 'message' => 'Invalid API key']]);
    check([], $svc->search('topic'), 'Rejected key returns no results');

    $GLOBALS['curl_status'] = 200;
    $GLOBALS['curl_body'] = json_encode(['query' => 'topic', 'results' => [], 'total_results' => 0, 'page' => 0]);
    check([], $svc->search('topic'), 'Empty result list returns no results');

    $GLOBALS['curl_fail'] = true;
    check([], $svc->search('topic'), 'Network failure returns no results');
    $GLOBALS['curl_fail'] = false;

    $GLOBALS['curlcalls'] = 0;
    check([], $svc->search(str_repeat('a', 2001)), 'Over-long query returns no results');
    check(0, $GLOBALS['curlcalls'], 'Over-long query is not sent');

    $GLOBALS['curlcalls'] = 0;
    $svc->search(str_repeat('é', 2000));
    check(1, $GLOBALS['curlcalls'], 'A 2000-character query is sent');

    echo "web_search_tinysearch_test: OK\n";
}
