<?php
/**
 * Team page: page header and the team gallery (behaviour: initTeamGallery() in main.js).
 *
 * @var array $team  app/data/team.php
 */

view('partials/hero', [
    'title' => ['Das Team'],
    'lead'  => 'Expertise in hybriden Bedrohungen, strategischer Kommunikation und Wirtschaftsanalyse. Wir übersetzen komplexe Strukturen in wirksame Aufklärung.',
]);
?>

<section class="team" aria-label="Teammitglieder">
    <div class="container">
        <ul class="team-gallery" role="list" data-team-gallery data-carousel>
            <?php foreach ($team as $i => $member): ?>
                <?php view('partials/team-card', ['member' => $member, 'active' => $i === 0]) ?>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php
view('partials/donate-band', [
    'title'  => 'Demokratie braucht Rückhalt.',
    'accent' => 'Rückhalt',
    'text'   => 'Mit Ihrer Spende ermöglichen Sie unabhängige Aufklärung – österreichweit, niedrigschwellig, wirkungsorientiert.',
    'button' => 'Jetzt spenden',
]);
