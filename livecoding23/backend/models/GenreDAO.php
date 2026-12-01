<?php

require_once dirname(__DIR__) . '/config/Database.php';

class GenreDAO
{
    protected ?PDO $db = null;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db;
    }

    protected function getDB(): PDO
    {
        if ($this->db === null) {
            $this->db = Database::getConnection();
        }
        return $this->db;
    }

    public function afficherTous(): array
    {
        return $this->getDB()->query("SELECT * FROM genre ORDER BY id ASC")->fetchAll();
    }

    public function ajouter(string $nom, string $auteur): bool
    {
        $stmt = $this->getDB()->prepare("INSERT INTO genre (nom, auteur) VALUES (?, ?)");
        return $stmt->execute([$nom, $auteur]);
    }
}
