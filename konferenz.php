<?php
declare(strict_types=1);

// Content: app/data/konferenz.php · Template: app/views/pages/konferenz.php
require __DIR__ . '/app/bootstrap.php';

$konferenz = data('konferenz');

render_page('konferenz', $konferenz['meta'] + [
    'path'    => $konferenz['path'],
    'og_type' => 'article',
], ['konferenz' => $konferenz]);
