<?php
$html = file_get_contents('http://localhost/bandingbus/public/');
$doc = new DOMDocument();
libxml_use_internal_errors(true);
$doc->loadHTML($html);
libxml_clear_errors();
$xpath = new DOMXPath($doc);
$cards = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " schedule-card ")]');
echo 'SCHEDULE CARDS: ' . $cards->length . PHP_EOL;
foreach ($cards as $i => $card) {
    echo ($i + 1) . '. ' . preg_replace('/\s+/', ' ', trim($card->textContent)) . PHP_EOL;
}
