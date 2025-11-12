<?php
echo "<h1>🎬 Лабораторная работа №6</h1>";

echo "<h3>📋 Система управления фильмами</h3>";

$movies = [
    ["title" => "Крестный отец", "year" => 1972, "rating" => 9.2, "genre" => "криминал"],
    ["title" => "Побег из Шоушенка", "year" => 1994, "rating" => 9.3, "genre" => "драма"],
    ["title" => "Темный рыцарь", "year" => 2008, "rating" => 9.0, "genre" => "боевик"],
    ["title" => "Форрест Гамп", "year" => 1994, "rating" => 8.8, "genre" => "драма"],
    ["title" => "Матрица", "year" => 1999, "rating" => 8.7, "genre" => "фантастика"]
];

foreach ($movies as $movie) {
    echo "<div style='border:1px solid #4CAF50; padding:10px; margin:10px; border-radius:5px;'>";
    echo "<h4>🎬 " . $movie["title"] . " (" . $movie["year"] . ")</h4>";
    echo "<p>🏷️ Жанр: " . $movie["genre"] . "</p>";
    echo "<p>⭐ Рейтинг: " . $movie["rating"] . "/10</p>";
    echo "</div>";
}
