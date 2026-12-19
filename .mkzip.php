<?php
$src = $argv[1]; $out = $argv[2];
$z = new ZipArchive(); $z->open($out, ZipArchive::CREATE | ZipArchive::OVERWRITE);
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) { $z->addFile($f->getPathname(), substr($f->getPathname(), strlen($src) + 1)); }
$z->close(); echo "zip ok\n";
