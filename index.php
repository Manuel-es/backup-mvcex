<?php
chdir(__DIR__ . '/view');
ob_start(function ($html) {
    return preg_replace('/<head>/i', '<head><base href="/mvcex/view/">', $html, 1);
});
require __DIR__ . '/view/index.php';
