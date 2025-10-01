<?php

declare(strict_types = 1);

use App\App;
use App\Config;
use App\Container;
use App\Service\EmailService;

require_once __DIR__ . '/../src/vendor/autoload.php';

$container = new Container();

(new App($container))->boot();

$container->get(EmailService::class)->sendQueuedEmails();