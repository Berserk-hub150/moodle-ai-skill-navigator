<?php
/** Standalone check for the optional Keenable search provider. */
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
        public static function strlen($text) { return strlen($text); }
        public static function substr($text, $start, $length = null) { return substr($text, $start, $length); }
    }

    require_once(__DIR__ . '/../plugins/aiskillnavigator/classes/service/web_search_service.php');

    function check($expected, $actual, $message) {
        if ($expected !== $actual) {
            throw new RuntimeException($message . ': ' . var_export($actual, true));
        }
    }

    $GLOBALS['curl_body'] = json_encode([
        'results' => [
            ['title' => 'Keenable result', 'url' => 'https://example.com/a', 'snippet' => 'A snippet'],
        ],
    ]);
    $GLOBALS['curl_status'] = 200;

    $testconfig = ['searchprovider' => 'none', 'searchapikey' => 'secret-key'];
    $svc = new local_aiskillnavigator\service\web_search_service();
    check(false, $svc->is_enabled(), 'Default none stays disabled');
    check([], $svc->search('topic'), 'Disabled provider returns no results');

    $testconfig = ['searchprovider' => 'keenable', 'searchapikey' => ''];
    $svc = new local_aiskillnavigator\service\web_search_service();
    check(false, $svc->is_enabled(), 'Keenable stays off without a key');
    check([], $svc->search('topic'), 'No key means no results');

    $testconfig = ['searchprovider' => 'keenable', 'searchapikey' => 'secret-key'];
    $svc = new local_aiskillnavigator\service\web_search_service();
    $rows = $svc->search('topic', 3);
    check('https://api.keenable.ai/v1/search', $GLOBALS['lasturl'], 'Keenable endpoint');
    $headers = $GLOBALS['lastoptions'][CURLOPT_HTTPHEADER];
    $joined = implode("\n", $headers);
    check(true, str_contains($joined, 'X-API-Key: secret-key'), 'Key is sent in X-API-Key');
    $payload = json_decode($GLOBALS['lastoptions'][CURLOPT_POSTFIELDS], true);
    check('topic', $payload['query'], 'Query is posted');
    check(3, $payload['max_results'], 'Limit is posted');
    check(1, count($rows), 'One result');
    check('Keenable result', $rows[0]['title'], 'Title');
    check('https://example.com/a', $rows[0]['url'], 'URL');
    check('A snippet', $rows[0]['snippet'], 'Snippet');
    check('keenable', $rows[0]['source'], 'Source');

    echo "web_search_keenable_test: OK\n";
}
