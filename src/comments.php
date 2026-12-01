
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
