<?php
/**
 * Site header: logo, main navigation, donate button — and the menu dialog for small screens.
 * Behaviour: initHeader(), initNavMenu(), initMobileMenu() in main.js.
 *
 * @var string $path  URL path of the current page, to mark the active link.
 */

$event = upcoming_event();

// Main navigation in order: dropdown menus ('items') and plain links ('href').
// Menu items: 'name', 'path', optional 'tag' (small pill next to the name).
$projectItems = array_map(static fn (array $project): array => [
    'name' => $project['name'],
    'path' => $project['path'],
    'tag'  => !empty($project['featured']) ? 'Hauptprojekt' : null,
], array_values(data('projects')));

$nav = array_values(array_filter([
    ['id' => 'nav-projekte', 'label' => 'Projekte', 'items' => $projectItems],
    ['href' => data('netzwerk')['path'], 'label' => 'Netzwerk'],
    ['id' => 'nav-konferenz', 'label' => 'Konferenz', 'items' => [
        ['name' => 'Stakeholder-Konferenz 2026', 'path' => data('konferenz')['path'], 'tag' => 'Rückblick'],
    ]],
    $event ? ['href' => '/#veranstaltung', 'label' => 'Veranstaltung'] : null,
    ['href' => '/team.php', 'label' => 'Team'],
    ['href' => '/kontakt.php', 'label' => 'Kontakt'],
]));

$menus = array_filter($nav, static fn (array $entry): bool => isset($entry['items']));
$links = array_filter($nav, static fn (array $entry): bool => isset($entry['href']));

$current = static fn (string $href): ?string => $href === $path ? 'page' : null;
$ariaCurrent = static fn (string $href): string => $href === $path ? 'aria-current="page"' : '';
?>
<header class="site-header" data-site-header>
    <div class="site-header__inner container">
        <a href="/" class="site-header__logo" <?= $ariaCurrent('/') ?>><?= e(config('site.name')) ?></a>

        <nav class="site-nav" aria-label="Hauptnavigation">
            <ul class="site-nav__list" role="list">
                <?php foreach ($nav as $entry): ?>
                    <?php if (isset($entry['items'])): ?>
                        <?php $isCurrent = in_array($path, array_column($entry['items'], 'path'), true); ?>
                        <li class="site-nav__item site-nav__item--menu" data-nav-menu>
                            <button type="button" class="<?= e(class_names('site-nav__link', $isCurrent ? 'is-current' : null)) ?>" aria-expanded="false" aria-controls="<?= e($entry['id']) ?>">
                                <?= e($entry['label']) ?> <?= icon('chevron-down', 'icon site-nav__chevron') ?>
                            </button>
                            <ul class="site-nav__menu" id="<?= e($entry['id']) ?>" role="list">
                                <?php foreach ($entry['items'] as $item): ?>
                                    <li>
                                        <a href="<?= e($item['path']) ?>" class="site-nav__menu-link" <?= $ariaCurrent($item['path']) ?>>
                                            <?= e($item['name']) ?>
                                            <?php if ($item['tag']): ?><span class="site-nav__tag"><?= e($item['tag']) ?></span><?php endif; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="site-nav__item">
                            <a href="<?= e($entry['href']) ?>" class="site-nav__link" <?= $ariaCurrent($entry['href']) ?>><?= e($entry['label']) ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="site-header__actions">
            <a href="/spenden.php" class="btn btn--donate btn--sm" <?= $ariaCurrent('/spenden.php') ?>>Spenden</a>
            <button type="button" class="icon-btn site-header__menu-button" aria-haspopup="dialog" aria-controls="mobile-menu" data-menu-open>
                <?= icon('menu') ?>
                <span class="visually-hidden">Menü öffnen</span>
            </button>
        </div>
    </div>
</header>

<dialog class="mobile-menu" id="mobile-menu" aria-label="Menü" data-mobile-menu>
    <div class="mobile-menu__bar container">
        <a href="/" class="site-header__logo"><?= e(config('site.name')) ?></a>
        <button type="button" class="icon-btn" data-menu-close>
            <?= icon('close') ?>
            <span class="visually-hidden">Menü schließen</span>
        </button>
    </div>

    <nav class="mobile-menu__body container" aria-label="Hauptnavigation">
        <?php foreach ($menus as $menu): ?>
            <p class="label"><?= e($menu['label']) ?></p>
            <ul class="mobile-menu__projects" role="list">
                <?php foreach ($menu['items'] as $item): ?>
                    <li>
                        <a href="<?= e($item['path']) ?>" class="mobile-menu__project" <?= $ariaCurrent($item['path']) ?>>
                            <?= e($item['name']) ?>
                            <?php if ($item['tag']): ?><span class="site-nav__tag"><?= e($item['tag']) ?></span><?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>

        <ul class="mobile-menu__links" role="list">
            <?php foreach ($links as $link): ?>
                <li><a href="<?= e($link['href']) ?>" class="mobile-menu__link" <?= $ariaCurrent($link['href']) ?>><?= e($link['label']) ?></a></li>
            <?php endforeach; ?>
        </ul>

        <div class="mobile-menu__footer">
            <a href="/spenden.php" class="btn btn--donate btn--lg btn--block">Jetzt spenden</a>
            <p class="mobile-menu__legal">
                <a href="/impressum.php">Impressum</a>
                <a href="/datenschutz.php">Datenschutz</a>
            </p>
        </div>
    </nav>
</dialog>
