<?php
$file = __DIR__ . '/../data/comments.txt';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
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
    $name = trim(str_replace(["\r", "\n"], " ", $_POST["name"] ?? ""));
    $commentText = trim(str_replace(["\r", "\n"], " ", $_POST["comment"] ?? ""));
    if ($name !== "" && $commentText !== "") {
        $comments[] = ["name" => $name, "comment" => $commentText];
        $fileContent = "";
        foreach ($comments as $item) {
            $fileContent .= "{$item['name']}: {$item['comment']}\n";
        }
        file_put_contents($file, $fileContent);
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($comments, JSON_UNESCAPED_UNICODE);
    exit;
}
?>
