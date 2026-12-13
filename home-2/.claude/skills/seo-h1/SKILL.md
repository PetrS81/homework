---
name: seo-h1
description: Zkontroluje a opraví hlavní nadpis h1. Skriptem změří, že každá stránka má právě jeden neprázdný h1 a že je to první nadpis, najde zdroj chyby v šabloně a opraví ho beze změny vzhledu. Použij, když uživatel řeší h1, „chybí h1“, „2× h1“, nebo pořadí nadpisů.
---

# Oprava h1

Řeš jen h1. Ostatní nálezy zapiš, ale neopravuj.

## Pravidla
- Na stránce je právě jeden `h1`, není prázdný a je to první nadpis v HTML (pozor na hlavičku, menu a lištu cookies).
- Vzhled se nemění: nadpis přeznač a styl zachovej třídou.
- Kontroluj jen lokální adresu.

## Postup
1. **Změř** z kořene projektu. V Git Bash cesty piš bez úvodního lomítka, skript ho doplní:
   ```
   php .claude/skills/seo-h1/seo_h1.php http://127.0.0.1:8099 index.php "produkt.php?id=1" kontakt.php
   ```
   Přidej aspoň jednu stránku od každého typu.
2. **Najdi zdroj**: `<h[1-6]` v šablonách i ve vložených souborech (hlavička, patička).
   Když v šablonách není, přichází z databáze.
3. **Oprav** všechny šablony se stejným vzorem, ne jen tu nahlášenou:
   - chybí h1 → přeznač stávající titulek (`h2` / `div`) na `h1` a přidej mu třídu s původním vzhledem,
   - dva h1 → nech titulek obsahu, druhý změň na `h2` nebo `p` s třídou,
   - nadpis před h1 → v hlavičce a menu použij `p` nebo `div`.
4. **Ověř**: spusť krok 1 znovu. Hotovo je při `0 s chybou h1`.
