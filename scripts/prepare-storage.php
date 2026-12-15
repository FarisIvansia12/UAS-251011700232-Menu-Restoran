<?php

$source = dirname(__DIR__).'/storage/app/public';
$target = dirname(__DIR__).'/public/storage';

if (!is_dir($source)) {
    exit(0);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($iterator as $item) {
    $relativePath = substr($item->getPathname(), strlen($source) + 1);
    $destination = $target.'/'.$relativePath;

    if ($item->isDir()) {
        if (!is_dir($destination) && !mkdir($destination, 0775, true) && !is_dir($destination)) {
            throw new RuntimeException('Tidak dapat membuat direktori storage publik.');
        }

        continue;
    }

    if (!copy($item->getPathname(), $destination)) {
        throw new RuntimeException('Tidak dapat menyalin file storage publik.');
    }
}
