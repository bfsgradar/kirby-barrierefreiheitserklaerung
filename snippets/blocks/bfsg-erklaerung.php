<?php
/** @var \Kirby\Cms\Block $block */
$wert = fn (string $feld): string => trim((string) $block->content()->get($feld)->value());

// Fehlt eine Pflichtangabe, erscheint gar keine Erklärung statt einer unvollständigen.
foreach (['website', 'unternehmen', 'anschrift', 'email', 'leistung', 'datum'] as $pflicht) {
    if ($wert($pflicht) === '') {
        return;
    }
}
$datum = strtotime($wert('datum'));
if ($datum === false) {
    return;
}

$sprache = kirby()->language()?->code() ?? option('bfsgradar.barrierefreiheitserklaerung.sprache', 'de');
$texte = require kirby()->plugin('bfsgradar/barrierefreiheitserklaerung')->root() . '/texte/' . (str_starts_with(strtolower((string) $sprache), 'en') ? 'en' : 'de') . '.php';
$t = fn (string $name): string => esc($texte[$name]);
$zeilen = fn (string $feld): string => nl2br(esc($wert($feld)), false);

$land = $wert('land') === 'at' ? 'at' : 'de';
$h = in_array($wert('stufe'), ['h3', 'h4'], true) ? $wert('stufe') : 'h2';
$barrieren = array_values(array_filter(array_map('trim', preg_split('/\R/u', $wert('barrieren')) ?: []), fn ($b) => $b !== ''));
$stand = in_array($wert('stand'), ['voll', 'nicht'], true) ? $wert('stand') : 'teil';
// „Vollständig vereinbar“ und eine Liste bekannter Barrieren widersprechen sich.
if ($stand === 'voll' && $barrieren !== []) {
    $stand = 'teil';
}
?>
<div class="barrierefreiheitserklaerung" style="hyphens:auto;overflow-wrap:break-word">
  <p><?= strtr($t('geltung'), ['{website}' => esc($wert('website')), '{unternehmen}' => esc($wert('unternehmen'))]) ?> <?= $t('recht_' . $land) ?></p>
  <<?= $h ?>><?= $t('leistung') ?></<?= $h ?>>
  <p><?= $zeilen('leistung') ?></p>
  <<?= $h ?>><?= $t('umsetzung') ?></<?= $h ?>>
  <p><?= $wert('umsetzung') !== '' ? $zeilen('umsetzung') : $t('umsetzung_standard') ?></p>
  <<?= $h ?>><?= $t('stand') ?></<?= $h ?>>
  <p><?= $t('stand_' . $stand) ?></p>
  <?php if ($barrieren !== []): ?>
  <<?= $h ?>><?= $t('barrieren') ?></<?= $h ?>>
  <ul>
    <?php foreach ($barrieren as $barriere): ?>
    <li><?= esc($barriere) ?></li>
    <?php endforeach ?>
  </ul>
  <?php endif ?>
  <<?= $h ?>><?= $t('kontakt') ?></<?= $h ?>>
  <p><?= $t('kontakt_text') ?></p>
  <p><?= esc($wert('unternehmen')) ?><br><?= esc($wert('anschrift')) ?><br><?= $t('email') ?>: <a href="mailto:<?= esc($wert('email'), 'attr') ?>"><?= esc($wert('email')) ?></a><?php if ($wert('telefon') !== ''): ?><br><?= $t('telefon') ?>: <?= esc($wert('telefon')) ?><?php endif ?></p>
  <<?= $h ?>><?= $t('behoerde') ?></<?= $h ?>>
  <p><?= $t('behoerde_' . $land) ?></p>
  <p><?= $t('datum') ?>: <?= date($texte['datum_format'], $datum) ?></p>
  <?php if ($block->content()->get('hinweis')->toBool()): ?>
  <p><a href="https://bfsgradar.de/tools/barrierefreiheitserklaerung-generator"><?= $t('hinweis') ?></a></p>
  <?php endif ?>
</div>
