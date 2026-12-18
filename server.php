<?php

$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$public = realpath(__DIR__.'/public');
$requested = realpath(__DIR__.'/public'.$uri);

if ($public && $requested && str_starts_with($requested, $public.DIRECTORY_SEPARATOR) && is_file($requested)) {
    return false;
}

require_once __DIR__.'/public/index.php';
