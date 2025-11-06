<?php
$videos = [
    1 => ["titulo" => "Trailer AC Origins", "id" => "2DnxjpdJi5E"],
    2 => ["titulo" => "Trailer AC Valhalla", "id" => "1Z7mIKGzowQ"],
    3 => ["titulo" => "Trailer AC Shadows", "id" => "vovkzbtYBC8"]
];

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (isset($videos[$id])) {
    $video = $videos[$id];
    echo "<strong>Título:</strong> " . htmlspecialchars($video['titulo']) . "<br><br>";
    echo "<iframe width='560' height='315' src='https://www.youtube.com/embed/" . htmlspecialchars($video['id']) . "' frameborder='0' allowfullscreen></iframe>";
} else {
    echo "No se encontró un video con ese ID.";
}
