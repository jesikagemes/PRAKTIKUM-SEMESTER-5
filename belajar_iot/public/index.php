<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
send_security_headers();
require_admin();

render_admin('devices/index', [
    'pageTitle' => 'Perangkat Sensor',
    'activeNav' => 'devices',
    'devices' => Device::all(),
]);
