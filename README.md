### CPS 475/575 - Secure Application Development

# Team 6 - Final Report

**Instructor:** Dr. Phu Phung

**Project title:** To be decided by the team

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

Write the report in Markdown in this README.md file.

Original template:
https://bitbucket.org/phu-udayton/secad/src/main/project/README.md

Markdown syntax:
https://www.markdownguide.org/basic-syntax/

Export the completed README.md to PDF for the final project submission.

The first page must include the course number and name, instructor,
each team member's name, student ID and email, project title,
team repository URL, and video demo URL.

Commits:
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/def89ae
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/9352e9b
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/3e62ad4
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/b9044ff
https://bitbucket.org/secad-f26-team6/secad-teamproject/commits/502b5e3

# 1. Introduction

_Describe the project design, development, and achievements.
Push all project code to the private repository and include its link here._

**Repository:** https://bitbucket.org/secad-f26-team6/secad-teamproject/

# 2. Design

_Describe the following parts of the project:_

- Database design.
- User interface, including the web interface and CSS.
- Application functionality, including how regular users and superusers
  have different roles and permissions.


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
- [ ] Verify login functionality.
- [ ] Implement secure password changes.
- [X] Implement user registration.
#### User Registration - Salomey Blessy Singampalli

Implemented registrationform.php and addnewuser.php.

The registration form collects a username, full name, email,
password, and password confirmation. The processor validates
the submitted values and uses a prepared INSERT statement.

Registration uses MD5 to remain compatible with the current
lecture login implementation. Passwords are not stored as
plaintext. MD5 will need replacement for production use.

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

### Verification
- [ ] Test successful and unsuccessful login attempts.
- [ ] Test password changes and login with the updated password.
- [ ] Test registration and duplicate-account handling.

### Submission
- [ ] Update this README with implementation details and test results.
- [ ] Prepare a PDF containing links to major commits.
- [ ] Export the current README to PDF.

# 3. Implementation & Security Analysis

_Explain the implementation and answer the following questions:_

- How did you apply secure programming principles?
- How did you apply defense-in-depth and defense-in-breadth?
- What database security principles did you use?
- How is the code robust and defensive?
- How does the application defend against XSS, SQL injection, CSRF,
  and session hijacking?
- How are the roles of superusers and regular users separated?

_You may reuse relevant work and the report from Lab 6._

# 4. Demo (Screenshots)

_Add screenshots with short descriptions demonstrating these scenarios:_

- A new user can register an account and log in.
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

The following functionality was tested on the Ubuntu VM.

- PASS: Login with bcrypt authentication.
- PASS: Authenticated session recognized by posts.php.
- PASS: Create and view posts.
- PASS: Edit an existing post as its owner.
- PASS: Add and view comments.
- PASS: Post author and timestamps displayed.
- PASS: A second regular user cannot access another
  user's edit/delete page.
- PASS: A second user does not see edit/delete controls
  for posts belonging to another user.
- PASS: Post owner can delete their own post.
- PASS: Deleted post removed from MySQL.
- PASS: Associated comments removed after post deletion.
- PASS: Invalid CSRF token rejected with HTTP 403.
- PASS: Post remained unchanged after rejected CSRF request.

Test accounts:
- naminenia1 (regular user)
- team6test2 (regular user)

Security measures:
- Prepared SQL statements.
- Session-based authentication.
- Ownership checks for editing and deleting posts.
- CSRF token validation using hash_equals().
- HTML output encoding.
- Foreign-key relationships with cascading deletion.

Pending verification:
- Unauthorized POST requests attempting to edit or
  delete another user's post.
- End-to-end HTTPS deployment testing.
