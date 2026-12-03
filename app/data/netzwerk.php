<?php
/**
 * Netzwerk page (netzwerk.php, template: app/views/pages/netzwerk.php)
 * and its link in navigation, footer and sitemap ('path').
 *
 * 'sectors' are the six nodes of the network graphic, clockwise from the top.
 * 'width' is the width of a node's pill in the graphic's own units (600 × 600):
 * long names need a wider pill.
 */

return [
    'path'  => '/netzwerk.php',
    'title' => ['Stärker', 'im Netzwerk'],
    'lead'  => 'Desinformation lässt sich nicht von einer Stelle aus lösen. Deshalb bauen wir in den kommenden Jahren ein Netzwerk auf, das Expert:innen aus Wissenschaft, Verwaltung, Zivilgesellschaft, Wirtschaft, Medien und Bildung zusammenbringt, in Österreich und darüber hinaus.',
    'meta'  => [
        'title'       => 'Netzwerk – Gemeinsam gegen Desinformation | Disinfo Awareness',
        'og_title'    => 'Stärker im Netzwerk',
        'description' => 'Disinfo Awareness baut ein Netzwerk gegen Desinformation auf: Expert:innen aus Wissenschaft, Verwaltung, Zivilgesellschaft, Wirtschaft, Medien und Bildung, in Österreich und darüber hinaus.',
    ],

    // Opening statement below the page header: why the whole of society is needed.
    'society' => [
        'title'  => 'Desinformation betrifft alle. Die Antwort auch.',
        'accent' => 'alle',
        'text'   => [
            'Desinformation zielt auf das Vertrauen in Institutionen, Medien und Wissenschaft. Sie wirkt im Gemeinderat genauso wie im Klassenzimmer, in Redaktionen und in Unternehmen.',
            'Deshalb setzen wir auf einen Whole-of-Society-Ansatz: Verwaltung, Wissenschaft, Medien, Wirtschaft und Zivilgesellschaft tragen gemeinsam Verantwortung und erreichen zusammen mehr als jede Seite allein. Unser Netzwerk bringt sie an einen Tisch.',
        ],
    ],

    'hub' => [
        'title'  => 'Wir sind die Drehscheibe',
        'accent' => 'Drehscheibe',
        'text'   => [
            'An Desinformation arbeiten viele: in Ministerien und Behörden, an Universitäten, in Redaktionen, in Unternehmen, in Vereinen und Schulen. Oft wissen sie wenig voneinander.',
            'Wir holen sie an einen Tisch, schaffen Formate für den Austausch und sorgen dafür, dass Wissen dort ankommt, wo es gebraucht wird.',
        ],
    ],
    'sectors' => [
        ['name' => 'Wissenschaft',      'width' => 164],
        ['name' => 'Verwaltung',        'width' => 150],
        ['name' => 'Medien',            'width' => 116],
        ['name' => 'Wirtschaft',        'width' => 146],
        ['name' => 'Bildung',           'width' => 124],
        ['name' => 'Zivilgesellschaft', 'width' => 206],
    ],

    'reasons_title'  => 'Warum ein Netzwerk',
    'reasons_accent' => 'Netzwerk',
    'reasons' => [
        ['Gute Lösungen entstehen im Gespräch.', 'Es braucht Formate für den Austausch, auch in größerem Rahmen. Erst wenn Menschen aus unterschiedlichen Bereichen miteinander reden, entstehen Ideen, die in der Praxis tragen.'],
        ['Synergien nutzen, Doppelungen vermeiden.', 'Viele arbeiten am selben Problem, oft parallel. Das Netzwerk macht sichtbar, wer was tut, damit Ressourcen gezielt eingesetzt werden und Projekte aufeinander aufbauen.'],
    ],

    // Link to the conference review: the first gathering of the network.
    'start' => [
        'image'  => 'konferenz/netzwerken',
        'alt'    => 'Teilnehmende der Stakeholder-Konferenz im Austausch an Stehtischen',
        'title'  => 'Der Auftakt: unsere Stakeholder-Konferenz',
        'accent' => 'Auftakt',
        'text'   => 'Am 27. November 2026 kamen mehr als 80 Teilnehmende an der Central European University in Wien zusammen. Ein Anfang, auf dem wir aufbauen.',
        'button' => 'Zum Rückblick',
    ],

    'cta' => [
        'title'  => 'Teil des Netzwerks werden',
        'text'   => 'Sie arbeiten zu Desinformation, egal in welchem Bereich? Wir freuen uns, Sie kennenzulernen.',
        'button' => 'Kontakt aufnehmen',
    ],
];
