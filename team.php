<?php
declare(strict_types=1);

// Content: app/data/team.php · Template: app/views/pages/team.php
require __DIR__ . '/app/bootstrap.php';

render_page('team', [
    'title'       => 'Team – Die Menschen hinter Disinfo Awareness',
    'description' => 'Das Team von Disinfo Awareness: Expertise in hybriden Bedrohungen, strategischer Kommunikation und Wirtschaftsanalyse für wirksame Aufklärung gegen Desinformation.',
    'path'        => '/team.php',
], [
    'team' => data('team'),
]);
