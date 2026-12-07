<?php
/**
 * Page header of the subpages: big title, optional lead, optional photo.
 * (The home page opens with its own hero, see pages/home.php.)
 *
 * @var string|list<string> $title    Title; list items become line breaks
 * @var string|null         $lead     Optional paragraph below the title
 * @var string|null         $image    Optional photo (name in assets/img/), beside the text from 900px
 * @var string|null         $alt      Alt text of the photo
 * @var string|null         $graphic  Optional graphic instead of a photo: ready HTML (an inline SVG)
 * @var string|null         $variant  'compact' for short pages (contact, legal) — null for the default
 */

$variant ??= null;
$lead    ??= null;
$image   ??= null;
$alt     ??= '';
$graphic ??= null;
?>
<header class="<?= e(class_names('page-hero', $variant ? "page-hero--{$variant}" : null, ($image || $graphic) ? 'page-hero--media' : null)) ?>">
    <div class="container page-hero__inner">
        <div class="page-hero__text">
            <h1 class="page-hero__title"><?= lines($title) ?></h1>
            <?php if ($lead): ?>
                <p class="page-hero__lead"><?= e($lead) ?></p>
            <?php endif; ?>
        </div>
        <?php if ($image): ?>
            <figure class="page-hero__media">
                <?= image($image, $alt, '(min-width: 900px) 45vw, 100vw', ['loading' => 'eager', 'fetchpriority' => 'high']) ?>
            </figure>
        <?php elseif ($graphic): ?>
            <div class="page-hero__graphic"><?= $graphic ?></div>
        <?php endif; ?>
    </div>
</header>
