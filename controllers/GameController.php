<?php
require_once __DIR__ . '/../models/Game.php';

class GameController
{
    private Game $gameModel;
    private array $genres = ['Akcna', 'RPG', 'Strategia', 'Sportova', 'Adventura'];
    private array $platforms = ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'];

    public function __construct()
    {
        $this->gameModel = new Game();
    }

    public function home(): void
    {
        $sort = $_GET['sort'] ?? 'id';
        $direction = $_GET['direction'] ?? 'DESC';
        $games = $this->gameModel->getAll($sort, $direction);
        $pageTitle = 'Domov';
        require __DIR__ . '/../views/home.php';
    }

    public function add(): void
    {
        $pageTitle = 'Pridať hru';
        $genres = $this->genres;
        $platforms = $this->platforms;
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $genre = $_POST['genre'] ?? '';
            $platform = $_POST['platform'] ?? '';
            $rating = (int) ($_POST['rating'] ?? 0);

            $errors = $this->validate($name, $genre, $platform, $rating);

            if (empty($errors)) {
                $this->gameModel->create($name, $genre, $platform, $rating);
                $this->redirect('home');
            }
        }

        require __DIR__ . '/../views/add.php';
    }

    public function edit(): void
    {
        $pageTitle = 'Upraviť hru';
        $genres = $this->genres;
        $platforms = $this->platforms;
        $errors = [];
        $id = (int) ($_GET['id'] ?? 0);
        $game = $this->gameModel->getById($id);

        if (!$game) {
            require __DIR__ . '/../views/not-found.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $genre = $_POST['genre'] ?? '';
            $platform = $_POST['platform'] ?? '';
            $rating = (int) ($_POST['rating'] ?? 0);

            $errors = $this->validate($name, $genre, $platform, $rating);

            if (empty($errors)) {
                $this->gameModel->update($id, $name, $genre, $platform, $rating);
                $this->redirect('home');
            }
        }

        require __DIR__ . '/../views/edit.php';
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->gameModel->delete($id);
        }
        $this->redirect('home');
    }

    public function deleteAll(): void
    {
        $this->gameModel->deleteAll();
        $this->redirect('home');
    }

    public function search(): void
    {
        $pageTitle = 'Hľadať hru';
        $genres = $this->genres;
        $platforms = $this->platforms;
        $results = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $genre = $_POST['genre'] ?? null;
            $platform = $_POST['platform'] ?? null;
            $results = $this->gameModel->search($genre, $platform);
        }

        require __DIR__ . '/../views/search.php';
    }

    public function generate(): void
    {
        $pageTitle = 'Generátor hier';
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $count = (int) ($_POST['count'] ?? 0);
            if ($count < 1 || $count > 1000) {
                $errors[] = 'Zadaj číslo od 1 do 1000.';
            } else {
                $this->gameModel->generate($count);
                $this->redirect('home');
            }
        }

        require __DIR__ . '/../views/generate.php';
    }

    public function stats(): void
    {
        $pageTitle = 'Štatistiky';
        $totalGames = $this->gameModel->countAll();
        $platformStats = $this->gameModel->countByPlatform();
        $genreStats = $this->gameModel->countByGenre();
        $averageRating = $this->gameModel->averageRating();
        $bestRated = $this->gameModel->bestRated();

        require __DIR__ . '/../views/stats.php';
    }

    private function validate(string $name, string $genre, string $platform, int $rating): array
    {
        $errors = [];

        if ($name === '') {
            $errors[] = 'Názov hry je povinný.';
        }
        if (!in_array($genre, $this->genres, true)) {
            $errors[] = 'Vyber platný žáner.';
        }
        if (!in_array($platform, $this->platforms, true)) {
            $errors[] = 'Vyber platnú platformu.';
        }
        if ($rating < 1 || $rating > 10) {
            $errors[] = 'Hodnotenie musí byť od 1 do 10.';
        }

        return $errors;
    }

    private function redirect(string $page): void
    {
        header('Location: index.php?page=' . $page);
        exit;
    }
}
