# Wedding

Aplikacja Laravel do przygotowania strony weselnej, którą można dostosować do pary młodej i jej wydarzenia. Goście znajdą na niej informacje o uroczystości, a w odpowiednim czasie będą mogli zaproponować piosenki i zabawy oraz przesłać zdjęcia. Administrator będzie zarządzać treścią i ustawieniami bez konieczności zmiany kodu.

## Status projektu

Pierwsze uruchomienie obejmuje konfigurację danych wesela, utworzenie administratora, logowanie i edycję ustawień oraz stronę dla gości z formularzami propozycji piosenek i zabaw. Pozostałe opisane poniżej funkcje, w tym integracja zdjęć, są planowane i nie zostały jeszcze wdrożone.

W katalogu [`.mockups`](.mockups/) znajdują się projekt strony, osobny wzór hero i zdjęcie przeznaczone do użycia w hero. Mockup pokazuje wygląd i przykładowe stany, ale sam nie realizuje logiki aplikacji.

## Strona dla gości

Strona ma być jednostronicowa, responsywna i dostępna na komputerach oraz telefonach. Górne menu na komputerze będzie poziome i przyklejone do górnej krawędzi. Na telefonie przyciski „Zaproponuj piosenkę” i „Prześlij zdjęcia” mają być widoczne na samej górze.

Oba przyciski pokazują dostępność funkcji: zielony oznacza funkcję aktywną, a szary funkcję, która jeszcze nie jest dostępna albo została zamknięta. Stan wynika z terminów zapisanych w bazie, a nie z samego wyglądu mockupu.

### Hero

- Zdjęcie z projektu na całą szerokość oraz imiona i data wesela wprowadzone w ustawieniach.
- Wygląd na podstawie [wzoru hero](.mockups/index.htm).
- Przycisk „Poznaj szczegóły” przewija do sekcji „Gdzie i kiedy”.
- Bez licznika odliczającego do ślubu.

### Gdzie i kiedy

Dwie karty przedstawiają daty, godziny i miejsca ceremonii oraz przyjęcia zapisane w ustawieniach. Jeśli administrator poda adres lub link do mapy, są one również widoczne na stronie.

Nazwy miejsc i miejscowości są wymagane podczas konfiguracji; dokładne adresy i linki do map są opcjonalne.

### Propozycje piosenek

Formularz pozwala podać tytuł piosenki i wykonawcę oraz opcjonalnie imię i dedykację lub komentarz. Po wysłaniu gość otrzymuje potwierdzenie.

Termin zamknięcia ustawia administrator. Do tego momentu formularz jest widoczny, a odnośnik w menu zielony. Po zamknięciu formularz zastępuje informacja o zakończeniu zgłoszeń i podziękowanie, a odnośnik w menu staje się szary. Termin jest sprawdzany na serwerze także przy wysyłaniu formularza. Zgłoszenia mogą się powtarzać.

### Zdjęcia i filmy

Pliki są przesyłane na serwer aplikacji do prywatnego storage i są dostępne administratorowi w panelu do podglądu, pobrania i usunięcia. Publiczna galeria nie jest tworzona. Administrator ustawia w ustawieniach pierwszy i ostatni dzień przesyłania; oba dni są włączone.

Przed datą i godziną wesela zapisaną w ustawieniach sekcja pokazuje aparat oraz informację, że przesyłanie zdjęć i filmów będzie dostępne od dnia wesela. Przycisk w menu jest szary.

Od ustawionego momentu przesyłanie włącza się automatycznie, a przycisk staje się zielony. Goście mogą wybrać jednocześnie zdjęcia JPG, PNG i WebP oraz filmy MP4, MOV i WebM, obejrzeć podgląd przed wysłaniem, opcjonalnie podać imię autora i otrzymać potwierdzenie. Maksymalnie można przesłać 20 plików o łącznym rozmiarze 500 MB; zdjęcie może mieć maksymalnie 10 MB, a film 250 MB.

W panelu administratora dostępne są osobne widoki zdjęć i filmów oraz przycisk pobierania wszystkich zapisanych plików jako jedno archiwum ZIP. MOV może mieć ograniczony podgląd w przeglądarce, ale pozostaje dostępny do pobrania bez transkodowania.

Do tworzenia ZIP wymagane jest rozszerzenie PHP `zip`. Nie istnieje publiczna galeria ani publiczny URL do przesłanych plików. Istniejące i nowe pliki pozostają w prywatnym katalogu `storage/app/wedding-photos` i wymagają regularnego backupu.

Przesyłanie filmów wymaga limitów serwera wyższych niż limit aplikacji. Dev-container ustawia `upload_max_filesize=260M`, `post_max_size=600M`, `max_file_uploads=20`, `max_input_time=600` i `max_execution_time=600`. Przy uruchomionym wcześniej dev-containerze zrestartuj usługę, aby nowe limity zaczęły działać. Produkcyjnie PHP-FPM powinien mieć te same wartości (wspiera je `public/.user.ini`), a Nginx co najmniej `client_max_body_size 600M` oraz `client_body_timeout` i `fastcgi_read_timeout` około 600 s. Przy wdrożeniu tej wersji wykonaj `php artisan migrate --force`; migracja `2026_12_22_000012_add_media_type_to_photos_table` dodaje pole używane do filtrowania filmów w panelu.

### Timeline znajomości

Planowana oś przedstawi wydarzenia z historii pary z datami i opisami wprowadzanymi przez administratora. Na komputerze będzie pozioma, a poniżej 640 px pionowa z kropkami. Zarządzanie wydarzeniami nie zostało jeszcze wdrożone.

### Zabawy weselne

Gość może zgłosić nazwę zabawy, jej opis i zasady oraz opcjonalnie swoje imię. Formularz jest dostępny do terminu ustawionego przez administratora; termin jest sprawdzany również po stronie serwera. Po jego upływie formularz znika, a opublikowane zabawy pozostają widoczne.

Pod formularzem znajduje się sekcja „Zabawy na weselu”. Dopóki trwa zbieranie pomysłów, pusty stan listy jest ukryty i widoczny jest sam formularz. Po zakończeniu terminu i przed opublikowaniem listy wyświetlana jest informacja „Wkrótce podamy, jakie zabawy was czekają”. Po zatwierdzeniu zabaw nagłówek zmienia się na „Lista zabaw”, a każdą pozycję można rozwinąć, by przeczytać zasady. Zgłoszenia nie są publikowane automatycznie, a imię zgłaszającego jest widoczne tylko w panelu administratora.

### Oś historii pary

Administrator dodaje, edytuje i usuwa wydarzenia z datą, tytułem i opcjonalnym opisem w panelu „Historia pary”. Usunięcie wymaga potwierdzenia na osobnym ekranie. Na stronie gości sekcja „Najważniejsze chwile” pokazuje wydarzenia w kolejności dat. Ślub jest dodawany automatycznie na podstawie daty ceremonii z ustawień (czas polski) i nie można go edytować na osi. W tym samym dniu ślub jest wyświetlany jako ostatni.

### Menu weselne

Administrator tworzy własne kategorie menu i dodaje do nich pozycje. Dla kategorii i dań ustala kolejność przesuwaniem góra/dół. Każda pozycja ma nazwę i opcjonalny opis lub składniki. Strona gości pokazuje gotowe menu pogrupowane i uporządkowane według ustawień administratora, bez formularza wyboru dań. Gdy nie ma kategorii ani pozycji, wyświetlana jest informacja „Menu pojawi się tutaj później”.

### Harmonogram dnia

Ceremonia i przyjęcie są dodawane automatycznie z ustawień wesela. Administrator może dodać, edytować i usunąć dodatkowe punkty dnia z datą, godziną, opcjonalnym miejscem i opisem. Punkty są pokazane w kolejności chronologicznej, a godziny prezentowane są w strefie Europe/Warsaw.

### FAQ

Pytania i odpowiedzi są rozwijane i podzielone na pięć grup. Administrator zarządza wpisami, ich kolejnością i treścią w panelu. Wszystkie pytania i odpowiedzi są widoczne natychmiast po zapisaniu:

- Dojazd i logistyka.
- Ślub i potwierdzenie obecności.
- Program.
- Na sali.
- Po weselu.

Odpowiedzi z mockupu zawierają warianty i placeholdery. Przed publikacją należy wybrać odpowiednie wersje i uzupełnić brakujące informacje; nie należy przedstawiać niepotwierdzonych szczegółów jako faktów.

## Ustawienia i panel administratora

Tabela `wedding_settings` przechowuje podstawowe dane oraz terminy zamknięcia zgłoszeń. Daty w formularzach podawane są w strefie Europe/Warsaw i zapisywane w UTC. Termin zamknięcia jest momentem, od którego zgłoszenia nie są już przyjmowane. Wartości w bazie są źródłem prawdy po inicjalizacji.

Panel administratora dostępny po zalogowaniu umożliwia edycję podstawowych ustawień, przegląd propozycji piosenek i pobranie ich jako CSV oraz przegląd, publikowanie i cofanie publikacji propozycji zabaw. Panel pozwala także zarządzać FAQ. Usuwanie ani edycja zgłoszeń nie są dostępne, podobnie jak automatyczne przekazanie piosenek DJ-owi. Panel pozwala też zarządzać osią historii pary i menu weselnym z własnymi kategoriami oraz kolejnością dań. Zarządzanie pozostałą treścią powstanie w kolejnych etapach. Nie ma publicznej rejestracji ani domyślnego konta administratora.

## Wdrożenie produkcyjne

Poniższa procedura dotyczy serwera Linux z PHP 8.3-FPM, Nginx i MariaDB/MySQL. Obecny Docker Compose jest przeznaczony tylko do developmentu i nie powinien być serwerem publicznym.

### Wymagania serwera

- Debian lub Ubuntu z PHP 8.3 oraz rozszerzeniami `pdo_mysql`, `mbstring`, `openssl`, `zip`, `intl` i `bcmath`,
- Composer 2 i Node.js 22 z npm,
- MariaDB/MySQL, Nginx i certyfikat HTTPS,
- PHP-FPM, procesy sesji i cache, a dla wielu instancji współdzielony trwały cache,
- osobny backup bazy i trwały backup katalogu `storage/app/wedding-photos`.

### 1. Przygotuj bazę i kod

Utwórz osobnego użytkownika bazy i bazę o odpowiednim zestawie znaków:

```sql
CREATE DATABASE wedding CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'wedding'@'127.0.0.1' IDENTIFIED BY 'długi-losowy-sekret';
GRANT ALL PRIVILEGES ON wedding.* TO 'wedding'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Umieść release w katalogu, np. `/var/www/wedding/releases/<wersja>` i wskaż Nginx na aktywny katalog `/var/www/wedding/current/public`. Nie publikuj katalogów `storage`, `bootstrap` ani `.env` poza `public`.

W katalogu release'u zainstaluj zależności i zbuduj zasoby:

```sh
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
```

### 2. Skonfiguruj środowisko produkcyjne

Utwórz plik `.env` na serwerze, poza repozytorium lub jako konfigurację systemu wdrożeniowego:

```dotenv
APP_NAME="Nasze wesele"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://domena.example

WEDDING_SETUP_SECRET=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wedding
DB_USERNAME=wedding
DB_PASSWORD=długi-losowy-sekret

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local

LOG_CHANNEL=stack
LOG_LEVEL=warning
LOG_STACK=single
```

Wygeneruj klucz aplikacji i ustaw koneksję bazy:

```sh
php artisan key:generate --force
php artisan config:clear
```

Jeśli baza lub storage istnieją, przed kolejnym krokiem przygotuj kopię zapasową:

```sh
mysqldump --single-transaction --routines --triggers \
  -u wedding -p wedding > /var/backups/wedding-before-migration.sql
rsync -a --delete storage/app/wedding-photos/ \
  /var/backups/wedding-photos/
```

Zmienne, hasła i klucze nie powinny trafiać do repozytorium. Traktuj `APP_KEY` jako sekret: jego utrata utrudnia odszyfrowanie zaszyfrowanych danych i unieważnia aktualne dane sesji.

### 3. Przygotuj storage i uprawnienia

```sh
php artisan storage:link
mkdir -p storage/app/private storage/app/public storage/app/wedding-photos
chown -R www-data:www-data storage bootstrap/cache
chmod -R u+rwX,g+rwX storage bootstrap/cache
```

Nie używaj `chmod -R 777`. Prywatne zdjęcia trafiają do `storage/app/wedding-photos` i są dostępne przez panel administratora, a nie bezpośrednio przez publiczny katalog serwera.

### 4. Wykonaj migracje

Migracja jest osobnym krokiem wdrożenia i musi zostać wykonana dokładnie raz na bazie:

```sh
php artisan migrate:status
php artisan migrate --force
php artisan migrate:status
```

Nie uruchamiaj migracji równolegle na kilku release'ach ani instancjach. Migracje nie nadpisują zapisanych ustawień wesela ani zgłoszeń, ale każdą istniejącą bazę należy zabezpieczyć kopią przed pierwszym wdrożeniem zmian.

### 5. Uruchom PHP-FPM i Nginx

Minimalna konfiguracja Nginx przekierowuje ruch na Laravel i pliki publiczne:

```nginx
server {
    listen 80;
    server_name domena.example;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name domena.example;
    root /var/www/wedding/current/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param HTTP_PROXY "";
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Po konfiguracji certyfikatu, domeny i PHP-FPM sprawdź konfigurację i uruchom usługi:

```sh
nginx -t
sudo systemctl reload nginx
sudo systemctl restart php8.3-fpm
```

### 6. Jednorazowo utwórz administratora i ustawienia

Na chwilę ustaw długo losową wartość `WEDDING_SETUP_SECRET` w środowisku aplikacji, usuń starszy bufor i uruchom ponownie PHP-FPM:

```sh
php artisan config:clear
sudo systemctl restart php8.3-fpm
```

Ogranicz dostęp do serwera przez HTTPS i firewall, a następnie otwórz `/setup`. Podaj sekret, utwórz konto administratora i wprowadź dane wesela. Hasło administratora musi mieć co najmniej 12 znaków.

Po ukończeniu natychmiast usuń `WEDDING_SETUP_SECRET` z `.env` lub tajnego magazynu, odśwież cache i zrestartuj PHP-FPM:

```sh
php artisan config:clear
sudo systemctl restart php8.3-fpm
```

Powtórne wejście na `/setup` jest niedostępne bez sekretu i po konfiguracji nie powinno ponownie tworzyć danych. `/login` pozostaje dostępny do zarządzania ustawieniami.

Jeśli baza zawiera użytkownika, ale brak kompletnych ustawień, aplikacja nie uruchamia automatycznego setupu. Sprawdź i napraw stan bazy ręcznie przed ponownym wpisywaniem sekretu.

### 7. Zbuforuj konfigurację produkcyjną

Po pełnym sukcesie migracji i setupu przygotuj cache, które będą wykorzystywane przez PHP-FPM:

```sh
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan about
sudo systemctl reload php8.3-fpm
```

Po każdej zmianie zmiennych `.env` wykonaj `php artisan config:clear` lub `config:cache` ponownie i zrestartuj PHP-FPM.

### Aktualizacja aplikacji

1. Pobierz konkretny tag lub commit do nowego katalogu release'u.
2. Zainstaluj zależności i zbuduj Vite bez zależności developerskich.
3. Wykonaj backup bazy i zdjęć.
4. Wykonaj migracje na bazie wyłącznie raz.
5. Sprawdź release, przygotuj cache i przełącz symlink `current` na nową wersję.
6. Zrestartuj PHP-FPM i wykonaj testy smoke.

Przykład przełączenia release'u:

```sh
ln -sfn /var/www/wedding/releases/<nowa-wersja> /var/www/wedding/current-next
mv -Tf /var/www/wedding/current-next /var/www/wedding/current
sudo systemctl reload php8.3-fpm
```

Nie wykonuj migracji na bazie po przełączeniu release'u. Najpierw wykonaj backup i migracje, następnie przełącz aplikację.

### Kontrola po wdrożeniu

Sprawdź co najmniej:

- strona `/` działa przez HTTPS i ma poprawny tytuł oraz zasoby Vite,
- `/login` działa, sesja logowania i wylogowanie są prawidłowe,
- `/setup` zwraca niedostępność po usunięciu sekretu,
- panel ustawień, propozycje, harmonogram, FAQ i zdjęcia są dostępne administratorowi,
- upload zdjęcia działa i pliki są zapisane w `storage/app/wedding-photos`,
- bez zalogowania nie można pobrać podglądu ani pliku ze zdjęcia,
- `php artisan migrate:status` nie pokazuje oczekujących migracji,
- logi Nginx, PHP-FPM i `storage/logs/laravel.log` nie zawierają błędów.

Jeśli po aktualizacji wystąpi regresja, można przełączyć symlink `current` do poprzedniego release'u. Przywracaj backup bazy tylko wtedy, gdy nowa migracja nie jest kompatybilna ze starszym wydaniem i gdy plan przywrócenia został wcześniej przetestowany.

### Backup i konserwacja

- wykonuj regularny `mysqldump` bazy i testuj przywracanie kopii,
- wykonuj regularny backup `storage/app/wedding-photos` oraz dokumentuj retencję,
- dla kilku instancji używaj wspólnej bazy sesji i cache, np. Redis albo trwałej bazy danych,
- dla kilku instancji współdziel każde trwałe storage zdjęć lub zastosuj wspólny dysk albo obiektowy storage,
- rotuj logi, monitoruj miejsce na dysku i certyfikat HTTPS,
- po zmianie sekretów albo połączeń bazy zawsze wykonaj `config:clear`, przygotuj nowy cache i zrestartuj PHP-FPM.

## Do uzupełnienia

- Opcjonalne adresy i linki do map dla miejsc wybranych przez administratora.
- Przegląd i uzupełnienie treści FAQ po zatwierdzeniu odpowiedzi przez parę.
- Konfiguracja dostępności zdjęć oraz szczegóły integracji zewnętrznego storage.

## Technologie

Obecny fundament wykorzystuje Laravel, PHP 8.3, MariaDB, Docker Compose i Vite. Zakres i technologie panelu administracyjnego oraz integracji OneDrive zostaną ustalone w kolejnych etapach.

## Uruchomienie lokalne

Otwórz projekt w Dev Container albo uruchom go przez Docker Compose:

```sh
docker compose -f compose.yaml -f .devcontainer/compose.build.yaml build workspace
docker compose up -d
docker compose exec workspace php artisan migrate
```

Aplikacja jest dostępna pod adresem http://localhost:8000. Przy pierwszym uruchomieniu kontener tworzy `.env` i klucz aplikacji, jeśli jeszcze nie istnieją. Przy każdym starcie instaluje zależności Composer i npm oraz buduje zasoby Vite. Migracje należy uruchamiać osobno.

Przydatne polecenia:

```sh
docker compose logs -f workspace
docker compose exec workspace php artisan migrate:status
docker compose exec workspace php artisan test
docker compose down
```

Testy używają bazy SQLite w pamięci, niezależnie od ustawień MariaDB w Compose. Dane MariaDB są przechowywane w wolumenie `wedding-db`; `docker compose down` ich nie usuwa.

## Konfiguracja

Plik `.env` jest lokalny i nie jest zapisywany w repozytorium. Zmienne środowiskowe ustawione w `compose.yaml` mają pierwszeństwo przed odpowiadającymi im wartościami w `.env`, w tym ustawieniami połączenia z bazą.

Konfiguracja Compose i hasła w niej zawarte są przeznaczone wyłącznie do lokalnego developmentu. Na produkcji należy osobno skonfigurować sekrety, bazę, adres aplikacji i serwer WWW oraz wyłączyć tryb debugowania. Migracje produkcyjne należy wykonywać jako osobny krok wdrożenia, po wykonaniu kopii zapasowej.
