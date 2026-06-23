# Application Cours Hybrides - UM6SS

Monorepo de demarrage conforme au cahier des charges "Application Cours Hybrides".

## Structure

- `backend/` - API REST Laravel, Sanctum, modules metier.
- `frontend/` - SPA Angular 17.
- `docs/openapi.yaml` - specification API V1.
- `docker-compose.yml` - environnement local MySQL, Redis, API, front.

## Modules backend

- `HybridCourse` - CRUD cours hybrides, archivage, import EDT.
- `Attendance` - moteur de calcul normal et bi-check.
- `BiostarIntegration` - connecteur SQL Server Biostar.
- `QrAttendance` - generation QR, scans, anti-double scan.
- `Reporting` - KPI, exports, snapshots.

## Lancement local sans Docker

Prerequis: PHP 8.2+, extensions `pdo_mysql`, `mbstring`, `zip`, `gd`, Composer, Node.js 20+, MySQL/MariaDB.

1. Demarrer MySQL. Avec XAMPP, lancer MySQL depuis le panneau XAMPP, ou en PowerShell:

```powershell
Start-Process -FilePath "C:\xampp\mysql\bin\mysqld.exe" -ArgumentList @("--defaults-file=C:\xampp\mysql\bin\my.ini","--standalone") -WorkingDirectory "C:\xampp\mysql\bin" -WindowStyle Hidden
```

2. Creer la base:

```powershell
cd "C:\Users\pc\OneDrive - OFPPT\Documents\cours-hybrides\backend"
& "C:\xampp\mysql\bin\mysql.exe" -uroot -e "CREATE DATABASE IF NOT EXISTS cours_hybrides CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

3. Installer et preparer le backend:

```bash
cd "C:\Users\pc\OneDrive - OFPPT\Documents\cours-hybrides\backend"
composer install
composer dump-autoload
php artisan config:clear
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```

4. Lancer le frontend dans un deuxieme terminal:

```bash
cd "C:\Users\pc\OneDrive - OFPPT\Documents\cours-hybrides\frontend"
npm install
npm start
```

API: `http://127.0.0.1:8000/api/v1`

Frontend: `http://localhost:4200`

## Test QR rapide

1. Creer un cours avec `Methode tracking = QR Code`.
2. Depuis la liste des cours, cliquer `Gerer etudiants`.
3. Selectionner un ou plusieurs etudiants puis enregistrer l'affectation.
4. Ouvrir la page presence du cours.
5. Cliquer `Generer QR`.
6. Copier le token affiche ou scanner le QR visuel.
7. Aller dans `Scanner QR`, garder `Student ID = 1` ou utiliser l'ID d'un etudiant affecte, coller le token, puis valider.
8. Revenir dans la presence live: l'etudiant scanne doit etre `present`.

Pour un cours `Biostar`, `Generer QR` affiche un message clair: la generation QR est disponible seulement pour les cours `qr_code`.

## Module etudiants

- `Etudiants`: creation et liste des etudiants.
- `Cours hybrides > Gerer etudiants`: affecter les etudiants a un cours.
- `Presence live`: affiche les etudiants affectes, absents par defaut, puis `present` apres scan QR.

## Docker

```bash
docker compose up -d --build
docker compose exec backend composer dump-autoload
docker compose exec backend php artisan migrate:fresh --seed
```

## Commandes utiles

```bash
php artisan attendance:sync-snapshots
php artisan attendance:sync-snapshots --from=2026-06-01 --to=2026-06-20
php artisan test
```
