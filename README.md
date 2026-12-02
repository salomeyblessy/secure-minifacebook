### CPS 475/575 - Secure Application Development

# Team 6 - Final Report

**Instructor:** Dr. Phu Phung

**Project title:** SECURE MINIFACEBOOK WEB APPLICATION BY TEAM6

**Team repository:** https://bitbucket.org/secad-f26-team6/secad-teamproject/

**Video demo:** To be added when the project is complete

## Team Members

1.
- **Name:** Salomey Blessy Singampalli
  - **Student ID:** 101836706
  - **Email:** singampallis1@udayton.edu

2.
- **Name:** Harshith Kusumanchi
  - **Student ID:** 101849129
  - **Email:** kusumanchih1@udayton.edu

3.
- **Name:** Asritha Sai Namineni 
  - **Student ID:** 101850032 
  - **Email:** naminenia1@udayton.edu

## Report Instructions

Original template:
https://bitbucket.org/phu-udayton/secad/src/main/project/README.md

Markdown syntax:
https://www.markdownguide.org/basic-syntax/

Commits:
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/def89ae
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/9352e9b
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/3e62ad4
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/b9044ff
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/502b5e3

# 1. Introduction

This project presents a secure miniFacebook web application developed by Team 6 for CPS 475/575. The application allows users to register, log in, change their passwords, create and manage their own posts, and comment on posts. A superuser can view registered users.

The application uses PHP and MySQL. Its security features include password hashing, prepared statements, input validation, output encoding, session authentication, role-based access control, and CSRF protection.

The project source code is available in the team repository linked below.

**Repository:** https://bitbucket.org/secad-f26-team6/secad-teamproject/

# 2. Design

The application uses PHP for server-side processing and MySQL for data storage. The web interface provides forms and pages for registration, login, password changes, posts, comments, and superuser functions.

The database has three main tables: users, posts, and comments. Each post belongs to a user, and each comment belongs to a user and a post. Foreign keys maintain these relationships.

Regular users can manage their own posts and comment on posts. A superuser account is created directly in the database and can access the registered-user list. Server-side checks restrict access based on the user's role and post ownership.

## Sprint 1 Plan

### Database

- [x] Review and extend the users table.
- [x] Design additional tables for posts and comments.

#### Database Implementation - Asritha Sai Namineni

For Sprint 1, the miniFacebook database was
extended to support users, posts, and comments.

**Users Table**
- Added display_name (VARCHAR(100)).
- Added email (VARCHAR(255)).
- Added created_at (TIMESTAMP).

**Posts Table**
- Created posts with post_id as the primary key.
- Each post belongs to a registered user.
- Stores post content and creation timestamp.

**Comments Table**
- Created comments with comment_id as the primary key.
- Each comment belongs to a post and a user.
- Stores comment content and creation timestamp.

**Database Testing**
- Successfully created the secad_minifacebook database.
- Applied both Sprint 1 SQL migrations.
- Verified all three table structures in MySQL.
- Verified foreign key relationships between users,
  posts, and comments.

**SQL Files**
- sprint1/expand_users.sql
- sprint1/create_posts_comments.sql

**Status:** Database schema implemented and
structurally verified on the Ubuntu VM.
Application integration testing is pending.

### Required Use Cases
- [X] Verify login functionality.
- [X] Implement secure password changes.
- [X] Implement user registration.
#### User Registration - Salomey Blessy Singampalli

Implemented registrationform.php and addnewuser.php.

The registration form collects a username, full name, email,
password, and password confirmation. The processor validates
the submitted values and uses a prepared INSERT statement.

Registration uses PHP's password_hash() with bcrypt to hash passwords before storing them. Login verifies passwords using password_verify(). The registration and login flow was tested successfully with a new account on the Ubuntu VM.

A session token is checked before processing registration.
Database errors are handled without exposing internal details.

Verified on my Ubuntu VM:
- A new account can register successfully.
- The new account can log in.
- Duplicate usernames are rejected.
- The database contains one record for the registered username.
- A POST without a CSRF token returns HTTP 403.

Files:
- src/registrationform.php
- src/addnewuser.php

Implementation commit:
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/b9044ff

Pending:
- Record the password-confirmation mismatch test.
- Repeat registration tests over the configured HTTPS address.

#### Login, Logout and Change Password – Harshith Kusumanchi

**Login (`index.php`, `securechecklogin()` in `db.php`)**

- Prepared statement by username; password checked with `password_verify()` (bcrypt), matching registration.
- Logged-in users stay logged in when they return to the home page; `session_auth.php` re-checks the session and the browser User-Agent (session hijacking detection).
- Users who are not logged in are redirected to the login form; failed logins show "Invalid username/password".
- Home page links: Posts | Change password | Logout.

**Logout (`logout.php`)**

- Clears the session data, expires the session cookie and destroys the session.

**Change password (`changepasswordform.php`, `changepassword.php`, `changepassword()` and `verifycurrentpassword()` in `db.php`)**

- Only logged-in users (`session_auth.php`); the username comes from the session, so users can change only their own password.
- CSRF protection: a random 256-bit token is created on every form load, compared with `hash_equals()`, and deleted after use (one-time). The processor accepts POST only. Session cookies are `Secure`, `HttpOnly` and `SameSite=Strict`.
- Re-authentication: the current password is required and checked with `password_verify()`.
- Validation: all fields required, confirmation must match, 8–100 characters (same rule as registration), and must differ from the current password.
- The new password is stored with `password_hash()` (bcrypt) through a prepared `UPDATE`. Database errors are logged, never shown to the user. Output is encoded with `htmlentities()`.

**Integration and deployment**

- Integrated with Salomey's bcrypt registration and Asritha's database schema; applied `sprint1/expand_users.sql` and `sprint1/create_posts_comments.sql` on the server before testing.

Commit: [e6ad9ac](https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/e6ad9acca83b3b8ea08f8cab58faebf47f648b30)

**Verification (browser tests on https://secad-team6.minifacebook.io)**

- [x] Register a new account and log in with it
- [x] Wrong password rejected
- [x] Logged-in user stays logged in when reopening the home page
- [x] Logout ends the session
- [x] Change password succeeds; old password rejected and new password works afterwards
- [x] Wrong current password rejected
- [x] New password / confirmation mismatch rejected
- [x] CSRF attempt by URL (`changepassword.php?newpassword=...`) blocked with "Invalid request"
- [x] Unauthenticated change-password request redirected to login ("Please log in first")
- [x] Expired form token rejected on registration ("Invalid form token")
### Verification
- [X] Test successful and unsuccessful login attempts.
- [X] Test password changes and login with the updated password.
- [X] Test registration and duplicate-account handling.

### Submission
- [X] Update this README with implementation details and test results.
- [X] Prepare a PDF containing links to major commits.
- [X] Export the current README to PDF.

# 3. Implementation & Security Analysis

The application applies defense in depth through validation and security checks at multiple layers.

- Passwords: Registration and password changes use bcrypt hashing. Login verifies passwords with PHP's password_verify().
- SQL injection: Prepared statements are used to pass user input to database queries.
- Input and output: The application validates submitted values and encodes displayed content to reduce cross-site scripting risks.
- CSRF: Forms use session-based tokens that the server checks before processing protected requests.
- Access control: Server-side checks restrict the superuser page and ensure users can edit or delete only their own posts.
- Sessions: Login regenerates the session ID, and protected pages check the session and user agent. Secure, HttpOnly, and SameSite cookie settings provide additional protection.
- Database security: Application database credentials are kept in a separate configuration file, and the application connects using a dedicated database account.

# 4. Demo (Screenshots)

- A new user can register an account and log in.
![Successful login](screenshots/login.png)

- A superuser can log in and view the list of regular users.

- A regular logged-in user can delete their own posts but cannot
  delete another user's posts.
- A CSRF attack attempting to delete a post is detected and prevented.
- A regular logged-in user cannot access the superuser link.

# Appendix

_Include database.sql and the complete source code of all PHP files
as text, with each filename clearly identified._

_Include files in project subfolders as well._

The professor's code2md.sh script can help convert source code to Markdown:
https://bitbucket.org/phu-udayton/secad/src/main/code2md/
## Sprint 1 Summary
- User registration: prepared statements + CSRF token protection
- Posts: create, edit, delete with ownership checks
- Comments: secure comment feature added
- Database: shared schema finalized (users, posts, comments)
- Team repo: https://bitbucket.org/secad-f26-team6/secad-teamproject/

## Final Project - Posts and Comments

#### Posts and Comments Functionality Tests

- PASS: Login with bcrypt authentication.
- PASS: Login session recognized by posts.php.
- PASS: Create and view posts.
- PASS: Edit own posts successfully.
- PASS: Delete own posts successfully.
- PASS: Add and view comments.
- PASS: Display post author and timestamps.
- PASS: Display comment author and timestamps.
- PASS: Edit/Delete controls hidden for other users.
- PASS: Post deletion verified in MySQL.
- PASS: Associated comments removed after deletion.

### Contributor: Asritha Sai Namineni

Implemented the miniFacebook database schema and PHP
features for posts and comments.

### Completed Development
- Created the final shared database schema.
- Added users, posts, and comments tables.
- Verified database columns and foreign keys.
- Implemented creating and displaying posts.
- Implemented editing and deleting posts with
  database ownership checks.
- Implemented adding and viewing comments.
- Connected the posts, comments, and management pages.
- Committed and pushed all source code to Bitbucket.

### Testing
- Database schema: Tested successfully in MySQL.
- Foreign key relationships: Verified.
- PHP syntax checks: Passed.
- PHP files: Deployed on Ubuntu VM.
- Browser functionality: Pending authentication integration.
- Two-user post ownership testing: Pending.

### Integration Notes
The posts and comments pages require authenticated
session variables:
- $_SESSION['logged']
- $_SESSION['username']

Login integration and password hashing are being
handled by Harshith.

## Final Project - Login, Password Change & Superuser Page

### Contributor: Harshith Kusumanchi

Implemented session-based login, password change, and a
role-gated superuser page.

### Completed Development
- `securechecklogin()` in `db.php` now also fetches the `is_superuser`
  flag and, on success, regenerates the session ID and sets
  `$_SESSION['logged']`, `$_SESSION['username']`,
  `$_SESSION['is_superuser']`, and `$_SESSION['user_agent']`.
- Added `changepassword()` in `db.php`, using PHP's `password_hash()`
  / `password_verify()` (bcrypt) instead of `md5()` for password
  storage and verification.
- Added `session_auth.php` as a shared guard requiring an active
  login session, with a check that destroys the session if the
  request's User-Agent no longer matches the one recorded at login
  (session hijacking prevention).
- Added secure cookie flags (`Secure`, `HttpOnly`, `SameSite=Strict`)
  via `session_set_cookie_params()` before every `session_start()`
  call (`index.php`, `changepasswordform.php`, `changepassword.php`,
  `superuser.php`).
- Added `changepasswordform.php` / `changepassword.php`:
  CSRF-protected password change that only ever updates the
  logged-in user's own password.
- Added `superuser.php`: lists all registered users and their roles;
  blocked for non-superusers.
- Database: added `is_superuser TINYINT(1)` column to `users`, with
  a test superuser account (`admin6`) inserted directly per the
  spec; widened `password` to `VARCHAR(255)` to fit bcrypt hashes.

### Testing
- Regular user blocked from the superuser page.
- Superuser (`admin6`) sees the full user list with correct roles.
- Password change updates the hash correctly (old password fails,
  new one works on next login), now using bcrypt.
- Unauthenticated users are redirected away from the password-change
  page.
- Session is invalidated and the user is forced to log in again if
  the request's User-Agent changes mid-session.
- Nothing currently broken or outstanding on this part.

### Final Posts and Comments Testing - Asritha Sai Namineni
### Final Ownership Security Tests - December 1, 2026

- PASS: A second regular user cannot edit another user's post.
- PASS: Unauthorized deletion POST with a valid CSRF token
  returned HTTP 404 (Post not found).
- PASS: Unauthorized editing POST with a valid CSRF token
  returned HTTP 404 (Post not found).
- PASS: MySQL confirmed that the targeted post was not
  deleted or modified.
- PASS: Invalid CSRF token returned HTTP 403.
- PASS: The protected post remained unchanged after
  the rejected security requests.

Test accounts:
- naminenia1: Owner of post ID 2
- team6test2: Second regular user

Remaining team-level verification:
- End-to-end HTTPS deployment testing.
