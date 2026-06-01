<?php
require_once __DIR__ . '/../core/db.php';

class Game
{
    private PDO $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    public function getAll(string $sort = 'id', string $direction = 'DESC'): array
    {
        $allowedSorts = ['id', 'name', 'rating'];
        $allowedDirections = ['ASC', 'DESC'];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }
        if (!in_array(strtoupper($direction), $allowedDirections, true)) {
            $direction = 'DESC';
        }

        $stmt = $this->db->query("SELECT * FROM game ORDER BY $sort $direction");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM game WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $game = $stmt->fetch();
        return $game ?: null;
    }

    public function create(string $name, string $genre, string $platform, int $rating): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO game (name, genre, platform, rating) VALUES (:name, :genre, :platform, :rating)'
        );
        return $stmt->execute([
            'name' => $name,
            'genre' => $genre,
            'platform' => $platform,
            'rating' => $rating,
        ]);
    }

    public function update(int $id, string $name, string $genre, string $platform, int $rating): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE game SET name = :name, genre = :genre, platform = :platform, rating = :rating WHERE id = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'genre' => $genre,
            'platform' => $platform,
            'rating' => $rating,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM game WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function deleteAll(): bool
    {
        return $this->db->exec('DELETE FROM game') !== false;
    }

    public function search(?string $genre, ?string $platform): array
    {
        $conditions = [];
        $params = [];

        if (!empty($genre)) {
            $conditions[] = 'genre = :genre';
            $params['genre'] = $genre;
        }

        if (!empty($platform)) {
            $conditions[] = 'platform = :platform';
            $params['platform'] = $platform;
        }

        if (empty($conditions)) {
            return [];
        }

        $sql = 'SELECT * FROM game WHERE ' . implode(' OR ', $conditions) . ' ORDER BY rating DESC, name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM game')->fetchColumn();
    }

    public function countByPlatform(): array
    {
        return $this->db->query('SELECT platform, COUNT(*) AS total FROM game GROUP BY platform ORDER BY total DESC')->fetchAll();
    }

    public function countByGenre(): array
    {
        return $this->db->query('SELECT genre, COUNT(*) AS total FROM game GROUP BY genre ORDER BY total DESC')->fetchAll();
    }

    public function averageRating(): float
    {
        $average = $this->db->query('SELECT AVG(rating) FROM game')->fetchColumn();
        return $average ? round((float) $average, 2) : 0;
    }

    public function bestRated(): ?array
    {
        $stmt = $this->db->query('SELECT * FROM game ORDER BY rating DESC, name ASC LIMIT 1');
        $game = $stmt->fetch();
        return $game ?: null;
    }

    public function generate(int $count): void
    {
        $names = [
            'Shadow Quest', 'Neon Riders', 'Dragon Kingdom', 'Pixel Arena', 'Galaxy Force',
            'Mystic Valley', 'Turbo League', 'Cyber Storm', 'Dungeon Legacy', 'Rocket Heroes',
            'Frozen Empire', 'Battle Masters', 'Ocean Adventure', 'Street Champions', 'Skyline Tactics'
        ];
        $genres = ['Akcna', 'RPG', 'Strategia', 'Sportova', 'Adventura'];
        $platforms = ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'];

        for ($i = 0; $i < $count; $i++) {
            $randomName = $names[array_rand($names)] . ' ' . rand(1, 99);
            $randomGenre = $genres[array_rand($genres)];
            $randomPlatform = $platforms[array_rand($platforms)];
            $randomRating = rand(1, 10);

            $this->create($randomName, $randomGenre, $randomPlatform, $randomRating);
        }
    }
}
