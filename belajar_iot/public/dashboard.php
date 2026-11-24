<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
send_security_headers();
require_admin();
json_response(Device::dashboardPayload());
