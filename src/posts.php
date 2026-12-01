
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
