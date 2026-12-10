# DBEbay

Eine kleine Kleinanzeigen-Plattform mit Laravel. Angebote können angezeigt, angelegt, bearbeitet und gelöscht werden; jedes Angebot hat eine Detailseite mit Bildern und den Kontaktdaten des Verkäufers.

## Starten mit Docker (empfohlen)

Voraussetzung: [Docker Desktop](https://www.docker.com/products/docker-desktop/).

```bash
git clone <repo-url>
cd <repo-ordner>
docker compose --profile docker-app up -d
```

Der erste Start dauert ein paar Minuten. Der App-Container richtet dabei automatisch alles ein: PHP-Pakete, `.env`, App-Schlüssel, Storage-Link, Datenbanktabellen und Beispieldaten.

| Was | Adresse |
|---|---|
| Website | http://localhost:8000 |
| phpMyAdmin | http://localhost:5050 (Benutzer `root`, Passwort `secret`) |

Fortschritt beim ersten Start ansehen: `docker compose logs -f app`

Stoppen: `docker compose --profile docker-app down`

## Starten ohne Docker für die App

Voraussetzungen: PHP 8.4 mit den Erweiterungen `pdo_mysql`, `intl`, `zip`, `bcmath`; Composer; Node.js 22 oder neuer. Die Datenbank kommt weiterhin aus Docker.

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan storage:link

docker compose up -d          # nur Datenbank + phpMyAdmin
php artisan migrate --seed
composer run dev              # startet Laravel und Vite
```

Die Website läuft dann ebenfalls unter http://localhost:8000.

## Beispieldaten

`php artisan db:seed` legt einen Verkäufer (Max Mustermann, `max@example.com`) und drei Angebote an, eines davon mit drei Bildern. Die Bilder liegen in `database/seeders/images` und werden beim Seeden nach `storage/app/public/listing_images` kopiert. Der Seeder kann mehrfach laufen, ohne Einträge doppelt anzulegen.

## Seiten

| Seite | Adresse |
|---|---|
| Alle Angebote | `/listings` |
| Angebot ansehen | `/listings/{id}` |
| Angebot anlegen | `/listings/create` |
| Angebot bearbeiten | `/listings/{id}/edit` |

## Aufbau

| Bereich | Ort |
|---|---|
| Controller | `app/Http/Controllers` |
| Models (`Customer`, `Listing`, `ListingImage`, `Favorite`) | `app/Models` |
| Blade-Komponenten (`x-listing-card`, `x-flash-message`) | `app/View/Components`, `resources/views/components` |
| Layout mit Header und Footer | `resources/views/layouts` |
| CSS, aufgeteilt nach Bereichen | `resources/css` |
| Migrationen und Seeder | `database` |
| Docker-Setup | `compose.yaml`, `docker/php` |

## Noch nicht umgesetzt

- Login und Registrierung: Neue Angebote werden vorerst dem Beispiel-Verkäufer zugeordnet.
- Suche, Favoriten und Bild-Upload
