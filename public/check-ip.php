<?php
declare(strict_types=1);
header('Content-Type: text/plain; charset=utf-8');
$ip = @file_get_contents('https://api.ipify.org');
echo $ip ?: 'Could not detect outbound IP. Ask hosting support for PHP outbound IP.';
