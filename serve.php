#!/usr/bin/env php
<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This script must be run from the command line:\n    php serve.php\n");
    exit(1);
}

$options = getopt('', ['host::', 'port::']);
$host = $options['host'] ?? '127.0.0.1';
$port = $options['port'] ?? '8000';
$hostPort = sprintf('%s:%s', $host, $port);
$docRoot = __DIR__;
$router = __DIR__ . DIRECTORY_SEPARATOR . 'router.php';

printf("Starting PHP built-in server at http://%s\n", $hostPort);
printf("Document root: %s\n", $docRoot);
printf("Router script: %s\n\n", $router);

$descriptorSpec = [
    0 => STDIN,
    1 => STDOUT,
    2 => STDERR,
];

$process = proc_open([
    PHP_BINARY,
    '-S',
    $hostPort,
    '-t',
    $docRoot,
    $router,
], $descriptorSpec, $pipes);

if (!is_resource($process)) {
    fwrite(STDERR, "Unable to start the PHP built-in server.\n");
    exit(1);
}

$exitCode = proc_close($process);
exit((int) $exitCode);
