# Nastavení kódovacího agenta: Claude Code

Nastavení pro údržbu menších PHP webů a e-shopů. Na jeden příkaz `/kontrola-webu` agent web spustí, nechá ho zkontrolovat třemi subagenty najednou a vrátí jednu zprávu s verdiktem, jestli se dá nasadit. Opravuje až po souhlasu.

Vychází z postupů, které používám při správě skutečných webů. Plugins ani marketplace nepoužívá, všechno je v souborech tohoto projektu.

## Co je uvnitř

| Část | Soubor | K čemu slouží |
|---|---|---|
| **MCP servery** | [`.mcp.json`](.mcp.json) | `chrome-devtools` ovládá skutečný prohlížeč, `context7` dodává aktuální dokumentaci |
| **Skilly** | [`kontrola-webu`](.claude/skills/kontrola-webu/SKILL.md) | řídí celou kontrolu a spouští subagenty |
| | [`seo-h1`](.claude/skills/seo-h1/SKILL.md) | změří a opraví hlavní nadpisy, má vlastní PHP skript |
| | [`create-commit`](.claude/skills/create-commit/SKILL.md) | commit s povinnou kontrolou hesel a klíčů |
| **Subagenti** | [`php-revizor`](.claude/agents/php-revizor.md) | bezpečnost a chyby v PHP, používá `context7` |
| | [`seo-revizor`](.claude/agents/seo-revizor.md) | technické SEO, má přednačtený skill `seo-h1` |
| | [`tester-prohlizece`](.claude/agents/tester-prohlizece.md) | konzole, síť, mobil a formuláře, používá `chrome-devtools` |
| **Hook** | [`php-lint.js`](.claude/hooks/php-lint.js) | po každé úpravě PHP zkontroluje syntaxi, chybu vrátí agentovi |
| **Oprávnění** | [`settings.json`](.claude/settings.json) | čtení a lokální testy bez ptaní, git s potvrzením, `.env` a klíče zakázané |
| **Instrukce** | [`CLAUDE.md`](CLAUDE.md) | pravidla pro kód, tajemství a testování |
| **Cvičný web** | [`ukazka-web/`](ukazka-web/) | malý obchod se záměrnými chybami, na kterém se dá nastavení vyzkoušet |

## Jak to spolupracuje

```
/kontrola-webu
   │  spustí web na 127.0.0.1:8099
   │
   ├──► php-revizor ────────► MCP context7
   ├──► seo-revizor ────────► skill seo-h1 ──► seo_h1.php
   └──► tester-prohlizece ──► MCP chrome-devtools
   │
   ▼  sloučí nálezy, kritické a vysoké ověří v kódu
vysledky/kontrola-RRRR-MM-DD.md
   │
   ▼  po souhlasu
oprava ──► hook php-lint ──► opakovaná kontrola ──► /create-commit
```

Proč zrovna takhle:

- **Tři subagenti místo jednoho.** Výpisy z prohlížeče a zdrojové kódy zůstanou u nich, hlavní konverzace dostane jen tabulky s nálezy.
- **Revizoři nemají nástroje na úpravu souborů.** Kontrola tak sama nic nepřepíše.
- **Hook místo pokynu.** Kontrola syntaxe proběhne vždy, i kdyby na ni agent zapomněl.

## Vyzkoušení

Potřebujete Claude Code, Node.js, Google Chrome a PHP 8 v `PATH` s rozšířeními `pdo_sqlite` a `mbstring`. API klíč ani databázový server nejsou potřeba.

```bash
cd home-2
claude
```

Při prvním spuštění potvrďte důvěru složce a oba MCP servery. Bez toho Claude Code povolená pravidla z projektu ignoruje. Pak zadejte:

```
/kontrola-webu
```

Další příklady:

- `Oprav nálezy 1 a 2.`
- `/seo-h1`
- `Vyzkoušej v prohlížeči kontaktní formulář.`
- `/create-commit`

Cvičný web je záměrně děravý. Spouštějte ho jen na `127.0.0.1`.
