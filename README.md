# Student Notes Sharing System

A PHP + MySQL web app where students can upload, browse, download and rate PDF study notes. Uploaded notes go through admin moderation before they become visible to everyone. Built as a DBMS course project.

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

## Notes

- `Config/db.php` uses the default XAMPP root account with no password. Change this before exposing the app anywhere beyond your own machine.
- The PDFs in `Storage/notes/` are sample uploads.
