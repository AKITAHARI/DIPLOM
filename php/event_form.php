<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? '');
    $tel = trim($_POST['tel'] ?? '');
    
    // Валидация
    if (empty($user_name)) {
        echo json_encode(['success' => false, 'message' => 'Укажите имя'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    if (empty($tel)) {
        echo json_encode(['success' => false, 'message' => 'Укажите телефон'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    try {
        $stmt = $conn->prepare("INSERT INTO event_requests (user_name, tel) VALUES (?, ?)");
        $stmt->execute([$user_name, $tel]);
        
        echo json_encode(['success' => true, 'message' => 'Заявка отправлена! Мы свяжемся с вами в ближайшее время.'], JSON_UNESCAPED_UNICODE);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка при отправке. Попробуйте позже.'], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса'], JSON_UNESCAPED_UNICODE);
}
?>