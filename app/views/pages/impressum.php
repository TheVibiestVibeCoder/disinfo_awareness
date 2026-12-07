<?php
/**
 * Legal notice (impressum.php).
 */

view('partials/hero', [
    'variant' => 'compact',
    'title'   => 'Impressum',
    'lead'    => 'Informationen gemäß §5 (1) ECG, § 25 MedienG, § 63 GewO und § 14 UGB.',
]);
?>

<div class="legal container">
    <section class="legal-section" aria-labelledby="legal-verein">
        <h2 class="legal-section__title" id="legal-verein">Vereinsdaten</h2>
        <div class="legal-section__body">
            <dl class="data-list">
                <div class="data-row">
                    <dt class="data-row__label">Vollständiger Name</dt>
                    <dd class="data-row__value">Disinfo Awareness – Verein zur Aufklärung über Desinformation und FIMI (Foreign Information Manipulation Interference) zur Stärkung der Informationsresilienz</dd>
                </div>
                <div class="data-row">
                    <dt class="data-row__label">ZVR-Zahl</dt>
                    <dd class="data-row__value">1154237575</dd>
                </div>
                <div class="data-row">
                    <dt class="data-row__label">Zustellanschrift</dt>
                    <dd class="data-row__value">Staudingergasse 8/6<br>1200 Wien<br>Österreich</dd>
                </div>
                <div class="data-row">
                    <dt class="data-row__label">Zuständige Behörde</dt>
                    <dd class="data-row__value">Landespolizeidirektion Wien, Referat Vereins-, Versammlungs- und Medienrechtsangelegenheiten</dd>
                </div>
                <div class="data-row">
                    <dt class="data-row__label">Kontakt</dt>
                    <dd class="data-row__value"><a href="/kontakt.php" class="text-link">Zum Kontaktformular</a></dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="legal-section" aria-labelledby="legal-vertretung">
        <h2 class="legal-section__title" id="legal-vertretung">Vertretung</h2>
        <div class="legal-section__body">
            <dl class="data-list">
                <div class="data-row">
                    <dt class="data-row__label">Obmann</dt>
                    <dd class="data-row__value">Markus Schwinghammer</dd>
                </div>
                <div class="data-row">
                    <dt class="data-row__label">Obmann-Stellvertreter</dt>
                    <dd class="data-row__value">Mag. Robert Buchhaus</dd>
                </div>
                <div class="data-row">
                    <dt class="data-row__label">Vertretungsregelung</dt>
                    <dd class="data-row__text">Der/Die Obmann/Obfrau vertritt den Verein nach außen. Der/Die Stellvertreter/in vertritt ihn/sie im Falle der Verhinderung.</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="legal-section" aria-labelledby="legal-rechtliches">
        <h2 class="legal-section__title" id="legal-rechtliches">Rechtliches</h2>
        <div class="legal-section__body prose">
            <h3 class="legal-heading">Urheberrecht</h3>
            <p>Die Inhalte dieser Webseite unterliegen, soweit dies rechtlich möglich ist, diversen Schutzrechten (z. B. dem Urheberrecht). Jegliche Verwendung oder Verbreitung von bereitgestelltem Material, welche urheberrechtlich untersagt ist, bedarf schriftlicher Zustimmung des Webseitenbetreibers.</p>
            <p>Die Urheberrechte Dritter werden vom Betreiber dieser Webseite mit größter Sorgfalt beachtet. Sollten Sie trotzdem auf eine Urheberrechtsverletzung aufmerksam werden, bitten wir um einen entsprechenden Hinweis. Bei Bekanntwerden derartiger Rechtsverletzungen werden wir den betroffenen Inhalt umgehend entfernen.</p>

            <h3 class="legal-heading">Haftungsausschluss</h3>
            <p>Trotz sorgfältiger inhaltlicher Kontrolle übernimmt der Webseitenbetreiber dieser Webseite keine Haftung für die Inhalte externer Links. Für den Inhalt der verlinkten Seiten sind ausschließlich deren Betreiber verantwortlich. Sollten Sie dennoch auf ausgehende Links aufmerksam werden, welche auf eine Webseite mit rechtswidriger Tätigkeit oder Information verweisen, ersuchen wir um dementsprechenden Hinweis, um diese nach § 17 Abs. 2 ECG umgehend zu entfernen.</p>

            <p class="legal-note">Grundlegende Richtung (Blattlinie): Information über die Tätigkeit des Vereins sowie Förderung der Medienkompetenz und Resilienz gegen Desinformation.</p>
        </div>
    </section>

    <section class="legal-section" aria-labelledby="legal-bilder">
        <h2 class="legal-section__title" id="legal-bilder">Bildnachweise</h2>
        <div class="legal-section__body prose">
            <h3 class="legal-heading">Fotografie</h3>
            <p>Einige auf dieser Website verwendete Fotografien wurden über <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a> bezogen und werden gemäß der <a href="https://unsplash.com/license" target="_blank" rel="noopener">Unsplash-Lizenz</a> verwendet. Die Unsplash-Lizenz erlaubt die kostenlose Nutzung der Bilder für kommerzielle und nicht-kommerzielle Zwecke ohne Namensnennung. Wir bedanken uns bei der Unsplash-Community und den jeweiligen Fotograf:innen für die Bereitstellung ihres Bildmaterials.</p>
            <ul>
                <?php foreach (array_unique(data('bildnachweise'), SORT_REGULAR) as [$photographer, $source, $link]): ?>
                    <li><a href="<?= e($link) ?>" target="_blank" rel="noopener"><?= e($photographer) ?></a> (<?= e($source) ?>)</li>
                <?php endforeach; ?>
            </ul>        </div>
    </section>
</div>
