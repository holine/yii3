<?php

declare(strict_types=1);

use Yiisoft\Yii\Runner\Http\HttpApplicationRunner;

$root = dirname(__DIR__);

require_once $root . '/vendor/autoload.php';

$runner = new HttpApplicationRunner(
    rootPath: $root,
    debug: true,
);
$runner->run();
