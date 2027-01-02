<?php
/** Check the address, key and model that the AI API (aiapi.network) provider sends. */
namespace local_aiskillnavigator\service\provider {
    function curl_init($url) { $GLOBALS['lasturl'] = $url; return true; }
    function curl_setopt_array($curl, $options) { $GLOBALS['lastoptions'] = $options; return true; }
    function curl_exec($curl) { return '{"choices":[{"message":{"content":"ok"}}]}'; }
    function curl_getinfo($curl, $option) { return 200; }
    function curl_close($curl) {}
}
namespace {
    define('MOODLE_INTERNAL', true);
    $testconfig = [];
    function get_config($component, $name) { return $GLOBALS['testconfig'][$name] ?? false; }
    $service = __DIR__ . '/../plugins/aiskillnavigator/classes/service/';
    // Moodle autoloads plugin classes; some provider files rely on it.
    spl_autoload_register(function ($class) use ($service) {
        $prefix = 'local_aiskillnavigator\\service\\';
        if (strpos($class, $prefix) === 0) {
            require_once($service . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php');
        }
    });
    use local_aiskillnavigator\service\provider\ai_provider_config;
    use local_aiskillnavigator\service\provider\ai_provider_selector;
    function check($expected, $actual, $message) {
        if ($expected !== $actual) { throw new RuntimeException($message . ': ' . var_export($actual, true)); }
    }

    $testconfig = ['provider' => 'aiapi_network'];
    $provider = (new ai_provider_selector())->create(new ai_provider_config());
    check('prototype', $provider->get_name(), 'Without a key nothing may be sent');

    $testconfig = ['provider' => 'aiapi_network', 'apikey' => 'aiapi-key'];
    $provider = (new ai_provider_selector())->create(new ai_provider_config());
    check('ok', $provider->generate('Explain photosynthesis.', 1000), 'The answer is read from the response');
    check('https://api.aiapi.network/v1/chat/completions', $lasturl, 'Default address');
    check(true, in_array('Authorization: Bearer aiapi-key', $lastoptions[CURLOPT_HTTPHEADER], true), 'Key header');
    $payload = json_decode($lastoptions[CURLOPT_POSTFIELDS], true);
    check('gpt-6.1-terra', $payload['model'], 'Default model');
    check(1000, $payload['max_tokens'], 'Output limit');

    $testconfig['model'] = 'glm-5.4';
    $provider = (new ai_provider_selector())->create(new ai_provider_config());
    $provider->generate('Explain photosynthesis.');
    check('glm-5.4', json_decode($lastoptions[CURLOPT_POSTFIELDS], true)['model'], 'A configured model wins');
    echo "ai_provider_aiapi_network_test: OK\n";
}
