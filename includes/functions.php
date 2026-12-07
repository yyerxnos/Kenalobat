<?php

function kenalobat_base_path(): string
{
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $project = realpath(dirname(__DIR__));

    if ($root === false || $project === false) {
        return '';
    }

    $root = rtrim(str_replace('\\', '/', $root), '/');
    $project = str_replace('\\', '/', $project);

    if ($project === $root) {
        return '';
    }

    if (str_starts_with($project, $root . '/')) {
        return substr($project, strlen($root));
    }

    return '';
}

function kenalobat_url(string $path = ''): string
{
    return kenalobat_base_path() . '/' . ltrim($path, '/');
}

function versioned_asset_url(string $path): string
{
    $path = ltrim($path, '/');
    $url = kenalobat_url($path);
    $file = dirname(__DIR__) . '/' . $path;

    if (!is_file($file)) {
        return $url;
    }

    return $url . '?v=' . filemtime($file);
}