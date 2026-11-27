<h1>Tasks</h1>

<?php if (!empty($flash)): ?>
    <p role="status"><?= htmlspecialchars((string) $flash, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif ?>

<form method="post" action="/tasks">
    <label>
        Task title
        <input type="text" name="title">
    </label>
    <button type="submit">Create task</button>
</form>
