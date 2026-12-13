# Údržba PHP webů

Pravidla pro správu menších PHP webů a e-shopů bez frameworku. `ukazka-web/` je cvičný web se záměrnými chybami.

## Komunikace
- Česky. Kód, proměnné i komentáře jsou také česky.

## Kód
- Procedurální PHP 8, MySQL / SQLite přes PDO obálku `Db` (`inc/db.php`).
- Hodnoty do SQL vždy jako parametry: `Db::radky('… WHERE id = ?', $id)`. Nikdy spojováním řetězců.
- Výstup do HTML vždy přes `h()`.
- Soubory UTF-8 bez BOM.
- Oprava nesmí změnit vzhled, pokud o to uživatel nežádá.

## Tajemství
- `.env` a `sftp.json` nečti a nevypisuj. Nové parametry patří do `.env.example`.
- Najdeš-li heslo, klíč nebo token v kódu, nahlas soubor, řádek a typ, nikdy hodnotu.

## Testování
- Jen lokálně: `php -S 127.0.0.1:8099 -t ukazka-web`. Nikdy proti produkci.
- Po každé úpravě PHP běží hook s `php -l`. Chybu, kterou vrátí, oprav hned.

## Postupy
- Kontrola webu: `/kontrola-webu`. Nejdřív nálezy, opravy až po souhlasu.
- Nadpisy h1: `/seo-h1`.
- Commit: vždy přes `/create-commit`.
- Chování funkcí PHP ověřuj v dokumentaci přes MCP `context7`, ne z paměti.
