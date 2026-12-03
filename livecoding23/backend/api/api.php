<?php

require_once dirname(__DIR__) . '/controllers/genreController.php';

$controller = new GenreController();
$controller->handleRequest();