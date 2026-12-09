# Student Notes Sharing System

A PHP + MySQL web app where students can upload, browse, download and rate PDF study notes. Uploaded notes go through admin moderation before they become visible to everyone. Built as a DBMS course project.

## Team

| Member | Role | DevOps task |
|--------|------|-------------|
| **Om Swami** ([@swamiom10](https://github.com/swamiom10)) | Repository owner, integration lead | Task 1: Git and GitHub, plus project-wide DevOps practices |
| **Aryan Chavan** | Developer | Task 2: Docker |
| **Vaibhavi Kumbhare** | Developer | Task 3: CI/CD with GitHub Actions |

Each member does their task on their own branch and **pushes it to GitHub** through a pull request (see [DevOps tasks](#devops-tasks)).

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
Config/db.php      Database connection and session start
Storage/notes/     Uploaded PDF files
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

The connection settings are in [Config/db.php](Config/db.php):

| Setting  | Default            |
|----------|--------------------|
| Host     | `localhost`        |
| User     | `root`             |
| Password | *(empty)*          |
| Database | `student_notes_db` |

The code uses these tables (no SQL dump is included in the repo yet):

| Table       | Columns used by the code                                                       |
|-------------|--------------------------------------------------------------------------------|
| `users`     | `user_id`, `name`, `email`, `password`, `role` (`admin` or a normal user)      |
| `subjects`  | `subject_id`, `subject_name`, `semester`                                       |
| `notes`     | `note_id`, `user_id`, `subject_id`, `title`, `description`, `file_path`, `status` (`pending` / `approved` / `rejected`), `uploaded_at` |
| `ratings`   | `user_id`, `note_id`, `rating`, `review` (unique on `user_id` + `note_id`)     |
| `downloads` | `user_id`, `note_id`                                                           |

## Running locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy or clone this project into `C:\xampp\htdocs\Project_dbms`.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`), create a database named `student_notes_db`, and create the tables above.
4. Add some rows to `subjects`, and set one user's `role` to `admin` to be able to moderate notes.
5. Open `http://localhost/Project_dbms/` in your browser.

> **Note:** the code requires `config/db.php` (lowercase) while the folder is named `Config`. That works on Windows but fails on case-sensitive systems such as Linux. Rename the folder to `config` if you deploy there.

## DevOps tasks

The project has four DevOps goals:

1. Git and GitHub for version control.
2. Docker for application containerization.
3. A CI/CD pipeline using GitHub Actions.
4. Integration of relevant DevOps practices into the project.

The first three are one task each. The fourth is shared: each member owns the practices in their own area, and Om integrates everything at the end. Every task ends with a push to GitHub through a pull request.

| # | Owner | Task | DevOps practices they own | Branch | Status |
|---|-------|------|---------------------------|--------|--------|
| 1 | Om Swami | Git and GitHub | Issues board, Dependabot, release tags, final docs and demo | `main` + `feature/git-setup` | Repo, `.gitignore`, templates and Dependabot done; collaborators, branch protection, board, release and demo to do |
| 2 | Aryan Chavan | Docker | Config via environment variables, no secrets in git, health check, persistent volumes | `feature/docker` | To do |
| 3 | Vaibhavi Kumbhare | CI/CD with GitHub Actions | Automated lint and build on every PR, image publishing, GitHub Secrets, status badge | `feature/cicd` | To do |

### Suggested order of work

1. Om adds the collaborators and pushes `.gitignore`, the PR template and CODEOWNERS.
2. Aryan (Docker) and Vaibhavi (lint workflow) work in parallel.
3. Merge Docker first, then CD (the CD workflow needs the `Dockerfile`).
4. Om finishes the integration work: Dependabot, release tag, final README and the demo.

### Task 1: Git and GitHub (Om Swami)

Version control and repository setup:

- [x] Create the private repository and push the initial code and README.
- [x] Add a `.gitignore` (editor files, OS files, local config) and push it.
- [x] Add a pull request template and a `CODEOWNERS` file.
- [ ] Add the two teammates as collaborators (Settings → Collaborators).
- [ ] Protect `main`: require a pull request and one approval, and require the CI check from Task 3 to pass before merging.
- [ ] Review and merge the pull requests from Tasks 2 and 3.

DevOps practices and integration:

- [x] Add an issue template (`.github/ISSUE_TEMPLATE/task.md`) for the Issues board.
- [ ] Track the work on a GitHub Issues / Projects board (one issue per task).
- [x] Enable Dependabot (`.github/dependabot.yml`) to keep GitHub Actions and Docker base images up to date.
- [ ] Tag a release (`v1.0`) once Docker and CI/CD are merged and working.
- [ ] Final README pass and the demo: clone, `docker compose up`, open a PR, show CI passing.

### Task 2: Docker (Aryan Chavan)

Planned files, all pushed to branch `feature/docker`:

- `Dockerfile`: a PHP + Apache image (for example `php:8.2-apache`) with the `mysqli` extension, copying the project into `/var/www/html`.
- `docker-compose.yml`: two services, `web` (the app on port 8080) and `db` (MySQL with a named volume), plus a volume for `Storage/notes` so uploads survive restarts.
- `schema.sql`: the table definitions, loaded by the `db` service on first start.
- `.dockerignore`: keep `.git` and local files out of the image.
- Change `Config/db.php` to read host, user, password and database from environment variables, falling back to the current XAMPP defaults.
- Fix the `Config` / `config` case mismatch so the image works on Linux.

DevOps practices in this task:

- **Configuration through the environment**: no hard-coded database credentials; values come from `.env` (kept out of git) with a committed `.env.example`.
- **No secrets in git**: only `.env.example` is committed, never `.env`.
- **Health check**: the web container waits until the database is healthy before starting.
- **Persistent data**: named volumes keep the database and uploaded PDFs across restarts.

Done when `docker compose up --build` starts the app at `http://localhost:8080` and you can register, upload and download a note.

### Task 3: CI/CD with GitHub Actions (Vaibhavi Kumbhare)

Planned files, all pushed to branch `feature/cicd`:

- `.github/workflows/ci.yml`, run on every push and pull request to `main`:
  1. Check out the code.
  2. Lint every PHP file with `php -l`.
  3. Build the Docker image from Task 2 to confirm it still builds.
- `.github/workflows/cd.yml` (optional, after CI works): on a push to `main`, build the image and publish it to GitHub Container Registry (`ghcr.io`).
- Add a CI status badge to this README.

DevOps practices in this task:

- **Automated checks on every pull request**: a broken PHP file or a failing Docker build blocks the merge.
- **Automated image publishing**: every push to `main` produces a versioned image in GitHub Container Registry.
- **Secrets handled by GitHub**: the workflows use the built-in `GITHUB_TOKEN`; any other secret goes in GitHub Secrets, never in the repo.
- **Visible status**: a CI badge at the top of this README.

Done when a pull request shows the CI check running and passing on GitHub.

### Git workflow for everyone

1. Set your own identity once per clone so your commits carry your name:
   ```
   git config user.name "Your Name"
   git config user.email "your-github-noreply-or-email"
   ```
2. Never commit directly to `main`. Create a branch from the latest `main`:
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

- `Config/db.php` uses the default XAMPP root account with no password. Change this before exposing the app anywhere beyond your own machine.
- The PDFs in `Storage/notes/` are sample uploads.
