<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $postId = filter_input(INPUT_GET, 'post_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($postId === false || $postId === null) {
        http_response_code(400);
        echo json_encode(['error' => 'post_id inválido']);
        exit;
    }

    $stmt = $pdo->prepare(
        'SELECT id, post_id, author, body, created_at
         FROM comments
         WHERE post_id = :post_id
         ORDER BY id DESC'
    );
    $stmt->execute(['post_id' => $postId]);
    $rows = $stmt->fetchAll();

    $comments = array_map(static function (array $row): array {
        return [
            'id'         => (int) $row['id'],
            'post_id'    => (int) $row['post_id'],
            'author'     => htmlspecialchars((string) $row['author'], ENT_QUOTES, 'UTF-8'),
            'body'       => htmlspecialchars((string) $row['body'], ENT_QUOTES, 'UTF-8'),
            'created_at' => $row['created_at'],
        ];
    }, $rows);

    echo json_encode(['comments' => $comments]);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input') ?: '', true);
    $data = is_array($input) ? $input : $_POST;

    $postId = filter_var($data['post_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $author = trim((string) ($data['author'] ?? ''));
    $body   = trim((string) ($data['body'] ?? ''));

    if ($postId === false || $postId === null || $author === '' || $body === '') {
        http_response_code(422);
        echo json_encode(['error' => 'Datos incompletos o inválidos']);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO comments (post_id, author, body) VALUES (:post_id, :author, :body)'
    );
    $stmt->execute([
        'post_id' => $postId,
        'author'  => $author,
        'body'    => $body,
    ]);

    http_response_code(201);
    echo json_encode(['id' => (int) $pdo->lastInsertId(), 'status' => 'created']);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
