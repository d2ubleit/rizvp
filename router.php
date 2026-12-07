<?php
$p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (file_exists(__DIR__.$p)) return false;
http_response_code(404);
readfile(__DIR__.'/404.html');