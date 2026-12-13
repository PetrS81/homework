---
name: create-commit
description: Bezpečně commitne změny. Vždy ověří, že v nich nejsou hesla, klíče ani tokeny, nesouvisející změny rozdělí do více commitů a napíše český popis. Použij, když uživatel chce commitnout, uložit změny do gitu, nebo říká „commitni to“.
---

# Commit změn

Nepushuj, neamenduj a nepřeskakuj hooky, pokud to uživatel výslovně neřekne.

## 1. Přehled
```bash
git status --short
git diff
git ls-files --others --exclude-standard
```
Přečti diff i nové soubory, ať víš, co commit obsahuje.

## 2. Kontrola tajemství (povinná)
Nikdy necommituj `.env`, `sftp.json`, `*.pem`, `*.key`, `*.sql`, exporty a zálohy.

Výpis se maskuje, hodnoty neopakuj:
```bash
MASKA='s/([A-Za-z0-9+\/_=-]{4})[A-Za-z0-9+\/_=-]{8,}/\1…/g'
VZOR='(pass(word|wd)?|heslo|secret|token|api[_-]?key|klic|private|smtp|ftp)[A-Za-z_]*["'\'' ]*[:=,>]+[ ]*["'\''][^"'\'' ]{4,}|[A-Fa-f0-9]{32,}|-----BEGIN'
git diff HEAD -U0 | grep -E '^\+' | grep -niE "$VZOR" | sed -E "$MASKA"
git ls-files --others --exclude-standard -z | xargs -0 -r grep -HniE "$VZOR" | sed -E "$MASKA"
```
- **V pořádku:** `getenv()`, zástupná hodnota (`XXXX`), kontrolní součet souboru.
- **Tajemství:** soubor nepřidávej, nahlas soubor, řádek a typ bez hodnoty a navrhni přesun do `.env`.

Nahlas také osobní údaje a pozůstatky ladění (`var_dump`, `print_r`, `die`).

## 3. Rozdělení
Jeden účel = jeden commit. Základ patří před kód, který ho používá.
Soubory přidávej jmenovitě, nikdy `git add -A` ani `git add .`.
Před každým commitem zkontroluj `git diff --cached --stat`.

## 4. Popis
Česky, z diffu, ne z dohadů:
```
<co a kde, do 72 znaků>

- co se změnilo a proč
- vedlejší dopady (nová tabulka, nový parametr v .env)
```

## 5. Souhrn
Vypiš vytvořené commity, co zůstalo necommitnuté a proč, a nálezy z kontroly tajemství.
