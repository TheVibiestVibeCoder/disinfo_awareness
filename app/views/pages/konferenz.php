<?php
/**
 * Rückblick on the stakeholder conference: page header, key takeaways, photo gallery.
 * Content comes from app/data/konferenz.php.
 *
 * @var array $konferenz
 */

view('partials/hero', [
    'title'   => $konferenz['title'],
    'lead'    => $konferenz['lead'],
    'image'   => $konferenz['hero']['image'],
    'alt'     => $konferenz['hero']['alt'],
]);
?>

<section class="section takeaways" aria-labelledby="takeaways-title">
    <div class="container">
        <h2 class="section-head__title takeaways__title fade-in" id="takeaways-title"><?= accent('Key Takeaways', 'Takeaways') ?></h2>
        <ul class="takeaways__list" role="list">
            <?php foreach ($konferenz['takeaways'] as [$statement, $text]): ?>
                <li class="takeaway fade-in">
                    <h3 class="takeaway__title"><?= e($statement) ?></h3>
                    <p class="takeaway__text"><?= e($text) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="gallery-section" aria-label="Fotos der Konferenz">
    <div class="container">
        <ul class="gallery" role="list">
            <?php foreach ($konferenz['photos'] as $i => $photo): ?>
                <?php $layout = $photo['layout'] ?? null; ?>
                <li class="<?= e(class_names('gallery__item', 'fade-in', $layout ? "gallery__item--{$layout}" : null)) ?>">
                    <?= image(
                        $photo['image'],
                        $photo['alt'],
                        $layout === 'wide' ? '(min-width: 1200px) 1200px, 100vw' : '(min-width: 900px) 50vw, 100vw',
                        ($i === 0 ? ['loading' => 'eager', 'fetchpriority' => 'high'] : [])
                        + (isset($photo['focus']) ? ['style' => '--focus: ' . $photo['focus']] : []),
                    ) ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="gallery__credit"><?= e($konferenz['credit']) ?></p>
    </div>
</section>

<?php
view('partials/cta', [
    'title'  => 'Beim nächsten Mal dabei sein',
    'text'   => 'Sie möchten über unsere nächsten Veranstaltungen informiert werden oder mit uns zusammenarbeiten? Schreiben Sie uns.',
    'button' => 'Kontakt aufnehmen',
    'href'   => '/kontakt.php?betreff=veranstaltung',
]);

view('partials/donate-band', [
    'title'  => 'Demokratie ist kein Selbstläufer.',
    'accent' => 'Selbstläufer',
    'text'   => 'Jede Spende hält unsere Aufklärungsarbeit am Laufen – in Gemeinden, Schulen und Communities in ganz Österreich.',
    'button' => 'Jetzt spenden',
]);
