<?php
/**
 * Build static HTML output in dist/ for static hosts like Vercel.
 * Usage: php build.php
 */
declare(strict_types=1);

$root = __DIR__;
$dist = $root . '/dist';

function rrmdir(string $dir): void
{
    if (!is_dir($dir)) return;
    foreach (scandir($dir) as $item) {
        if ($item === '.' || $item === '..') continue;
        $path = $dir . '/' . $item;
        is_dir($path) ? rrmdir($path) : unlink($path);
    }
    rmdir($dir);
}

function rcopy(string $src, string $dst): void
{
    if (!is_dir($dst)) mkdir($dst, 0755, true);
    foreach (scandir($src) as $item) {
        if ($item === '.' || $item === '..') continue;
        $from = $src . '/' . $item;
        $to   = $dst . '/' . $item;
        is_dir($from) ? rcopy($from, $to) : copy($from, $to);
    }
}

function render_php(string $file, array $get = []): string
{
    $code = sprintf(
        '$_SERVER["SCRIPT_NAME"] = %s; $_SERVER["REQUEST_METHOD"] = "GET"; $_GET = %s; chdir(%s); ob_start(); require %s; echo ob_get_clean();',
        var_export('/' . basename($file), true),
        var_export($get, true),
        var_export(__DIR__, true),
        var_export($file, true)
    );
    $cmd = escapeshellarg(PHP_BINARY) . ' -d display_errors=0 -r ' . escapeshellarg($code);
    $out = [];
    $status = 0;
    exec($cmd, $out, $status);
    if ($status !== 0) {
        fwrite(STDERR, "Failed rendering {$file}\n");
        exit(1);
    }
    return implode("\n", $out);
}

function rewrite_html(string $html, bool $nested = false): string
{
    $prefix = $nested ? '../' : '';

    // Rewrite lift.php?type=<slug>
    $html = preg_replace_callback(
        '/href="lift\.php\?type=([a-z0-9-]+)"/',
        fn($m) => 'href="' . ($nested ? '' : 'lift/') . $m[1] . '.html"',
        $html
    );

    // Rewrite top-level .php links and form actions (with optional query/hash)
    $pages = ['index', 'about', 'lifts', 'services', 'gallery', 'contact'];
    foreach ($pages as $p) {
        $html = preg_replace(
            '/\b(href|action)="' . $p . '\.php([^"]*)"/',
            '$1="' . $prefix . $p . '.html$2"',
            $html
        );
    }

    // Rewrite asset paths for nested pages (dist/lift/*.html)
    if ($nested) {
        $html = preg_replace('/\b(href|src)="assets\//', '$1="../assets/', $html);
    }

    return $html;
}

rrmdir($dist);
mkdir($dist . '/lift', 0755, true);
rcopy($root . '/assets', $dist . '/assets');

$pages = [
    'index.php'    => 'index.html',
    'about.php'    => 'about.html',
    'lifts.php'    => 'lifts.html',
    'services.php' => 'services.html',
    'gallery.php'  => 'gallery.html',
    'contact.php'  => 'contact.html',
    '404.php'      => '404.html',
];

foreach ($pages as $src => $out) {
    $html = rewrite_html(render_php($root . '/' . $src), false);
    file_put_contents($dist . '/' . $out, $html);
    echo "Built dist/{$out}\n";
}

$lifts = require $root . '/includes/lifts.php';
foreach (array_keys($lifts) as $slug) {
    $html = rewrite_html(render_php($root . '/lift.php', ['type' => $slug]), true);
    file_put_contents($dist . '/lift/' . $slug . '.html', $html);
    echo "Built dist/lift/{$slug}.html\n";
}

echo "Done.\n";
