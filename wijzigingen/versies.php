<?php

/**
 * De versies van de Cisomatic, de nieuwste bovenaan. De bovenste is de versie
 * die nu draait; de voettekst, de pagina met wijzigingen en de verantwoording
 * onder elk document lezen hem hier. Hoe de nummers werken, staat in
 * ../README.md, onder Versies.
 *
 * Alleen gegevens, geen code. Per versie: het nummer, de datum als JJJJ-MM-DD,
 * en in een paar korte zinnen wat er veranderd is.
 */

declare(strict_types=1);

return [
    [
        'versie' => '1.3.15',
        'datum' => '2026-12-01',
        'wijzigingen' => [
            'Een antwoord met meer regels staat in het document nu als lijst met punten, en niet meer als losse korte '
                . 'alinea’s. Dat leest rustiger. Lange alinea’s blijven gewone tekst.',
            'Dit geldt voor de IAMA, de DPIA, de AI-scan, fit/gap 1.0 en het CIO-oordeel.',
        ],
    ],
    [
        'versie' => '1.3.14',
        'datum' => '2026-12-01',
        'wijzigingen' => [
            'In het document staat elke vraag nu in een gekleurde balk. Zo zie je beter waar de vraag ophoudt en het '
                . 'antwoord begint. Dat geldt voor het .odt-bestand en voor het document op de pagina.',
            'In het .odt-bestand begint de tekst nu een stuk lager, en niet meer direct onder het logo.',
        ],
    ],
    [
        'versie' => '1.3.13',
        'datum' => '2026-11-24',
        'wijzigingen' => [
            'Achter de schermen: de notities zeggen nu dat je de Cisomatic alleen in de eigen repo verandert, en niet '
                . 'op hayobethlehem.nl.',
        ],
    ],
    [
        'versie' => '1.3.12',
        'datum' => '2026-11-24',
        'wijzigingen' => [
            'Achter de schermen: een nieuwe versie gaat nu meteen naar hayobethlehem.nl, en niet meer via Codeberg.',
            'De wijzigingen die alleen op hayobethlehem.nl stonden, zitten nu ook in de bron. De versies zijn opnieuw '
                . 'genummerd, zodat er één lijst is.',
        ],
    ],
    [
        'versie' => '1.3.11',
        'datum' => '2026-11-24',
        'wijzigingen' => [
            'Het woord Rijksoverheid valt in Word niet meer van het lint af. Lint en woord zijn nu samen één plaatje, '
                . 'helemaal bovenaan de pagina.',
            'De documenten lezen makkelijker. Er is meer ruimte tussen de regels, de alinea’s en de koppen.',
            'In de quickscans staat bij elke stap voor het archief eerst kort waarom, en daaronder in een lijst wat je '
                . 'doet. Lange alinea’s zijn korter, en de termijnen voor een incidentmelding staan in een tabel.',
            'In de verantwoording staan de bronnen onder elkaar, en de controle in vier stappen.',
        ],
    ],
    [
        'versie' => '1.3.10',
        'datum' => '2026-11-24',
        'wijzigingen' => [
            'Je kunt een document nu ook zonder de webapp maken, op de opdrachtregel. De scripts staan in de map '
                . 'tools.',
            'Het ene script geeft alle vragen van een formulier op een rij. Het andere maakt van je antwoorden het '
                . 'document en het antwoordbestand, net als de webapp. Het zegt ook wat nog ontbreekt.',
        ],
    ],
    [
        'versie' => '1.3.9',
        'datum' => '2026-11-24',
        'wijzigingen' => [
            'Een host kan in config.php met bij_bezoek iets laten doen bij elk los bezoek, zoals tellen van welke site '
                . 'iemand kwam.',
        ],
    ],
    [
        'versie' => '1.3.8',
        'datum' => '2026-11-19',
        'wijzigingen' => [
            'Gebruikt de toepassing geen generatieve AI, dan staat er in de AI-scan ook geen tabel meer over '
                . 'generatieve AI.',
        ],
    ],
    [
        'versie' => '1.3.7',
        'datum' => '2026-11-19',
        'wijzigingen' => [
            'De business case kent nu een project dat aansluit bij een voorziening van het Rijk of van een andere '
                . 'overheid. Dat telt bij toets 4 als in orde, en niet als een andere route.',
            'De laatste vervolgstap klopt nu ook als de quickscan er al is.',
        ],
    ],
    [
        'versie' => '1.3.6',
        'datum' => '2026-11-19',
        'wijzigingen' => [
            'De vraag waar de data van de cloud staat, heeft nu overal dezelfde keuzes: in de quickscans, de DPIA en de '
                . 'soevereiniteitsscan. Er is een keuze bij: alleen in de EU.',
            'In een dossier gaat dat antwoord zo goed mee naar elk formulier. Eerder viel het soms weg.',
        ],
    ],
    [
        'versie' => '1.3.5',
        'datum' => '2026-11-19',
        'wijzigingen' => [
            'De DPIA vraagt nu of de gegevens ook een AI-model trainen, testen of verbeteren, en waarvoor ze eerst '
                . 'verzameld zijn.',
            'Is dat zo, dan komt er een risico bij: trainingsdata buiten het doel, met maatregelen voor de '
                . 'trainingsset.',
        ],
    ],
    [
        'versie' => '1.3.4',
        'datum' => '2026-11-19',
        'wijzigingen' => [
            'De IAMA heeft een nieuw deel: standpunten per rol. Per rol zet je wat er op het spel staat, de grootste '
                . 'zorg, de voorwaarde en het advies. Ook zet je waar de rollen het oneens waren.',
            'Het document zet de standpunten in een bijlage, na het besluit.',
        ],
    ],
    [
        'versie' => '1.3.3',
        'datum' => '2026-11-18',
        'wijzigingen' => [
            'Op de pagina van een dossier download je nu alle documenten. Dat kan per document, of alles samen in '
                . 'één zip, met het projectbestand erbij.',
            'Is een document verouderd? Dan maakt de download het opnieuw, met de antwoorden van nu.',
        ],
    ],
    [
        'versie' => '1.3.2',
        'datum' => '2026-11-18',
        'wijzigingen' => [
            'De business case is korter. Er zijn minder vragen, en de uitleg bij de vragen is korter.',
            'Het document van de business case is half zo lang. Elke toets is nu één tabel, met de uitkomst eronder.',
            'In quickscan 2.0 kun je bij de soorten informatie kiezen voor ‘Geen gegevens’. Dan vallen de vragen over '
                . 'gevoeligheid, privacy en archief weg.',
        ],
    ],
    [
        'versie' => '1.3.1',
        'datum' => '2026-11-03',
        'wijzigingen' => [
            'Elk formulier heeft nu een vragenlijst als .odt, om op papier of in Word in te vullen. De link staat '
                . 'boven het formulier.',
            'Vragen die bij elkaar horen, zoals de vragen bij één risico, staan in de vragenlijst samen in één blok.',
            'In de AI-scan staat bij elke vraag wanneer hij geldt, en bij welk antwoord de scan stopt.',
            'In het CIO-oordeel staat bij de vraag naar het oordeel hoe het formulier een oordeel voorstelt.',
        ],
    ],
    [
        'versie' => '1.3',
        'datum' => '2026-11-03',
        'wijzigingen' => [
            'Alle documenten hebben nu de Rijkshuisstijl: het lint met het woordmerk, de letter Rijks Sans en de '
                . 'kleuren van het Rijk.',
            'De letters zitten in het document. LibreOffice toont ze ook als ze niet op je computer staan.',
            'De kanalenscan sociale media heeft een vragenlijst als .odt, om op papier of in Word in te vullen. De '
                . 'link staat boven het formulier.',
            'In de vragenlijst is elke vraag een blok met een nummer. Bovenaan staat de vraag, en wanneer hij geldt. '
                . 'Daaronder vul je in.',
            'Per platform zie je wat binnen het kader valt. Met de punten in stap 4 bepaal je zelf de uitkomst.',
        ],
    ],
    [
        'versie' => '1.2.5',
        'datum' => '2026-10-26',
        'wijzigingen' => [
            'De teksten in alle formulieren zijn nagelezen en waar nodig herschreven.',
            'Woorden als AI-scan, AI-verordening en CIO-oordeel zijn nu goed gespeld, met een koppelteken.',
        ],
    ],
    [
        'versie' => '1.2.4',
        'datum' => '2026-10-26',
        'wijzigingen' => [
            'Quickscan 2.0 vraagt bij elk nieuw systeem om een risicoafweging. Dat staat in de BIO2, bij maatregel '
                . '5.08.01.',
            'Het advies zegt nu wanneer de quickscan om een volledige risicoanalyse vraagt. Dat is een keuze van de '
                . 'quickscan, geen eis uit de BIO2.',
            'Kan de organisatie bijna niet overstappen naar een andere leverancier? Dan vraagt de quickscan niet meer om '
                . 'een volledige risicoanalyse. Wel om een risicoafweging vóór het contract (BIO2 5.20.06).',
        ],
    ],
    [
        'versie' => '1.2.3',
        'datum' => '2026-10-26',
        'wijzigingen' => [
            'Quickscan 2.0 is gecontroleerd met de tekst van de Cyberbeveiligingsregeling sector overheid.',
            'Bij de meldplicht noemt het advies nu ook gerubriceerde informatie van de NAVO en de EU.',
            'Het advies zegt nu dat gepland onderhoud geen significant incident is.',
        ],
    ],
    [
        'versie' => '1.2.2',
        'datum' => '2026-10-26',
        'wijzigingen' => [
            'In quickscan 2.0 en fit/gap 2.0 stonden een paar verkeerde nummers van BIO2-maatregelen. Die zijn '
                . 'verbeterd. Een antwoordbestand van fit/gap 2.0 dat je eerder hebt opgeslagen, kun je gewoon weer '
                . 'inladen.',
            'De meldplicht volgt nu de termijnen en de woorden van de Cyberbeveiligingswet.',
            'Onder elk formulier staat nu op welke documenten het is gebaseerd.',
        ],
    ],
    [
        'versie' => '1.2.1',
        'datum' => '2026-10-26',
        'wijzigingen' => [
            'De quickscan en de fit/gap voor de BIO 1 heten nu quickscan 1.0 en fit/gap 1.0.',
            'Quickscan 2.0 volgt bij de te beschermen belangen nu precies de tabel uit de regeling. Daardoor krijgen '
                . 'meer systemen TBB 4.',
            'Het document van fit/gap 2.0 laat nu per onderdeel van de zorgplicht uit de Cyberbeveiligingswet zien '
                . 'of de dienst voldoet.',
            'Onderaan elke pagina staat de versie van de Cisomatic, met een link naar deze pagina.',
        ],
    ],
    [
        'versie' => '1.2',
        'datum' => '2026-10-15',
        'wijzigingen' => [
            'Nieuw: dossiers. Daarmee bundel je alle formulieren van een project. Een antwoord dat in meer formulieren '
                . 'voorkomt, vul je maar één keer in.',
        ],
    ],
    [
        'versie' => '1.1',
        'datum' => '2026-10-13',
        'wijzigingen' => [
            'Nieuw: fit/gap 1.0 en fit/gap 2.0. Daarmee laat een leverancier zien of de dienst aan de eisen voldoet.',
            'Elk document heeft nu een kenmerk en een hoofdstuk Verantwoording.',
            'De kanalenscan volgt de kaders van 1 oktober 2026.',
            'Op de voordeur heeft elk formulier een icoon.',
        ],
    ],
    [
        'versie' => '1.0',
        'datum' => '2026-10-01',
        'wijzigingen' => [
            'De eerste versie, met negen formulieren.',
        ],
    ],
];
