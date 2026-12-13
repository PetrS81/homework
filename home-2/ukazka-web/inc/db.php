<?php
/** Obálka nad PDO. Ukázková data žijí jen v paměti, web nepotřebuje databázový server. */
class Db
{
    private static ?PDO $spojeni = null;

    private static function spojeni(): PDO
    {
        if (self::$spojeni === null) {
            self::$spojeni = new PDO('sqlite::memory:', null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::$spojeni->exec("
                CREATE TABLE produkty (id INTEGER PRIMARY KEY, nazev TEXT, popis TEXT, cena INTEGER);
                INSERT INTO produkty (nazev, popis, cena) VALUES
                    ('Smaltovaný hrnek', 'Bílý hrnek s modrým okrajem, 0,4 l.', 249),
                    ('Zahradní lucerna', 'Kovová lucerna na čajovou svíčku.', 590),
                    ('Lněná utěrka', 'Utěrka 50 × 70 cm z českého lnu.', 180);
            ");
        }
        return self::$spojeni;
    }

    /** Vrátí všechny řádky: Db::radky('SELECT … WHERE id = ?', $id) */
    public static function radky(string $sql, ...$parametry): array
    {
        $dotaz = self::spojeni()->prepare($sql);
        $dotaz->execute($parametry);
        return $dotaz->fetchAll();
    }

    /** Vrátí první řádek, nebo null. */
    public static function radek(string $sql, ...$parametry): ?array
    {
        return self::radky($sql, ...$parametry)[0] ?? null;
    }
}
