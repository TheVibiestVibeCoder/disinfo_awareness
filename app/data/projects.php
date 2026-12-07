<?php
/**
 * The four project areas, in the order shown on the site.
 *
 * Each entry feeds:
 *   - the home page: the 'featured' project opens the page as its hero
 *     ('title', 'card.text', 'slides'), the others get a card ('name', 'card')
 *   - its own project page                     ('meta', 'lead', 'slides' or 'sections', 'cta')
 *   - navigation, footer and sitemap           ('name', 'path')
 * Template of the project pages: app/views/pages/project.php
 *
 * Text is plain text and gets escaped — EXCEPT 'sections.*.text', which is
 * trusted HTML so paragraphs can use <strong>.
 * Lists of strings ('title', 'image_title') are rendered with line breaks.
 *
 * Photos are names in assets/img/ without the width suffix, e.g. 'projekte/diaspora-1'
 * for projekte/diaspora-1-800.webp + projekte/diaspora-1-1600.webp.
 * How to replace a photo: design/Design-Baseline.md, section "Fotos austauschen".
 *
 * 'subject' preselects the subject of the contact form behind the CTA button
 * (a key of config('contact.subjects')).
 */

return [
    'gemeinde' => [
        'path'     => '/gemeinde.php',
        'name'     => 'Gemeinde-Aufklärung',
        'title'    => ['Gemeinde-', 'Aufklärung'],
        'featured' => true,  // our main project: opens the home page
        'subject'  => 'workshop',
        'card'     => [
            'text' => 'Desinformation unterscheidet nicht zwischen Stadt und Land – die Abwehr sollte das auch nicht. Wir gewinnen Multiplikator:innen vor Ort, damit Resilienz auch abseits urbaner Zentren entsteht.',
        ],
        'meta' => [
            'title'        => 'Gemeinde-Aufklärung – Resilienz abseits urbaner Zentren | Disinfo Awareness',
            'og_title'     => 'Gemeinde-Aufklärung – Resilienz abseits urbaner Zentren',
            'description'  => 'Wir gewinnen Multiplikator:innen vor Ort, damit Resilienz gegen Desinformation auch abseits urbaner Zentren entsteht. Gemeinde-Aufklärung in ländlichen Regionen.',
            'og_image_alt' => 'Gemeinde-Aufklärung gegen Desinformation',
        ],
        'lead'   => 'Desinformation unterscheidet nicht zwischen Stadt und Land – die Abwehr sollte das auch nicht. Wir gewinnen Multiplikator:innen vor Ort.',
        // The project description as five slides. Photos 1–4 are Unsplash placeholders
        // until photos from our own events are chosen.
        'slides' => [
            [
                'title'  => 'Wo Kampagnen nicht hinkommen',
                'text'   => 'Staatliche Aufklärung erreicht vor allem urbane, politisch interessierte Menschen. Ländliche Regionen sind unterversorgt und gerade deshalb besonders exponiert.',
                'image'  => 'gemeinde/slide-1',
                'thumb'  => 'gemeinde/thumb-1',
                'alt'    => 'Weite Felder mit einem Bauernhof unter dem Abendhimmel',
                            ],
            [
                'title'  => 'Wir kommen in die Gemeinde',
                'text'   => 'Wir gehen in den Gemeindesaal, ins Vereinslokal und an den Stammtisch, also dorthin, wo Information über persönliche Gespräche läuft.',
                'image'  => 'gemeinde/slide-2',
                'thumb'  => 'gemeinde/thumb-2',
                'alt'    => 'Rustikale Gaststube mit Holztischen und Bleiglasfenstern',
                            ],
            [
                'title' => 'Dialog statt Frontalvortrag',
                'text'  => 'Uns geht es nicht um Debatten über richtig oder falsch. Wir sprechen über Themen, vermitteln Wissen und machen Akteure, Mechanismen und das System dahinter verständlich. Der Austausch ist uns dabei viel wert, denn gerade in polarisierten Zeiten braucht es das Gespräch.',
                'image' => 'gemeinde/slide-3',
                'thumb' => 'gemeinde/thumb-3',
                'alt'   => 'Mehrere Menschen sitzen an einem Holztisch, man sieht Hände mit Stift und Notizblock',
            ],
            [
                'title' => 'Vertrauen ist der Hebel',
                'text'  => 'Wir gewinnen Multiplikator:innen vor Ort: Bürgermeister:innen, Gemeinderät:innen, Vereinsvorstände, Lehrkräfte und Bürger:innen, denen der Zusammenhalt nicht egal ist und die ihr Wissen glaubwürdig weitertragen. Mit ihnen bauen wir ein Netzwerk auf, das das Thema langfristig in der Gemeinde hält.',
                'image' => 'gemeinde/slide-4',
                'thumb' => 'gemeinde/thumb-4',
                'alt'   => 'Ältere Frau im Gespräch an einem Tisch',
            ],
            [
                'title' => 'Resilienz, die bleibt',
                'text'  => 'Das Wissen wandert in Familie, Verein und Gemeinderat und stärkt so ganze Ortschaften.',
                'image' => 'gemeinde/slide-5',
                'thumb' => 'gemeinde/thumb-5',
                'alt'   => 'Markus Schwinghammer von Disinfo Awareness hält einen Vortrag über ausländische Informationsmanipulation',
                'focus' => '80% center',  // keeps the speaker in view when the photo is cropped
            ],
        ],
        'cta' => [
            'title'  => 'Mitmachen',
            'text'   => 'Sie möchten Ihre Gemeinde oder Ihren Verein für Desinformation wappnen? Wir kommen zu Ihnen.',
            'button' => 'Gemeinde anfragen',
        ],
    ],

    'ngobusiness' => [
        'path'    => '/ngobusiness.php',
        'name'    => 'NGO-Business',
        'title'   => ['NGO-', 'Business'],
        'subject' => 'partnerschaft',
        'card'    => [
            'text'  => 'Eine österreichweite Kampagne nutzt parlamentarische Anfragen gezielt gegen den Zivilsektor. Wir zeigen datengetrieben, was dahintersteckt.',
            'image' => 'projekte/ngobusiness-1',
            'alt'   => 'Pallas-Athene-Brunnen vor dem österreichischen Parlament in Wien',
        ],
        'meta' => [
            'title'        => 'NGO-Business – Parlamentarische Anfragen als Instrument | Disinfo Awareness',
            'og_title'     => 'NGO-Business – Parlamentarische Anfragen als Instrument',
            'description'  => 'Eine österreichweite Kampagne nutzt parlamentarische Anfragen gezielt gegen den Zivilsektor. Disinfo Awareness zeigt datengetrieben, was dahintersteckt.',
            'og_image_alt' => 'NGO-Business Analyse',
        ],
        'lead'     => 'Eine österreichweite Kampagne nutzt parlamentarische Anfragen gezielt gegen den Zivilsektor. Wir zeigen datengetrieben, was dahintersteckt.',
        'sections' => [
            [
                'title' => 'Koordinierter Druck auf den Zivilsektor',
                'text'  => [
                    'Unter dem Schlagwort „NGO-Business“ werden gemeinnützige Organisationen als Geschäft auf Kosten der Allgemeinheit dargestellt.',
                    'Seit 2025 häufen sich parlamentarische Anfragen, die gezielt auf NGOs und zivilgesellschaftliche Organisationen abzielen – nicht zur parlamentarischen Kontrolle, sondern zur <strong>Stigmatisierung des gesamten Sektors</strong>, als Teil einer Welle, die wir derzeit in ganz Europa gegen die Zivilgesellschaft beobachten.',
                    'Das Muster ist systematisch: ähnliche Anfragetexte, koordinierte Medienverwertung, strategisches Framing. Wir dokumentieren und analysieren diese Kampagne.',
                ],
                'image'       => 'projekte/ngobusiness-1',
                'alt'         => 'Pallas-Athene-Brunnen vor dem österreichischen Parlament in Wien',
                'image_title' => ['Muster', 'sichtbar machen'],
            ],
            [
                'title' => 'Unsere Analyse',
                'text'  => [
                    'Wir werten Anfragetexte, Zeitpunkte und Medienberichterstattung systematisch aus und machen Muster sichtbar, die im einzelnen Dokument nicht erkennbar sind.',
                    'Ein geschwächter Zivilsektor ist ein geschwächtes demokratisches System. Unsere Dokumentation gibt NGOs und der Öffentlichkeit eine fundierte Grundlage – <strong>transparent, quellenbasiert, widerlegbar</strong>.',
                    'Darüber hinaus arbeiten wir gerne mit NGOs und der Zivilgesellschaft zusammen: Wir <strong>schulen Organisationen darin, sich vor gezielten Angriffen koordinierter Akteure zu schützen</strong>.',
                ],
                'image'       => 'projekte/ngobusiness-2',
                'alt'         => 'Grüne Zeichenkolonnen auf einem dunklen Bildschirm',
                'image_title' => ['Daten &', 'Fakten'],
            ],
        ],
        'cta' => [
            'title'  => 'Mehr erfahren',
            'text'   => 'Sie sind Teil des Zivilsektors, interessieren sich für eine Schulung oder möchten unsere Analyse unterstützen? Melden Sie sich.',
            'button' => 'Kontakt aufnehmen',
        ],
    ],

    'schulprojekte' => [
        'path'    => '/schulprojekte.php',
        'name'    => 'Schulprojekte',
        'title'   => ['Schul-', 'projekte'],
        'subject' => 'workshop',
        // New photos from the EP workshop will replace the current ones.
        'card' => [
            'text'  => 'Wir stärken junge Menschen im kritischen Umgang mit Informationen – mit Workshops an Schulen und Schulungen für Multiplikator:innen der Jugend- und Bildungsarbeit.',
            'image' => 'projekte/schulprojekte-cover',
            'alt'   => 'Workshop von Disinfo Awareness: Ein Referent spricht vor jungen Zuhörer:innen, auf dem Bildschirm ein Spiel über Verschwörungserzählungen',
        ],
        'meta' => [
            'title'        => 'Schulprojekte – Medienkompetenz der nächsten Generation | Disinfo Awareness',
            'og_title'     => 'Schulprojekte – Medienkompetenz der nächsten Generation',
            'description'  => 'Wir stärken junge Menschen im kritischen Umgang mit Informationen – mit Workshops an Schulen und Schulungen für Multiplikator:innen der Jugend- und Bildungsarbeit. Österreichweit.',
            'og_image_alt' => 'Schulprojekte gegen Desinformation',
        ],
        'lead'     => 'Wir stärken junge Menschen im kritischen Umgang mit Informationen – mit Workshops an Schulen und Schulungen für Multiplikator:innen der Jugend- und Bildungsarbeit.',
        'sections' => [
            [
                'title' => 'Warum Schulen?',
                'text'  => [
                    'Junge Menschen sind gleichzeitig eine der wichtigsten Zielgruppen gezielter Informationsmanipulation und eine der wirkungsvollsten Gruppen für nachhaltige Resilienzbildung.',
                    'Wer früh lernt, manipulative Muster zu erkennen, trägt dieses Wissen ein Leben lang – und gibt es weiter. <strong>Der Multiplikator-Effekt in Schulen ist enorm.</strong>',
                ],
                'image'       => 'projekte/schulprojekte-1',
                'alt'         => 'Leerer Unterrichtsraum mit gelben Stühlen an einem Tisch vor einem Whiteboard',
                'image_title' => ['Wissen für', 'die Zukunft'],
            ],
            [
                'title' => 'Mehr als Medienkompetenz',
                'text'  => [
                    'Quellen prüfen allein reicht nicht. Unsere Workshops zeigen, <strong>warum</strong> Desinformation wirkt: welche psychologischen Mechanismen sie nutzt, wer dahintersteckt und wie man sich davor schützt.',
                    'Interaktive Einheiten von 2–4 Stunden, angepasst ab der 5. Schulstufe. Wir kommen zu euch – österreichweit.',
                    'Außerdem schulen wir <strong>Multiplikator:innen der Jugend- und Bildungsarbeit</strong>: Lehrkräfte, Jugendarbeiter:innen und Trainer:innen, die das Wissen in ihre eigene Arbeit mitnehmen.',
                ],
                'image'       => 'projekte/schulprojekte-cover',
                'alt'         => 'Workshop von Disinfo Awareness: Ein Referent spricht vor jungen Zuhörer:innen, auf dem Bildschirm ein Spiel über Verschwörungserzählungen',
                'image_title' => ['Praxis &', 'Interaktion'],
            ],
        ],
        'cta' => [
            'title'  => 'Workshop anfragen',
            'text'   => 'Sie sind Lehrkraft, Schulleitung oder in der Jugend- und Bildungsarbeit tätig und möchten einen Workshop buchen? Wir melden uns bei Ihnen.',
            'button' => 'Anfrage senden',
        ],
    ],

    'diaspora' => [
        'path'    => '/diaspora.php',
        'name'    => 'Diaspora-Aufklärung',
        'title'   => ['Diaspora-', 'Aufklärung'],
        'subject' => 'partnerschaft',
        'card'    => [
            'text'  => 'Diaspora-Communities sind oft besonders exponiert gegenüber gezielter Informationsmanipulation – und werden in der Aufklärungsarbeit häufig vergessen. Wir ändern das.',
            'image' => 'projekte/diaspora-2',
            'alt'   => 'Viele Hände liegen übereinander als Zeichen des Zusammenhalts',
        ],
        'meta' => [
            'title'        => 'Diaspora-Aufklärung – Gezielte Unterstützung für exponierte Communities | Disinfo Awareness',
            'og_title'     => 'Diaspora-Aufklärung – Gezielte Unterstützung für exponierte Communities',
            'description'  => 'Diaspora-Communities sind oft besonders exponiert gegenüber gezielter Informationsmanipulation – und werden häufig vergessen. Disinfo Awareness ändert das.',
            'og_image_alt' => 'Diaspora-Aufklärung gegen Desinformation',
        ],
        'lead'     => 'Diaspora-Communities sind oft besonders exponiert gegenüber gezielter Informationsmanipulation – und werden in der Aufklärungsarbeit häufig vergessen. Wir ändern das.',
        'sections' => [
            [
                'title' => 'Zwischen zwei Informationsräumen',
                'text'  => [
                    'Diaspora-Communities bewegen sich in zwei Informationsräumen gleichzeitig: dem ihres Herkunftslands und dem in Österreich. Staatliche Akteure nutzen das gezielt aus – oft mit Inhalten in der Muttersprache und in Kanälen, auf die von außen kaum jemand schaut.',
                    'Die meisten Aufklärungsangebote gibt es <strong>nur auf Deutsch</strong>, und sie erreichen vor allem Menschen, die sich ohnehin schon damit beschäftigen. Viele Communities kommen darin schlicht nicht vor.',
                ],
                'image'       => 'projekte/diaspora-1',
                'alt'         => 'Eine Hand scrollt auf dem Smartphone durch russischsprachige Telegram-Kanäle',
                'image_title' => ['Vergessene', 'Zielgruppe'],
            ],
            [
                'title' => 'Unser Ansatz',
                'text'  => [
                    'Wir arbeiten mit Community-Organisationen, Vereinen und Kultureinrichtungen zusammen. Sie genießen nicht nur das Vertrauen ihrer Communities, sie bringen auch viel Wissen und Erfahrung aus ihrer eigenen Vereinsarbeit mit: Sie wissen, welche Themen gerade bewegen, und schauen in Räume, in die wir selbst keinen Einblick haben. Deshalb ist uns der <strong>Austausch auf Augenhöhe</strong> so wichtig.',
                    'Gemeinsam entwickeln wir <strong>zielorientierte Workshop-Formate</strong> und Materialien, die interkulturell verankert sind.',
                ],
                'image'       => 'projekte/diaspora-2',
                'alt'         => 'Viele Hände liegen übereinander als Zeichen des Zusammenhalts',
                'image_title' => ['Vertrauen &', 'Kooperation'],
            ],
        ],
        'cta' => [
            'title'  => 'Kooperieren',
            'text'   => 'Sie vertreten eine Community-Organisation oder möchten ein gemeinsames Aufklärungsformat entwickeln? Wir freuen uns auf den Austausch.',
            'button' => 'Kooperation anfragen',
        ],
    ],
];
