<?php
/**
 * Netzwerk page, top to bottom:
 *   1. Page header
 *   2. Opening statement: why the whole of society is needed (white card)
 *   3. Our role, next to the network graphic (Disinfo Awareness in the middle,
 *      the sectors around it, connected through us). Elements light up as the
 *      pointer comes near: initNetworkGraphic() in main.js.
 *   4. Why a network
 *   5. Link to the conference review, the network's first gathering
 *   6. Call to action, donation teaser
 * Content comes from app/data/netzwerk.php.
 *
 * @var array $netzwerk
 */

// Geometry of the graphic (units of its 600 × 600 viewBox).
$center = 300;
$radius = 200;   // centre → sectors
$hubR   = 78;    // our circle in the middle
$nodes  = [];
foreach ($netzwerk['sectors'] as $i => $sector) {
    $angle   = deg2rad(-90 + 60 * $i);
    $nodes[] = $sector + [
        'x' => round($center + $radius * cos($angle), 1),
        'y' => round($center + $radius * sin($angle), 1),
    ];
}
$count = count($nodes);

// Header graphic: an abstract web of points (x, y, radius in a 600 × 480
// viewBox; true = orange, pulsing). Points closer than $reach are linked.
$points = [
    [70, 110, 5], [150, 50, 4], [215, 150, 7], [110, 235, 5], [45, 330, 4],
    [175, 335, 6], [275, 255, 11, true], [305, 80, 5], [385, 165, 6], [345, 360, 5],
    [245, 430, 4], [445, 290, 9, true], [470, 100, 5], [550, 195, 5], [530, 365, 6],
    [430, 425, 4], [560, 55, 3], [95, 420, 3], [180, 235, 4, true], [400, 40, 3],
];
$reach = 150;
$links = [];
foreach ($points as $a => [$ax, $ay]) {
    foreach (array_slice($points, $a + 1, null, true) as $b => [$bx, $by]) {
        if (hypot($bx - $ax, $by - $ay) < $reach) {
            $links[] = [$a, $b];
        }
    }
}
ob_start();
?>
<svg class="web" viewBox="0 0 600 480" aria-hidden="true" focusable="false">
    <?php foreach ($links as [$a, $b]): ?>
        <?php $hot = !empty($points[$a][3]) || !empty($points[$b][3]); ?>
        <line class="<?= $hot ? 'web__link web__link--hot' : 'web__link' ?>" x1="<?= $points[$a][0] ?>" y1="<?= $points[$a][1] ?>" x2="<?= $points[$b][0] ?>" y2="<?= $points[$b][1] ?>" />
    <?php endforeach; ?>
    <?php foreach ($points as $i => $p): ?>
        <?php if (!empty($p[3])): ?>
            <circle class="web__pulse" cx="<?= $p[0] ?>" cy="<?= $p[1] ?>" r="<?= $p[2] ?>" style="animation-delay: <?= $i * 0.35 ?>s" />
        <?php endif; ?>
        <circle class="<?= !empty($p[3]) ? 'web__node web__node--hot' : 'web__node' ?>" cx="<?= $p[0] ?>" cy="<?= $p[1] ?>" r="<?= $p[2] ?>" />
    <?php endforeach; ?>
</svg>
<?php
$web = ob_get_clean();

view('partials/hero', [
    'title'   => $netzwerk['title'],
    'lead'    => $netzwerk['lead'],
    'graphic' => $web,
]);
?>

<section class="society-section" aria-labelledby="society-title">
    <div class="container">
        <div class="society fade-in">
            <h2 class="society__title" id="society-title"><?= accent($netzwerk['society']['title'], $netzwerk['society']['accent']) ?></h2>
            <div class="society__body">
                <?php foreach ($netzwerk['society']['text'] as $paragraph): ?>
                    <p class="society__text"><?= e($paragraph) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section network" aria-labelledby="network-title">
    <div class="container network__inner">
        <div class="network__body fade-in">
            <h2 class="network__title" id="network-title"><?= accent($netzwerk['hub']['title'], $netzwerk['hub']['accent']) ?></h2>
            <?php foreach ($netzwerk['hub']['text'] as $paragraph): ?>
                <p class="network__text"><?= e($paragraph) ?></p>
            <?php endforeach; ?>
        </div>

        <figure class="network__graphic fade-in delay-1" data-network>
            <svg class="network-graphic" viewBox="0 0 600 600" role="img" aria-label="<?= e(config('site.name')) ?> in der Mitte, verbunden mit <?= e(implode(', ', array_column($nodes, 'name'))) ?>">
                <!-- Every sector is linked with us. [data-near] with data-x/-y: see initNetworkGraphic(). -->
                <?php foreach ($nodes as $node): ?>
                    <line class="network-graphic__spoke" data-near data-x="<?= $node['x'] ?>" data-y="<?= $node['y'] ?>" x1="<?= $center ?>" y1="<?= $center ?>" x2="<?= $node['x'] ?>" y2="<?= $node['y'] ?>"/>
                <?php endforeach; ?>

                <g class="network-graphic__hub" data-near data-x="<?= $center ?>" data-y="<?= $center ?>">
                    <circle cx="<?= $center ?>" cy="<?= $center ?>" r="<?= $hubR ?>"/>
                    <text x="<?= $center ?>" y="<?= $center ?>" text-anchor="middle">
                        <tspan x="<?= $center ?>" dy="-0.15em">DISINFO</tspan>
                        <tspan x="<?= $center ?>" dy="1.05em">AWARENESS</tspan>
                    </text>
                </g>

                <?php foreach ($nodes as $node): ?>
                    <g class="network-graphic__node" data-near data-x="<?= $node['x'] ?>" data-y="<?= $node['y'] ?>">
                        <rect x="<?= $node['x'] - $node['width'] / 2 ?>" y="<?= $node['y'] - 22 ?>" width="<?= $node['width'] ?>" height="44" rx="22"/>
                        <text x="<?= $node['x'] ?>" y="<?= $node['y'] ?>" text-anchor="middle" dominant-baseline="central"><?= e($node['name']) ?></text>
                    </g>
                <?php endforeach; ?>
            </svg>
        </figure>
    </div>
</section>

<section class="section section--flush-top reasons" aria-labelledby="reasons-title">
    <div class="container">
        <h2 class="section-head__title reasons__title fade-in" id="reasons-title"><?= accent($netzwerk['reasons_title'], $netzwerk['reasons_accent']) ?></h2>
        <ul class="reasons__list" role="list">
            <?php foreach ($netzwerk['reasons'] as $i => [$statement, $text]): ?>
                <li class="<?= e(class_names('reason', fade_in($i))) ?>">
                    <h3 class="reason__title"><?= e($statement) ?></h3>
                    <p class="reason__text"><?= e($text) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="recap recap--flush" aria-labelledby="recap-title">
    <div class="container recap__inner">
        <figure class="recap__media fade-in">
            <?= image($netzwerk['start']['image'], $netzwerk['start']['alt'], '(min-width: 900px) 55vw, 100vw') ?>
        </figure>
        <div class="recap__body fade-in delay-1">
            <h2 class="recap__title" id="recap-title"><?= accent($netzwerk['start']['title'], $netzwerk['start']['accent']) ?></h2>
            <p class="recap__text"><?= e($netzwerk['start']['text']) ?></p>
            <a href="<?= e(data('konferenz')['path']) ?>" class="btn btn--outline btn--lg">
                <?= e($netzwerk['start']['button']) ?> <?= icon('arrow-right') ?>
            </a>
        </div>
    </div>
</section>

<?php
view('partials/cta', $netzwerk['cta'] + ['href' => '/kontakt.php?betreff=netzwerk']);

view('partials/donate-band', [
    'title'  => 'Demokratie ist kein Selbstläufer.',
    'accent' => 'Selbstläufer',
    'text'   => 'Jede Spende hält unsere Aufklärungsarbeit am Laufen – in Gemeinden, Schulen und Communities in ganz Österreich.',
    'button' => 'Jetzt spenden',
]);
