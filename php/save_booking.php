<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = $_POST['room_id'] ?? '';
    $user_name = trim($_POST['user_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tel = trim($_POST['tel'] ?? '');
    $check_in = $_POST['check_in'] ?? '';
    $check_out = $_POST['check_out'] ?? '';
    $message = trim($_POST['message'] ?? '');
    
    // Валидация
    $errors = [];
    
    if (empty($room_id)) $errors[] = 'Выберите номер';
    if (empty($user_name)) $errors[] = 'Укажите ФИО';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Укажите корректный Email';
    if (empty($tel)) $errors[] = 'Укажите телефон';
    if (empty($check_in)) $errors[] = 'Укажите дату заезда';
    if (empty($check_out)) $errors[] = 'Укажите дату выезда';
    
    // Проверка дат
    if ($check_in && $check_out) {
        $date_in = new DateTime($check_in);
        $date_out = new DateTime($check_out);
        $today = new DateTime('today');
        
        if ($date_in < $today) $errors[] = 'Дата заезда не может быть в прошлом';
        if ($date_out <= $date_in) $errors[] = 'Дата выезда должна быть позже даты заезда';
    }
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode('. ', $errors)], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    try {
        $stmt = $conn->prepare("INSERT INTO bookings (room_id, user_name, email, tel, check_in, check_out, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$room_id, $user_name, $email, $tel, $check_in, $check_out, $message]);
        
        echo json_encode(['success' => true, 'message' => 'Номер успешно забронирован! Мы свяжемся с вами.'], JSON_UNESCAPED_UNICODE);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса'], JSON_UNESCAPED_UNICODE);
}
?>