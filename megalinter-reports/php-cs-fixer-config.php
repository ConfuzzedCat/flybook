<?php

$config = require '/action/lib/.automation/.php-cs-fixer.dist.php';
$finder = $config->getFinder();
if ($finder instanceof \Symfony\Component\Finder\Finder) {
    $finder->exclude(['.git', 'megalinter-reports']);
}
return $config;
