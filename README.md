# Barrierefreiheitserklärung für Kirby (§ 14 BFSG)

Für Unternehmen, die über ihre Kirby-Website Verträge mit Verbrauchern anbahnen oder schließen, zum Beispiel Shops, Buchungen, Kurse oder Tarife: ein Block für die Erklärung mit den Angaben nach Anlage 3 BFSG. Wahlweise für Österreich (BaFG). Für Kirby 4, 5 und 6, GPL-2.0-or-later.

*English: accessibility statement for businesses in Germany (BFSG) and Austria (BaFG), the national laws implementing the European Accessibility Act. Block with frontend and Panel texts in German and English.*

**Nicht für Behörden:** Öffentliche Stellen brauchen eine Erklärung nach BITV 2.0 bzw. Landesrecht mit anderen Pflichtinhalten (Schlichtungsstelle, Bewertungsmethode).

![Fertige Erklärung mit Beschreibung der Dienstleistung, Stand der Vereinbarkeit, bekannten Barrieren, Kontakt und Marktüberwachungsbehörde](docs/erklaerung.png)

## Einbauen

```sh
composer require bfsgradar/kirby-barrierefreiheitserklaerung
```

Ohne Composer: [ZIP herunterladen](https://github.com/bfsgradar/kirby-barrierefreiheitserklaerung/releases/latest) und nach `site/plugins/barrierefreiheitserklaerung` entpacken.

1. **Block erlauben:** Im Blueprint Ihrer Seite den Block `bfsg-erklaerung` in ein Blocks-Feld aufnehmen:

```yaml
fields:
  text:
    type: blocks
    fieldsets:
      - heading
      - text
      - bfsg-erklaerung
```

2. **Seite „Barrierefreiheit“ anlegen,** den Block „Barrierefreiheitserklärung (BFSG)“ einfügen und ausfüllen. Das Template gibt das Feld wie gewohnt mit `<?= $page->text()->toBlocks() ?>` aus.
3. **Seite im Footer verlinken,** auf jeder Seite, neben Impressum und Datenschutz.

Mehrsprachige Websites: Englische Seiten bekommen die englischen Texte, alle anderen die deutschen. Einsprachige Websites sind deutsch, Englisch stellen Sie in der `config.php` ein:

```php
'bfsgradar.barrierefreiheitserklaerung.sprache' => 'en',
```

Eigenes Aussehen: Snippet nach `site/snippets/blocks/bfsg-erklaerung.php` kopieren und anpassen. Die Texte liest es aus dem Ordner `texte` des Plugins, passen Sie den Pfad in der Kopie an.

## Entscheidungen im Code

- **Keine halbe Erklärung.** Fehlt eine Pflichtangabe, zeigt die Website nichts. Das Panel markiert die fehlenden Felder.
- **Kein Widerspruch.** Stehen bekannte Barrieren in der Liste, erscheint nie „vollständig vereinbar“, sondern „teilweise vereinbar“.
- **Sie bestimmen das Datum.** Es ändert sich nicht von selbst, denn es soll sagen, wann Sie die Angaben zuletzt geprüft haben.
- **Link zu uns nur, wenn Sie wollen.** Der Schalter ist ab Werk aus.
- **Keine Verbindung nach außen,** keine Cookies, kein Skript, kein eigener Speicher. Die Angaben liegen im Blocks-Feld Ihrer Seite.

## Geprüft

Am 30.12.2026 mit Kirby 4.8.0, 5.6.4 und 6.0.4 (Plainkit, PHP 8.4): im Panel einfügen, ausfüllen und speichern, deutsche und englische Ausgabe, BFSG und BaFG, unvollständige Angaben, HTML in den Eingaben. Die Ausgabe bei 320 und 1280 px mit axe ohne Fund. Nicht geprüft: Kirby 3, PHP unter 8.4, eigene Themes.

## Welche Barrieren gehören in die Liste?

Einen Teil findet der kostenlose [BFSG-Check](https://bfsgradar.de/?utm_source=github) (5 Seiten, ohne Anmeldung). Automatische Tests erkennen nicht alles, prüfen Sie zusätzlich von Hand mit Tastatur und Screenreader. Die fertige Seite prüft der [Erklärungs-Prüfer](https://bfsgradar.de/tools/barrierefreiheitserklaerung-pruefen?utm_source=github) auf fehlende Angaben.

Mehrere Kunden-Websites? Der kostenlose [Referenz-Check](https://bfsgradar.de/agenturen/referenz-check?utm_source=github) prüft bis zu 10 auf einmal.

## Hinweis

Muster ohne Gewähr und keine Rechtsberatung. Ob das BFSG für Sie gilt, klärt eine erste Einschätzung mit dem [Betroffenheits-Check](https://bfsgradar.de/tools/bfsg-betroffen-check?utm_source=github). Für den Inhalt der Erklärung sind Sie verantwortlich.

Gepflegt von [BFSG-Radar](https://bfsgradar.de/?utm_source=github). Fehler bitte als Issue melden.
