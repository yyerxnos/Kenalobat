<?php

function versioned_asset_url(string $path): string
{
    $url = '/KenalObat/' . $path;
    $file = dirname(__DIR__) . '/' . $path;

    if (!is_file($file)) {
        return $url;
    }

    return $url . '?v=' . filemtime($file);
}
