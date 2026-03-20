<?php

require_once __DIR__ . '/../src/Logger.php';

$logger = new Logger(__DIR__ . '/../logs/app.log');

$logger->info("Application started");
$logger->error("Something went wrong");