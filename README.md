# Secure MiniFacebook Web Application

A small social web app (register, log in, post, comment) built with **security at every layer**: bcrypt password hashing, prepared SQL statements, input validation, output encoding, CSRF tokens, session hardening and role-based access control.

Team project for CPS 475/575 Secure Application Development at the University of Dayton (Fall 2026).

**Tech stack:** PHP, MySQL, HTML, Apache on Ubuntu, HTTPS

## Features

- Register, log in, log out and change password
- Create, edit and delete your own posts; comment on any post
- Superuser page listing registered users and their roles

## Security controls

| Threat | Control |
|---|---|
| Stolen password database | Passwords hashed with bcrypt (`password_hash` / `password_verify`) |
| SQL injection | Prepared statements for every query |
| Cross-site scripting (XSS) | Server-side input validation and output encoding (`htmlentities` / `htmlspecialchars`) |
| Cross-site request forgery (CSRF) | Random 256-bit session tokens checked with `hash_equals`; one-time tokens on password change |
| Session hijacking and fixation | Session ID regenerated at login; `Secure`, `HttpOnly`, `SameSite=Strict` cookies; User-Agent check |
| Broken access control | Ownership checked in SQL on every edit and delete; superuser page restricted by role |
| Leaked credentials | Database credentials kept in a config file outside the web root and out of Git |

## Testing

All tests were run in the browser over HTTPS and confirmed in MySQL:

- Forged requests with an invalid CSRF token returned **HTTP 403**
- Attempts to edit or delete another user's post returned **HTTP 404**, and MySQL confirmed the post was unchanged
- Regular users were blocked from the superuser page
- After a password change, the old password failed and the new one worked
- Duplicate usernames were rejected at registration

Screenshots of each test are in [screenshots](screenshots).

## Run it

1. Install PHP and MySQL (`php-mysql-install.sh`).
2. Create the database from `database.sql`.
3. Copy `db_config.example.php` to `/var/www/db_config.php` and fill in your own database credentials.
4. Serve the `src/` folder with Apache over HTTPS, using your own SSL certificate.

## Team

| Area | Owner |
|---|---|
| **Team lead**, secure registration (bcrypt, prepared statements, CSRF), posts, login and superuser features | **Salomey Blessy Singampalli** |
| Login, logout, change password, session security, superuser page | Harshith Kusumanchi |
| Database schema, posts, comments, ownership and security testing | Asritha Sai Namineni |
