<?php
$db = new mysqli(getenv('DB_HOST') ?: 'db', 'root', getenv('DB_PASS') ?: 'rootpass', 'appdb');
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function go($msg) { header('Location: index.php?msg=' . urlencode($msg)); exit; }
$error = '';
$id = (int)($_POST['id'] ?? $_GET['edit'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

if (isset($_POST['delete'])) {
    $db->execute_query('DELETE FROM users WHERE id=?', [(int)$_POST['delete']]);
    go('User deleted');
} elseif (isset($_POST['save'])) {
    if ($name === '') $error = 'Name is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email';
    elseif ($db->execute_query('SELECT id FROM users WHERE email=? AND id<>?', [$email, $id])->num_rows) $error = 'Email already exists';
    elseif ($id) {
        $db->execute_query('UPDATE users SET name=?, email=? WHERE id=?', [$name, $email, $id]);
        go('User updated');
    } else {
        $db->execute_query('INSERT INTO users (name, email) VALUES (?, ?)', [$name, $email]);
        go('User added');
    }
} elseif ($id) {
    $row = $db->execute_query('SELECT * FROM users WHERE id=?', [$id])->fetch_assoc();
    if ($row) { $name = $row['name']; $email = $row['email']; } else { $id = 0; }
}
$q = trim($_GET['q'] ?? '');
$users = $db->execute_query('SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY id', ["%$q%", "%$q%"])->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>User Manager</title>
<style>body{font-family:sans-serif;max-width:700px;margin:30px auto}td,th{border:1px solid #ccc;padding:6px}table{border-collapse:collapse;width:100%}form{margin:10px 0}td form{display:inline;margin:0}</style>
</head>
<body>
<h1>User Manager</h1>
<p id="msg"><?= h($_GET['msg'] ?? '') ?></p>
<p id="error" style="color:red"><?= h($error) ?></p>
<form method="post" action="index.php">
  <input type="hidden" name="id" value="<?= $id ?>">
  <input name="name" placeholder="Name" value="<?= h($name) ?>">
  <input name="email" placeholder="Email" value="<?= h($email) ?>">
  <button id="save" name="save"><?= $id ? 'Update' : 'Add' ?></button>
</form>
<form method="get" action="index.php">
  <input name="q" placeholder="Search" value="<?= h($q) ?>">
  <button id="search">Search</button>
  <a href="index.php">Clear</a>
</form>
<p>Total: <span id="count"><?= count($users) ?></span></p>
<table><tr><th>Name</th><th>Email</th><th>Actions</th></tr>
<?php foreach ($users as $u): ?>
  <tr class="user"><td><?= h($u['name']) ?></td><td><?= h($u['email']) ?></td>
  <td><a href="?edit=<?= $u['id'] ?>">Edit</a>
  <form method="post"><button name="delete" value="<?= $u['id'] ?>">Delete</button></form></td></tr>
<?php endforeach ?>
</table>
</body>
</html>
