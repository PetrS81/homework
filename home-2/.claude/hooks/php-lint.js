// Hook PostToolUse (Edit|Write): po každé úpravě PHP souboru zkontroluje syntaxi a BOM.
// Kód 2 = chyba se vrátí Claudovi na stderr a ten ji hned opraví.
const { spawnSync } = require('node:child_process');
const fs = require('node:fs');

const vstup = JSON.parse(fs.readFileSync(0, 'utf8') || '{}');
const soubor = vstup.tool_input?.file_path ?? '';

if (!/\.php$/i.test(soubor) || !fs.existsSync(soubor)) process.exit(0);

// BOM rozbije JSON, XML, PDF i hlavičky
const zacatek = fs.readFileSync(soubor).subarray(0, 3);
if (zacatek.equals(Buffer.from([0xef, 0xbb, 0xbf]))) {
  console.error(`${soubor}: soubor začíná BOM, ulož ho jako UTF-8 bez BOM.`);
  process.exit(2);
}

const lint = spawnSync('php', ['-d', 'short_open_tag=1', '-l', soubor], { encoding: 'utf8' });
if (lint.error) {
  console.error(`Lint se nespustil (${lint.error.code}): je php v PATH?`);
  process.exit(1); // neblokuje, jen upozorní
}
if (lint.status !== 0) {
  console.error(`Chyba syntaxe PHP:\n${lint.stdout}${lint.stderr}`);
  process.exit(2);
}
