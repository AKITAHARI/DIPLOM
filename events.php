<?php include 'components/header.php'?>


    <!-------------------------------------- HERO ---------------------------------->
    <section class="other_hero">
<div class="container-fluid px-5 pt-5 pb-5 mb-3">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 text-uppercase mt-2">БАНКЕТНЫЙ ЗАЛ</h1>
                <a href="index.php">Главная</a>
                <i class=" px-3">|</i>
                <a href="">Банкеты</a>
            </div>
        </div>
    </div>
</section>



<section class="events">
<div class="container p-4">


<div class="text-center">
    <h1>Банкеты в «Привале»</h1>
    <h5 class="pb-2">Свадьбы / Дни рождения / Юбилеи / Деловые ужины / Семейные праздники</h5>
</div>

<p class="lead">Планируете торжество? «Привал» — это необычное, но душевное место для вашего праздника. Наш банкетный зал оформлен в тёплом загородном стиле: деревянная отделка, приглушённый свет, живые растения — всё создаёт уютную, почти домашнюю атмосферу.</p>

<p>Зал вмещает до 30 гостей при банкетной рассадке — идеально для небольшой свадьбы, юбилея родителей или дня рождения в кругу самых близких. Здесь нет официозной роскоши, зато есть искренность и внимание к деталям.</p>

<p>Наши повара знают толк в домашней кухне: горячие блюда из печи, фирменные салаты, мясные и рыбные закуски, свежая выпечка. Меню обсуждается заранее — учтём ваши пожелания и предпочтения гостей.</p>

<p>Мы с одинаковой ответственностью подходим к любому заказу — будь то камерный семейный ужин или полноценный банкет. Уточните детали — и мы организуем праздник, о котором будут вспоминать с теплотой.</p>


<div class="d-flex justify-content-center">
  
<div id="carouselEvents" class="carousel slide w-75 pb-4">
<h4 class="text-center">Оставьте заявку, и мы свяжемся с вами!</h4>
    <div class="card mt-4 mb-4">
      
  <div class="card-body">
    <form id="eventForm" role="form">
      <div class="mb-3">
        <label for="eventName" class="form-label">Имя</label>
        <input type="text" class="form-control" name="user_name" id="eventName" placeholder="Ваше имя" required>
      </div>
      <div class="mb-3">
      <label for="eventTel" class="form-label">Телефон</label>
      <input type="tel" name="tel" id="eventTel" class="form-control" placeholder="Телефон" maxlength="18" required>
      </div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="eventConsent" name="consent" required>
        <label class="form-check-label" for="eventConsent">
            Я даю согласие на обработку моих персональных данных.
        </label>
    </div>
      <div class="d-flex justify-content-center">
        <button type="submit" class="py-2 btn btn-orange text-white">
          Оставить заявку
        </button>
      </div>
    </form>
  </div>
</div>

</div>
</section>

<!-- Модальное окно для уведомлений -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Уведомление</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body" id="eventModalMessage"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-orange" data-bs-dismiss="modal">Понятно</button>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer alt.php'?>

<!-- Скрипты -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Маска телефона
    var telInput = document.getElementById('eventTel');
    if (telInput) {
        telInput.addEventListener('input', function(e) {
            var x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
            if (x) {
                e.target.value = '+7 (' + (x[2] || '') + ') ' + (x[3] || '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
            }
        });
    }
    
    // Показ модального окна
    function showModal(message) {
        var modalEl = document.getElementById('eventModal');
        var messageEl = document.getElementById('eventModalMessage');
        
        // Сначала удаляем backdrop если остался
        var backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(function(b) { b.remove(); });
        document.body.classList.remove('modal-open');
        
        if (modalEl && messageEl) {
            messageEl.textContent = message;
            var modal = new bootstrap.Modal(modalEl, {
                backdrop: true,
                keyboard: true
            });
            modal.show();
        } else {
            alert(message);
        }
    }
    
    // Отправка формы
    var eventForm = document.getElementById('eventForm');
    if (eventForm) {
        eventForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!document.getElementById('eventConsent').checked) {
                showModal('Необходимо дать согласие на обработку персональных данных');
                return;
            }
            
            var formData = new FormData(this);
            var submitBtn = this.querySelector('button[type="submit"]');
            var originalText = submitBtn.textContent;
            submitBtn.textContent = 'Отправка...';
            submitBtn.disabled = true;
            
            fetch('php/event_form.php', {
                method: 'POST',
                body: formData
            })
            .then(function(response) {
                return response.text();
            })
            .then(function(data) {
                // Очищаем старые модальные окна
                var backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(function(b) { b.remove(); });
                document.body.classList.remove('modal-open');
                
                // Пробуем распарсить JSON
                try {
                    var jsonData = JSON.parse(data);
                    showModal(jsonData.message);
                } catch(e) {
                    // Если не JSON — показываем что заявка отправлена
                    showModal('Заявка отправлена! Мы свяжемся с вами в ближайшее время.');
                }
                eventForm.reset();
            })
            .catch(function(error) {
                showModal('Произошла ошибка. Попробуйте позже.');
                console.error('Error:', error);
            })
            .finally(function() {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    }
    
    // Закрытие бургер-меню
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
});
</script>
</body>
</html>