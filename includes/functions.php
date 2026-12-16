<?php
// Tempat menyimpan komentar & pesan kontak:
//  1) Upstash Redis (env KV_REST_API_URL + KV_REST_API_TOKEN)  -> permanen, dipakai di Vercel
//  2) folder storage/ (jika bisa ditulis)                      -> dipakai di komputer lokal / XAMPP
//  3) folder sementara /tmp                                    -> cadangan di Vercel tanpa Redis (hilang saat server restart)
$__store = __DIR__ . '/../storage';
if (!(is_dir($__store) && is_writable($__store))) $__store = sys_get_temp_dir() . '/portfolio-storage';
define('COMMENTS_FILE', $__store . '/comments.json');
define('MESSAGES_FILE', $__store . '/messages.json');
unset($__store);
const LANGS = ['id', 'en'];

/** Bahasa aktif: ?lang=en  >  cookie  >  'id' (default). */
function current_lang() {
    static $lang = null;
    if ($lang !== null) return $lang;
    $lang = $_GET['lang'] ?? $_COOKIE['lang'] ?? 'id';
    if (!in_array($lang, LANGS, true)) $lang = 'id';
    if (isset($_GET['lang']) && !headers_sent()) {
        setcookie('lang', $lang, ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
    }
    return $lang;
}

/** Teks antarmuka dari config/lang/{id,en}.php */
function t($key) {
    static $dict = null;
    if ($dict === null) $dict = require __DIR__ . '/../config/lang/' . current_lang() . '.php';
    return $dict[$key] ?? $key;
}

/** Pilih versi bahasa dari data ['id' => '..', 'en' => '..']; string biasa dikembalikan apa adanya. */
function tr($v) {
    return is_array($v) ? ($v[current_lang()] ?? reset($v)) : $v;
}

/** Escape teks untuk HTML. */
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

/** Path file di dalam folder assets/. */
function asset($path) { return 'assets/' . ltrim($path, '/'); }

/** Muat file di partials/ dengan variabel yang diberikan. */
function partial($name, array $vars = []) {
    extract($vars);
    require __DIR__ . '/../partials/' . $name . '.php';
}

function fmt_date($iso) {
    $t = strtotime($iso) ?: time();
    return date('j', $t) . ' ' . t('months')[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}

/** Konfigurasi Upstash Redis dari environment variable (null jika belum diatur). */
function kv_conf() {
    static $c = false;
    if ($c === false) {
        $u = getenv('KV_REST_API_URL')   ?: getenv('UPSTASH_REDIS_REST_URL')   ?: '';
        $t = getenv('KV_REST_API_TOKEN') ?: getenv('UPSTASH_REDIS_REST_TOKEN') ?: '';
        $c = ($u !== '' && $t !== '') ? [rtrim($u, '/'), $t] : null;
    }
    return $c;
}

/** Kirim perintah ke Upstash lewat REST. $path '' = satu perintah, '/pipeline' = banyak perintah. */
function kv_call($path, array $body) {
    $c = kv_conf();
    if (!$c) return null;
    $ch = curl_init($c[0] . $path);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $c[1], 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT        => 5,
    ]);
    $res = curl_exec($ch); // curl_close() tidak perlu lagi (usang sejak PHP 8.5)
    $j = json_decode((string)$res, true);
    return is_array($j) ? $j : null;
}

function kv_key($file) { return 'portfolio:' . basename($file, '.json'); }

function kv_decode(array $rows) {
    $out = [];
    foreach ($rows as $r) { $d = json_decode((string)$r, true); if (is_array($d)) $out[] = $d; }
    return $out;
}

function read_list($file) {
    if (kv_conf()) {
        $r = kv_call('', ['LRANGE', kv_key($file), 0, 499]);
        return kv_decode(is_array($r['result'] ?? null) ? $r['result'] : []);
    }
    if (!is_file($file)) return [];
    $d = json_decode((string)file_get_contents($file), true);
    return is_array($d) ? $d : [];
}

/** Tambah item ke paling atas file JSON (aman untuk akses bersamaan). */
function append_item($file, array $item, $cap = 500) {
    if (kv_conf()) {
        $k = kv_key($file);
        $r = kv_call('/pipeline', [
            ['LPUSH', $k, json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
            ['LTRIM', $k, 0, $cap - 1],
            ['LRANGE', $k, 0, $cap - 1],
        ]);
        $rows = $r[2]['result'] ?? null;
        return is_array($rows) ? kv_decode($rows) : null;
    }
    $dir = dirname($file);
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $fh = @fopen($file, 'c+');
    if (!$fh) return null;
    flock($fh, LOCK_EX);
    $list = json_decode((string)stream_get_contents($fh), true);
    if (!is_array($list)) $list = [];
    array_unshift($list, $item);
    $list = array_slice($list, 0, $cap);
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($list, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    return $list;
}

function json_input() {
    $d = json_decode((string)file_get_contents('php://input'), true);
    return is_array($d) ? $d : [];
}

function clean($v, $max) {
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', (string)$v);
    return mb_substr(trim((string)$v), 0, $max);
}

function json_out(array $d, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($d, JSON_UNESCAPED_UNICODE);
    exit;
}

function require_post() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') json_out(['ok' => false, 'error' => t('api.method')], 405);
}
