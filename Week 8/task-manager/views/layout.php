<?php

declare(strict_types=1);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager</title>
    <style>
        body { max-width: 960px; margin: 2rem auto; padding: 0 1rem; font-family: system-ui, sans-serif; }
        nav { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
        form { display: grid; gap: .75rem; max-width: 420px; margin-bottom: 1.5rem; }
        input, select, button { padding: .55rem; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: .55rem; text-align: left; }
        .flash { border: 1px solid #7a7; background: #efe; padding: .75rem; }
    </style>
</head>
<body>
<?php if (isset($_SESSION['user_id'])): ?>
    <nav>
        <a href="/tasks">Tasks</a>
        <a href="/projects">Projects</a>
        <a href="/categories">Categories</a>
        <span><?= htmlspecialchars((string) $_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></span>
        <a href="/logout">Logout</a>
    </nav>
<?php endif ?>

<?php if ($flash): ?>
    <p class="flash"><?= htmlspecialchars((string) $flash, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif ?>

<?php
switch ($page) {
    case 'login':
        echo '<h1>Login</h1><form method="post" action="/login">';
        echo '<label>Email <input type="email" name="email" required></label>';
        echo '<label>Password <input type="password" name="password" required></label>';
        echo '<button type="submit">Login</button></form>';
        echo '<p><a href="/register">Create an account</a></p>';
        break;

    case 'register':
        echo '<h1>Register</h1><form method="post" action="/register">';
        echo '<label>Name <input type="text" name="name" required></label>';
        echo '<label>Email <input type="email" name="email" required></label>';
        echo '<label>Password <input type="password" name="password" minlength="8" required></label>';
        echo '<button type="submit">Register</button></form>';
        echo '<p><a href="/login">Already registered?</a></p>';
        break;

    case 'tasks':
        echo '<h1>Tasks</h1>';
        echo '<form method="get" action="/tasks"><label>Status ';
        echo '<select name="status" onchange="this.form.submit()">';
        foreach (['all', 'pending', 'in_progress', 'completed'] as $option) {
            $selected = $status === $option ? ' selected' : '';
            echo "<option value=\"{$option}\"{$selected}>{$option}</option>";
        }
        echo '</select></label></form>';

        echo '<h2>Create task</h2><form method="post" action="/tasks" enctype="multipart/form-data">';
        echo '<label>Title <input type="text" name="title" required></label>';
        echo '<label>Status <select name="status"><option value="pending">Pending</option><option value="in_progress">In progress</option><option value="completed">Completed</option></select></label>';
        echo '<label>Due date <input type="datetime-local" name="due_date"></label>';
        echo '<label>Attachment <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf"></label>';
        echo '<button type="submit">Create task</button></form>';

        echo '<table><thead><tr><th>Title</th><th>Status</th><th>Due</th><th>Attachment</th><th>Update</th></tr></thead><tbody>';
        foreach ($tasks as $task) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars((string) $task['title'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars((string) $task['status'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars((string) ($task['due_date'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>';
            if (!empty($task['attachment'])) {
                $attachment = htmlspecialchars((string) $task['attachment'], ENT_QUOTES, 'UTF-8');
                echo "<a href=\"/uploads/{$attachment}\" target=\"_blank\">View</a>";
            }
            echo '</td><td><form method="post" action="/tasks/status"><input type="hidden" name="task_id" value="' . (int) $task['id'] . '">';
            echo '<select name="status">';
            foreach (['pending', 'in_progress', 'completed'] as $option) {
                $selected = $task['status'] === $option ? ' selected' : '';
                echo "<option value=\"{$option}\"{$selected}>{$option}</option>";
            }
            echo '</select><button type="submit">Save</button></form></td></tr>';
        }
        echo '</tbody></table>';
        break;

    case 'projects':
        echo '<h1>Projects</h1><form method="post" action="/projects">';
        echo '<label>Title <input type="text" name="title" required></label>';
        echo '<label>Category <select name="category_id"><option value="">None</option>';
        foreach ($categories as $category) {
            echo '<option value="' . (int) $category['id'] . '">' . htmlspecialchars((string) $category['name'], ENT_QUOTES, 'UTF-8') . '</option>';
        }
        echo '</select></label><button type="submit">Create project</button></form><ul>';
        foreach ($projects as $project) {
            echo '<li>' . htmlspecialchars((string) $project['title'], ENT_QUOTES, 'UTF-8');
            if ($project['category_name']) {
                echo ' (' . htmlspecialchars((string) $project['category_name'], ENT_QUOTES, 'UTF-8') . ')';
            }
            echo '</li>';
        }
        echo '</ul>';
        break;

    case 'categories':
        echo '<h1>Categories</h1><form method="post" action="/categories">';
        echo '<label>Name <input type="text" name="name" required></label>';
        echo '<button type="submit">Create category</button></form><ul>';
        foreach ($categories as $category) {
            echo '<li>' . htmlspecialchars((string) $category['name'], ENT_QUOTES, 'UTF-8') . '</li>';
        }
        echo '</ul>';
        break;

    case '404':
        echo '<h1>404 - Page Not Found</h1><p><a href="/">Go home</a></p>';
        break;
}
?>
</body>
</html>
