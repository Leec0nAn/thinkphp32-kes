<?php
// PHP5.6 引导：从 Composer 加载本仓库 ThinkPHP/Library/ 中的适配代码。
require_once __DIR__ . '/bootstrap.php';
$regressionPaths = \KingbaseTestSuite\Support\Bootstrap::paths();
require_once \KingbaseTestSuite\Support\Bootstrap::root() . '/vendor/autoload.php';
if (!getenv('THINKPHP32_PATH')) {
    putenv('THINKPHP32_PATH=' . dirname($regressionPaths['thinkphp_base']));
}
