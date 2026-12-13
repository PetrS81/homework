---
name: kontrola-webu
description: Kompletní kontrola lokálního PHP webu před nasazením. Spustí web a souběžně tři subagenty (PHP kód, SEO, prohlížeč), sloučí jejich nálezy do jedné zprávy a opravuje až po souhlasu. Použij, když uživatel chce zkontrolovat web, ověřit ho před nasazením, udělat audit, nebo říká „zkontroluj web“, „je to připravené?“.
argument-hint: "[složka webu, výchozí ukazka-web]"
---

# Kontrola webu

Složka webu: `$ARGUMENTS`. Když je prázdná, použij `ukazka-web`.

## 1. Příprava
1. Najdi stránky webu: `*.php` přímo ve složce. U stránek s parametrem zjisti z kódu platnou hodnotu
   a přidej i jednu neplatnou (například `/produkt.php?id=1` a `/produkt.php?id=999`).
2. Spusť web na pozadí (`run_in_background`):
   `php -S 127.0.0.1:8099 -t <složka> -d display_errors=1 -d error_reporting=-1`
   Port předem nezjišťuj. Když server ohlásí, že je obsazený, spusť ho na 8100. Cizí proces neukončuj.
   Příkazy spouštěj po jednom a přesně v tomto tvaru, jinak nebudou odpovídat povoleným pravidlům.

## 2. Tři subagenti najednou
Spusť všechny tři **v jedné zprávě**. Každému předej složku, adresu a seznam cest, protože tuto konverzaci nevidí.

| subagent | úkol |
|---|---|
| `php-revizor` | bezpečnost a chyby v kódu |
| `seo-revizor` | h1, titulky, popisy, obrázky |
| `tester-prohlizece` | konzole, síť, mobil, formuláře |

Když některý selže, pokračuj s ostatními a ve zprávě uveď, která část chybí.

## 3. Sloučení
- Stejnou příčinu od více subagentů spoj do jednoho nálezu a uveď, kdo ji našel.
- Každý kritický a vysoký nález ověř: otevři uvedený řádek. Co nesedí, vyřaď a napiš proč.
- Ulož do `vysledky/kontrola-RRRR-MM-DD.md`:

```
# Kontrola webu <složka>, <datum>

**Verdikt:** lze nasadit / nelze nasadit, dokud se neopraví č. …

| č. | závažnost | místo | problém | oprava | našel |

## Vyřazené nálezy
## Co se nekontrolovalo
```

Jeden kritický nebo vysoký nález znamená „nelze nasadit“.

## 4. Závěr
1. Ukonči server, který jsi spustil, jen tento proces.
2. Uživateli napiš verdikt, počty podle závažnosti a tři nejdůležitější nálezy.
3. Zeptej se, která čísla opravit. **Bez odpovědi nic neopravuj.**
4. Po opravě spusť znovu jen subagenty, kterých se oprava týká. Commit přes `/create-commit`.
