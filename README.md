# Nova Theme für Shopware 6

🇬🇧 [English version](README.en.md)

Modernes, modulares und **schnelles** Storefront-Theme für Shopware 6.6 und 6.7 – optimiert für jede Bildschirmgröße, vom Smartphone bis zum 4K-Monitor.

## Highlights

| Bereich | Umsetzung |
|---|---|
| **Performance** | keine externen Schriften oder Skripte, nur ~7 KB eigenes JavaScript, JS-Plugins werden per Lazy-Import nur bei Bedarf geladen, `content-visibility` für den Footer, feste Bild-Seitenverhältnisse gegen Layout-Shift (CLS) |
| **Responsive** | Mobile-First, fließende Typografie und Abstände via `clamp()`, **Container Queries** für Produktkarten, zweispaltiges Listing auf Smartphones, 44–48 px Touch-Ziele, kein iOS-Auto-Zoom bei Formularen |
| **Modular** | Jedes SCSS-Modul (Header, Footer, Produktkarte, …) ist eine eigene Datei und kann einzeln deaktiviert werden. Design-Tokens als CSS-Variablen (`--nova-*`) |
| **Konfigurierbar** | Farben, Schriften, Eckenradien, Inhaltsbreite, Sticky-/Auto-Hide-Header und Animationen direkt in der Administration einstellbar |
| **Barrierearm** | Sichtbare Fokus-Ringe, `prefers-reduced-motion` wird respektiert, Hover-Effekte nur auf Geräten mit Maus |

## Installation

```bash
# 1. Plugin in die Shopware-Installation kopieren
cd <shopware-root>/custom/plugins
git clone https://github.com/DrdotHouse2106/SW6-Nova-Theme.git NovaTheme

# 2. Installieren und aktivieren
cd <shopware-root>
bin/console plugin:refresh
bin/console plugin:install --activate NovaTheme

# 3. Theme dem Verkaufskanal zuweisen und kompilieren
bin/console theme:change NovaTheme --all
bin/console cache:clear
```

Alternativ in der Administration unter **Inhalte → Themes** das „Nova Theme“ auswählen und dem Verkaufskanal zuweisen.

## Funktionen

| Funktion | Beschreibung |
|---|---|
| **Topbar** | Infotext (optional verlinkt), Telefon, E-Mail und Öffnungszeiten über dem Header |
| **Telefon und Wunschtag** | Bei ausgewählten Versandarten (Kurier, Spedition) Pflichtfelder in der Kasse, landen im Kundenkommentar |
| **Angemeldet bleiben** | Haken beim Login, Kunde bleibt auf dem Gerät angemeldet (Standard 30 Tage), auch nach dem Schließen des Browsers |
| **Lieferland-Auswahl** | Gäste wählen oben (am Handy im Menü) ihr Lieferland – empfohlene Länder zuerst, alle weiteren über „Weitere Länder anzeigen“ mit Suche; Preise, Steuern und Versandkosten passen sich an, optional Link „Versandkosten ansehen“ |
| **Kompakter Header** | Sobald der Header aus dem Bild gescrollt ist, erscheint eine schmale Leiste mit Menü, Suche, Merkzettel, Konto und Warenkorb – ohne dass der Inhalt springt. Aussehen wählbar: **schwebend** (abgerundete Leiste mittig, Standard) oder **volle Breite mit Logo**. Optional beim Runterscrollen ausblenden |
| **Ladebalken** | Schmaler Fortschrittsbalken beim Klick auf interne Links |
| **Artikelzähler** | „2126 Artikel“ über dem Listing, aktualisiert sich beim Filtern |
| **Konfetti** | Kurze Animation nach erfolgreicher Bestellung (ohne externe Bibliothek) |
| **Produktbilder** | Wahlweise ganz zeigen (freigestellt) oder Fläche füllen (Fotos). **Bildformat** quadratisch, Hochformat 3:4, Buch/Cover 2:3 oder Querformat 4:3 – gilt für Produktkarten und Produktseite; im Hochformat wird das Bild auf der Produktseite auf Bildschirmhöhe begrenzt statt über die volle Spaltenbreite aufgeblasen |
| **Serifenschrift** | „Nova Serif“ (Source Serif 4, SIL Open Font License) wird mit dem Theme ausgeliefert – ohne externen Font-Server und nur geladen, wenn sie eingestellt ist. Ideal für Überschriften in Verlags-, Buch- oder Manufaktur-Shops |
| **Dynamische Lieferzeiten** | Passende Gestaltung für das Plugin „Dynamische Monats-Lieferzeiten“: Infobox mit Kalender-Symbol auf der Produktseite, kompakte Zeile an Warenkorb-Positionen, kurze Zeile im Listing, Termin-Übersicht in Bestellprüfung und Abschluss. Ohne das Plugin wirkungslos |
| **Zuletzt angesehen** | Slider unten auf jeder Seite direkt über dem Footer (nicht im Checkout ab der Adresseingabe und nicht im Kundenkonto), auf der Produktseite ohne das aktuelle Produkt. Seitentypen in der Plugin-Konfiguration wählbar. Nur mit Zustimmung im Cookie-Dialog („Komfortfunktionen“), beim Widerruf wird die Liste sofort gelöscht. Die Liste liegt nur im Browser des Kunden (localStorage, max. 20 Produkte) – auf dem Server wird nichts gespeichert |
| **Modernes Checkout** | Fortschrittsanzeige (Warenkorb → Adresse → Prüfen → Fertig), Versand- und Zahlungsarten als Auswahlkarten, mitlaufende Zusammenfassung auf dem Desktop, Bestell-Button auf dem Smartphone immer sichtbar, schlanker Checkout-Header |
| **Modernes Kundenkonto** | Konto-Menü als Karte, Karten für Übersicht, Profil, Adressen und Bestellungen, Login und Registrierung mit großen Eingabefeldern |
| **Konto löschen** | Gut sichtbarer Bereich „Konto löschen“ im Profil mit Sicherheitsabfrage |
| **Newsletter** | Leiste über dem Footer (Überschrift, Text, Kleingedrucktes, pro Verkaufskanal) und Anmeldung im Bestellprozess – als Kasten auf der Bestellabschlussseite (ein Klick, die Bestell-E-Mail ist schon eingesetzt) oder als Häkchen in der Bestellübersicht. Beides nutzt Shopwares eigene Newsletter-Anmeldung – Double-Opt-in, Captcha und Datenschutz-Hinweis wie in Shopware eingestellt, angemeldete Empfänger stehen unter *Marketing → Newsletter-Empfänger*. Kasten bzw. Häkchen erscheinen nur, wenn die E-Mail noch nicht angemeldet ist; das Häkchen ist nie vorausgewählt |
| **Copyright im Footer** | „Realisiert mit Shopware“ beibehalten, durch eigenen Text ersetzen (mit `{year}` und `{shop}`, pro Sprache übersetzbar) oder ausblenden – pro Verkaufskanal |
| **Produktseite** | Reiter *Beschreibung · Bewertungen · Herstellerinformationen · Fragen zum Produkt*, Bewertungen-Reiter nur mit Bewertungen, GPSR-Herstellerangaben als Zusatzfelder, Kontaktformular mit vorbelegter Artikelnummer im Reiter, Cross-Selling mit Überschriften, Produkt-Slider ohne das aktuelle Produkt – siehe [Produktseite](#produktseite) |
| **Fahrzeugangebote** | Für Händler und Werkstätten, die einzelne Fahrzeuge zeigen (Anfrage statt Bestellung): Zusatzfeld-Set „Fahrzeugangebot“, Fahrzeugkopf mit Status, Preis, Datenblatt und Knöpfen *Anrufen · WhatsApp · Besichtigung anfragen*, keine Kaufbox, Produktkarten mit Eckdaten und „Details“, strukturierte Daten als Fahrzeug – siehe [Fahrzeugangebote](#fahrzeugangebote) |

## Einstellungen

### Plugin-Konfiguration (pro Verkaufskanal)

**Erweiterungen → Meine Erweiterungen → Nova Theme → Konfigurieren** – oben den Verkaufskanal wählen:

- **Topbar** – an/aus, Infotext, Link, Telefon, E-Mail, Öffnungszeiten
- **Header** – Lieferland-Auswahl (an/aus, Link „Versandkosten ansehen“), kompakter Header beim Scrollen, Ladebalken, Header-Symbole ausblenden (Suche, Merkzettel, Konto, Warenkorb – für Infoseiten ohne Shop), Header-Button mit Text und Link (z. B. „Termin anfragen“ → `/Kontakt/`)
- **Produktlisting** – Artikelanzahl anzeigen
- **Zuletzt angesehen** – Liste an/aus und auf welchen Seiten (leer = alle außer Checkout und Kundenkonto)
- **Footer** – Copyright-Hinweis: Shopware-Standard, eigener Text oder ausblenden.
  Eigener Text z. B. `© {year} {shop} – Alle Rechte vorbehalten` (`{year}` = aktuelles Jahr,
  `{shop}` = Shopname). Feld leer lassen, um den Text pro Sprache über den Textbaustein
  `novaTheme.footer.copyright` (*Einstellungen → Textbausteine*) zu pflegen.
  Shopware steht unter MIT-Lizenz, der Hinweis darf entfernt werden.
  Außerdem: Preis-Hinweis „Alle Preise inkl. MwSt. …“ ausblenden – für Infoseiten ohne Verkauf.
  **Spalte mit Logo und Kurztext:** Text eintragen, dann erscheint vorne im Footer das Shop-Logo mit diesem Text (auf dunklem Footer automatisch hell).
- **Newsletter** – Leiste über dem Footer an/aus, Überschrift, Text (einfaches HTML), Kleingedrucktes; Anmeldung im Bestellprozess an/aus, Position (Bestellabschlussseite oder Bestellübersicht), Überschrift und Text. Leere Felder nutzen die Textbausteine `novaTheme.newsletter.*` (pro Sprache übersetzbar)
- **Checkout** – Konfetti nach der Bestellung
- **Produktseite** – Bewertungen-Reiter nur mit Bewertungen, Reiter „Herstellerinformationen“, Kontaktformular als Reiter „Fragen zum Produkt“, Betreff/Nachricht vorbelegen, Cross-Selling-Überschriften, aktuelles Produkt nicht in Produkt-Slidern zeigen (alles Standard an, siehe [Produktseite](#produktseite))
- **Fahrzeugangebote** – an/aus, Telefonnummer und WhatsApp-Nummer, Knopftexte, Hinweis unter dem Preis (siehe [Fahrzeugangebote](#fahrzeugangebote))

### Theme-Konfiguration (Farben & Layout)

**Inhalte → Themes → Nova Theme**:

- **Theme-Farben / Typografie** – Primär-, Sekundär-, Kauf-Button-Farbe, Schriftart (Standard: Inter, wird von Shopware selbst ausgeliefert – keine externen Font-Server). Für Überschriften mit Serifen bei *Schriftart Überschriften* eintragen: `'Nova Serif', Georgia, serif`
- **Nova: Layout** – maximale Inhaltsbreite, Eckenradien, Flächenfarbe
- **Nova: Header & Topbar** – Topbar-Farben, Logohöhe (Desktop und Handy getrennt), Header beim Runterscrollen ausblenden
- **Nova: Produktlisting** – Bild-Modus, Bildformat (1:1, 3:4, 2:3, 4:3), 2 Produkte pro Zeile auf Smartphones
- **Nova: Footer** – Hintergrundfarbe; bei dunkler Farbe werden Schrift, Links und Linien automatisch hell. Optional „Footer: Logo (helle Variante)“ für die Spalte mit Logo und Kurztext
- **Theme-Farben** – zusätzlich **Akzentfarbe** für den Haupt-Button im Startbild (`nova-hero`)
- **Nova: Checkout & Konto** – Fortschrittsanzeige im Checkout an/aus
- **Nova: Effekte** – dezente Einblend-Animationen

### Konto löschen aktivieren

Die Funktion ist in Shopware eingebaut, aber standardmäßig aus: **Einstellungen → Login & Registrierung → „Kunden können ihr Konto löschen“** aktivieren. Danach erscheint im Profil der Bereich „Konto löschen“ mit Sicherheitsabfrage.

### Absprache mit anderen Plugins (Tracking)

Produktlisten, die das Theme per JavaScript nachlädt (z. B. „Zuletzt angesehen“), sind so ausgezeichnet, dass ein Tag-Manager-Plugin sie erfassen kann:

| Merkmal | Bedeutung |
|---|---|
| `data-nova-list-id` / `data-nova-list-name` am Listen-Container | Listen-ID und -Name, z. B. `recently_viewed` / `Zuletzt angesehen` |
| `data-product-information` an jeder Produktbox | Kommt aus Shopwares Standard-Produktbox (ID, Name, Marke, Preis, Nummer) |
| Event `nova:products-rendered` auf `document` | Wird nach dem Einfügen ausgelöst, `event.detail.container` ist der Listen-Container |

## Produktseite

Ab 1.13.0 erweitert das Theme das Erlebniswelt-Element **„Beschreibung & Bewertungen“** um Reiter.
Alles gilt für die Shopware-Elemente der Produktseiten-Erlebniswelt und ist je Verkaufskanal unter
*Nova Theme → Konfigurieren → Produktseite* abschaltbar (Standard: an).

| Reiter | Inhalt |
|---|---|
| **Beschreibung** | Wie im Standard. Gibt es (noch) keine Bewertungen, steht darunter „Zu diesem Produkt gibt es noch keine Bewertungen. *Bewertung schreiben*“ – der Link klappt das Bewertungsformular auf (bzw. die Anmeldung, wenn nicht eingeloggt) |
| **Bewertungen** | Nur, wenn es freigegebene Bewertungen gibt (oder nach dem Absenden einer Bewertung, für die Bestätigung). Einstellung *Reiter „Bewertungen“ nur zeigen, wenn es Bewertungen gibt* |
| **Herstellerinformationen** | Angaben nach der Produktsicherheitsverordnung (GPSR) aus den Zusatzfeldern des Herstellers, sonst dessen Beschreibung. Ohne jede Angabe entfällt der Reiter |
| **Fragen zum Produkt** | Das erste Kontaktformular der Erlebniswelt, mit vorbelegtem Betreff und Artikelnummer |

Auf Smartphones öffnen Beschreibung, Bewertungen und Herstellerinformationen wie im Standard im Offcanvas;
„Fragen zum Produkt“ klappt direkt unter der Reiterliste auf, damit das Formular (mit Upload und Captcha)
nur einmal auf der Seite steht.

**Feste Kaufleiste am Handy** (ab 1.16.0, Einstellung *Feste Kaufleiste am Handy*, Standard aus): Auf Handy und Tablet steht unten eine Leiste mit Preis und „In den Warenkorb“, solange der normale Knopf nicht im Bild ist. Der Knopf sendet das normale Kaufformular ab (`form="productDetailPageBuyProductForm"`), Menge, Upload-Pflichtfelder usw. gelten also weiter. Passend dazu in der Karte *Header*: **Suchfeld am Handy immer sichtbar**.

### Herstellerinformationen (GPSR) einrichten

Bei Installation und Update legt das Theme zwei Zusatzfeld-Sets an (bestehende Werte bleiben erhalten):

**„Herstellerinformationen (GPSR)“** am Hersteller (*Kataloge → Hersteller → Hersteller öffnen*):

| Feld | Technischer Name |
|---|---|
| Firmenname | `nova_gpsr_company` |
| Straße und Hausnummer | `nova_gpsr_street` |
| PLZ und Ort | `nova_gpsr_zipcode_city` |
| Land | `nova_gpsr_country` |
| E-Mail | `nova_gpsr_email` |
| Telefon (optional) | `nova_gpsr_phone` |
| Website (optional) | `nova_gpsr_website` |
| Verantwortliche Person in der EU: Name / Anschrift / E-Mail (nur bei Herstellern außerhalb der EU) | `nova_gpsr_eu_name`, `nova_gpsr_eu_address`, `nova_gpsr_eu_email` |
| Sicherheits- und Warnhinweise (HTML, gilt für alle Produkte des Herstellers) | `nova_gpsr_safety_info` |

**„Produktsicherheit (GPSR)“** am Produkt: *Sicherheits- und Warnhinweise zum Produkt* (`nova_gpsr_product_safety_info`,
HTML) – erscheint im Reiter zusätzlich zu den Herstellerangaben.

Je Hersteller werden dessen eigene Angaben gezeigt. Eigene Produkte und Handelsware lassen sich so über verschiedene
Hersteller abbilden (z. B. eigene Marke als Hersteller bzw. der Händler selbst als verantwortlicher Wirtschaftsakteur).
Sind die Herstellerfelder leer, zeigt der Reiter die **Herstellerbeschreibung** – Bestands-Shops funktionieren also
sofort und können die Felder nach und nach füllen. E-Mail und Website werden nur als Link ausgegeben, wenn sie gültig
sind (Website nur http/https).

### „Fragen zum Produkt“ einrichten

Das Theme nimmt das **erste Element „Formular“ vom Typ „Kontakt“** der Produktseiten-Erlebniswelt und gibt es im
Reiter aus. Das Element bleibt im Layout – nur so gelten Empfänger, Formular-Titel, Nova Upload („Fotos anhängen“) und
Captcha weiter, und das Formular schickt wie bisher an Shopwares Kontakt-Route.

- **Block nur mit dem Formular:** entfällt an seiner ursprünglichen Stelle komplett. Empfohlen: Formular als eigener
  Block (*Blöcke → Formular → Formular*) am Ende der Erlebniswelt.
- **Block mit Formular und weiteren Elementen** (z. B. Text + Formular): das Formular fehlt dort, die anderen Elemente
  bleiben stehen. Dann den Block durch einen reinen Formular-Block ersetzen.
- **Vorbelegung:** Betreff „Frage zu Artikel {Nummer} – {Name}“, Nachricht beginnt mit „Artikelnummer: {Nummer}“. Texte
  pro Sprache in den Textbausteinen `novaTheme.productQuestions.*`. Keine neuen Pflichtfelder, keine eigene Route.
- Ohne Element „Beschreibung & Bewertungen“ in der Erlebniswelt bleibt das Formular, wo es ist.

### Cross-Selling

- **Eine Cross-Selling-Gruppe:** ihr Name steht als Überschrift über dem Slider (z. B. „Passend dazu“).
- **Mehrere Gruppen:** Reiter wie im Standard, auf Smartphones untereinander mit Überschrift.
- **„Kunden kauften auch“ (Nova Suche):** sichtbare Überschrift über der eigenen Zeile.
- Leere Gruppen erscheinen nicht. Produkt-Slider mit vertikaler Ausrichtung bekommen von Anfang an die volle
  Spaltenbreite (vorher beim ersten Laden kurz gequetscht).

### Produkt-Slider ohne das aktuelle Produkt

Produkt-Slider der Produktseiten-Erlebniswelt (z. B. „Weitere Angebote“ aus einer dynamischen Produktgruppe) zeigen
das gerade angezeigte Produkt nicht noch einmal. Bleibt nichts übrig, entfällt der Slider. Abschaltbar unter
*Produktseite → Aktuelles Produkt nicht in Produkt-Slidern der Produktseite zeigen*.

## Fahrzeugangebote

Für Händler, Werkstätten und Vereine, die einzelne Fahrzeuge zum Verkauf zeigen – ohne Onlinekauf, mit Anfrage.
Fahrzeuge sind normale Produkte mit eigener Produktseiten-Erlebniswelt (z. B. Bildergalerie, Beschreibung,
Kontaktformular, Slider „Weitere Fahrzeuge“). Ein Produkt gilt als Fahrzeug, sobald im Zusatzfeld-Set
**„Fahrzeugangebot“** der **Status** gesetzt ist; alle anderen Produkte bleiben unverändert. Abschaltbar je
Verkaufskanal unter *Konfigurieren → Fahrzeugangebote* (Standard: an).

**Zusatzfelder** (*Kataloge → Produkte → Produkt öffnen → Zusatzfelder*, angelegt bei Installation und Update):

| Feld | Technischer Name | Hinweis |
|---|---|---|
| Status | `nova_vehicle_status` | verfügbar / reserviert / verkauft (`available`, `reserved`, `sold`); leer = kein Fahrzeug |
| Preiszusatz | `nova_vehicle_price_suffix` | z. B. „VB“, „Festpreis“ |
| Modell/Typ | `nova_vehicle_model` | |
| Baujahr | `nova_vehicle_year` | Zahl |
| Erstzulassung | `nova_vehicle_first_registration` | Text, z. B. 05/1987 |
| Kilometerstand | `nova_vehicle_mileage` | Zahl, km |
| Leistung | `nova_vehicle_power` | z. B. 29 PS / 21 kW |
| Antrieb/Motor | `nova_vehicle_engine` | z. B. Benzin, Elektro |
| Getriebe | `nova_vehicle_gearbox` | |
| Farbe | `nova_vehicle_color` | |
| HU bis | `nova_vehicle_inspection` | MM/JJJJ |
| H-Kennzeichen | `nova_vehicle_historic` | Ja/Nein |
| Vorbesitzer | `nova_vehicle_owners` | Zahl |
| Standort | `nova_vehicle_location` | |
| Kurzbeschreibung für Listen | `nova_vehicle_teaser` | eine Zeile für die Produktkarte |
| Arbeiten/Restaurierung | `nova_vehicle_works` | HTML, aufklappbar im Fahrzeugkopf |

**Produktseite:** Über der Erlebniswelt (also über der Bildergalerie, unabhängig vom Layout) steht der Fahrzeugkopf:
Status, Name als Überschrift (H1), Preis mit Preiszusatz (bei Preis 0 kein Preis, bei „verkauft“ statt Preis
„Verkauft“), optional ein Hinweis unter dem Preis (z. B. zur Differenzbesteuerung), das Datenblatt mit allen
gefüllten Feldern und die Knöpfe:

- **Anrufen** – Nummer aus der Konfiguration, sonst aus den Stammdaten (*Einstellungen → Stammdaten →
  Firmenangaben → Telefon*), sonst die Telefonnummer der Topbar
- **WhatsApp** – nur mit eingetragener Nummer (international, z. B. +49 30 1234567), öffnet einen Chat mit der
  vorbelegten Nachricht „Interesse an {Name} ({Nummer})“
- **Besichtigung anfragen** – springt zum ersten Kontaktformular der Erlebniswelt; Betreff „Besichtigung/Anfrage:
  {Name} ({Nummer})“ und Artikelnummer sind vorbelegt. Auf Fahrzeugseiten bleibt das Formular an seiner Stelle
  (kein Reiter „Fragen zum Produkt“)
- Bei **verkauften** Fahrzeugen nur „Ähnliches Fahrzeug suchen? Anfragen“ (Betreff „Suche ähnliches Fahrzeug wie …“)

Eine **Kaufbox** im Layout wird bei Fahrzeugen nicht ausgegeben, ein Element „Produktname“ ebenfalls nicht (die
Überschrift steht im Fahrzeugkopf). Warum kein eigenes Erlebniswelt-Element: Der Fahrzeugkopf hängt am Rahmen der
Produktseite und erscheint dadurch in jedem Produktseiten-Layout ohne Umbau der Erlebniswelten und ohne
Administrations-Erweiterung.

**Strukturierte Daten:** Fahrzeuge bekommen JSON-LD als `Product` + `Car` (Gebrauchtzustand, Baujahr,
Kilometerstand, Farbe, Getriebe, Vorbesitzer, Angebot mit Preis und Verfügbarkeit – verkauft = `SoldOut`) statt des
Standard-Produkts. Ohne Preis entfällt das Angebot.

**Produktkarten** (Kategorien, Slider, Suche): Status-Badge, Eckdaten „Baujahr · km · HU“ und Kurzbeschreibung statt
Beschreibungsauszug, Preis mit Zusatz bzw. „Verkauft“, Knopf „Details“ statt „In den Warenkorb“.

Hinweis: Das Theme blendet Warenkorb-Knöpfe aus, sperrt aber nicht den Warenkorb selbst. Wer ganz sicher gehen will,
setzt bei Fahrzeugen zusätzlich *Abverkauf* mit Lagerbestand 0 oder nutzt einen Verkaufskanal ohne Bestellabschluss.

## Mehrere Shops mit eigenen Farben

Theme-Einstellungen gelten pro Theme. Für mehrere Verkaufskanäle mit unterschiedlichen Farben/Logos:

1. **Inhalte → Themes**, beim Nova Theme auf **„…“ → Theme duplizieren**
2. Der Kopie einen Namen geben (z. B. den Shopnamen), Farben und Logo einstellen
3. Die Kopie dem jeweiligen Verkaufskanal zuweisen

Code-Updates des Nova Themes wirken automatisch auf alle Kopien.

## Umstieg von einem anderen Theme

1. Nova Theme installieren (siehe oben) – **noch nicht zuweisen**
2. Für jeden Shop eine Theme-Kopie anlegen, Farben, Logo und Favicon übernehmen
3. Plugin-Konfiguration je Verkaufskanal ausfüllen (Topbar-Text etc.)
4. Zuerst in einem Test-Verkaufskanal bzw. Staging prüfen, dann umstellen
5. `bin/console theme:compile && bin/console cache:clear`
6. Erst danach das alte Theme deaktivieren und deinstallieren

## Struktur

```
src/
├── NovaTheme.php                      Plugin-Klasse (ThemeInterface)
└── Resources/
    ├── theme.json                     Theme-Definition & Konfigurationsfelder
    ├── views/storefront/
    │   ├── base.html.twig             Body-Klassen; „Zuletzt angesehen“ über dem Footer jeder Seite
    │   ├── layout/header/top-bar.html.twig   Topbar
    │   ├── component/product/listing.html.twig   Artikelzähler
    │   ├── page/checkout/_page.html.twig    Fortschrittsanzeige im Checkout
    │   ├── page/account/profile/index.html.twig   Bereich „Konto löschen“
    │   └── nova/                        Templates für „Zuletzt angesehen“
    ├── config/routes.xml, services.xml   Route /nova/recently-viewed
    ├── config/config.xml              Plugin-Einstellungen pro Verkaufskanal
    ├── snippet/                       Textbausteine (de-DE, en-GB)
    └── app/storefront/
        ├── src/
        │   ├── main.js                Registriert JS-Plugins (Lazy-Import)
        │   ├── plugin/                Kompakter Header, Ladebalken, Konfetti, Einblend-Animation, Zuletzt angesehen
        │   └── scss/
        │       ├── overrides.scss     Bootstrap-/Shopware-Variablen (vor dem Kern)
        │       ├── base.scss          Einstiegspunkt – Module ein-/ausschalten
        │       ├── abstracts/         Variablen, Mixins, nova-fluid()
        │       ├── base/              Tokens, Typografie
        │       ├── layout/            Container, Header, Navigation, Footer
        │       ├── components/        Buttons, Formulare, Produktkarte, PDP, CMS, Offcanvas, Warenkorb-Positionen, Produkt-Slider, Lieferzeiten
│       ├── pages/             Checkout, Kundenkonto
        │       └── utilities/         Animationen, Hilfsklassen
        └── dist/                      Fertig gebautes JavaScript
```

### Module an- und abschalten

In `src/Resources/app/storefront/src/scss/base.scss` einfach die entsprechende `@import`-Zeile auskommentieren und das Theme neu kompilieren (`bin/console theme:compile`).

### Hilfsklassen für Erlebniswelten

In CMS-Sektionen/-Blöcken (Feld „CSS-Klasse“) nutzbar:

| Klasse | Wirkung |
|---|---|
| `nova-hero` | **Startbild:** Block (z. B. „Text“) mit Hintergrundbild – reicht immer über die volle Fensterbreite, auch in einem Abschnitt mit Inhaltsbreite. Text hell auf dunklem Verlauf, Überschrift groß. Buttons aus dem Texteditor: „Primär“ = Akzentfarbe, „Sekundär“ = weißer Rahmen |
| `nova-hero nova-hero-light` | **Helles Startbild:** wie `nova-hero`, aber ohne dunklen Verlauf, dunkle Schrift mittig – für helle Hintergründe wie Kraftpapier. Am besten Block „Text“ mit Hintergrundbild (Block-Einstellungen → Hintergrund-Medium, Modus „Cover“) |
| `nova-hero` ohne Bild | Ohne Hintergrundbild wird das Startbild zur dunklen Fläche in der **Sekundärfarbe**. Auf „Zwei Spalten, zentriertes Bild & Text“ steht der Text links und das Bild rechts (z. B. eine Produkt-Collage) |
| `nova-cards-cta` | Zusätzlich zu `nova-cards`: letzte Karte ohne Bild in der Akzentfarbe – als Aufruf, z. B. „Ihr Teil ist nicht dabei? → Anfrage“ |
| `nova-cards-contain` | Zusätzlich zu `nova-cards`: Bilder ganz zeigen statt beschneiden – für freigestellte Produktfotos |
| `nova-lead` | Zentrierte Einleitung (Überschrift + Text) über einem Bereich |
| `nova-trust` | Schmale weiße Leiste mit kurzen Vorteilen (Block mit 2–3 Text-Spalten) |
| `nova-cards` | Spalten mit Bild und Text als Karten mit gemeinsamem Schatten, Bilder einheitlich 4:3 (Block „Drei Spalten, Bilder mit Unterschrift“) |
| `nova-split` | Bild und Text nebeneinander, Bilder mit runden Ecken, Text vertikal mittig („Zwei Spalten, zentriertes Bild & Text“ oder „Drei Spalten, Bild & Text“) |
| `nova-prose` | Längerer Fließtext in angenehmer Lesebreite, mittig auf der Seite (Block „Text“) |
| `nova-steps` | **Schritte:** nummerierte Kästen in Flächenfarbe, z. B. „So funktioniert’s“ (Block „Drei Spalten, Text“ oder „Zwei Spalten, Text“; Überschrift H3 + Text je Spalte) |
| `nova-steps` + Icon | Ein Bild am Anfang des Textes (z. B. SVG-Icon, über die HTML-Ansicht `<img src="…" alt="">`) erscheint oben im Kasten in 56 px, die Nummer rückt nach rechts oben |
| `nova-steps-plain` | Zusätzlich zu `nova-steps`: Kästen ohne Nummer mit Linie in der Akzentfarbe oben – z. B. für Materialien oder Leistungen |
| `nova-form` | Formular (Block „Formular“, z. B. Typ Kontakt) als Karte in Lesebreite mit Schatten; die Bestätigung nach dem Absenden erscheint als ruhiger Kasten |
| `nova-band` | Band in der Primärfarbe mit heller Schrift und runden Ecken – z. B. Kontakt oder Hinweis |
| `nova-fitment` | **Übersichts-Tabelle:** Tabelle im Text (z. B. „Welche Federkugel passt?“) als Karte mit ruhigem Kopf, Teilenummern als kleine Knöpfe; am Handy seitlich scrollbar, die erste Spalte bleibt stehen. Überschreibt auch eingebettete `<style>`-Angaben älterer Texte (Block „Text“) |
| `nova-chips` | **Auswahl-Knöpfe:** Links im Text (als Aufzählung oder in einem Absatz) erscheinen als runde Knöpfe nebeneinander, z. B. Fahrzeugmodelle oder Themen (Block „Text“) |
| `nova-accent` | Hintergrund in der Akzentfarbe, Schriftfarbe automatisch |
| `nova-surface` | Hintergrund in Flächenfarbe |
| `nova-section` | Fließender Innenabstand oben/unten |
| `nova-rounded` | Theme-Eckenradius |
| `nova-shadow` | Weicher Schatten |

Mit dem Attribut `data-nova-reveal` kann jedes Element die Einblend-Animation erhalten.

## Entwicklung

**Innerhalb von Shopware** (empfohlen):

```bash
bin/build-storefront.sh        # Produktions-Build inkl. Code-Splitting
bin/watch-storefront.sh        # Hot-Reload während der Entwicklung
```

**Ohne Shopware** (nur das Theme-JavaScript bauen):

```bash
cd src/Resources/app/storefront
npm install
npm run build
```

## Weitere Performance-Tipps für den Shop

- HTTP-Cache und Reverse-Proxy (Varnish/Fastly) aktivieren, `APP_ENV=prod`
- Thumbnail-Größen passend zum Layout definieren und WebP/AVIF ausliefern
- Nicht genutzte Plugins deaktivieren – jedes Plugin bringt eigenes CSS/JS mit
- OPcache, Redis für Sessions/Cache sowie Elasticsearch/OpenSearch bei großen Katalogen

## Kompatibilität

- Shopware ab 6.6.10 und 6.7.x (getestet gegen die Templates von 6.7.15)
- Alle aktuellen Browser (Container Queries ab Chrome 105, Safari 16, Firefox 110)

## Rechtstexte für mehrere Shops

Die Platzhalter für Rechtstexte (`[[Shopname]]`, `[[E-Mail]]` …) stecken seit 1.11.0 im eigenen Plugin [Nova Rechtstexte](https://github.com/DrdotHouse2106/SW6-Nova-Rechtstexte) – unabhängig vom Theme.

## Häufige Probleme und Lösungen

### Website-Check meldet „PayPal lädt ohne Einwilligung“, obwohl alle PayPal-Banner aus sind

**Ursache:** Das PayPal-Plugin prüft auf jeder Seite, welche PayPal-Zahlarten verfügbar sind („Funding Eligibility“) und lädt dafür das Skript von paypal.com – dafür gibt es in den PayPal-Einstellungen keinen Schalter

**Lösung:** Ab Nova Theme 1.12.1 läuft die Prüfung nur noch im Checkout und Kundenkonto (Theme-Konfiguration *Datenschutz*, standardmäßig an)


### Website-Check meldet „Cookie-Einstellungen öffnet keinen Dialog“ bzw. kein Widerruf möglich

**Ursache:** Shopware zeigt nach dem Schließen des Cookie-Banners keinen dauerhaften Link zu den Cookie-Einstellungen

**Lösung:** Ab 1.11.1 setzt das Theme den Link „Cookie-Einstellungen“ in den Footer (Theme-Konfiguration *Footer*, standardmäßig an)


Hier sammeln wir Hürden, die bei Installation und Betrieb tatsächlich aufgetreten sind. **Neue Probleme bitte ergänzen** (oder als Issue melden), damit andere nicht lange suchen müssen.

### SVG-Logo bleibt klein, egal welche Logohöhe eingestellt ist

**Ursache:** Bis 1.9.5 war die Logohöhe nur eine Obergrenze. SVG-Dateien ohne eigene Breite fielen auf Shopwares Standardbreite von etwa 200px zurück

**Lösung:** Ab 1.9.6 wird die eingestellte Höhe genau verwendet. Für Handy und Tablet gibt es das eigene Feld „Logohöhe (Handy & Tablet)“ – breite Wortmarken vertragen dort 64px

### Weiße Schrift auf gelben Buttons (Kaufen-Button, Startbild)

**Ursache:** Bis 1.9.4 entschied Nova über die HSL-Helligkeit, ob Schrift hell oder dunkel wird – kräftiges Gelb galt dabei als „dunkel“. Der Kaufen-Button hat außerdem ein eigenes Shopware-Feld für die Schriftfarbe, das Nova nie berechnet

**Lösung:** Ab 1.9.5 zählt die wahrgenommene Helligkeit (Startbild-Button, Bänder, Footer). Für den Kaufen-Button im Theme „Kaufen-Button Schriftfarbe“ selbst dunkel setzen (z. B. #2B2B2B)

### Logo im dunklen Footer ist nur eine weiße Fläche

**Ursache:** Auf dunklem Footer färbt Nova das normale Logo komplett weiß ein. Bei Logos mit Bildzeichen (z. B. einer Kugel) bleibt davon nur eine weiße Form

**Lösung:** Ab 1.9.1 im Theme unter *Nova: Footer* eine helle Logo-Variante bei „Footer: Logo (helle Variante, optional)“ hinterlegen – sie wird unverändert angezeigt

### Nach Installation/Update keine Änderung im Shop

**Ursache:** Theme nicht neu kompiliert oder Cache

**Lösung:** `bin/console theme:compile` und `bin/console cache:clear` (oder in der Administration: Theme speichern)

### Nur ein Shop sieht das Theme

**Ursache:** Themes werden **pro Verkaufskanal** zugewiesen

**Lösung:** *Inhalte → Themes → Nova Theme → „…“ → Theme duplizieren* und die Kopie dem jeweiligen Verkaufskanal zuweisen – so bekommt jeder Shop eigene Farben/Logo

### Topbar erscheint nicht

**Ursache:** Topbar ist in der **Plugin-Konfiguration** pro Verkaufskanal aus, oder Bildschirm schmaler als 992 px

**Lösung:** *Erweiterungen → Nova Theme → Konfigurieren* → oben Verkaufskanal wählen → Topbar aktivieren und Text eintragen. Auf Smartphones wird die Topbar bewusst ausgeblendet

### Kein Button „Konto löschen“

**Ursache:** Shopware-Einstellung ist aus

**Lösung:** *Einstellungen → Login & Registrierung → „Kunden dürfen ihr Konto löschen“* aktivieren

### „Zuletzt angesehen“ erscheint nicht

**Ursache:** Nur mit Zustimmung im Cookie-Dialog („Komfortfunktionen“), erst nachdem Produktseiten besucht wurden; nicht im Checkout und nicht im Kundenkonto

**Lösung:** Cookie-Einstellungen öffnen, „Zuletzt angesehene Produkte“ erlauben, ein Produkt ansehen. Seitentypen in der Plugin-Konfiguration prüfen

### „Zuletzt angesehen“ ist leer, obwohl Produkte angesehen wurden

**Ursache:** Die Liste liegt im **Browser** (localStorage) – anderer Browser/Gerät oder privater Modus

**Lösung:** Gewolltes Verhalten (es wird nichts auf dem Server gespeichert)

### Schrift sieht anders aus als vorher

**Ursache:** Standard ist die Schrift **Inter**, die Shopware selbst ausliefert

**Lösung:** In der Theme-Konfiguration unter Typografie eine andere Schrift eintragen

### Logo zu groß/zu klein

**Ursache:** Logohöhe ist begrenzt

**Lösung:** Theme-Konfiguration → „Nova: Header & Topbar“ → „Logohöhe (Desktop)“ bzw. „Logohöhe (Handy & Tablet)“

### Lieferzeiten-Hinweise ohne Gestaltung

**Ursache:** Styles greifen nur mit dem Plugin „Dynamische Monats-Lieferzeiten“ (ab 2.0.0)

**Lösung:** Plugin installieren; danach `theme:compile`

### Suchfeld fehlt nur in einem Shop

**Ursache:** Ein anderes Plugin blendet Header-Symbole aus (z. B. ein „Hide Header Icons“-Plugin) und erwischt dabei das Suchfeld – das Feld wird dann leer ausgegeben

**Lösung:** Das andere Plugin deaktivieren und die Symbole stattdessen in Nova unter *Header-Symbole ausblenden* pro Verkaufskanal wählen

### Startbild (`nova-hero`): Text klebt am linken Rand oder Bild fehlt

**Ursache:** Der Block liegt in einem Abschnitt mit Inhaltsbreite, oder das Bild ist als Bild-Element statt als Hintergrundbild des Blocks gesetzt

**Lösung:** Theme auf mindestens 1.5.6 aktualisieren (Startbild reicht dann in jedem Abschnitt über die volle Breite) und das Bild im Block unter *Einstellungen → Hintergrundbild* (Modus „Ausfüllen“) eintragen – nicht als Bild-Element. Der Text richtet sich automatisch an der Inhaltsbreite aus

### Block lässt sich im Erlebniswelt-Editor nicht in einen neuen Abschnitt ziehen

**Ursache:** Drag & Drop im Editor funktioniert mit Automatisierungen/Fernsteuerung oft nicht zuverlässig

**Lösung:** Einen vorhandenen Block im selben Abschnitt duplizieren, im Navigator an die gewünschte Stelle schieben und umbauen – für `nova-hero` ist kein eigener Abschnitt nötig

### Newsletter-Anmeldung erscheint doppelt

**Ursache:** Neben der Nova-Leiste bzw. dem Nova-Häkchen ist noch ein anderes Newsletter-Plugin mit eigener Leiste oder eigenem Häkchen aktiv

**Lösung:** Im anderen Plugin Leiste und Häkchen für den Verkaufskanal ausschalten oder das Plugin deaktivieren. Die Anmeldungen landen in beiden Fällen in Shopwares Newsletter-Empfängern – bestehende Abonnenten und an den Newsletter-Status geknüpfte Rabatte bleiben erhalten

### Nach dem Theme-Wechsel haben einzelne Bereiche noch die alten Farben

**Ursache:** Die Farben stammen nicht aus dem Theme, sondern aus der Konfiguration eines anderen Plugins (z. B. Newsletter-Leiste über dem Footer, Cookie- oder Copyright-Plugins) oder aus eigenem CSS in einer Erlebniswelt

**Lösung:** Im Browser per Rechtsklick → *Untersuchen* die Klasse des Bereichs ansehen (z. B. `footer-main-newsletter`), das zugehörige Plugin unter *Erweiterungen → Meine Erweiterungen → Konfigurieren* öffnen und die Farben dort pro Verkaufskanal anpassen

### Datei-Anhänge im Kontaktformular fehlen nach dem Update

**Ursache:** Seit Version 1.8.0 gehört der Datei-Upload nicht mehr zum Theme

**Lösung:** Das Plugin **Nova Upload** installieren (Plugin-Katalog des GitHub-Updaters). Es speichert die Dateien geschützt im Shop statt sie per Mail zu verschicken und bietet zusätzlich Uploads bei Artikeln (z. B. Logo)

### Merkzettel-Symbol fehlt am Smartphone

**Ursache:** Ist ein Header-Button gesetzt (z. B. „Teil anfragen“), passt er auf schmalen Handys nur ohne das Merkzettel-Symbol in die Symbolzeile

**Lösung:** Gewollt – der Merkzettel ist weiter über das Kundenkonto erreichbar und ab Tablet-Breite wieder sichtbar. Wer den Merkzettel am Handy braucht, lässt den Header-Button-Text kurz oder leer

### Produktseite: Formular erscheint doppelt oder gar nicht

Das Theme zeigt das **erste** Kontaktformular der Erlebniswelt im Reiter „Fragen zum Produkt“. Steht es zusammen mit
anderen Elementen in einem Block, bleibt der Block (ohne Formular) stehen – Formular in einen eigenen Formular-Block
setzen. Fehlt der Reiter: Erlebniswelt enthält kein Element „Beschreibung & Bewertungen“ oder kein Formular vom Typ
„Kontakt“, oder *Produktseite → Kontaktformular … im Reiter* ist aus.

### Produktseite: Reiter „Herstellerinformationen“ fehlt

Weder GPSR-Zusatzfelder noch Beschreibung beim Hersteller gepflegt (und kein Produkt-Sicherheitshinweis) – dann gibt
es nichts zu zeigen. Zusatzfelder fehlen im Admin? Theme einmal aktualisieren bzw. `bin/console plugin:update NovaTheme`.

## Entstehung

Dieses Plugin ist mit Unterstützung von KI entstanden (Claude von Anthropic). Die Anforderungen kommen aus dem täglichen Betrieb mehrerer Shopware-Shops; der Code wurde mit KI geschrieben und überarbeitet. Geprüft wird er mit automatischen Tests und statischer Analyse (soweit im Repository vorhanden), mit regelmäßigen Sicherheitsprüfungen des Codes und im Echtbetrieb in den eigenen Shops. Trotzdem gilt: Nutzung auf eigene Verantwortung und ohne Garantie (siehe Lizenz). Fehler und Verbesserungsvorschläge bitte als Issue melden. Mehr zum Hintergrund: [SW6-Nova-Plugins](https://github.com/DrdotHouse2106/SW6-Nova-Plugins).

## Lizenz

MIT

## Kasse: „Ihre Bestellnummer“ (ab 1.15.0)

Konfiguration → Karte „Kasse“ → „Feld ‚Ihre Bestellnummer‘ in der Kasse“ (Standard aus, je Verkaufskanal). Das optionale Feld erscheint auf der Bestellbestätigungsseite beim Kundenkommentar (das Kommentarfeld muss unter *Einstellungen → Warenkorb* eingeschaltet sein). Der Wert (max. 50 Zeichen, ohne HTML) wird gespeichert

- als Zusatzfeld `nova_customer_order_number` an der Bestellung – in Mail-Vorlagen z. B. `{% if order.customFields.nova_customer_order_number %}Ihre Bestellnummer: {{ order.customFields.nova_customer_order_number }}{% endif %}`,
- und vorne im Kundenkommentar („Ihre Bestellnummer: …“), damit er auch in angebundenen Warenwirtschaften und auf Lieferscheinen ankommt.

## Kasse: Versanddaten-Opt-out und Hinweis für die Zustellung (ab 1.18.0)

Konfiguration → Karte „Kasse“, beide Standard aus, je Verkaufskanal. Erscheinen unter dem Kundenkommentar (Kommentarfeld muss unter *Einstellungen → Warenkorb* an sein).

- **Häkchen „E-Mail und Telefon nicht an den Versanddienstleister weitergeben“** (Opt-out, standardmäßig nicht gesetzt). Gesetzt → Zusatzfeld `nova_carrier_data_optout = true` an der Bestellung. Die Warenwirtschaft muss E-Mail und Telefon dann vom Versandlabel weglassen.
- **Feld „Hinweis für die Zustellung“** (max. 200 Zeichen, ohne HTML) → Zusatzfeld `nova_delivery_hint`. Gedacht für den Lieferschein (Abstellort, Klingel). Der Kundenkommentar bleibt für Nachrichten an den Shop, so lassen sich beide in der Warenwirtschaft unterschiedlich behandeln.

Beide Werte stehen nur in den Zusatzfeldern, nicht im Kundenkommentar. Eine Warenwirtschaft, die keine Zusatzfelder liest, sieht sie nicht.
