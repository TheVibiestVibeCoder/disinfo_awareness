<?php
declare(strict_types=1);

// Content: app/data/netzwerk.php · Template: app/views/pages/netzwerk.php
require __DIR__ . '/app/bootstrap.php';

$netzwerk = data('netzwerk');

render_page('netzwerk', $netzwerk['meta'] + ['path' => $netzwerk['path']], ['netzwerk' => $netzwerk]);
