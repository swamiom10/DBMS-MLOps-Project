# Student Notes Sharing System

![CI](https://github.com/swamiom10/DBMS-MLOps-Project/actions/workflows/ci.yml/badge.svg)

A PHP + MySQL web app where students can upload, browse, download and rate PDF study notes. Uploaded notes go through admin moderation before they become visible to everyone. Built as a DBMS course project.

## Team

| Member | Role | DevOps task |
|--------|------|-------------|
| **Om Swami** ([@swamiom10](https://github.com/swamiom10)) | Repository owner, integration lead | Git and GitHub, plus project-wide DevOps practices |
| **Aryan Chavan** | Developer | Docker (review and extend) |
| **Vaibhavi Kumbhare** | Developer | CI/CD with GitHub Actions (review and extend) |

The DevOps setup is implemented on `main` (see [DevOps implementation](#devops-implementation)). Any further work from the team goes on a feature branch and is merged through a pull request.

## Features

- **Accounts**: register and log in (passwords are hashed, sessions track the user and role).
- **Upload notes**: PDF only, max 5 MB, filed under a subject, with a title and description.
- **Moderation**: new uploads start as `pending`; an admin approves or rejects them.
- **Browse and search**: list approved notes (with subject and semester shown), filter by subject, search by keyword.
- **Download**: each download is recorded in the database.
- **Rate and review**: 1-5 star rating plus an optional review, one per user per note (re-rating updates it). Average rating and rating count are shown per note.
- **Dashboard / My uploads**: the dashboard shows your account type and links to upload, browse, rate and your uploads (plus the admin panel for admins); My uploads shows each upload's approval status.

## Tech stack

- PHP (procedural, `mysqli` with prepared statements)
- MySQL / MariaDB
- Plain HTML and CSS
- XAMPP (Apache + MySQL) for local development

## Project structure

```
config/db.php      Database connection (reads DB_* environment variables) and session start
storage/notes/     Uploaded PDF files
schema.sql         Database tables and sample subjects
Dockerfile         PHP 8.2 + Apache image
docker-compose.yml App + MySQL + phpMyAdmin
.env.example       Template for local Docker settings
.github/           Workflows (CI, CD), Dependabot, PR and issue templates, CODEOWNERS
tests/             End-to-end smoke test run by CI
index.php          Landing page
register.php       Sign up
login.php          Log in
logout.php         Log out
dashboard.php      User dashboard
browse.php         Browse, search and filter approved notes
upload.php         Upload a note (PDF)
my_uploads.php     The current user's uploads and their status
download.php       Download a note and log the download
rate.php           Rate and review a note
admin.php          Admin page to approve or reject pending notes
test.php           Quick check that PHP is running
```

## Database

The connection settings are in [config/db.php](config/db.php). Each value comes from an environment variable, falling back to the XAMPP default:

| Setting  | Environment variable | Default            |
|----------|----------------------|--------------------|
| Host     | `DB_HOST`            | `localhost`        |
| User     | `DB_USER`            | `root`             |
| Password | `DB_PASSWORD`        | *(empty)*          |
| Database | `DB_NAME`            | `student_notes_db` |

The tables are defined in [schema.sql](schema.sql):

| Table       | Columns                                                                        |
|-------------|--------------------------------------------------------------------------------|
| `users`     | `user_id`, `name`, `email`, `password`, `role` (`admin` or `student`), `created_at` |
| `subjects`  | `subject_id`, `subject_name`, `semester`                                       |
| `notes`     | `note_id`, `user_id`, `subject_id`, `title`, `description`, `file_path`, `status` (`pending` / `approved` / `rejected`), `uploaded_at` |
| `ratings`   | `rating_id`, `user_id`, `note_id`, `rating` (1-5), `review`, `created_at` (unique on `user_id` + `note_id`) |
| `downloads` | `download_id`, `user_id`, `note_id`, `downloaded_at`                           |

## Running with Docker (recommended)

You need [Docker Desktop](https://www.docker.com/products/docker-desktop/).

```
git clone https://github.com/swamiom10/DBMS-MLOps-Project.git
cd DBMS-MLOps-Project
docker compose up --build
```

- App: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (user `notes_user`, password `notes_pass` by default)

The database tables and some sample subjects are created automatically on first start. To change the passwords, copy `.env.example` to `.env` and edit it (`.env` is ignored by git).

To make an account an admin (so it can approve notes):

```
docker compose exec db mysql -uroot -proot_pass student_notes_db -e "UPDATE users SET role='admin' WHERE email='you@example.com';"
```

If you set `DB_ROOT_PASSWORD` in `.env`, use that instead of `root_pass`. Stop the app with `docker compose down`; add `-v` to also delete the database and uploads.

## Running with XAMPP

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy or clone this project into `C:\xampp\htdocs\Project_dbms`.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`) and import [schema.sql](schema.sql). It creates the `student_notes_db` database, the tables and some sample subjects.
4. Register an account on the site, then set that user's `role` to `admin` in phpMyAdmin to be able to moderate notes.
5. Open `http://localhost/Project_dbms/` in your browser.

## DevOps implementation

The project has four DevOps goals. All of them are implemented on `main`.

| # | Goal | Where it lives |
|---|------|----------------|
| 1 | Git and GitHub for version control | This repository, `.github/` (PR and issue templates, CODEOWNERS), `.gitignore` |
| 2 | Docker for containerization | `Dockerfile`, `docker-compose.yml`, `schema.sql`, `.dockerignore`, `.env.example` |
| 3 | CI/CD pipeline with GitHub Actions | `.github/workflows/ci.yml`, `.github/workflows/cd.yml` |
| 4 | Relevant DevOps practices | See [DevOps practices](#devops-practices) |

### 1. Git and GitHub

- Private repository on GitHub, with all three members as collaborators.
- `.gitignore` keeps secrets (`.env`), editor files and test uploads out of the repo.
- Pull request template, issue template and `CODEOWNERS` (every change is routed to the repo owner for review).
- Branch-based workflow with pull requests (see [Git workflow](#git-workflow)).

### 2. Docker

- `Dockerfile`: PHP 8.2 + Apache with the `mysqli` extension, and PHP upload limits raised to match the app's 5 MB PDF limit.
- `docker-compose.yml`: three services, `web` (the app, port 8080), `db` (MySQL 8) and `phpmyadmin` (port 8081).
- `schema.sql` is loaded automatically the first time the database starts, and adds some sample subjects.
- Named volumes keep the database and the uploaded PDFs when containers are recreated.
- The `web` container waits until the database passes its health check.

### 3. CI/CD with GitHub Actions

| Workflow | Runs on | What it does |
|----------|---------|--------------|
| `ci.yml` | every push and pull request to `main` | Lints every PHP file on PHP 8.1, 8.2 and 8.3; validates `docker-compose.yml`; builds the Docker image; starts the whole stack and runs an end-to-end smoke test. A newer push cancels a run that is still going. |
| `cd.yml` | every push to `main`, every `v*` tag, or manually | Builds the image and publishes it to GitHub Container Registry as `ghcr.io/swamiom10/dbms-mlops-project`. Pushes to `main` get `latest` and the commit SHA; a tag such as `v1.0` gets that version and the commit SHA. Docker layers are cached between runs. |

The CD workflow logs in with the built-in `GITHUB_TOKEN`, so no secret is stored in the repo.

**Smoke test** (`tests/smoke_test.php`): registers a student and an admin, uploads a PDF, approves it as admin, then checks browse, download and rating. CI runs it on every change. To run it yourself against the Docker app:

```
docker compose up -d
php tests/smoke_test.php
```

It creates a few test accounts and one test note in the database each time it runs. Use `docker compose down -v` afterwards if you want a clean database.

To publish a versioned image, push a version tag:

```
git tag -a v1.1 -m "v1.1"
git push origin v1.1
```

### DevOps practices

- **Version control discipline**: feature branches, pull requests, a PR template, code owners.
- **Configuration through the environment**: the app reads `DB_*` variables; nothing is hard-coded for Docker.
- **No secrets in git**: only `.env.example` is committed; `.env` is ignored. Pipeline credentials come from GitHub.
- **Infrastructure as code**: the whole stack (app, database, phpMyAdmin, volumes) is defined in `docker-compose.yml` and `schema.sql`.
- **Automated checks on every change**: a PHP syntax error, a broken Docker build or a broken user flow (register, upload, approve, download, rate) fails CI.
- **Automated delivery**: every merge to `main` produces a new container image, and every version tag produces a versioned one.
- **Health checks and persistence**: the app starts only when the database is ready; data survives restarts.
- **Dependency updates**: Dependabot opens weekly pull requests for GitHub Actions and Docker base images.
- **Visible status**: the CI badge at the top of this README.

### Still to do on GitHub (settings only)

- [x] Add the teammates as collaborators.
- [ ] Protect `main`: Settings → Branches → require a pull request and the **CI** status check.
- [ ] Create a Projects board and one issue per task (using the issue template).
- [ ] Tag a release `v1.0` after the first green CI run.

### Git workflow

1. Set your own identity once per clone so your commits carry your name:
   ```
   git config user.name "Your Name"
   git config user.email "your-github-noreply-or-email"
   ```
2. Do not commit directly to `main`. Create a branch from the latest `main`:
   ```
   git checkout main && git pull
   git checkout -b feature/<task-name>
   ```
3. Make small commits with clear messages (for example `Add Dockerfile for PHP and Apache`).
4. Push your branch and open a pull request on GitHub:
   ```
   git push -u origin feature/<task-name>
   ```
5. Wait for the CI check and one teammate's review, then merge into `main`.

## Notes

- Without Docker, `config/db.php` falls back to the default XAMPP root account with no password. Change this before exposing the app anywhere beyond your own machine.
- The default passwords in `docker-compose.yml` are for local development only. Set your own in `.env` for anything else.
- The folders are lowercase (`config`, `storage`) because the code refers to them that way and Linux (including Docker) is case-sensitive.
- The sample PDFs in `storage/notes/` are example uploads.
