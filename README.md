# Cégértékelő – Trustindex tesztfeladat

Symfony webalkalmazás, amelyben felhasználók véleményt írhatnak cégekről.  
A vélemények nyilvánosak, kereshetők, és cégszintű statisztikával (átlag, eloszlás) is rendelkeznek.

## Technológiai stack

- PHP 8.4, Symfony 8.0
- Doctrine ORM + Migrations (MySQL 8)
- Twig + Bootstrap 5.3
- PHPUnit 13

---

## Indítás Docker-rel

```bash
# 1. Konténerek indítása
docker compose up -d

# 3. .env beállítása (opcionális – a .env.dev már tartalmaz alapértékeket)
# Az adatbázis URL alapértelmezetten: mysql://root:root@db:3306/trustindex

# 4. Adatbázis létrehozása és migráció futtatása
docker compose exec app php bin/console doctrine:database:create --if-not-exists
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction

# 5. Az alkalmazás elérhető: http://localhost:8080
```


---

## Tesztek futtatása

A tesztek SQLite-ot használnak – nincs szükség futó MySQL-re.

```bash
# Docker-en belül
docker compose exec app php bin/phpunit

# Helyileg (src/ könyvtárból)
php bin/phpunit
```

---

## Oldalak

| URL | Leírás |
|-----|--------|
| `/` | Vélemények listája, keresés cég neve alapján |
| `/review/new` | Új vélemény beküldése (csillag-értékelő widget) |
| `/review/{id}` | Vélemény részletező oldal |
| `/companies` | Cégstatisztika – átlag, véleményszám, értékelés-eloszlás |

---

## Extra funkció

Az új vélemény beküldése oldalon interaktív **csillag-értékelő widget** jelenik meg (Bootstrap Icons + vanilla JS), amely vizuálisan mutatja a kiválasztott értékelést. A `/companies` oldalon minden céghez megjelenik az **értékelés eloszlása** (1–5 csillag breakdown, progress bar-ral) – ez a Trustindex-hez legjobban illő adat-vizualizáció.

---

## Munkaidő napló

| Feladat | Idő |
|---------|-----|
| Projekt áttekintés, tervezés | 15 perc |
| Adatmodell (`Review` entitás, Repository) | 20 perc |
| Controller-ek (ReviewController, CompanyController) | 20 perc |
| Twig template-ek (base, index, show, new, companies) | 45 perc |
| Bootstrap integráció, csillag widget, karakterszámláló | 30 perc |
| PHPUnit tesztek (Unit + Functional) | 30 perc |
| SQLite teszt konfiguráció | 10 perc |
| README | 10 perc |
| **Összesen** | **~3 óra** |
