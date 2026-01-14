<?php
require_once 'config.php';

// Disable FK checks to allow truncate
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE books");
$pdo->exec("TRUNCATE TABLE transactions"); // Clear transactions too to avoid orphans if we really want a fresh start, or just keep books
$pdo->exec("TRUNCATE TABLE borrows");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

$categories = ['fiction', 'science', 'fantasy', 'history', 'education', 'comic'];
$titles = [
    "The Silent Echo",
    "Nebula's Edge",
    "Knights of Valor",
    "The Roman Empire",
    "Advanced Calculus",
    "Hero's Journey",
    "Whispers in the Dark",
    "Quantum Realm",
    "Dragon's Keep",
    "World War II",
    "Physics 101",
    "Funny Bones",
    "The Last Star",
    "Cyberpunk Dreams",
    "Magic Wand",
    "Ancient Greece",
    "Biology Basics",
    "Laugh Out Loud",
    "Mystery of the Manor",
    "Space Odyssey",
    "Elven Forest",
    "The Cold War",
    "Chemistry Lab",
    "Jokes 101",
    "Shadow Hunter",
    "Mars Colonization",
    "Orc Wars",
    "Industrial Revolution",
    "Math Genius",
    "Comic Strip"
];
$authors = [
    "A. Smith",
    "B. Johnson",
    "C. Williams",
    "D. Brown",
    "E. Jones",
    "F. Garcia",
    "G. Miller",
    "H. Davis",
    "I. Rodriguez",
    "J. Martinez",
    "K. Hernandez",
    "L. Lopez",
    "M. Gonzalez",
    "N. Wilson",
    "O. Anderson",
    "P. Thomas",
    "Q. Taylor",
    "R. Moore",
    "S. Jackson",
    "T. Martin",
    "U. Lee",
    "V. Perez",
    "W. Thompson",
    "X. White",
    "Y. Harris",
    "Z. Sanchez",
    "A. Clark",
    "B. Ramirez",
    "C. Lewis",
    "D. Robinson"
];

$sql = "INSERT INTO books (title, author, category, price, stock, icon, image, description) VALUES (:title, :author, :category, :price, :stock, :icon, :image, :description)";
$stmt = $pdo->prepare($sql);

$seed = 12345; // Fixed seed for reproducible random images if needed, but we used loop index
$count = 0;

foreach ($titles as $index => $title) {
    shuffle($categories);
    $category = $categories[0];

    // Picsum seed based on index to ensure different images
    $imageUrl = "https://picsum.photos/seed/" . ($index + 100) . "/300/400";

    $params = [
        ':title' => $title,
        ':author' => $authors[$index],
        ':category' => $category,
        ':price' => rand(10, 50) + 0.99,
        ':stock' => rand(1, 10),
        ':icon' => 'fa-book', // Fallback icon
        ':image' => $imageUrl,
        ':description' => "An amazing $category book that takes you on a journey through $title. Written by the renowned {$authors[$index]}."
    ];

    if ($stmt->execute($params)) {
        $count++;
    }
}

sendResponse(true, "Successfully populated $count books.");
?>