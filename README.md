### CPS 475/575 - Secure Application Development

# Team 6 - Final Report

**Instructor:** Dr. Phu Phung

**Project title:** SECURE MINIFACEBOOK WEB APPLICATION BY TEAM6

**Team repository:** https://bitbucket.org/secad-f26-team6/secad-teamproject/

**Video demo:** https://drive.google.com/file/d/1_97O3eaxGpqzPN8jq3nYqsv0nddbR04S/view?usp=sharing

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
Registration, login, posts, and comments were tested locally.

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
- Validation: all fields required, confirmation must match, 8–100 bytes in the current password-change implementation; registration accepts 8–72 bytes.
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

- The superuser can log in and view the list of registered users and their roles.
![Superuser viewing registered users](screenshots/superuser.png)

**Regular-user access denied:** A regular user cannot access the superuser page.
![Regular user denied superuser access](screenshots/superuser_denied.png)

### Registration

A new account was created successfully.

![Successful registration](screenshots/registration.png)

### Deleting an Owned Post

The user deleted their own test post. The other post remains visible.

![Posts before deletion](screenshots/before_delete.png)

![Posts after deletion](screenshots/after_delete.png)

<!--SCREENSHOTS -->
### Posts, Ownership, and CSRF Testing 

The following screenshots document tests performed on the Team 6 miniFacebook application.

**Post creation:** Logged-in user successfully creates a new post.

![Post creation](screenshots/post_created.png)

**Post editing:** The author successfully edits their own post.

![Post editing](screenshots/post_edited.png)

**Comments:** A logged-in user successfully adds a comment.

![Comments](screenshots/comment_added.png)

**Ownership controls:** The second user can manage their own post, while another user's post has no Edit/Delete link.

![Ownership controls](screenshots/ownership_controls.png)

**Unauthorized deletion:** An attempt to delete another user's post returned HTTP 404.

![Unauthorized delete](screenshots/ownership_delete_404.png)

**Unauthorized editing:** An attempt to edit another user's post returned HTTP 404.

![Unauthorized edit](screenshots/ownership_edit_404.png)

**CSRF protection:** A request with an invalid security token returned HTTP 403 Forbidden.

![CSRF rejection](screenshots/csrf_invalid_token_403.png)

**Database verification:** MySQL confirmed that the protected post remained unchanged after rejected requests.

![Database verification](screenshots/database_post_unchanged.png)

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

### Contributors : Salomey Blessy Singampalli, Asritha Namineni, Harshith Kusumanchi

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
- Browser functionality: passed
- Two-user post ownership testing: passed

### Integration Notes
The posts and comments pages require authenticated
session variables:
- $_SESSION['logged']
- $_SESSION['username']

## Final Project - Login, Password Change & Superuser Page

### Contributor: Harshith Kusumanchi, Salomey Blessy Singampalli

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
- blessytest1202: Test user

**HTTPS testing:** Asritha tested login, posts, the registration form, the password-change form, and logout over HTTPS. After logout, accessing posts redirected to the login page.

# Appendix: Source Code

## database.sql

```sql

-- Team 6 - Secure miniFacebook
-- Final Shared Database Schema
-- Contributors: Singampalli Salomey Blessy, Asritha Sai Namineni, Harshith Kusumanchi
-- No database passwords or application credentials

CREATE DATABASE IF NOT EXISTS secad_minifacebook
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE secad_minifacebook;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    display_name VARCHAR(100) NULL,
        email VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_superuser TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- Support secure password hashes in existing databases
ALTER TABLE users
MODIFY COLUMN password VARCHAR(255) NOT NULL;

-- Posts table
CREATE TABLE IF NOT EXISTS posts (
    post_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_posts_user
        FOREIGN KEY (username)
        REFERENCES users(username)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Comments table
CREATE TABLE IF NOT EXISTS comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    username VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id)
        REFERENCES posts(post_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_comments_user
        FOREIGN KEY (username)
        REFERENCES users(username)
        ON DELETE CASCADE
) ENGINE=InnoDB;

```

## src/addnewuser.php

```php
<?php
session_start();

function showmessage($message, $status = 400) {
    http_response_code($status);
    echo '<!DOCTYPE html><html lang="en"><head>';
    echo '<meta charset="UTF-8"><title>Registration</title>';
    echo '</head><body><h1>Team 6 Registration</h1>';
    echo '<p>' . htmlentities(
        $message,
        ENT_QUOTES,
        'UTF-8'
    ) . '</p>';
    echo '<p><a href="registrationform.php">Registration form</a></p>';
    echo '<p><a href="form.php">Go to login</a></p>';
    echo '</body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    showmessage('Please submit the registration form.', 405);
}

$token = $_POST['csrf_token'] ?? null;
$saved_token = $_SESSION['registration_token'] ?? null;

if (!is_string($token) || !is_string($saved_token)
    || !hash_equals($saved_token, $token)) {
    showmessage('Invalid form token. Open the form and try again.', 403);
}

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;
$repassword = $_POST['repassword'] ?? null;
$display_name = $_POST['display_name'] ?? null;
$email = $_POST['email'] ?? null;

foreach ([$username, $password, $repassword, $display_name, $email]
         as $value) {
    if (!is_string($value)) {
        showmessage('Please complete all fields correctly.');
    }
}

$username = trim($username);
$display_name = trim($display_name);
$email = trim($email);

if (!preg_match('/^[A-Za-z0-9_.@-]{6,50}$/D', $username)) {
    showmessage('The username format is invalid.');
}

if (strlen($password) < 8 || strlen($password) > 72) {
    showmessage('Use a password between 8 and 72 bytes.');
}

if ($password !== $repassword) {
    showmessage('The passwords do not match.');
}

if ($display_name === '' || strlen($display_name) > 100) {
    showmessage('Enter a full name of at most 100 bytes.');
}

if (strlen($email) > 255
    || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showmessage('Enter a valid email address.');
}

$password_hash = password_hash($password, PASSWORD_BCRYPT);
require_once __DIR__ . '/db.php';

try {
    $mysqli->set_charset('utf8mb4');

    $sql = 'INSERT INTO users '
         . '(username, password, display_name, email) '
         . 'VALUES (?, ?, ?, ?)';

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param(
        'ssss',
        $username,
        $password_hash,
        $display_name,
        $email
    );
    $stmt->execute();
    $stmt->close();

    unset($_SESSION['registration_token']);

    showmessage('Account created successfully. You can now log in.', 201);
} catch (mysqli_sql_exception $e) {
    if ((int) $e->getCode() === 1062) {
        showmessage('That username is already registered.', 409);
    }

    error_log('Registration database failure. Code: ' . $e->getCode());
    showmessage('Registration is temporarily unavailable.', 503);
}
?>
```

## src/changepassword.php

```php
<?php
// Change password processor (Sprint 1, Harshith Kusumanchi)
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'session_auth.php';   // layer 1: authenticated, non-hijacked session
require_once 'db.php';

function finish($message) {
    echo "<p>" . htmlentities($message, ENT_QUOTES, 'UTF-8') . "</p>";
    echo '<a href="index.php">Back to home</a> | <a href="changepasswordform.php">Change password</a> | <a href="logout.php">Logout</a>';
    die();
}

// Layer 2: POST only - passwords never travel in the URL (Lecture 24)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    finish("Invalid request.");
}

// Layer 3: CSRF secret token check (Lecture 24/25)
if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    echo "<script>alert('CSRF check failed. Request blocked.');</script>";
    die();
}
unset($_SESSION['csrf_token']);   // one-time token: replayed requests are rejected

// Layer 4: access control - only the logged-in user's own password can change
$username = $_SESSION['username'];

// Layer 5: input validation ("never trust the user inputs")
$currentpassword = $_POST['currentpassword'] ?? null;
$newpassword     = $_POST['newpassword'] ?? null;
$confirmpassword = $_POST['confirmpassword'] ?? null;

if (!is_string($currentpassword) || !is_string($newpassword) || !is_string($confirmpassword)
    || $currentpassword === '' || $newpassword === '' || $confirmpassword === '') {
    finish("All fields are required.");
}
if ($newpassword !== $confirmpassword) {
    finish("The new password and the confirmation do not match.");
}
if (strlen($newpassword) < 8 || strlen($newpassword) > 100) {
    finish("The new password must be 8-100 characters.");
}
if ($newpassword === $currentpassword) {
    finish("The new password must be different from the current password.");
}

// Layer 6: re-authentication - a forged request or stolen session cannot change the
// password without knowing the current one (Lecture 24, root cause of CSRF)
if (!verifycurrentpassword($username, $currentpassword)) {
    finish("The current password is incorrect.");
}

if (changepassword($username, $newpassword)) {
    finish("Password changed successfully for " . $username . ".");
} else {
    finish("Failed to change password. Please try again.");
}

```

## src/changepasswordform.php

```php
<?php
// Change password form (Sprint 1, Harshith Kusumanchi)
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'session_auth.php';   // only logged-in, non-hijacked sessions

// CSRF protection: new random secret token on every form load (Lecture 24/25)
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Change Password - SecAD-miniFacebook</title>
</head>
<body>
    <h1>Change Password</h1>
    <!-- Access control: username comes from the session, not from user input -->
    <p>Logged in as: <?php echo htmlentities($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></p>
    <form action="changepassword.php" method="POST" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?php echo htmlentities($csrf_token); ?>">
        Current password: <input type="password" name="currentpassword" maxlength="100" required /><br>
        New password: <input type="password" name="newpassword" minlength="8" maxlength="100" required /><br>
        Confirm new password: <input type="password" name="confirmpassword" minlength="8" maxlength="100" required /><br>
        <button type="submit">Change Password</button>
    </form>
    <p><a href="index.php">Back to home</a> | <a href="logout.php">Logout</a></p>
</body>
</html>

```

## src/comments.php

```php

<?php
// Team 6 - miniFacebook Comments
// Contributor: Asritha Sai Namineni

session_start();

if (
    ($_SESSION['logged'] ?? false) !== true ||
    !isset($_SESSION['username']) ||
    !is_string($_SESSION['username']) ||
    $_SESSION['username'] === ''
) {
    header('Location: form.php');
    exit;
}

require_once __DIR__ . '/db.php';

function comment_escape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

$username = $_SESSION['username'];
$error = '';
$comments = [];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    exit('Method not allowed.');
}

$id_input = $method === 'POST'
    ? ($_POST['post_id'] ?? null)
    : ($_GET['post_id'] ?? null);

$post_id = filter_var(
    $id_input,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($post_id === false || $post_id === null) {
    http_response_code(400);
    exit('Invalid post ID.');
}

if (empty($_SESSION['comments_csrf'])) {
    $_SESSION['comments_csrf'] =
        bin2hex(random_bytes(32));
}

try {
    // Verify that the requested post exists.
    $stmt = $mysqli->prepare(
        'SELECT username, content
         FROM posts
         WHERE post_id = ?
         LIMIT 1'
    );

    $stmt->bind_param('i', $post_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows !== 1) {
        $stmt->close();
        http_response_code(404);
        exit('Post not found.');
    }

    $stmt->bind_result($post_author, $post_content);
    $stmt->fetch();
    $stmt->close();

    // Handle new comments.
    if ($method === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        $content = $_POST['content'] ?? null;

        if (
            !is_string($token) ||
            !hash_equals(
                $_SESSION['comments_csrf'],
                $token
            )
        ) {
            http_response_code(403);
            exit('Invalid security token.');
        }

        if (!is_string($content)) {
            $error = 'Invalid comment.';
        } else {
            $content = trim($content);

            if (
                $content === '' ||
                strlen($content) > 2000
            ) {
                $error = 'Enter 1 to 2000 bytes.';
            } else {
                $stmt = $mysqli->prepare(
                    'INSERT INTO comments
                     (post_id, username, content)
                     VALUES (?, ?, ?)'
                );

                $stmt->bind_param(
                    'iss',
                    $post_id,
                    $username,
                    $content
                );

                $stmt->execute();
                $stmt->close();

                header(
                    'Location: comments.php?post_id='
                    . $post_id,
                    true,
                    303
                );
                exit;
            }
        }
    }

    // Display comments for this post.
    $stmt = $mysqli->prepare(
        'SELECT comment_id, username,
                content, created_at
         FROM comments
         WHERE post_id = ?
         ORDER BY created_at ASC,
                  comment_id ASC
         LIMIT 100'
    );

    $stmt->bind_param('i', $post_id);
    $stmt->execute();

    $stmt->bind_result(
        $comment_id,
        $author,
        $comment_content,
        $created_at
    );

    while ($stmt->fetch()) {
        $comments[] = [
            'id' => $comment_id,
            'author' => $author,
            'content' => $comment_content,
            'created_at' => $created_at
        ];
    }

    $stmt->close();

} catch (mysqli_sql_exception $e) {
    error_log(
        'Comments operation failed: '
        . $e->getCode()
    );

    http_response_code(500);
    exit('Unable to process comments.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Team 6 - Comments</title>
</head>
<body>

<h1>SecAD-miniFacebook</h1>
<h2>By TEAM 6</h2>

<p>
    Logged in as:
    <?php echo comment_escape($username); ?>
</p>

<h2>Post by <?php
    echo comment_escape($post_author);
?></h2>

<p><?php
    echo nl2br(comment_escape($post_content));
?></p>

<hr>

<h2>Add a Comment</h2>

<?php if ($error !== ''): ?>
    <p><?php echo comment_escape($error); ?></p>
<?php endif; ?>

<form method="POST" action="comments.php">

    <input
        type="hidden"
        name="post_id"
        value="<?php echo (int)$post_id; ?>"
    >

    <input
        type="hidden"
        name="csrf_token"
        value="<?php
            echo comment_escape(
                $_SESSION['comments_csrf']
            );
        ?>"
    >

    <textarea
        name="content"
        rows="4"
        cols="50"
        maxlength="2000"
        required
    ></textarea>

    <br>

    <button type="submit">
        Add Comment
    </button>
</form>

<h2>Comments</h2>

<?php if (empty($comments)): ?>

    <p>No comments yet.</p>

<?php else: ?>

    <?php foreach ($comments as $comment): ?>

        <article>
            <strong><?php
                echo comment_escape(
                    $comment['author']
                );
            ?></strong>

            <p><?php
                echo nl2br(
                    comment_escape(
                        $comment['content']
                    )
                );
            ?></p>

            <small><?php
                echo comment_escape(
                    $comment['created_at']
                );
            ?></small>
        </article>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>

<p><a href="posts.php">Back to Posts</a></p>

</body>
</html>

```

## src/db.php

```php
<?php
    // SecAD-miniFacebook: database connection and database functions

    // Defense in depth: credentials in a separate file outside the web root
    // Ensure you have setup this file or adjust the path accordingly
    require_once '/var/www/db_config.php';

    // Robust: make every mysqli failure throw an exception
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Global database connection, opened once
    try {
        $mysqli = new mysqli(DB_HOST, DB_TEAM_USER, DB_TEAM_PASS, TEAM_DB_NAME);
    } catch (mysqli_sql_exception $e) {
        error_log("Database connection failed: " . $e->getMessage());  // details to server log only
        http_response_code(500);
        exit("Service unavailable"); // nothing sensitive to the user
    }

    function securechecklogin($username, $password) {
        global $mysqli;
        // Defensive: validate type, format, and length before use
        if (!is_string($username) ||
            !preg_match('/^[A-Za-z0-9_.-@]{6,50}$/', $username)) { // min 6, max 50 chars, only accept A-Za-z0-9_.-@
            error_log("Login rejected: invalid username format");  // never log the raw input
            return FALSE;
        }
        if (!is_string($password) || $password === '' || strlen($password) > 100) {
            error_log("Login rejected: invalid password input");   // never log passwords
            return FALSE;
        }

        // Robust: handle failures and fail closed
        try {
            // Note: password is no longer part of the WHERE clause -- password_hash() salts
            // each row differently, so the comparison must happen in PHP via password_verify().
            $prepared_sql = "SELECT username, password, is_superuser FROM users WHERE username=?";
            $stmt = $mysqli->prepare($prepared_sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows != 1) {
                $stmt->close();
                error_log("Login failed: wrong credentials for '$username'");  // safe: already validated
                return FALSE;
            }
            $stmt->bind_result($db_username, $db_password_hash, $db_is_superuser);
            $stmt->fetch();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("securechecklogin failed: " . $e->getMessage());
            return FALSE;
        }

        // Defense in depth: verify the returned row matches, then verify the password.
        // password_verify() is timing-safe internally, so no extra hash_equals() is needed.
        if ($db_username !== $username || !password_verify($password, $db_password_hash)) {
            error_log("SECURITY ALERT: login failed for '$username'");
            return FALSE;
        }

        // Defense in depth: fresh session ID on every login (prevents session fixation)
        session_regenerate_id(true);
        $_SESSION['logged']       = TRUE;
        $_SESSION['username']     = $db_username;
        $_SESSION['is_superuser'] = (bool) $db_is_superuser;
        $_SESSION['user_agent']   = $_SERVER['HTTP_USER_AGENT'] ?? '';

        return TRUE;
    }

    function changepassword($username, $newpassword) {
        global $mysqli;

        if (!is_string($newpassword) || strlen($newpassword) < 6 || strlen($newpassword) > 100) {
            error_log("Password change rejected: invalid new password length for '$username'");
            return FALSE;
        }

        // Use PHP's password_hash() (bcrypt by default) instead of md5()
        $hashed = password_hash($newpassword, PASSWORD_DEFAULT);

        try {
            $prepared_sql = "UPDATE users SET password = ? WHERE username = ?";
            $stmt = $mysqli->prepare($prepared_sql);
            $stmt->bind_param("ss", $hashed, $username);
            $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("changepassword failed: " . $e->getMessage());
            return FALSE;
        }

        return TRUE;
    }

    // Re-authentication before a password change (Sprint 1, Harshith Kusumanchi).
    // Unlike securechecklogin(), this does NOT touch the session.
    function verifycurrentpassword($username, $password) {
        global $mysqli;
        if (!is_string($username) || !is_string($password) || $password === '' || strlen($password) > 100) {
            return FALSE;
        }
        try {
            $prepared_sql = "SELECT password FROM users WHERE username = ?";
            $stmt = $mysqli->prepare($prepared_sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows != 1) {
                $stmt->close();
                return FALSE;
            }
            $stmt->bind_result($db_password_hash);
            $stmt->fetch();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("verifycurrentpassword failed: " . $e->getMessage());
            return FALSE;
        }
        return password_verify($password, $db_password_hash);
    }

```

## src/form.php

```php
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login page - SecAD-miniFacebook</title>
</head>
<body>
      	<h1>A Simple login form, SecAD-miniFacebook</h1>
        <h2>By TEAM 6</h2>
        <h3>Salomey Blessy Singampalli, [singampallis1@udayton.edu]</h3>
        <h3>Asritha Sai Namineni, [naminenia1@udayton.edu]</h3>
        <h3>Harshith Kusumanchi, [kusumanchi1@udayton.edu]</h3>
        
<?php
  //some code here
  echo "Current time: " . date("M-d h:i:sa")
?>
          <form action="index.php" method="POST" class="form login">
                Username:<input type="text" class="text_field" name="username" /> <br>
                Password: <input type="password" class="text_field" name="password" /> <br>
                <button class="button" type="submit">
                  Login
                </button>
          </form>
</body>
</html>

```

## src/index.php

```php
<?php
// SecAD-miniFacebook home page - login handler (Sprint 1, Harshith Kusumanchi)
// All PHP logic runs BEFORE any HTML output, so session_start() can send its cookie
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'db.php';   // database connection and securechecklogin()

if (isset($_SESSION['logged']) && $_SESSION['logged'] === TRUE) {
    // Already logged in: do not ask for username/password again (Lecture 23).
    // session_auth.php re-checks the session and detects hijacking (User-Agent check).
    require_once 'session_auth.php';
    $login_ok = TRUE;
    $username = $_SESSION['username'];
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Defensive: the fields may be missing or not strings
    $username = $_POST['username'] ?? null;
    $password = $_POST['password'] ?? null;
    // Input validation layer: reject empty or malformed input before hitting the database (defense-in-depth)
    if (!is_string($username) || !is_string($password) || $username === '' || $password === ''
        || strlen($username) > 50 || strlen($password) > 100) {
        $login_ok = FALSE;
    } else {
        $login_ok = securechecklogin($username, $password);   // sets the session on success
    }
} else {
    // Not logged in and no login attempt: go to the login form
    header("Location: form.php");
    exit();
}

if (!$login_ok) {
    header("Refresh:0; url=form.php");
    echo "<script>alert('Invalid username/password');</script>";
    die();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SecAD-miniFacebook</title>
</head>
<body>
        <h1>SecAD-miniFacebook Home</h1>
        <h2>By TEAM 6</h2>
        <h3>Salomey Blessy Singampalli, [singampallis1@udayton.edu]</h3>
        <h3>Asritha Sai Namineni, [naminenia1@udayton.edu]</h3>
        <h3>Harshith Kusumanchi, [kusumanchi1@udayton.edu]</h3>

        <!-- Defense in depth: encode output even though the username was validated -->
        <h2>Welcome "<?php echo htmlentities($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>"!</h2>

        <p>
          <a href="posts.php">Posts</a> |
          <a href="changepasswordform.php">Change password</a> |
          <a href="logout.php">Logout</a>
        </p>
</body>
</html>

```

## src/logout.php

```php
<?php
// Logout (Sprint 1, Harshith Kusumanchi): clear the whole session and its cookie (Lecture 23)
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $params['path'],
    'domain'   => $params['domain'],
    'secure'   => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => 'Strict',
]);
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Logged out - SecAD-miniFacebook</title>
</head>
<body>
    <p>You have been logged out.</p>
    <a href="form.php">Login again</a>
</body>
</html>

```

## src/manage_post.php

```php

<?php
// Team 6 - Secure Post Editing and Deletion
// Contributor: Asritha Sai Namineni

session_start();

if (
    ($_SESSION['logged'] ?? false) !== true ||
    empty($_SESSION['username']) ||
    !is_string($_SESSION['username'])
) {
    header('Location: form.php');
    exit;
}

require_once __DIR__ . '/db.php';

$username = $_SESSION['username'];
$error = '';

function escape_post($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    exit('Method not allowed.');
}

$id_input = $method === 'POST'
    ? ($_POST['post_id'] ?? null)
    : ($_GET['id'] ?? null);

$post_id = filter_var(
    $id_input,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($post_id === false) {
    http_response_code(400);
    exit('Invalid post ID.');
}

if (empty($_SESSION['manage_post_csrf'])) {
    $_SESSION['manage_post_csrf'] =
        bin2hex(random_bytes(32));
}

try {
    // Only retrieve posts owned by this user.
    $stmt = $mysqli->prepare(
        'SELECT content FROM posts
         WHERE post_id = ? AND username = ?
         LIMIT 1'
    );

    $stmt->bind_param('is', $post_id, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows !== 1) {
        $stmt->close();
        http_response_code(404);
        exit('Post not found.');
    }

    $stmt->bind_result($content);
    $stmt->fetch();
    $stmt->close();

    if ($method === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        $action = $_POST['action'] ?? null;

        if (
            !is_string($token) ||
            !hash_equals(
                $_SESSION['manage_post_csrf'],
                $token
            )
        ) {
            http_response_code(403);
            exit('Invalid security token.');
        }

        if ($action === 'update') {
            $new_content = $_POST['content'] ?? null;

            if (!is_string($new_content)) {
                $error = 'Invalid content.';
            } else {
                $new_content = trim($new_content);

                if (
                    $new_content === '' ||
                    strlen($new_content) > 5000
                ) {
                    $error = 'Enter 1 to 5000 bytes.';
                } else {
                    // Ownership is checked again in SQL.
                    $stmt = $mysqli->prepare(
                        'UPDATE posts SET content = ?
                         WHERE post_id = ?
                         AND username = ?'
                    );

                    $stmt->bind_param(
                        'sis',
                        $new_content,
                        $post_id,
                        $username
                    );

                    $stmt->execute();
                    $stmt->close();

                    header('Location: posts.php', true, 303);
                    exit;
                }
            }
        } elseif ($action === 'delete') {
            // Users cannot delete other users' posts.
            $stmt = $mysqli->prepare(
                'DELETE FROM posts
                 WHERE post_id = ?
                 AND username = ?'
            );

            $stmt->bind_param(
                'is',
                $post_id,
                $username
            );

            $stmt->execute();
            $stmt->close();

            header('Location: posts.php', true, 303);
            exit;
        } else {
            http_response_code(400);
            exit('Invalid action.');
        }
    }
} catch (mysqli_sql_exception $e) {
    error_log(
        'Post management failed: ' . $e->getCode()
    );
    http_response_code(500);
    exit('Unable to process post.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Team 6 - Manage Post</title>
</head>
<body>

<h1>SecAD-miniFacebook</h1>
<h2>Edit or Delete Your Post</h2>

<p>
    Logged in as:
    <?php echo escape_post($username); ?>
</p>

<?php if ($error !== ''): ?>
    <p><?php echo escape_post($error); ?></p>
<?php endif; ?>

<h3>Edit Post</h3>

<form method="POST" action="manage_post.php">

    <input type="hidden"
           name="post_id"
           value="<?php echo (int)$post_id; ?>">

    <input type="hidden"
           name="csrf_token"
           value="<?php
               echo escape_post(
                   $_SESSION['manage_post_csrf']
               );
           ?>">

    <input type="hidden"
           name="action"
           value="update">

    <textarea name="content"
              rows="5"
              cols="50"
              maxlength="5000"
              required><?php
        echo escape_post($content);
    ?></textarea>

    <br>
    <button type="submit">Save Changes</button>
</form>

<h3>Delete Post</h3>

<form method="POST" action="manage_post.php">

    <input type="hidden"
           name="post_id"
           value="<?php echo (int)$post_id; ?>">

    <input type="hidden"
           name="csrf_token"
           value="<?php
               echo escape_post(
                   $_SESSION['manage_post_csrf']
               );
           ?>">

    <input type="hidden"
           name="action"
           value="delete">

    <button type="submit">Delete My Post</button>
</form>

<p><a href="posts.php">Back to Posts</a></p>

</body>
</html>

```

## src/posts.php

```php

<?php
// Team 6 - miniFacebook
// Create and View Posts
// Contributor: Asritha Sai Namineni

session_start();

if (
    !isset($_SESSION['logged'], $_SESSION['username']) ||
    $_SESSION['logged'] !== true ||
    !is_string($_SESSION['username']) ||
    $_SESSION['username'] === ''
) {
    header('Location: form.php');
    exit;
}

require_once __DIR__ . '/db.php';

$username = $_SESSION['username'];
$error = '';
$posts = [];

function post_escape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Create a CSRF token for the form.
if (empty($_SESSION['posts_csrf'])) {
    $_SESSION['posts_csrf'] =
        bin2hex(random_bytes(32));
}

// Handle creating a post.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $content = $_POST['content'] ?? null;

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['posts_csrf'], $token)
    ) {
        http_response_code(403);
        exit('Invalid request.');
    }

    if (!is_string($content)) {
        $error = 'Invalid post content.';
    } else {
        $content = trim($content);

        if ($content === '' || strlen($content) > 5000) {
            $error = 'Post must contain 1 to 5000 bytes.';
        } else {
            try {
                $stmt = $mysqli->prepare(
                    'INSERT INTO posts (username, content)
                     VALUES (?, ?)'
                );

                $stmt->bind_param(
                    'ss',
                    $username,
                    $content
                );

                $stmt->execute();
                $stmt->close();

                header('Location: posts.php', true, 303);
                exit;
            } catch (mysqli_sql_exception $e) {
                error_log(
                    'Post creation failed: ' . $e->getCode()
                );
                $error = 'Unable to create post.';
            }
        }
    }
}

// Display the latest 50 posts.
try {
    $stmt = $mysqli->prepare(
        'SELECT post_id, username, content, created_at
         FROM posts
         ORDER BY created_at DESC, post_id DESC
         LIMIT 50'
    );

    $stmt->execute();

    $stmt->bind_result(
        $post_id,
        $author,
        $post_content,
        $created_at
    );

    while ($stmt->fetch()) {
        $posts[] = [
            'id' => $post_id,
            'author' => $author,
            'content' => $post_content,
            'created_at' => $created_at
        ];
    }

    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Post retrieval failed: ' . $e->getCode());
    http_response_code(500);
    exit('Unable to load posts.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Team 6 - miniFacebook Posts</title>
</head>
<body>

<h1>SecAD-miniFacebook</h1>
<h2>By TEAM 6</h2>

<p>
    Welcome,
    <?php echo post_escape($username); ?>!
</p>

<h2>Create a Post</h2>

<?php if ($error !== ''): ?>
    <p><?php echo post_escape($error); ?></p>
<?php endif; ?>

<form method="POST" action="posts.php">

    <textarea
        name="content"
        rows="5"
        cols="50"
        maxlength="5000"
        required
    ></textarea>

    <input
        type="hidden"
        name="csrf_token"
        value="<?php
            echo post_escape($_SESSION['posts_csrf']);
        ?>"
    >

    <br>
    <button type="submit">Create Post</button>

</form>

<h2>Recent Posts</h2>

<?php if (empty($posts)): ?>

    <p>No posts available yet.</p>

<?php else: ?>

    <?php foreach ($posts as $post): ?>

        <article>
            <h3>
                <?php echo post_escape($post['author']); ?>
            </h3>

            <p>
                <?php
                echo nl2br(
                    post_escape($post['content'])
                );
                ?>
            </p>

            <small>
                <?php
                echo post_escape($post['created_at']);
                ?>
            </small>
       <p>
    <a href="comments.php?post_id=<?php echo (int)$post['id']; ?>">
        View / Add Comments
    </a>
</p>

<?php if ($post['author'] === $username): ?>
    <p>
        <a href="manage_post.php?id=<?php echo (int)$post['id']; ?>">
            Edit / Delete My Post
        </a>
    </p>
<?php endif; ?>
        </article>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>

```

## src/registrationform.php

```php
<?php
session_start();

if (empty($_SESSION['registration_token'])) {
    $_SESSION['registration_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Team 6 miniFacebook</title>
</head>
<body>
    <h1>Register for SecAD-miniFacebook</h1>
    <h2>By TEAM 6</h2>

    <form action="addnewuser.php" method="POST">
        <input type="hidden" name="csrf_token"
               value="<?php echo htmlentities(
                   $_SESSION['registration_token'],
                   ENT_QUOTES,
                   'UTF-8'
               ); ?>">

        <p>
            <label for="username">Username:</label>
            <input id="username" name="username" type="text"
                   minlength="6" maxlength="50"
                   pattern="[A-Za-z0-9_.@\-]{6,50}"
                   autocomplete="username" required>
        </p>
        <p>Use 6–50 letters, numbers, dots, underscores, @ or hyphens.</p>

        <p>
            <label for="display_name">Full name:</label>
            <input id="display_name" name="display_name"
                   type="text" maxlength="100"
                   autocomplete="name" required>
        </p>

        <p>
            <label for="email">Email:</label>
            <input id="email" name="email" type="email"
                   maxlength="255" autocomplete="email" required>
        </p>

        <p>
            <label for="password">Password:</label>
            <input id="password" name="password" type="password"
                   minlength="8" maxlength="100"
                   autocomplete="new-password" required>
        </p>

        <p>
            <label for="repassword">Confirm password:</label>
            <input id="repassword" name="repassword" type="password"
                   minlength="8" maxlength="100"
                   autocomplete="new-password" required>
        </p>

        <button type="submit">Sign Up</button>
    </form>

    <p><a href="form.php">Back to login</a></p>
</body>
</html>
```

## src/session_auth.php

```php
<?php
// Shared guard: require a logged-in session before continuing.
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== TRUE) {
    echo "<script>alert('Please log in first.');</script>";
    header("Refresh:0; url=form.php");
    die();
}

// Defense in depth: session hijacking prevention.
// If the User-Agent changes mid-session, the session cookie may have been
// stolen and replayed from a different browser/device -- force re-login.
if (!isset($_SESSION['user_agent']) ||
    $_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? '')) {
    session_unset();
    session_destroy();
    echo "<script>alert('Session invalid. Please log in again.');</script>";
    header("Refresh:0; url=form.php");
    die();
}
```

## src/superuser.php

```php
<?php
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'session_auth.php';
require_once 'db.php';

if (!isset($_SESSION['is_superuser']) || $_SESSION['is_superuser'] !== TRUE) {
    echo "<script>alert('Access denied: superusers only.');</script>";
    header("Refresh:0; url=index.php");
    die();
}

global $mysqli;
$users = [];
try {
    $result = $mysqli->query("SELECT username, is_superuser FROM users ORDER BY username");
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
} catch (mysqli_sql_exception $e) {
    error_log("superuser.php: failed to list users: " . $e->getMessage());
    die("Service unavailable");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Superuser - SecAD-miniFacebook</title>
</head>
<body>
    <h1>Registered Users</h1>
    <table border="1">
        <tr><th>Username</th><th>Role</th></tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?php echo htmlentities($u['username']); ?></td>
            <td><?php echo $u['is_superuser'] ? 'Superuser' : 'Regular user'; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
```
