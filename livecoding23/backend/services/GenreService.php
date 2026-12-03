<?php

require_once dirname(__DIR__) . '/services/BaseService.php';
require_once dirname(__DIR__) . '/models/Genre.php';

class GenreService extends BaseService
{
    private Genre $genre;

    public function __construct()
    {
        $this->genre = new Genre();
    }

    public function listerGenres(): array
    {
        return $this->getAll();
    }

    public function getAll(): array
    {
        $genres = $this->genre->afficherTous();

        $result = [];

        foreach ($genres as $genre) {
            $result[] = [
                'id' => $genre['id'],
                'nom' => $genre['nom'],
                'auteur' => $genre['auteur']
            ];
            
        }

        return $result;
    }

    public function ajouterGenre(array $input): array
    {
        $nom = trim($input['nom'] ?? '');
        $auteur = trim($input['auteur'] ?? '');

        if (empty($nom) || empty($auteur)) {
            throw new InvalidArgumentException("Tous les champs sont obligatoires");
        }

        $this->validateNomLength($nom);
        $this->genre->ajouter($nom, $auteur);

        return [
            'success' => true,
            'message' => 'Genre ajouté avec succès'
        ];
    }
}
