<?php
declare(strict_types=1);

session_start();

$config = require __DIR__ . '/config.php';
date_default_timezone_set('Europe/Moscow');

function wantsJson(): bool
{
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    return stripos($accept, 'application/json') !== false || strtolower($requestedWith) === 'xmlhttprequest';
}

function respond(int $status, string $message, array $errors = []): void
{
    http_response_code($status);

    if (wantsJson()) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $status >= 200 && $status < 300,
            'message' => $message,
            'errors' => $errors,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    header('Content-Type: text/html; charset=utf-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $title = $status >= 200 && $status < 300 ? 'Заявка отправлена' : 'Не удалось отправить заявку';

    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</title>';
    echo '<style>body{margin:0;font-family:Arial,sans-serif;background:#101820;color:#10202b}.box{max-width:680px;margin:12vh auto;padding:32px;background:#fff;border-radius:18px;box-shadow:0 20px 70px rgba(0,0,0,.25)}a{color:#0369a1;font-weight:700}</style>';
    echo '</head><body><main class="box"><h1>' . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h1><p>' . $safeMessage . '</p><p><a href="index.php">Вернуться на сайт</a></p></main></body></html>';
    exit;
}

function field(string $name): string
{
    return isset($_POST[$name]) && is_scalar($_POST[$name]) ? (string)$_POST[$name] : '';
}

function cleanText(string $value, int $limit): string
{
    $value = strip_tags($value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    $value = preg_replace('/[ \t]+/u', ' ', $value) ?? '';
    $value = preg_replace('/\R{3,}/u', "\n\n", $value) ?? '';
    $value = trim($value);

    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $limit, 'UTF-8');
    }

    return substr($value, 0, $limit);
}

function normalizePhone(string $phone): string
{
    $phone = cleanText($phone, 32);
    $digits = preg_replace('/\D+/', '', $phone) ?? '';

    if (strlen($digits) === 11 && $digits[0] === '8') {
        $digits = '7' . substr($digits, 1);
    }

    if (strlen($digits) === 11 && $digits[0] === '7') {
        return '+7 (' . substr($digits, 1, 3) . ') ' . substr($digits, 4, 3) . '-' . substr($digits, 7, 2) . '-' . substr($digits, 9, 2);
    }

    return $digits !== '' ? '+' . $digits : '';
}

function isValidPhone(string $phone): bool
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    return strlen($digits) >= 10 && strlen($digits) <= 15;
}

function clientIp(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function ipHash(string $ip): string
{
    return hash_hmac('sha256', $ip, 'autoelektrik-diagnost-leads');
}

function checkRateLimit(string $hash): bool
{
    $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'autoelektrik_diagnost_rate';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }

    $file = $dir . DIRECTORY_SEPARATOR . $hash . '.json';
    $now = time();
    $window = 15 * 60;
    $limit = 5;
    $timestamps = [];

    $handle = @fopen($file, 'c+');
    if (!$handle) {
        return true;
    }

    flock($handle, LOCK_EX);
    $content = stream_get_contents($handle);
    if ($content !== false && $content !== '') {
        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            $timestamps = array_filter($decoded, static fn($time) => is_int($time) && $time > $now - $window);
        }
    }

    if (count($timestamps) >= $limit) {
        flock($handle, LOCK_UN);
        fclose($handle);
        return false;
    }

    $timestamps[] = $now;
    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, json_encode(array_values($timestamps)));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return true;
}

function ensureCsvHeader(string $path): void
{
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    if (!file_exists($path) || filesize($path) === 0) {
        file_put_contents($path, "created_at,phone,name,car,service,problem,preferred_time,page_url,utm_source,utm_medium,utm_campaign,ip_hash\n", LOCK_EX);
    }
}

function saveLead(array $lead, string $path): bool
{
    ensureCsvHeader($path);
    $handle = fopen($path, 'ab');
    if (!$handle) {
        return false;
    }

    flock($handle, LOCK_EX);
    $ok = fputcsv($handle, [
        $lead['created_at'],
        $lead['phone'],
        $lead['name'],
        $lead['car'],
        $lead['service'],
        $lead['problem'],
        $lead['preferred_time'],
        $lead['page_url'],
        $lead['utm_source'],
        $lead['utm_medium'],
        $lead['utm_campaign'],
        $lead['ip_hash'],
    ]) !== false;
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return $ok;
}

function leadMessage(array $lead): string
{
    return "Новая заявка с сайта Автоэлектрик-Диагност\n\n"
        . "Телефон: {$lead['phone']}\n"
        . "Имя: {$lead['name']}\n"
        . "Автомобиль: {$lead['car']}\n"
        . "Услуга: {$lead['service']}\n"
        . "Проблема: {$lead['problem']}\n"
        . "Удобное время: {$lead['preferred_time']}\n"
        . "Страница: {$lead['page_url']}\n"
        . "UTM source: {$lead['utm_source']}\n"
        . "UTM medium: {$lead['utm_medium']}\n"
        . "UTM campaign: {$lead['utm_campaign']}\n"
        . "Дата: {$lead['created_at']}";
}

function sendEmail(array $config, array $lead): void
{
    $email = trim((string)($config['admin_email'] ?? ''));
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return;
    }

    $subject = '=?UTF-8?B?' . base64_encode('Новая заявка с сайта Автоэлектрик-Диагност') . '?=';
    $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? 'example.ru'));
    $host = preg_replace('/:\d+$/', '', $host) ?? 'example.ru';
    $host = preg_replace('/[^a-z0-9.-]/', '', $host) ?: 'example.ru';
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: no-reply@' . preg_replace('/^www\./', '', $host),
    ];

    @mail($email, $subject, leadMessage($lead), implode("\r\n", $headers));
}

function sendTelegram(array $config, array $lead): void
{
    $token = trim((string)($config['telegram_bot_token'] ?? ''));
    $chatId = trim((string)($config['telegram_chat_id'] ?? ''));
    if ($token === '' || $chatId === '') {
        return;
    }

    $url = 'https://api.telegram.org/bot' . rawurlencode($token) . '/sendMessage';
    $payload = http_build_query([
        'chat_id' => $chatId,
        'text' => leadMessage($lead),
        'disable_web_page_preview' => 'true',
    ]);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 8,
        ]);
        @curl_exec($ch);
        curl_close($ch);
        return;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $payload,
            'timeout' => 8,
        ],
    ]);
    @file_get_contents($url, false, $context);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(405, 'Форма принимает только POST-запросы.');
}

if (cleanText(field('honeypot'), 50) !== '') {
    respond(200, 'Спасибо. Если заявка корректна, мы свяжемся с вами.');
}

$postedToken = field('csrf_token');
$sessionToken = $_SESSION['csrf_token'] ?? '';
if ($postedToken === '' || $sessionToken === '' || !hash_equals((string)$sessionToken, $postedToken)) {
    respond(403, 'Сессия формы истекла. Обновите страницу и попробуйте ещё раз.');
}

$startedAt = (int)field('form_started_at');
$elapsed = time() - $startedAt;
if ($startedAt <= 0 || $elapsed < 3 || $elapsed > 86400) {
    respond(422, 'Форма отправлена слишком быстро или устарела. Обновите страницу и попробуйте ещё раз.');
}

$ipHash = ipHash(clientIp());
if (!checkRateLimit($ipHash)) {
    respond(429, 'Слишком много отправок за короткое время. Попробуйте позже или позвоните по телефону +7 (980) 000-66-62.');
}

$phone = normalizePhone(field('phone'));
$lead = [
    'created_at' => date('c'),
    'phone' => $phone,
    'name' => cleanText(field('name'), 80),
    'car' => cleanText(field('car'), 120),
    'service' => cleanText(field('service'), 160),
    'problem' => cleanText(field('problem'), 1000),
    'preferred_time' => cleanText(field('preferred_time'), 120),
    'page_url' => cleanText(field('page_url'), 300),
    'utm_source' => cleanText(field('utm_source'), 120),
    'utm_medium' => cleanText(field('utm_medium'), 120),
    'utm_campaign' => cleanText(field('utm_campaign'), 160),
    'ip_hash' => $ipHash,
];

$errors = [];
if (!isValidPhone($lead['phone'])) {
    $errors['phone'] = 'Укажите корректный телефон.';
}

if ($errors !== []) {
    respond(422, 'Проверьте поля формы.', $errors);
}

if (!saveLead($lead, (string)$config['lead_storage'])) {
    respond(500, 'Не удалось сохранить заявку. Пожалуйста, позвоните по телефону +7 (980) 000-66-62.');
}

sendEmail($config, $lead);
sendTelegram($config, $lead);

respond(200, 'Спасибо. Заявка отправлена, вам перезвонят для уточнения записи.');
