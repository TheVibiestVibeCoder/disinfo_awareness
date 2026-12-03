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

view('partials/hero', [
    'title' => $netzwerk['title'],
    'lead'  => $netzwerk['lead'],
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
    'text'   => 'Jede Spende hält unsere Aufklärungsarbeit am Laufen – unabhängig, unbestechlich, wirkungsorientiert.',
    'button' => 'Jetzt spenden',
]);
