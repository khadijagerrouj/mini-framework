<?php

require_once __DIR__ . '/GenreDAO.php';

class Genre extends GenreDAO
{
    private ?int $id;
    private string $nom;
    private string $auteur;

    public function __construct(?int $id = null, string $nom = '', string $auteur = '')
    {
        parent::__construct();
        $this->id = $id;
        $this->nom = $nom;
        $this->auteur = $auteur;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }
}
