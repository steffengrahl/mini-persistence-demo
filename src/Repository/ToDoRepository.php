<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\ToDo;
use DateTimeImmutable;
use DateMalformedStringException;
use InvalidArgumentException;
use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;
use PDO;

final class ToDoRepository extends BaseRepository
{
    protected string $tableName = 'todos';

    public function __construct(private readonly PDO $connection)
    {
        parent::__construct($connection, ToDo::class);
    }

    /** @throws DateMalformedStringException */
    protected function insert(EntityInterface $entity): void
    {
        $todo = $this->requireTodo($entity);
        $statement = $this->connection->prepare('INSERT INTO todos (title, description, done, created_at, updated_at) VALUES (:title, :description, :done, :created_at, :updated_at)');
        $statement->execute($this->parameters($todo));
        $todo->setId((int) $this->connection->lastInsertId());
    }

    /** @throws DateMalformedStringException */
    protected function update(EntityInterface $entity): void
    {
        $todo = $this->requireTodo($entity);
        $todo->setUpdatedAt(new DateTimeImmutable());
        $statement = $this->connection->prepare('UPDATE todos SET title = :title, description = :description, done = :done, created_at = :created_at, updated_at = :updated_at WHERE id = :id');
        $statement->execute($this->parameters($todo) + ['id' => $todo->getId()]);
    }

    public function delete(int $id): void
    {
        $statement = $this->connection->prepare('DELETE FROM todos WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    /** @throws DateMalformedStringException */
    private function parameters(ToDo $todo): array
    {
        return [
            'title' => $todo->getTitle(),
            'description' => $todo->getDescription(),
            'done' => (int) $todo->isDone(),
            'created_at' => $todo->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at' => $todo->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }

    private function requireTodo(EntityInterface $entity): ToDo
    {
        if (!$entity instanceof ToDo) {
            throw new InvalidArgumentException('Expected a ToDo entity.');
        }

        return $entity;
    }
}
