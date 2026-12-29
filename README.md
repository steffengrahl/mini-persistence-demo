# Mini Persistence Demo

PHP-Projekt mit PHP 8.3, Apache, Composer und MariaDB 10.11.

```bash
docker compose up -d --build
docker compose exec app composer install
```

Die Anwendung ist unter http://localhost:8080 erreichbar; das öffentliche Webverzeichnis ist `public/`. Dort muss noch ein Einstiegspunkt wie `index.php` angelegt werden.

Die Datenbank ist innerhalb des Compose-Netzwerks unter `db:3306` erreichbar. Datenbank, Benutzer und Passwort lauten jeweils `todo`; die Zugangsdaten stehen dem App-Container auch als `DB_*`-Umgebungsvariablen zur Verfügung. Diese Zugangsdaten sind ausschließlich für die lokale Demo gedacht. Die Daten bleiben im Docker-Volume `mariadb_data` erhalten. Mit `docker compose down` werden die Container gestoppt; `docker compose down -v` löscht zusätzlich die Datenbankdaten.

Die Abhängigkeit `steffengrahl/mini-persistence` wird aus dem lokalen Verzeichnis `../package` über einen Symlink eingebunden. Das Verzeichnis muss neben `demo` liegen und wird auch im Container eingebunden. Änderungen am Paket sind dadurch unmittelbar verfügbar.

- `src/`: Anwendungscode (Namespace `App`)
- `tests/`: Tests (Namespace `App\Tests`)
- `public/`: öffentliches Webverzeichnis
- `config/`: Konfiguration