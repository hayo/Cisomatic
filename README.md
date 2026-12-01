# Cisomatic

Webformulieren voor het papierwerk rond een IT-project. Je kiest een formulier,
beantwoordt de vragen stap voor stap, en krijgt meteen een document:
op de pagina, en als OpenDocument-tekst (`.odt`).

Demo: https://hayobethlehem.nl/forge/cisomatic

Er zijn nu elf formulieren:

- **[businesscase](businesscase/README.md)**: de business case en intaketoets,
  vóór alles. Vijf toetsen: is het nodig, kan het zonder nieuw systeem, is er al
  iets, is het jullie taak, en kunnen jullie het dragen? Met een advies aan het
  MT over het risico.
- **[quickscan2](quickscan2/README.md)**: quickscan 2.0, voor de BIO2 en de
  Cyberbeveiligingswet, voor ministeries, diensten en agentschappen. Te
  beschermen belangen, cloudbeleid 2026, BIO2-maatregelen, analyses.
- **[socialemedia](socialemedia/README.md)**: de kanalenscan voor sociale media,
  voor het Rijk. Volgt één kanaal door de hele cyclus: starten, de jaarlijkse
  toets, en vertrekken. Levert een comply or explain, of een exitplan.
- **[quickscan](quickscan/README.md)**: quickscan 1.0, de IB & Privacy Quickscan
  op de BIO 1. Welk beveiligingsniveau geldt, welke eisen, welke analyses.
- **[dpia](dpia/README.md)**: een Data Protection Impact Assessment in de opbouw
  van het Model DPIA Rijksdienst.
- **[aiscan](aiscan/README.md)**: de AI-scan, op de Beslishulp AI-verordening van
  BZK. Geldt de verordening, welke rol, welke risicogroep en welke plichten. Bij
  generatieve AI ook de toets aan het standpunt en de handreiking van BZK.
- **[iama](iama/README.md)**: een Impact Assessment Mensenrechten en Algoritmes,
  versie 2 uit 2026. In sessies, met een advies over het gebruik van het algoritme.
- **[soevereiniteit](soevereiniteit/README.md)**: de soevereiniteitsscan voor een
  clouddienst, op het Cloud Sovereignty Framework van de Europese Commissie. Een
  label van A tot E, en per thema of het hoog genoeg is voor de informatie.
- **[ciooordeel](ciooordeel/README.md)**: het CIO-oordeel, voor de adviseur van
  het CIO-office. Elf aandachtsgebieden uit het toetskader van het AcICT en het
  Kwaliteitskader CIO-oordelen, een voorstel voor het oordeel, en het rapport.
- **[fitgap2](fitgap2/README.md)**: fit/gap 2.0, voor de BIO2 en de
  Cyberbeveiligingswet. De verklaring van een leverancier, per maatregel: voldoet
  de dienst, hoe, en zo niet, wat er nog moet gebeuren en wanneer. Met de eisen
  aan de keten, het cloudbeleid, en ISO 27017, 27018 en 27701.
- **[fitgap](fitgap/README.md)**: fit/gap 1.0, dezelfde fit/gap op de BIO 1,
  met de normen die bij het vastgestelde beveiligingsniveau horen.

Plain PHP, geen Composer, geen build, geen afhankelijkheden.

## Opbouw

Eén motor, en per formulier een map.

```
index.php                 de voordeur: de formulieren per fase, en de dossiers
config.php                welke formulieren, tijdzone, limieten, bewaren
assets/app.css            vormgeving van voordeur en formulieren, op tokens
assets/standalone.css     de huisstijl: de tokens en een basis voor de pagina
assets/app.js             de motor in de browser: stappen, zichtbaarheid, rijen, bewaren, inladen
assets/dossier.js         de dossiers: op de voordeur, en wat een formulier uit een dossier haalt
src/bootstrap.php         laadt alles; cm_config(), cm_asset(), cm_formulier(), cm_werkplek(), cm_verwerk(), cm_kiezer(), cm_versie(), cm_wijzigingen()
src/helpers.php           escapen, niveaus, datum, opsommingen, bestandsnaam
src/antwoorden.php        inlezen en controleren
src/formulier.php         formulier naar HTML
src/opmaak.php            documentblokken naar HTML, en het schema als SVG
src/odt.php               documentblokken naar .odt; de zip zonder extensies, met de lettertypen en het logo
src/vragenlijst.php       de hele vragenlijst als .odt, om buiten de webapp in te vullen
src/opslag.php            wegschrijven naar 'bewaar_map', als dat aan staat
src/verantwoording.php    kenmerk, vingerafdruk en het hoofdstuk Verantwoording onder elk document
src/pagina.php            de inhoud: formulier of resultaat, als <article>
src/resultaat.php         de pagina na het versturen
src/kiezer.php            de voordeur als <article>: de fasen, en de plek voor de dossiers
src/document.php          html, head en body eromheen, met app.css en standalone.css
src/wijzigingen.php       de pagina met wijzigingen, als <article>
wijzigingen/versies.php   de versies, de nieuwste bovenaan; de bovenste is de versie die draait
wijzigingen/index.php     de pagina met wijzigingen; de voettekst van elke pagina linkt ernaar
bewaard/                  opgeslagen documenten, als bewaren aan staat
huisstijl/                het lint en de lettertypen van de Rijkshuisstijl, voor het .odt-bestand
tools/                    een document maken zonder de webapp, op de opdrachtregel; zie tools/README.md

<formulier>/index.php         roept de motor aan met de naam van de map
<formulier>/definitie.php     teksten, bestanden en de functies die de motor aanroept
<formulier>/vragen.php        de vragenlijst
<formulier>/vragenlijst.php   optioneel: wat de vragenlijst als .odt extra krijgt
<formulier>/vooraf.php        "Voor je begint", boven het formulier
<formulier>/samenvatting.php  de uitkomst in het kort, boven het document
<formulier>/regels.js         wat het formulier in de browser uitrekent
<formulier>/icoon.svg         het icoon op de voordeur
```

De motorfuncties heten `cm_`, die van de quickscan `qs_`, die van quickscan 2.0
`q2_`, die van de DPIA `dp_`, die van de IAMA `ia_`, die van de business case
`bc_`, die van de kanalenscan `sm_`, die van de soevereiniteitsscan `sv_`, die
van de AI-scan `ai_`, `gai_` voor generatieve AI, die van het CIO-oordeel `co_`,
en die van de fit/gap `fg_`, met `fg1_` voor de BIO 1 en `fg2_` voor de BIO2. Een
formulier gebruikt de motor; de motor kent geen formulier bij naam.

## Versies

De Cisomatic heeft één versienummer, zoals 1.2.2. De voettekst van elke pagina
noemt het, met een link naar de pagina met wijzigingen. De verantwoording onder
elk document noemt het ook, naast de versie van de regels.

- Het eerste cijfer gaat omhoog bij een complete herbouw van de motor, of een
  compleet nieuw ontwerp, zoals van 1.2.2 naar 2.0.
- Het tweede cijfer gaat omhoog als er een formulier bij komt of verdwijnt, of
  een groot nieuw onderdeel zoals de dossiers, zoals van 1.2.2 naar 1.3. Het
  derde cijfer begint dan weer bij 0, maar dat laat je weg.
- Het derde cijfer gaat omhoog bij elke andere wijziging, zoals van 1.2.2 naar
  1.2.3.

Na elke wijziging zet je bovenaan `wijzigingen/versies.php` een nieuwe
versie, met de datum en in een paar korte zinnen wat er veranderd is. Meer hoeft
niet: de voettekst, de pagina en de verantwoording lezen het daar.

## Draaien

Kopieer de map naar een server met PHP 8.1 of nieuer, en open `index.php`. De
map moet onder de documentroot staan, want daaruit leidt `cm_asset()` de URL's
af. Dan is elke pagina een hele pagina, met de neutrale opmaak van
`assets/standalone.css`.

Lokaal: `php -S localhost:8000` in de map, en dan `http://localhost:8000/`.

### Binnen een site

De map kan ook in een site staan, zoals op hayobethlehem.nl. De parser van de
site sluit dan `index.php` in, en de motor levert alleen de inhoud. De site zet
er kop, menu en opmaak omheen, en laadt `assets/app.css`. `cm_zelfstandig()`
ziet het verschil zelf: is het opgevraagde script een bestand in deze map, dan
draait de motor los. Een host die het anders wil, geeft het mee als tweede
argument van `cm_verwerk()` of `cm_kiezer()`.

Een site kan de losse pagina opvragen met `/standalone` achter het adres. De
voordeur zet dat staartje dan ook achter elk formulier.

De code is in deze repo en in de site gelijk. Deze repo is de bron. Na elke
push naar `main` zet de GitHub Action `naar-site.yml` de map ook in de repo van
de site, `hayo/hayobethlehem.nl`, met `git subtree`. Die push start daar de
deploy. Het werk zelf doet `.github/naar-site.sh`, dat ook lokaal draait. Zo zet
je het aan:

1. Maak op GitHub een fine-grained token, onder Settings, Developer settings,
   Personal access tokens. Geef het alleen toegang tot `hayo/hayobethlehem.nl`,
   met Contents: Read and write.
2. Zet dat in deze repo onder Settings, Secrets and variables, Actions, als
   geheim `SITE_TOKEN`. Zonder het geheim slaat de Action zichzelf over.
3. Optioneel, als variabelen op dezelfde plek: `SITE_REPO` (standaard
   `hayo/hayobethlehem.nl`), `SITE_PAD` (standaard
   `hb2025/content/forge/cisomatic`) en `SITE_TAK` (standaard de
   standaardbranch).

Start de Action de eerste keer met de hand, onder Actions, met "eerste keer"
aan. Die vervangt de map in de site door deze repo, als nieuwe subtree. Wat
alleen daar in die map stond, valt weg. Doe dat ook als een update botst, omdat
er in de site toch iets in de map veranderd is. Zet die wijziging dan eerst
hier terug.

Pas je in de site toch iets aan in de map, stuur het dan terug met
`git subtree push --prefix=<map> <deze repo> <branch>`, en maak een pull
request. Anders botst de volgende update.

## Een formulier toevoegen

1. Maak een map naast `src/`, met een `index.php` gelijk aan die van de andere
   formulieren.
2. Zet de naam van de map in `config.php`, onder `formulieren`.
3. Schrijf `definitie.php` (met de `bronnen`), `vragen.php`, `vooraf.php`, `samenvatting.php` en
   `regels.js`. De voordeur toont het formulier vanzelf.
4. Teken eventueel een `icoon.svg`. Zonder icoon toont de voordeur alleen de
   tekst.

De motor verwacht een vraag met de sleutel `projectnaam`: die geeft het
document en het bestand een naam.

### definitie.php

Alleen gegevens, geen code. De voordeur leest dit bestand ook.

| Sleutel | Betekenis |
| --- | --- |
| `titel` | De kop van het formulier, en de naam op de voordeur |
| `naam` | Kort, midden in een zin: "Een nieuwe *quickscan* invullen" |
| `intro` | De alinea onder de kop, en op de voordeur |
| `uitvoer` | Wat eruit komt: *advies* of *document*. Staat op de knoppen |
| `download_uitleg` | De alinea onder de downloadknop |
| `inladen` | Uitleg bij het inladen van een bestand |
| `voet` | De voetregel: wat het document niet vervangt, en wat een eigen uitwerking is |
| `bronnen` | De documenten waarop het formulier is gebaseerd, met versie en datum. Ze staan onder het formulier en in de verantwoording |
| `stappen` | Per stap het stempel boven een sectie, zoals "Stap 1 · beschrijving" |
| `route` | De vraag die bepaalt hoeveel stappen er zijn. Tot die beantwoord is, noemt de voortgang geen totaal |
| `hoofdstuk_per_pagina` | In het `.odt`-bestand begint elk hoofdstuk op een nieuwe pagina |
| `overnemen` | Per ander formulier: `naam`, welke sleutels over te `slaan`, welke waarden te `zet`ten, en welke antwoorden het `als` een andere sleutel overneemt (`van => naar`) |
| `bestanden` | De PHP-bestanden van het formulier, in laadvolgorde. Een pad als `../fitgap/verklaring.php` deelt code met een ander formulier |
| `regels` | Optioneel: een ander `regels.js`, zoals `fitgap/regels.js`. Anders dat in de map van het formulier |
| `secties` | Functie die de secties geeft |
| `evalueer` | Functie die van de antwoorden de uitkomst maakt |
| `document` | Functie die van antwoorden en uitkomst de documentblokken maakt |
| `uitkomst` | Optioneel: functie voor `toon_als_uitkomst` en `verplicht_als_uitkomst` |
| `valideer` | Optioneel: functie met controles bovenop de invulplicht |
| `vaststelling` | Optioneel: wie het document ondertekent. Een lijst van `[rol, sleutel]`, met de sleutel van het antwoord met de naam of `null`. Of een functie die die lijst geeft. `false` als het document dat zelf al doet |
| `antwoorden` | Optioneel: `false` als het document alle antwoorden al zelf toont |
| `fase` | Optioneel: waar het formulier op de voordeur staat. `start`, `ontwerp` of `toetsen`; zonder fase komt het onder "Overige formulieren" |
| `normenkader` | Optioneel: `bio2` of `bio`. Een dossier toont alleen de formulieren van zijn eigen normenkader |
| `opvolger` | Optioneel: de nieuwere versie van dit formulier. De voordeur noemt het dan een eerdere versie, en een dossier wisselt ertussen als het normenkader verandert |
| `dossier` | Optioneel: `false` als een ander het formulier invult, zoals de leverancier of het CIO-office. Het hoort dan niet in een dossier |
| `vervolg` | Optioneel: functie die van antwoorden en uitkomst zegt welke andere formulieren voorgesteld zijn, en waarom. Een dossier zet ze erbij |
| `vragenlijst` | Optioneel: functie die de vragenlijst als `.odt` aanvult, of `false` voor geen vragenlijst. Zie Vragenlijst als .odt |

### vragen.php

| Sleutel | Betekenis |
| --- | --- |
| `key` | Unieke sleutel. Gelijke sleutels in twee formulieren laten een bestand van het een het ander invullen. Geef zo'n vraag in elk formulier dezelfde keuzes, met dezelfde betekenis: een keuze die een ander formulier niet kent, valt daar weg |
| `type` | `text`, `email`, `textarea`, `radio`, `checkbox`, `select`, `rijen`, `maatregelen`, `afgeleid` of `kop` |
| `label`, `hint` | De vraag, en een korte verduidelijking |
| `opties` | Bij keuzes: waarde => `label`, `hint`, `groep`, en `uitleg` voor een volledige omschrijving onder de keuze |
| `verplicht` | Moet altijd ingevuld zijn |
| `verplicht_als`, `toon_als` | Alleen verplicht of zichtbaar bij bepaalde antwoorden elders |
| `verplicht_als_uitkomst`, `toon_als_uitkomst` | Hetzelfde, op een uitkomst van het formulier |
| `optioneel` | Staat in het uitklapblok van de sectie of de groep |
| `aanvullend` | Bij een sectie of groepskop: de tekst op het uitklapblok |
| `hoogte`, `standaard` | Bij een tekstvak: het aantal regels, en de beginwaarde |
| `voorstel` | `regels.js` vult een waarde voor. Bij een radiovraag staat "voorgesteld" bij die keuze |
| `motivatie_voor` | `regels.js` vult een tekst voor zolang niemand het veld aanraakt |
| `opties_uit` | Alleen de opties die in die andere vraag zijn aangekruist |
| `groepen` | Gegevens voor `regels.js`, als `data-groepen` op de vraag |
| `groep` | Vragen met dezelfde groep worden één regel die openklapt; de eerste is een kop. Met `stand` noemt die kop een functie die de samenvatting en de open stand geeft |
| `kolommen`, `rij_label`, `erbij`, `suggesties` | Bij rijen: de velden, het woord voor één rij, de knoptekst, en een functie met namen voor bij de velden |
| `bron`, `lijst` | Bij `afgeleid`: de naam voor `regels.js`, of een vaste lijst met voorwaarden |

Een hele sectie kan ook `toon_als` hebben. Vragen in een verborgen sectie worden
niet gesteld en tellen niet mee.

Type `maatregelen` geeft per maatregel drie keuzes: is er al, komt er, of niet
nodig. Hij telt als ingevuld zodra er minstens één maatregel bij komt.

### regels.js

Het bestand meldt zich aan met `cisomatic.regels({...})`. Alle functies
zijn optioneel.

| Functie | Wat de motor ermee doet |
| --- | --- |
| `voorstel(key, a)` | De waarde voor een vraag met `voorstel` |
| `motivatie(voor, a)` | De tekst voor een vraag met `motivatie_voor` |
| `uitkomst(naam, a)` | Voor `toon_als_uitkomst` en `verplicht_als_uitkomst`; spiegelt de PHP-functie |
| `afgeleid(bron, a)` | `{waarde, niveau, redenen}` voor een uitkomstblok |
| `ververs(form, a, opnieuw)` | Wat het formulier verder bijwerkt na elke invoer |

`cisomatic` levert ook hulpjes: `LABEL`, `elk`, `heeft`, `rang`,
`tekstregels`, `opsomming`, `optieLabel` en `toast`.

PHP blijft de bron van waarheid en rekent bij het versturen alles opnieuw uit.
Wat in beide staat, pas je in beide aan.

### Het document

`document` levert blokken: `[soort, inhoud]`. Soorten: `h1` tot en met `h4`,
`alinea`, `term` (label en tekst), `lijst`, `genummerd`, `citaat`, `lijn`,
`tabel` (met `kop`, `rijen`, `breedtes` in centimeters en `rijkop`) en `schema`
(stromen en een onderschrift, alleen op de pagina). De vragenlijst gebruikt er
nog twee, alleen in het `.odt`-bestand: `noot` (kleine grijze tekst) en
`vraagblok`, een vraag als blok om in te vullen. Zie Vragenlijst als .odt. `src/opmaak.php` maakt er
HTML van, `src/odt.php` het `.odt`-bestand, zodat die twee niet uit elkaar lopen.

Een `h4` is in de rapporten meestal een vraag. Die staat in een gekleurde balk,
zodat vraag en antwoord goed uit elkaar te houden zijn. Staat er direct een
tweede `h4` onder, dan is de eerste een tussenkop, zonder balk.

Een antwoord uit een tekstvak gaat door `cm_tekstblokken()`. Eén regel wordt een
alinea. Meer regels worden een lijst, want losse korte alinea's onder elkaar
lezen lastig. Is een regel langer dan 300 tekens (`CM_LOPENDE_TEKST`), dan is
het lopende tekst, en blijft elke regel een alinea.

Het `.odt`-bestand krijgt een vaste opbouw. De `h1` en alles tot de eerste `h2`
vormen de titelpagina, zonder voettekst. Daarna volgt een inhoudsopgave met de
`h2` en `h3`, en dan de hoofdstukken. De inhoudsopgave is een echte: elke kop
krijgt een bladwijzer, en het paginanummer is een verwijzing daarnaar.
LibreOffice vult de nummers bij het openen in. Word toont ze pas na "Veld
bijwerken". De voettekst toont de titel, het kenmerk en "Pagina x van y". De
opsteller (`aanvrager`) staat als auteur in de eigenschappen van het bestand,
het kenmerk als eigen eigenschap.

Zet de uitkomst op de titelpagina, als `term` onder de `h1`. Wie het document
opent, ziet dan meteen wat eruit kwam.

### Verantwoording

Elk document is geschikt voor een audit. De motor voegt daarvoor zelf toe, in
`src/verantwoording.php`:

- **Het kenmerk**, zoals `FITGAP-3F9A2C1B`: het formulier en het begin van de
  vingerafdruk. Op de titelpagina, in de voettekst en in de eigenschappen.
- **Een hoofdstuk Verantwoording**, als laatste:
  - *Over dit document*: formulier, kenmerk, datum en tijd, opsteller, de
    versie van de regels en de grondslag (`voet`).
  - *Vaststelling*: een tabel met rol, naam, datum en handtekening. Zonder
    `vaststelling` in de definitie: opgesteld, beoordeeld en vastgesteld door.
  - *Alle antwoorden*: per sectie elke vraag die van toepassing was, met het
    antwoord. Zonder `antwoorden => false`.
  - *Controle*: de vingerafdruk en de naam van het antwoordbestand.

De vingerafdruk is een SHA-256 over de antwoorden. Het antwoordbestand heeft
hem ook, met het kenmerk. Een auditor laadt dat bestand, maakt het document
opnieuw, en vergelijkt. De versie van de regels is een vingerafdruk van de code
van de motor en het formulier: met dezelfde versie en dezelfde antwoorden komt
dezelfde uitkomst eruit.

Alle tekst is platte tekst. Nadruk zit in de soort van het blok, dus een
antwoord wordt nooit per ongeluk vet of een kop.

## White label

De formulieren noemen geen organisatie. De rollen en de kaders staan per
formulier in zijn eigen README. Alleen `organisatie` in `config.php` is van één
organisatie: de taken uit haar besluit, en de diensten die daaruit volgen. De
business case biedt ze aan als keuzes. Zet de sleutel op `null` voor een
organisatie zonder lijst; dan vraagt het formulier om een toelichting.

De pagina's zijn neutraal. Het `.odt`-bestand krijgt wel de Rijkshuisstijl: het
lint, het woordmerk en de letters, via `logo` en `huisstijl` in `config.php`.
Zet die twee op `null` voor een neutraal document.

## Opmaak

`assets/app.css` gebruikt alleen tokens: `--ink`, `--ink-hover`, `--pill-bg`,
`--pill-bg-hover`, `--line`, `--line-soft`, `--panel`, `--page`, `--text`,
`--muted`, `--muted-soft`, `--link`, `--on-ink`, `--pill-ink`, `--radius`,
`--font-ui` en `--ui-lg`, `--ui-md`, `--ui-sm`. Los definieert `standalone.css`
ze, voor licht en donker, en geeft het de pagina een basis. Binnen een site doet
de site dat. Een eigen huisstijl is dus één bestand aanpassen: `standalone.css`.

Het formulier heeft geen klassen. `app.css` kiest op element en op de
data-attributen die `app.js` toch al nodig heeft. Alles hangt onder
`#cisomatic`; wat bij één formulier hoort, kiest ook op
`data-formulier`.

Elk formulier heeft een icoon in `icoon.svg`, in de stijl van de iconen van de
Rijksoverheid: een lijn van gelijke dikte, eenvoudige vormen en één kleur. Het
vlak is 48 bij 48, met `stroke="currentColor"`, `stroke-width="2"` en ronde
uiteinden. De voordeur zet het icoon in de pagina, zodat het de kleur `--ink`
krijgt, ook in donker. Een tweede versie van een formulier krijgt hetzelfde
icoon met een 2 in een rondje rechtsonder. Een `mask` in zo'n icoon heeft een
`id` die alleen in dat formulier voorkomt.

`src/document.php` stuurt een Content Security Policy mee die geen inline
script of stijl toestaat. Daarom staat er geen `onclick` of `style` in de opmaak.

## Invullen

Het formulier gaat stap voor stap, met een voortgangsbalk en een knop "toon
alles". Die keuze wordt onthouden. Vanaf stap 2 verdwijnt de inleiding boven het
formulier. Per sectie wordt gecontroleerd of alles is ingevuld voordat je door
mag.

Zonder JavaScript staat het hele formulier onder elkaar, lijsten met rijen
hebben twee lege rijen extra, en de server controleert alles bij het versturen.
Knoppen die alleen met script werken, verschijnen pas als het script draait.

## Je werk raakt niet kwijt

Zodra je iets invult, wordt alles in `localStorage` bewaard, per formulier. Kom
je terug, dan vraagt het formulier of je wilt verdergaan. Op de resultaatpagina
download je de antwoorden als JSON, met de `soort` erin: het antwoordbestand. Dat
bestand laad je later weer in, ook in een ander formulier. Beide gebeuren in de
browser; er is bewust geen server-endpoint dat opgeslagen antwoorden kan openen.

## Dossiers

Een dossier bundelt de formulieren van één project. Op de voordeur begin je er
een, met een naam en een normenkader. Het dossier begint met de formulieren in
de fase `start` en de quickscan van dat normenkader. Een formulier opent dan met
`?dossier=id` achter het adres.

- **Voorinvullen.** Heeft het formulier nog geen antwoorden in het dossier, dan
  neemt het over wat de andere formulieren al weten. Dezelfde sleutel is
  hetzelfde antwoord, net als bij het inladen van een bestand. De regels van
  `overnemen` gelden ook hier.
- **Eén antwoord, overal.** Wijzigt een antwoord dat ook in een ander formulier
  staat, dan gaat de wijziging daar ook heen. Had dat formulier al een document,
  dan is dat verouderd. `versie`, `rol`, `beoordelaar_naam` en `opmerkingen`
  horen bij één document en gaan niet mee. Een antwoord dat via `als` onder een
  andere sleutel is overgenomen, gaat ook niet mee: daar is het een begin, geen
  gedeeld antwoord.
- **Voorstellen.** Een formulier met `vervolg` zegt na het versturen welke
  andere formulieren nodig zijn. De quickscans doen dat voor de DPIA, de IAMA,
  de AI-scan en de soevereiniteitsscan. Wat voorgesteld is, komt in het dossier,
  tenzij iemand het er eerder uit haalde.
- **Wat nog moet.** Per formulier toont het dossier of het niet begonnen, bezig,
  klaar of verouderd is, en hoeveel verplichte vragen al ingevuld zijn. Elk
  antwoord als "nog niet uitgezocht" of "weet ik niet" (`niet_gekeken`,
  `onbekend`, `weet_niet`, `twijfel`) is een open punt, met een link naar de
  vraag.
- **Downloaden.** Bovenaan het dossier download je elk document apart, het
  projectbestand, of alles samen in één zip. Een document maakt de server
  opnieuw uit de antwoorden in het dossier: `dossier.js` stuurt ze met `fetch`
  naar het formulier, net als de downloadknop op de resultaatpagina. Het
  kenmerk komt terug in de kop `X-Cisomatic-Kenmerk`. Een verouderd document is
  daarna weer bij. Ontbreekt er een antwoord, dan geeft de server geen document,
  en noemt het dossier dat formulier. De zip maakt de browser zelf, zonder
  compressie, want een `.odt` is al een zip.

Alle dossiers staan in `localStorage`, onder `cisomatic-dossiers`. Het
projectbestand is het dossier als JSON, met `"soort": "dossier"`. De voordeur
laadt het weer in. Een antwoordbestand van één formulier begint daar een nieuw
dossier; op de pagina van een dossier voegt het dat formulier toe. Een formulier
leest een projectbestand ook: het neemt dan zijn eigen antwoorden over, of wat
de andere formulieren weten.

Het dossier werkt alleen met JavaScript. Zonder script blijft de voordeur een
lijst met formulieren, en werkt elk formulier zoals altijd. Op een werkplek is
er geen dossier; daar bewaart de server het concept.

## Werkplek

Een host, bijvoorbeeld achter een login, kan het concept op de server bewaren,
met een lijst om verder te gaan en een archief. De host
roept `cm_werkplek()` aan vóór `cm_verwerk()`, met de antwoorden waarmee het
formulier opent, verborgen velden zoals het CSRF-token, en het adres van de
lijst. Het formulier krijgt dan `data-werkplek` en een knop "Bewaren".
`app.js` stuurt het concept dan niet naar `localStorage`, maar met `bewaar=auto`
naar de server, die met 204 antwoordt. Een concept houdt ook de antwoorden van
vragen die nu verborgen zijn: `cm_lees_antwoorden($post, true)`. Bij elke keer
bewaren rekent `cm_voortgang()` uit hoeveel verplichte vragen van toepassing
zijn, hoeveel daarvan ingevuld zijn, en of het document al gemaakt kan worden.
De lijst toont dat als een balk.

Staat het script van de host buiten deze map, dan levert de motor alleen de
inhoud, net als binnen een site. Wil de host een hele pagina, dan geeft hij
`true` mee aan `cm_verwerk()`.

## Het document

De downloadknop stuurt de antwoorden als JSON terug naar de server. Die rekent
alles opnieuw uit en levert een `.odt` op, dus er wordt tussen twee verzoeken
niets bewaard. Dat werkt ook zonder JavaScript. "Kopieer" zet het document op
het klembord als opgemaakte tekst.

## Zonder de webapp

Op de opdrachtregel maak je een document ook zonder browser. `tools/vragen.php`
geeft alle vragen van een formulier, één regel per vraag, of een leeg
antwoordbestand om in te vullen. `tools/maak.php` maakt van een antwoordbestand
het `.odt`-bestand en het antwoordbestand, net als de webapp, en noemt wat
ontbreekt of opvalt. Meer staat in `tools/README.md`.

## Vragenlijst als .odt

Elk formulier heeft een link boven het formulier: de hele vragenlijst als
`.odt` (`?vragenlijst=odt`). Die is om buiten de webapp in te vullen, op papier
of in Word of LibreOffice. De link verdwijnt na stap 1, net als de inleiding.
Met `'vragenlijst' => false` in de definitie heeft een formulier er geen.

`src/vragenlijst.php` maakt hem uit de secties, dus hij loopt niet achter op het
formulier. Elke vraag is een blok (`vraagblok`, een tabel): links het nummer
in een blauw vak, rechts in een lichtblauwe balk de vraag, met wat erbij hoort.
Waar het formulier een vraag of sectie verbergt, staat in die balk wanneer hij
geldt: "Alleen als je bij vraag 2 ‘Een ander kanaal’ koos." Daaronder, in wit,
wat je invult:

- een rij per keuze met een hokje, met de `groep` van een optie als tussenkop
  en de `uitleg` eronder
- een leeg vak dat meegroeit, met de hoogte uit `hoogte`
- bij `maatregelen` een tabel met drie hokjes per maatregel
- bij `rijen` een tabel met de kolommen en vijf lege rijen; de keuzes van een
  kolom met een keuzelijst staan in de balk

Vragen met dezelfde `groep`, zoals de vragen bij één risico of één aspect,
staan samen in één blok, onder een donkere kop met de tussenkop van de groep.
Bij de vraag uit `route` zegt elke keuze welke delen je daarna invult. Een los
blok breekt niet over twee pagina's. Een groep of een tabel wel; die herhaalt
dan de kop. Een uitkomstblok met een vaste `lijst` wordt een opsomming, met
bij elk punt wanneer het geldt.

Wat het formulier uitrekent, kan papier niet. Daarom kan een formulier in
`vragenlijst` een functie noemen die aanvult. Die krijgt een functie mee die
het nummer van een vraag geeft ("vraag 7"), en geeft terug:

| Sleutel | Betekenis |
| --- | --- |
| `inleiding` | Blokken op de titelpagina |
| `vragen` | Per sleutel: `antwoord` (met `keuzes` of `tabel`) in plaats van de keuzes of het vak, `noten` voor extra uitleg in de balk, `volgende` voor een pijl achter een keuze (waarde => tekst), `blokken` in plaats van een uitkomstblok, en `na` voor blokken na de vraag |
| `uitkomsten` | Wanneer een vraag met `toon_als_uitkomst` geldt, als tekst na "Alleen als". Een lijst per naam en waarde, of een functie met de naam en de waarden. Een lege tekst laat de voorwaarde weg |
| `bijlagen` | Blokken aan het eind |

Een uitkomstblok zonder aanvulling slaat de vragenlijst over: wat het formulier
uitrekent, staat in het document. De kanalenscan, de AI-scan, de DPIA en het
CIO-oordeel vullen aan. De vragenlijst wordt niet ingelezen: wie het document
wil, neemt de antwoorden over in het formulier.

## Instellingen

Met `logo` staat er een beeld bovenaan elke pagina van het `.odt`-bestand,
tegen de bovenrand. `midden` zet het lint van een rijkslogo op het midden van
de pagina. `woordmerk` zet er een tekst naast, zoals "Rijksoverheid" of de naam
van een ministerie. Word schuift zo'n tekst soms van het lint af. Daarom staat
het aan met `huisstijl/rijkslogo.png`: het lint en het woordmerk samen in één
beeld. `php tools/logo.php "Ministerie van ..."` maakt dat beeld opnieuw, met een
andere tekst.

`huisstijl` geeft het `.odt`-bestand zijn letters en kleuren. De lettertypen
gaan in het bestand mee, dus LibreOffice toont ze ook op een computer zonder
die letters. Word leest geen lettertypen uit een `.odt`; staat de letter niet
op de computer, dan kiest Word een andere. Kan PHP comprimeren (zlib), dan
blijft het bestand klein. Anders is het een paar honderd kB groter.

Het lint en de lettertypen Rijks Sans en RijksoverheidSerif vallen onder het
auteursrechtelijk voorbehoud van de Rijksoverheid (Stcrt. 2008, nr. 115). Ze
zijn alleen voor gebruik door of voor de Rijksoverheid. Wie de Cisomatic buiten
het Rijk gebruikt, zet `logo` en `huisstijl` op `null` en haalt `huisstijl/`
weg. De lettertypen in `huisstijl/` zijn vaste snitten, gemaakt uit de
variabele webletters, met alleen de Latijnse tekens.

`config.php` heeft geen geheimen. `bewaar_map` staat op `null`: de server
bewaart niets. Zet je hem op een map,
bijvoorbeeld `__DIR__ . '/bewaard'`, dan komen er per document twee bestanden
in: het `.odt`-bestand en de antwoorden als JSON, met datum, tijd, formulier en
projectnaam in de naam. De projectnaam wordt teruggebracht tot kleine letters,
cijfers en koppeltekens, dus er kan geen pad in de bestandsnaam komen.
`bewaard/.htaccess` houdt de bestanden op Apache buiten bereik van een URL.

## Toegankelijkheid

Keuzegroepen zijn een `fieldset` met `legend`, losse velden hebben een `label`
met `for`. Hints en foutmeldingen hangen via `aria-describedby` aan het veld,
ongeldige velden krijgen `aria-invalid`, en de foutsamenvatting krijgt focus
zodra die verschijnt. De stapaanduiding is een `role="status"`.
