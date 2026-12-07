<?php
/**
 * Rückblick auf die Stakeholder-Konferenz zu Desinformation (27.11.2026, CEU).
 *
 * Feeds the page konferenz.php (template: app/views/pages/konferenz.php)
 * and its link in the "Konferenz" menu, the footer and the sitemap ('path').
 *
 * Photos are names in assets/img/ without the width suffix (see projects.php).
 * 'layout' places a photo in the gallery: 'wide' spans the full width,
 * 'tall' (portrait photo) spans two rows, no value = one tile.
 */

return [
    'path'    => '/konferenz.php',
    'name'    => 'Stakeholder-Konferenz',
    'title'   => ['Das war unsere', 'Stakeholder-', 'Konferenz zu', 'Desinformation'],
    'lead'    => 'Am 27. November 2026 haben wir gemeinsam mit dem FWF-Exzellenzcluster Knowledge in Crisis an der Central European University (CEU) in Wien eine Stakeholder-Konferenz zum Thema Desinformation veranstaltet. Mehr als 80 Teilnehmende aus Verwaltung, Ministerien, Diplomatie, Wissenschaft, Zivilgesellschaft, Medien und Wirtschaft kamen zusammen, um sich über aktuelle Herausforderungen und gemeinsame Lösungsansätze auszutauschen.',
    'meta'    => [
        'title'        => 'Rückblick: Stakeholder-Konferenz zu Desinformation | Disinfo Awareness',
        'og_title'     => 'Das war unsere Stakeholder-Konferenz zu Desinformation',
        'description'  => 'Rückblick auf die Stakeholder-Konferenz zu Desinformation an der CEU in Wien am 27. November 2026: mehr als 80 Teilnehmende, sieben Key Takeaways und Fotos.',
        'og_image_alt' => 'Stakeholder-Konferenz zu Desinformation an der Central European University',
    ],
    // Photo beside the page title.
    'hero' => [
        'image' => 'konferenz/panel-1',
        'alt'   => 'Panel „Wenn Desinformation real wird“: drei Gäste und eine Moderatorin auf der Bühne',
    ],
    // Teaser on the home page, below the motto.
    'card' => [
        'image'  => 'konferenz/saal',
        'alt'    => 'Blick über das Publikum auf die Leinwand mit dem Titel der Stakeholder-Konferenz',
        'title'  => 'Das war unsere Stakeholder-Konferenz',
        'accent' => 'Konferenz',
        'text'   => 'Am 27. November 2026 haben wir an der Central European University Zivilgesellschaft, Wissenschaft, Verwaltung, Wirtschaft und Medien an einen Tisch gebracht. Hier finden Sie Eindrücke vom Nachmittag.',
        'button' => 'Zum Rückblick',
    ],
    // Key takeaways: a short statement in bold, then the explanation.
    'takeaways' => [
        ['Desinformation betrifft uns alle.', 'Sie ist kein Problem „der anderen“, sondern prägt unser gesamtes Umfeld. Um ihr zu begegnen, müssen wir verstehen, wo sie ihren Ursprung hat und warum Menschen für sie empfänglich sind. Oft liegt die Antwort in fehlendem Vertrauen in Institutionen, Medien und Wissenschaft.'],
        ['Es braucht mehr Ressourcen.', 'Staatliche und nicht-staatliche Organisationen sowie der Privatsektor leisten bereits zentrale Arbeit. Um Desinformation langfristig etwas entgegenzusetzen, braucht es nachhaltige Finanzierung und verlässliche Unterstützung.'],
        ['Austausch über Sektorgrenzen hinweg ist notwendig.', 'Verwaltung, Wissenschaft, Medien, Wirtschaft und Zivilgesellschaft müssen regelmäßig und interdisziplinär zusammenarbeiten, denn kein Sektor kann diese Herausforderung allein bewältigen.'],
        ['Die Wissenschaft muss stärker eingebunden werden.', 'Ein gemeinsames Verständnis des Themas und eine geteilte Faktenbasis sind die Grundlage für wirksames Handeln. Forschungserkenntnisse müssen schneller in der Praxis ankommen, und Erfahrungen aus der Praxis in die Forschung zurückfließen.'],
        ['Resilienz statt reiner Abwehr.', 'Desinformation wird sich nie vollständig verhindern lassen. Statt sich allein auf ihre Bekämpfung zu konzentrieren, sollten wir die Gesellschaft widerstandsfähiger machen.'],
        ['Bildung wirkt.', 'Kompetenz im Umgang mit Desinformation lässt sich vermitteln, von der Schule bis zur Erwachsenenbildung. Bestehende Initiativen müssen ausgebaut und gezielt gefördert werden.'],
        ['Jede und jeder kann einen Beitrag leisten.', 'Auch innerhalb der eigenen Organisation lassen sich Wissen und Zeit bündeln, um dem Thema mehr Gewicht zu geben.'],
    ],
    'credit' => 'Fotos: © Antje Wolm',
    'photos' => [
        [
            'image'  => 'konferenz/saal',
            'alt'    => 'Blick über das Publikum auf die Leinwand mit dem Titel der Konferenz',
            'layout' => 'wide',
        ],
        [
            'image' => 'konferenz/panel-1',
            'alt'   => 'Panel „Wenn Desinformation real wird“: drei Gäste und eine Moderatorin auf der Bühne',
        ],
        [
            'image' => 'konferenz/panel-2',
            'alt'   => 'Panel „Die richtige Strategie“: Gäste im Gespräch mit der Moderatorin',
        ],
        [
            'image'  => 'konferenz/gespraech',
            'alt'    => 'Drei Teilnehmer im Gespräch am Rand der Konferenz',
            'layout' => 'tall',
            'focus'  => '50% 35%',
        ],
        [
            'image' => 'konferenz/vortrag',
            'alt'   => 'Ein Vortragender am Pult vor der Leinwand der Stakeholder-Konferenz, davor das Publikum',
        ],
        [
            'image' => 'konferenz/publikum',
            'alt'   => 'Das Publikum verfolgt die Veranstaltung, viele fotografieren die Präsentation',
        ],
        [
            'image'  => 'konferenz/netzwerken',
            'alt'    => 'Teilnehmende im Austausch an Stehtischen in der Pause',
            'layout' => 'wide',
        ],
    ],
];
