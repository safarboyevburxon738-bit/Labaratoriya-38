<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$users = [
    ['id' => 1, 'name' => 'Ali Valiyev',     'email' => 'ali@mail.com',    'age' => 22],
    ['id' => 2, 'name' => 'Malika Rahimova', 'email' => 'malika@mail.com', 'age' => 25],
    ['id' => 3, 'name' => 'Sardor Karimov',  'email' => 'sardor@mail.com', 'age' => 19],
];

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($method === 'GET') {
    if ($id !== null) {
        $found = array_values(array_filter($users, fn($u) => $u['id'] === $id));
        if ($found) {
            echo json_encode(['success' => true, 'data' => $found[0]]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => "ID=$id topilmadi"]);
        }
    } else {
        echo json_encode(['success' => true, 'count' => count($users), 'data' => $users]);
    }

} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || empty($input['name']) || empty($input['email'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'name va email majburiy']);
    } else {
        $newId = max(array_column($users, 'id')) + 1;
        $newUser = [
            'id'    => $newId,
            'name'  => htmlspecialchars($input['name']),
            'email' => htmlspecialchars($input['email']),
            'age'   => (int)($input['age'] ?? 0),
        ];
        http_response_code(201);
        echo json_encode(['success' => true, 'message' => 'Foydalanuvchi qo\'shildi', 'data' => $newUser]);
    }

} elseif ($method === 'DELETE') {
    if ($id === null) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'id parametri kerak: ?id=1']);
    } else {
        $found = array_values(array_filter($users, fn($u) => $u['id'] === $id));
        if ($found) {
            echo json_encode(['success' => true, 'message' => "ID=$id o'chirildi (demo)"]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => "ID=$id topilmadi"]);
        }
    }

} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
}
