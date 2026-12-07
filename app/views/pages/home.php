<?php
/**
 * Home page (index.php), top to bottom:
 *   1. Our motto, set large
 *   2. Rückblick on the stakeholder conference (app/data/konferenz.php)
 *   3. Our main project (the 'featured' one): its title in photos, and its
 *      five chapters as a strip, each linking into the project page
 *   4. The other projects as cards
 *   5. The upcoming event (only while there is one)
 *   6. Donation teaser
 *
 * @var array      $projects  app/data/projects.php
 * @var array|null $event     upcoming_event()
 */

$featured = current(array_filter($projects, static fn (array $project): bool => !empty($project['featured'])));
$others   = array_values(array_filter($projects, static fn (array $project): bool => empty($project['featured'])));

// Photos inside the letters of the main project's title, one per line (slide index, focus point).
$titlePhotos = [[0, 'center 58%'], [1, 'center 82%']];
?>

<section class="motto" aria-labelledby="motto-title">
    <div class="container">
        <h1 class="motto__title" id="motto-title">
            <span class="motto__line"><span class="motto__word">Desinformation</span> <span class="motto__word accent">erkennen.</span></span>
            <span class="motto__line"><span class="motto__word">Demokratie</span> <span class="motto__word accent">stärken.</span></span>
        </h1>
    </div>
</section>

<?php $recap = data('konferenz'); ?>
<section class="recap recap--flush recap--quiet" aria-labelledby="recap-title">
    <div class="container recap__inner">
        <figure class="recap__media fade-in">
            <?= image($recap['card']['image'], $recap['card']['alt'], '(min-width: 900px) 55vw, 100vw') ?>
        </figure>
        <div class="recap__body fade-in delay-1">
            <p class="label">Rückblick · 27. November 2026</p>
            <h2 class="recap__title" id="recap-title"><?= accent($recap['card']['title'], 'Stakeholder-Konferenz') ?></h2>
            <p class="recap__text"><?= e($recap['card']['text']) ?></p>
            <a href="<?= e($recap['path']) ?>" class="btn btn--outline btn--lg">
                <?= e($recap['card']['button']) ?> <?= icon('arrow-right') ?>
            </a>
        </div>
    </div>
</section>

<section class="feature" aria-labelledby="feature-title">
    <div class="feature__intro container">
        <p class="label">Unser Hauptprojekt</p>
        <div class="feature__stage">
            <h2 class="feature__title" id="feature-title">
                <a href="<?= e($featured['path']) ?>" class="feature__link">
                    <?php foreach ($featured['title'] as $i => $line): ?>
                        <?php [$slide, $focus] = $titlePhotos[$i % count($titlePhotos)]; ?>
                        <?php $photo = $featured['slides'][$slide]['image']; ?>
                        <span class="<?= e(class_names('feature__line', str_ends_with($line, '-') ? 'feature__line--hyphen' : null)) ?>" style="--photo: url('<?= e(image_url($photo, 1600)) ?>'); --photo-small: url('<?= e(image_url($photo, 800)) ?>'); --photo-focus: <?= e($focus) ?>"><?= e($line) ?></span>
                    <?php endforeach; ?>
                </a>
            </h2>
        </div>
        <p class="feature__lead"><?= e($featured['card']['text']) ?></p>
        <div class="button-row feature__actions">
            <a href="/kontakt.php?betreff=<?= e($featured['subject']) ?>" class="btn btn--primary btn--lg">Projekt anfragen</a>
            <a href="<?= e($featured['path']) ?>" class="btn btn--outline btn--lg">Projekt ansehen</a>
        </div>
    </div>

    <nav class="chapters container" aria-label="<?= e($featured['name']) ?> in fünf Schritten">
        <ol class="chapters__list" role="list">
            <?php foreach ($featured['slides'] as $i => $slide): ?>
                <li class="chapter">
                    <a href="<?= e($featured['path']) ?>#kapitel-<?= $i + 1 ?>" class="chapter__link">
                        <?= image($slide['thumb'], '', '3.25rem', ['class' => 'chapter__thumb']) ?>
                        <span class="chapter__text">
                            <span class="chapter__title"><?= e($slide['title']) ?></span>
                        </span>
                        <span class="icon-btn icon-btn--sm chapter__arrow"><?= icon('arrow-up-right') ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
</section>

<section class="section projects" id="projekte" aria-labelledby="projekte-title">
    <div class="container">
        <header class="section-head fade-in">
            <h2 class="section-head__title" id="projekte-title"><?= accent('Weitere Projekte', 'Projekte') ?></h2>
        </header>
        <div class="projects__list">
            <?php foreach ($others as $i => $project): ?>
                <?php view('partials/project-card', ['project' => $project, 'delay' => $i]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($event): ?>
    <section class="event-section" id="veranstaltung" aria-labelledby="event-title">
        <div class="container">
            <article class="event fade-in">
                <div class="event__date" aria-hidden="true">
                    <p class="event__day"><?= e($event['day']) ?></p>
                    <p class="event__time"><?= e($event['time']) ?></p>
                </div>
                <div class="event__body">
                    <h2 class="event__title" id="event-title"><?= accent($event['title'], $event['accent']) ?></h2>
                    <p class="event__text"><?= e($event['text']) ?></p>
                    <a href="/kontakt.php?betreff=veranstaltung" class="btn btn--light btn--lg">
                        <?= e($event['button']) ?> <?= icon('arrow-right') ?>
                    </a>
                </div>
            </article>
        </div>
    </section>
<?php endif; ?>

<?php
view('partials/donate-band', [
    'title'  => 'Demokratie braucht Rückhalt.',
    'accent' => 'Rückhalt',
    'text'   => 'Mit Ihrer Spende ermöglichen Sie unabhängige Aufklärung – österreichweit, niedrigschwellig, wirkungsorientiert.',
    'button' => 'Jetzt spenden',
]);
