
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
