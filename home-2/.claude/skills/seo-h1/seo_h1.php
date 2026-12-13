<?php
/**
 * Kontrola h1 pro skill /seo-h1. Jen čte (GET s pauzou). Pro každou stránku ověří:
 *   - právě jeden <h1>, neprázdný (text nebo alt obrázku),
 *   - h1 je PRVNÍ nadpis stránky (před ním žádný h2–h6, ani v hlavičce, menu, liště cookies),
 *   - INFO: h1 mimo <main>, h1 shodný s jinou stránkou, h1 jen 1 slovo.
 *
 * Použití: php seo_h1.php <zakladni_url> [cesta cesta2 …] [--pauza=0.5] [--json=soubor]
 * Bez cest se kontroluje jen úvod.
 * Kód 0 = vše OK, 1 = aspoň jedna CHYBA, 2 = špatné parametry.
 */
const VERZE = 'seo_h1 v1.0';

$arg = ['pauza' => 0.5, 'json' => null];
$zaklad = null; $cesty = [];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('~^--([a-z-]+)=(.*)$~', $a, $m) && array_key_exists($m[1], $arg)) { $arg[$m[1]] = $m[2]; continue; }
    if ($zaklad === null && preg_match('~^https?://~i', $a)) { $zaklad = rtrim($a, '/'); continue; }
    $a = preg_replace('~^[A-Z]:/Program Files/Git(?=/)~i', '', str_replace('\\', '/', $a));   // Git Bash přepsal /cesta
    if ($a !== '') { $cesty[] = $a[0] === '/' ? $a : '/' . $a; }
}
if ($zaklad === null) {
    fwrite(STDERR, "Použití: php seo_h1.php <zakladni_url> [/cesta …] [--pauza=0.5] [--json=soubor]\n");
    exit(2);
}

if (!$cesty) { $cesty = ['/']; }
$cesty = array_values(array_unique($cesty));

$ctx = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0 (compatible; seo-h1-kontrola)\r\n", 'ignore_errors' => true, 'timeout' => 30],
                              'ssl' => ['verify_peer' => true]]);
$vysledky = []; $chyb = 0; $texty = [];
echo "Kontrola h1 $zaklad (" . date('Y-m-d H:i') . ', ' . count($cesty) . " stránek)\n";
foreach ($cesty as $i => $cesta) {
    if ($i) { usleep((int)((float)$arg['pauza'] * 1e6)); }
    $http_response_header = [];
    $html = @file_get_contents($zaklad . $cesta, false, $ctx);
    if ($html === false) { usleep(2000000); $html = @file_get_contents($zaklad . $cesta, false, $ctx); }   // 1 opakování
    $kod = 0;
    foreach ($http_response_header ?? [] as $h) { if (preg_match('~^HTTP/\S+\s+(\d+)~', $h, $m)) { $kod = (int)$m[1]; } }
    $r = ['cesta' => $cesta, 'kod' => $kod, 'stav' => 'OK', 'h1' => [], 'pred_h1' => [], 'zpravy' => []];
    if ($html === false || $kod !== 200) {
        $r['stav'] = 'INFO'; $r['zpravy'][] = ($html === false ? 'stránka se nenačetla' : "HTTP $kod") . ' – nehodnoceno'; $vysledky[] = $r; vypis($r); continue;
    }
    $bezSkriptu = preg_replace('~<(script|style|noscript|template)\b.*?</\1>|<!--.*?-->~is', '', $html);
    preg_match_all('~<h([1-6])\b[^>]*>(.*?)</h\1\s*>~is', $bezSkriptu, $mm, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
    $prvniH1 = null; $poziceH1 = 0;
    foreach ($mm as $k => $x) {
        $uroven = (int)$x[1][0];
        $text = trim(preg_replace('~\s+~u', ' ', html_entity_decode(strip_tags($x[2][0]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($text === '' && preg_match('~<img\b[^>]*\balt\s*=\s*(["\'])(.*?)\1~is', $x[2][0], $alt)) { $text = trim($alt[2]); }
        if ($uroven === 1) {
            $r['h1'][] = $text;
            if ($prvniH1 === null) { $prvniH1 = $k; $poziceH1 = $x[0][1]; }
        } elseif ($prvniH1 === null) {
            $r['pred_h1'][] = "h$uroven: " . mb_substr($text, 0, 40);
        }
    }
    $pocet = count($r['h1']);
    if ($pocet === 0) { $r['stav'] = 'CHYBA'; $r['zpravy'][] = 'žádný h1'; }
    elseif ($pocet > 1) { $r['stav'] = 'CHYBA'; $r['zpravy'][] = "{$pocet}× h1: " . implode(' | ', array_map(fn($t) => mb_substr($t, 0, 40), $r['h1'])); }
    if ($pocet && $r['pred_h1']) { $r['stav'] = 'CHYBA'; $r['zpravy'][] = 'h1 není první nadpis, před ním: ' . implode(' · ', array_slice($r['pred_h1'], 0, 4)); }
    if ($pocet && $r['h1'][0] === '') { $r['stav'] = 'CHYBA'; $r['zpravy'][] = 'h1 je prázdný'; }
    if ($pocet) {
        $h1 = $r['h1'][0];
        if ($h1 !== '' && !preg_match('~\s~u', $h1)) { $r['zpravy'][] = "INFO h1 jen jedno slovo „{$h1}“ (zkontrolovat název ve správci)"; }
        $main = stripos($bezSkriptu, '<main');
        if ($main === false) { $r['zpravy'][] = 'INFO stránka nemá <main>'; }
        elseif ($poziceH1 < $main) { $r['zpravy'][] = 'INFO h1 je před <main> (v hlavičce)'; }
        $texty[mb_strtolower($h1)][] = $cesta;
    }
    if ($r['stav'] === 'CHYBA') { $chyb++; }
    $vysledky[] = $r; vypis($r);
}
$dupl = array_filter($texty, fn($s) => count($s) > 1);
foreach ($dupl as $t => $s) { echo "· INFO   stejný h1 „{$t}“ na " . count($s) . ' stránkách: ' . implode(', ', array_slice($s, 0, 4)) . "\n"; }
echo "\nSouhrn: " . count($vysledky) . " stránek, $chyb s chybou h1\n";
if ($arg['json']) {
    file_put_contents($arg['json'], json_encode(['verze' => VERZE, 'url' => $zaklad, 'cas' => date('c'), 'chyb' => $chyb,
        'stranky' => $vysledky, 'stejny_h1' => $dupl], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "Uloženo: {$arg['json']}\n";
}
exit($chyb ? 1 : 0);

function vypis(array $r): void {
    $znak = ['OK' => '✔ OK   ', 'CHYBA' => '✘ CHYBA', 'INFO' => '· INFO '][$r['stav']];
    $h1 = $r['h1'] ? '„' . mb_substr($r['h1'][0], 0, 40) . '“' : '–';
    printf("%s  %-55s %s%s\n", $znak, mb_substr($r['cesta'], 0, 55), $h1, $r['zpravy'] ? '  ' . implode('; ', $r['zpravy']) : '');
}
