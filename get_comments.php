<?php
$file = __DIR__ . '/../data/comments.txt';
$comments = [];
if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = explode(": ", $line, 2);
        if (count($parts) === 2) {
            $comments[] = ["name" => $parts[0], "comment" => $parts[1]];
        }
    }
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($comments, JSON_UNESCAPED_UNICODE);
?>
