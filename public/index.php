<?php
// Phone menu for the Sound Machine: Twilio posts here and gets back TwiML.
require __DIR__ . '/../lib/http.php';

$config = json_decode(file_get_contents(__DIR__ . '/../config.json'), true);
$route = $_SERVER['REQUEST_METHOD'] . ' ' . request_path();

if ($route === 'GET /config') {
    send_json($config);
}
if ($route !== 'POST /ivr') {
    not_found();
}

const GATHER = '<Gather input="dtmf speech" numDigits="1" timeout="3" action="/ivr" method="POST" speechTimeout="auto" speechModel="numbers_and_commands"/>';

function say(string $text): string
{
    return '<Say>' . htmlspecialchars($text, ENT_XML1 | ENT_NOQUOTES) . '</Say>';
}

$digits = ($_POST['Digits'] ?? '') ?: ($_POST['SpeechResult'] ?? '');
// PHP treats "0" as empty, but 0 is a real button here.
if (($_POST['Digits'] ?? '') === '0') {
    $digits = '0';
}

if ($digits === '') {
    $twiml = say($config['welcomeMessage']);
} else {
    $twiml = say($config['invalidInputMessage']);
    foreach ($config['options'] as $option) {
        if ($option['digit'] === $digits) {
            $audio = $config['audioBaseUrl'] . $option['audioId'];
            $title = '';
            try {
                [, $manifest] = http_request('GET', $audio . $config['manifestFilePath'], [], null, 8);
                $title = json_decode($manifest, true)['title'] ?? '';
            } catch (Exception $error) {
                error_log('Could not read the title: ' . $error->getMessage());
            }
            $twiml = ($title === '' ? '' : say($title))
                . '<Play>' . htmlspecialchars($audio . $config['audioFilePath'], ENT_XML1 | ENT_NOQUOTES) . '</Play>'
                . say($config['audioEndMessage']);
            break;
        }
    }
}

send('<?xml version="1.0" encoding="UTF-8"?><Response>' . $twiml . GATHER . GATHER . '</Response>', 'text/xml');
