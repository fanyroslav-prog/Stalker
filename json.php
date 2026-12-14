<?php
header('Content-Type: application/json; charset=utf-8');
$surveyDir = __DIR__ . '/../survey';
$surveys = [];

if (is_dir($surveyDir)) {
    foreach (glob($surveyDir . '/*.json') as $file) {
        $item = json_decode(file_get_contents($file), true);
        if ($item) {
            $surveys[] = [
                'submitted_at' => $item['submitted_at'] ?? '',
                'name' => $item['name'] ?? '',
                'email' => $item['email'] ?? '',
                'location' => $item['location'] ?? '',
                'mutant' => $item['mutant'] ?? '',
                'faction' => $item['faction'] ?? '',
                'rating' => $item['rating'] ?? '',
                'comment' => $item['comment'] ?? ''
            ];
        }
    }
}

echo json_encode($surveys, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
