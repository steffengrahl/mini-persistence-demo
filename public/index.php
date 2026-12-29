<?php

declare(strict_types=1);

use App\Entity\ToDo;
use App\Repository\ToDoRepository;

require __DIR__ . '/../vendor/autoload.php';
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$repository = new ToDoRepository(require __DIR__ . '/../config/database.php');
$error = '';
$title = '';
$description = '';
$editing = null;
$bufferLevel = ob_get_level();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            http_response_code(403);
            exit('Ungültige Anfrage.');
        }

        $action = $_POST['action'] ?? '';
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $todo = $id ? $repository->find($id) : null;

        if ($action === 'save' && (!isset($_POST['id']) || $todo instanceof ToDo)) {
            $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
            $description = is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '';
            $titleLength = preg_match_all('/./us', $title);
            if ($title === '' || $titleLength === false || $titleLength > 255 || !preg_match('//u', $description) || strlen($description) > 65535) {
                $error = 'Bitte einen Titel mit höchstens 255 Zeichen und eine kürzere Beschreibung eingeben.';
                $editing = $todo;
                http_response_code(422);
            } else {
                $todo ??= new ToDo();
                $todo->setTitle($title);
                $todo->setDescription($description === '' ? null : $description);
                $repository->save($todo);
            }
        } elseif ($todo instanceof ToDo && $action === 'toggle') {
            $todo->setDone(!$todo->isDone());
            $repository->save($todo);
        } elseif ($todo instanceof ToDo && $action === 'delete') {
            $repository->delete($id);
        } else {
            http_response_code(404);
            exit('Aufgabe nicht gefunden.');
        }

        if ($error === '') {
            header('Location: /', true, 303);
            exit;
        }
    } elseif (isset($_GET['edit'])) {
        $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $editing = $id ? $repository->find($id) : null;
        if (!$editing instanceof ToDo) {
            http_response_code(404);
            exit('Aufgabe nicht gefunden.');
        }
        $title = $editing->getTitle();
        $description = $editing->getDescription() ?? '';
    }

    $todos = $repository->findBy([], ['created_at' => 'DESC', 'id' => 'DESC']);
    ob_start();
    require __DIR__ . '/../src/View/todos.php';
    ob_end_flush();
} catch (DateMalformedStringException $exception) {
    while (ob_get_level() > $bufferLevel) {
        ob_end_clean();
    }
    error_log('Ungültiges Aufgaben-Datum: ' . $exception->getMessage());
    http_response_code(500);
    exit('Die Aufgaben konnten wegen eines ungültigen Datums nicht verarbeitet werden.');
}