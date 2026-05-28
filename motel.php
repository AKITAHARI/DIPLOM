<?php
// Подключаем БД
require_once 'php/db.php';

// Загружаем только свободные номера
$rooms = [];
try {
    $stmt = $conn->query("
        SELECT id, room_number, info, price, room_type, beds_count, rooms_count, has_conditioner, has_kitchen 
        FROM rooms 
        WHERE status = 'available' 
        AND id NOT IN (
            SELECT room_id FROM bookings 
            WHERE status IN ('pending', 'confirmed') 
            AND check_out >= CURDATE()
        )
        ORDER BY id
    ");
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $rooms = [];
}

include 'components/header.php';
?>

<body style="display: flex; flex-direction: column; min-height: 100vh;">

    <div style="flex: 1 0 auto;">

        <!-------------------------------------- HERO ---------------------------------->
        <section class="other_hero">
            <div class="container-fluid px-5 pt-5 pb-5 mb-3">
                <div class="row">
                    <div class="col-12 text-center">
                        <h1 class="display-4 text-uppercase mt-2">МОТЕЛЬ</h1>
                        <a href="index.php">Главная</a>
                        <i class="px-3">|</i>
                        <a href="">Мотель</a>
                    </div>
                </div>
            </div>
        </section>

        <div class="container px-4">
            <div class="p-4">
                <section class="motel_rooms">
                    <ul class="nav nav-tabs" id="menuTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button" role="tab">
                                <i class="bi bi-house-door-fill"></i> Описание
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="booking-tab" data-bs-toggle="tab" data-bs-target="#booking" type="button" role="tab">
                                <i class="bi bi-journal"></i> Бронирование
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="prices-tab" data-bs-toggle="tab" data-bs-target="#prices" type="button" role="tab">
                                <i class="bi bi-cash-stack"></i> Цены
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="menuContent">
                        
                        <!-- ========== ОПИСАНИЕ ========== -->
                        <div class="tab-pane fade show active" id="desc" role="tabpanel">
                            <h3>Описание</h3>
                            <p>Мотель «Привал» создан для тех, кто ценит комфортный отдых в дороге — будь то путешественники, деловые люди, спешащие на встречу, или водители-дальнобойщики, которым нужна передышка после долгого пути.</p>
                            <p>Мы предлагаем уютные номера с одной двуспальной или двумя односпальными кроватями. В каждом номере — собственная ванная комната и туалет, чтобы вы чувствовали себя как дома.</p>
                            <p>«Привал» — это место, где можно спокойно отдохнуть, набраться сил и с комфортом продолжить путь.</p>
                            <p>Цены на все номера доступные. Вы можете выбрать двухместный, семейный или люкс-номер. Дизайн выполнен в тёплых светлых тонах, в каждой комнате — удобные кровати, свежее постельное бельё и вместительные шкафчики для вещей.</p>

                            <!-- Галерея -->
                            <section class="gallery">
                                <div class="d-flex justify-content-center">
                                    <div id="carouselExampleCaptions" class="carousel slide w-75 py-5">
                                        <div class="carousel-indicators">
                                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                        </div>
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                                <a href="#" class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="assets/img/rooms/3.jpg">
                                                    <img src="assets/img/rooms/3.jpg" class="img-fluid w-100" alt="Мотель 1" style="max-height: 550px; object-fit: cover;">
                                                </a>
                                                <div class="carousel-caption d-none d-md-block">
                                                    <h5>Уютные номера</h5>
                                                    <p>Комфортное размещение для путешественников</p>
                                                </div>
                                            </div>
                                            <div class="carousel-item">
                                                <a href="#" class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="assets/img/rooms/4.jpg">
                                                    <img src="assets/img/rooms/4.jpg" class="img-fluid w-100" alt="Мотель 2" style="max-height: 550px; object-fit: cover;">
                                                </a>
                                                <div class="carousel-caption d-none d-md-block">
                                                    <h5>Современный дизайн</h5>
                                                    <p>Светлые и просторные комнаты</p>
                                                </div>
                                            </div>
                                            <div class="carousel-item">
                                                <a href="#" class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="assets/img/rooms/5.jpg">
                                                    <img src="assets/img/rooms/5.jpg" class="img-fluid w-100" alt="Мотель 3" style="max-height: 550px; object-fit: cover;">
                                                </a>
                                                <div class="carousel-caption d-none d-md-block">
                                                    <h5>Всё для отдыха</h5>
                                                    <p>Чистое бельё и удобные кровати</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <!-- ========== БРОНИРОВАНИЕ ========== -->
                        <div class="tab-pane fade" id="booking" role="tabpanel">
                            <h3>Бронирование</h3>
                            <p>Форма для бронирования номеров.</p>
                            
                            <section class="reserv_form">
                                <div id="reserv_form">
                                    <div class="row g-0 justify-content-center">
                                        <div class="col-lg-8">
                                            <form id="bookingForm" role="form">
                                                <div class="row gy-4">
                                                    
                                                    <div class="col-12 text-dark">
                                                        <label for="room" class="form-label fw-bold">Выберите номер</label>
                                                        <select name="room_id" id="room" class="form-select" required>
                                                            <?php if (count($rooms) > 0): ?>
                                                                <?php foreach ($rooms as $room): ?>
                                                                    <option value="<?= $room['id'] ?>">
                                                                        <?= htmlspecialchars($room['room_number']) ?> — <?= $room['price'] ?> ₽/ночь
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            <?php else: ?>
                                                                <option value="">Все номера заняты</option>
                                                            <?php endif; ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-floating col-lg-4 text-dark">
                                                        <input type="text" name="user_name" id="name" class="form-control" placeholder="ФИО" required>
                                                        <label for="name">ФИО *</label>
                                                    </div>
                                                    
                                                    <div class="form-floating col-lg-4 text-dark">
                                                        <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
                                                        <label for="email">Email *</label>
                                                    </div>

                                                    <div class="form-floating col-lg-4 text-dark">
                                                        <input type="tel" name="tel" id="tel" class="form-control" placeholder="Телефон" maxlength="18" required>
                                                        <label for="tel">Телефон *</label>
                                                    </div>

                                                    <div class="form-floating col-lg-6 text-dark">
                                                        <input type="date" name="check_in" id="checkin" class="form-control" required>
                                                        <label for="checkin">Дата заезда *</label>
                                                    </div>

                                                    <div class="form-floating col-lg-6 text-dark">
                                                        <input type="date" name="check_out" id="checkout" class="form-control" required>
                                                        <label for="checkout">Дата выезда *</label>
                                                    </div>
                                                </div>

                                                <div class="form-check my-4">
                                                    <input class="form-check-input" type="checkbox" id="consent" name="consent" required>
                                                    <label class="form-check-label" for="consent">
                                                        Я даю согласие на обработку моих персональных данных.
                                                    </label>
                                                </div>

                                                <div class="text-center">
                                                    <button type="submit" id="submitBooking" class="btn btn-orange btn-lg px-5">Забронировать номер</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <!-- ========== ЦЕНЫ ========== -->
                        <div class="tab-pane fade" id="prices" role="tabpanel">
                            <h3>Актуальные цены на услуги мотеля</h3>
                            <div class="container text-center">
                                <div class="row">
                                    <?php if (count($rooms) > 0): ?>
                                        <?php foreach ($rooms as $room): ?>
                                            <div class="col-lg-6 p-4">
                                                <div class="w-100 d-flex flex-column text-start ps-4">
                                                    <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                                                        <h4><?= htmlspecialchars($room['room_number']) ?></h4>
                                                        <h4>₽<?= htmlspecialchars($room['price']) ?></h4>
                                                    </div>
                                                    <p class="mb-0"><?= htmlspecialchars($room['info']) ?></p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="col-12">
                                            <p>Все номера заняты</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div><!-- /tab-content -->
                </section>
            </div>
        </div>

        <!-- Модальное окно для уведомлений -->
        <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow rounded-3">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="bookingModalLabel">Уведомление</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                    </div>
                    <div class="modal-body" id="modalMessage"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-orange" data-bs-dismiss="modal">Понятно</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Модальное окно для просмотра изображений -->
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body p-0">
                        <img src="" id="modalImage" class="w-100" alt="Просмотр изображения">
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /wrapper -->

    <?php include 'components/footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // ===== ЗАКРЫТИЕ БУРГЕР-МЕНЮ =====
        document.querySelectorAll('.navbar-nav .nav-link').forEach(function(link) {
            link.addEventListener('click', function() {
                var navbarCollapse = document.querySelector('.navbar-collapse');
                var navbarToggler = document.querySelector('.navbar-toggler');
                if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                    navbarCollapse.classList.remove('show');
                    if (navbarToggler) {
                        navbarToggler.classList.add('collapsed');
                        navbarToggler.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        });
        
        // ===== МАСКА ТЕЛЕФОНА =====
        var telInput = document.getElementById('tel');
        if (telInput) {
            telInput.addEventListener('input', function(e) {
                var x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
                if (x) {
                    e.target.value = '+7 (' + (x[2] || '') + ') ' + (x[3] || '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
                }
            });
        }

        // ===== ПОКАЗ МОДАЛЬНОГО ОКНА =====
        function showModal(message) {
    var modalEl = document.getElementById('bookingModal');
    var messageEl = document.getElementById('modalMessage');
    if (modalEl && messageEl) {
        messageEl.textContent = message;
        var modal = new bootstrap.Modal(modalEl);
        modal.show();
        setTimeout(function() {
            modal.hide();
            // Удаляем все остатки backdrop'ов
            document.querySelectorAll('.modal-backdrop').forEach(function(backdrop) {
                backdrop.remove();
            });
            document.body.classList.remove('modal-open');
        }, 5000);
    } else {
        alert(message);
    }
}

        // ===== ОТПРАВКА ФОРМЫ БРОНИРОВАНИЯ =====
        var bookingLocked = false;
        var bookingForm = document.getElementById('bookingForm');
        
        if (bookingForm) {
            bookingForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (bookingLocked) return;
                
                if (!document.getElementById('consent').checked) {
                    showModal('Необходимо дать согласие на обработку персональных данных');
                    return;
                }
                
                var checkIn = document.getElementById('checkin').value;
                var checkOut = document.getElementById('checkout').value;
                
                if (checkIn && checkOut) {
                    var dateIn = new Date(checkIn);
                    var dateOut = new Date(checkOut);
                    var today = new Date();
                    today.setHours(0, 0, 0, 0);
                    
                    if (dateIn < today) { showModal('Дата заезда не может быть в прошлом'); return; }
                    if (dateOut <= dateIn) { showModal('Дата выезда должна быть позже даты заезда'); return; }
                }
                
                bookingLocked = true;
                var formData = new FormData(this);
                var submitBtn = document.getElementById('submitBooking');
                var originalText = submitBtn.textContent;
                submitBtn.textContent = 'Отправка...';
                submitBtn.disabled = true;
                
                fetch('php/book_room.php', { method: 'POST', body: formData })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    showModal(data.message);
                    if (data.success) {
                        bookingForm.reset();
                        setTimeout(function() { location.reload(); }, 2000);
                    }
                })
                .catch(function() { showModal('Ошибка при бронировании'); })
                .finally(function() {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                    bookingLocked = false;
                });
            });
        }

        // ===== ПРОСМОТР ИЗОБРАЖЕНИЙ =====
        var imageModal = document.getElementById('imageModal');
        if (imageModal) {
            imageModal.addEventListener('show.bs.modal', function(event) {
                var trigger = event.relatedTarget;
                var modalImage = document.getElementById('modalImage');
                if (modalImage && trigger) {
                    modalImage.src = trigger.getAttribute('data-img-src');
                }
            });
        }

        // ===== АКТИВАЦИЯ ВКЛАДКИ ПО ХЭШУ =====
        var hash = window.location.hash;
        if (hash) {
            var tabTrigger = document.querySelector('[data-bs-target="' + hash + '"]');
            if (tabTrigger) { new bootstrap.Tab(tabTrigger).show(); }
        }
    });
    </script>
</body>
</html>