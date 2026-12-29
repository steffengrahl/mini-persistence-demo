<?php

declare(strict_types=1);

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo-Liste</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<main>
    <h1>Todo-Liste</h1>
    <section>
        <h2><?= $editing ? 'Aufgabe bearbeiten' : 'Neue Aufgabe' ?></h2>
        <?php if ($error !== ''): ?><p class="error"><?= $escape($error) ?></p><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= $escape($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="save">
            <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing->getId() ?>"><?php endif; ?>
            <label for="title">Titel</label>
            <input id="title" name="title" maxlength="255" required value="<?= $escape($title) ?>">
            <label for="description">Beschreibung</label>
            <textarea id="description" name="description" rows="3"><?= $escape($description) ?></textarea>
            <div class="actions"><button type="submit">Speichern</button><?php if ($editing): ?> <a href="/">Abbrechen</a><?php endif; ?></div>
        </form>
    </section>
    <section>
        <h2>Aufgaben</h2>
        <?php if ($todos === []): ?><p>Es gibt noch keine Aufgaben.</p><?php else: ?>
        <ul class="todos">
            <?php foreach ($todos as $todo): ?>
            <li>
                <article>
                    <div class="todo-header">
                        <h3><?php if ($todo->isDone()): ?><s><?php endif; ?><?= $escape($todo->getTitle()) ?><?php if ($todo->isDone()): ?></s><?php endif; ?></h3>
                        <div class="actions">
                            <a href="/?edit=<?= $todo->getId() ?>">Bearbeiten</a>
                            <form method="post"><input type="hidden" name="csrf" value="<?= $escape($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= $todo->getId() ?>"><input type="hidden" name="action" value="toggle"><button><?= $todo->isDone() ? 'Wieder öffnen' : 'Erledigen' ?></button></form>
                            <form method="post"><input type="hidden" name="csrf" value="<?= $escape($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= $todo->getId() ?>"><input type="hidden" name="action" value="delete"><button>Löschen</button></form>
                        </div>
                    </div>
                    <?php $date = $todo->getUpdatedAt() ?? $todo->getCreatedAt(); ?>
                    <p><?= $todo->isDone() ? 'Erledigt' : 'Offen' ?> · <?= $todo->getUpdatedAt() !== null ? 'Geändert am ' : '' ?><time datetime="<?= $date->format('Y-m-d\TH:i:s') ?>"<?php if ($todo->getUpdatedAt() !== null): ?> title="angelegt am <?= $todo->getCreatedAt()->format('d.m.Y H:i') ?>"<?php endif; ?>><?= $date->format('d.m.Y H:i') ?></time></p>
                    <?php if ($todo->getDescription() !== null): ?><p class="description"><?php if ($todo->isDone()): ?><s><?php endif; ?><?= $escape($todo->getDescription()) ?><?php if ($todo->isDone()): ?></s><?php endif; ?></p><?php endif; ?>
                </article>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </section>
</main>
</body>
</html>