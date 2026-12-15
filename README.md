# Fretline: aizmugursistēma (Laravel + Filament)

Laravel API un Filament administratora panelis ģitāras lietotnei Fretline.
Administrators pievieno dziesmas, māksliniekus, kolekcijas, kursus ar nodarbībām un akordu padomus.
React priekšgalsistēma tos saņem caur API.

Priekšgalsistēma: https://github.com/adrianskalvis/fretline-frontend

## Prasības

- PHP 8.3 vai jaunāks ar paplašinājumiem `intl`, `pdo_sqlite`, `fileinfo`
- Composer
- SQLite (noklusējums) vai MySQL

## Palaišana

```bash
git clone https://github.com/adrianskalvis/fretline-backend.git
cd fretline-backend
composer run setup
php artisan serve
```

`composer run setup` izpilda visu pēc kārtas: `composer install`, `.env` izveide, `key:generate`, SQLite datu bāzes fails, `migrate --seed` un `storage:link`.

Tas pats pa vienai komandai:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Serveris strādā uz `http://127.0.0.1:8000`. `php artisan serve` šajā projektā atļauj augšupielādēt līdz 20 MB lielus failus (`app/Console/Commands/ServeCommand.php`), tāpēc audio strādā bez `php.ini` maiņas.

MySQL variantā `.env` failā nomaini `DB_CONNECTION=mysql` un aizpildi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

## Faili

| Lauks | Formāti | Lielums |
|---|---|---|
| Vāki, foto, nodarbību bildes | JPG, PNG, WebP, GIF | līdz 4 MB |
| Audio | MP3, M4A, OGG, WAV | līdz 15 MB |

HEIC bildes no iPhone pārlūki neattēlo, tāpēc tās nav atļautas. iPhone tās var saglabāt kā JPG.

## Administratora panelis

- Adrese: `http://127.0.0.1:8000/admin`
- E-pasts: `admin@fretline.test`
- Parole: `password` (tikai lokālai lietošanai)

Panelī var ieiet tikai lietotājs ar `is_admin = true` (`User::canAccessPanel`).

| Sadaļa | Ko admins dara |
|---|---|
| Songs | Dziesma ar akordiem, grūtību, toni, capo, tempu, strumming, vāku, audio un YouTube saiti |
| Artists | Mākslinieks ar foto un aprakstu |
| Genres | Žanri filtriem |
| Collections | Dziesmu kolekcijas |
| Courses | Kursi; nodarbības veido tajā pašā lapā |
| Chord tips | Akorda forma un padoms |

## API

Visi galapunkti ir publiski, tikai lasāmi (GET) un ierobežoti līdz 60 pieprasījumiem minūtē.
Atbildes ir JSON formā `{"data": ...}`.

| Galapunkts | Atgriež |
|---|---|
| `GET /api/home` | Dziesma nedēļā, populārākās, jaunākās, kolekcijas, kursi |
| `GET /api/songs?q=&genre=&difficulty=&key=&sort=popular` | Dziesmu saraksts ar filtriem |
| `GET /api/songs/{id}` | Viena dziesma ar akordiem; skatījumi +1 |
| `GET /api/genres` | Žanri ar dziesmu skaitu |
| `GET /api/artists/{id}` | Mākslinieks un viņa dziesmas |
| `GET /api/collections`, `GET /api/collections/{id}` | Kolekcijas |
| `GET /api/courses`, `GET /api/courses/{id}` | Kursi un nodarbību saraksts |
| `GET /api/lessons/{id}` | Nodarbība ar iepriekšējo un nākamo |
| `GET /api/chord-tips` | Akordu padomi |

## Datu bāze

| Tabula | Saites |
|---|---|
| `users` | `is_admin` |
| `genres`, `artists` | hasMany `songs` |
| `songs` | belongsTo `artist`, `genre`; belongsToMany `collections` |
| `collections` + `collection_song` | belongsToMany `songs` ar `position` |
| `courses` | hasMany `lessons` |
| `lessons` | belongsTo `course`, `song` |
| `chord_tips` | |

Seeder izveido administratoru, 10 dziesmas, 6 māksliniekus, 4 žanrus, 4 kolekcijas, 2 kursus ar 8 nodarbībām un 5 akordu padomus.
Dziesmas ir tautasdziesmas un dziesmas, kas vecākas par 100 gadiem, jo repozitorijs ir publisks.

## Testi

```bash
php artisan test
```

## MI izmantošana

Claude un Claude Code izmantoti plānošanai un koda rakstīšanai (VTDT MI izmantošanas kārtība, līmenis "atļauts"). Kodu pārbaudīju, palaidu un spēju izskaidrot.
