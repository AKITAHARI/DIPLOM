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
    
    $errors = [];
    
    if (empty($room_id)) $errors[] = 'Выберите номер';
    if (empty($user_name)) $errors[] = 'Укажите ФИО';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Укажите корректный Email';
    if (empty($tel)) $errors[] = 'Укажите телефон';
    if (empty($check_in)) $errors[] = 'Укажите дату заезда';
    if (empty($check_out)) $errors[] = 'Укажите дату выезда';
    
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
        // ПРОВЕРКА НА ДУБЛИКАТ: такое же бронирование за последние 10 секунд
        $stmt = $conn->prepare("SELECT id FROM bookings WHERE email = ? AND room_id = ? AND check_in = ? AND check_out = ? AND created_at > DATE_SUB(NOW(), INTERVAL 10 SECOND)");
        $stmt->execute([$email, $room_id, $check_in, $check_out]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Этот номер уже забронирован вами'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        // Проверяем, свободен ли номер
        $stmt = $conn->prepare("SELECT id FROM rooms WHERE id = ? AND status = 'available'");
        $stmt->execute([$room_id]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Этот номер уже забронирован'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $stmt = $conn->prepare("SELECT hotel_id, price FROM rooms WHERE id = ?");
        $stmt->execute([$room_id]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $user_id = $user['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_name, $email, $tel, md5($tel)]);
            $user_id = $conn->lastInsertId();
        }
        
        $days = (new DateTime($check_in))->diff(new DateTime($check_out))->days;
        if ($days == 0) $days = 1;
        $total_price = $room['price'] * $days;
        
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_id, hotel_id, user_name, email, tel, check_in, check_out, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $room_id, $room['hotel_id'], $user_name, $email, $tel, $check_in, $check_out, $total_price]);
        
        $stmt = $conn->prepare("UPDATE rooms SET status = 'booked' WHERE id = ?");
        $stmt->execute([$room_id]);
        
        echo json_encode(['success' => true, 'message' => "Номер забронирован! Сумма: {$total_price} ₽ на {$days} дн."], JSON_UNESCAPED_UNICODE);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
}