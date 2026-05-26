console.log("main.js загружен");

const navEl = document.querySelector('header');

window.addEventListener('scroll', () => {
    if (window.scrollY > 56) {
        navEl.classList.add('navbar-scrolled');
    } else if (window.scrollY < 56) {
        navEl.classList.remove('navbar-scrolled');
    }
});

const navEh = document.querySelector('header');

window.addEventListener('resize', () => {
    if (window.innerWidth <= 990) {
        navEh.classList.add('navbar-width');
    } else {
        navEh.classList.remove('navbar-width');
    }
});

document.addEventListener("DOMContentLoaded", function () {
    let thumbnails = document.querySelectorAll(".thumbnail");
    let modalImage = document.getElementById("modalImage");

    if (modalImage) {
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener("click", function () {
                let imgSrc = this.getAttribute("data-img-src");
                modalImage.setAttribute("src", imgSrc);
            });
        });
    }
});

// -----------------------------------PHONE-INPUT--------------------------------------------

document.addEventListener("DOMContentLoaded", function () {
    var phoneInputs = document.querySelectorAll('input[data-tel-input]');

    var getInputNumbersValue = function (input) {
        return input.value.replace(/\D/g, '');
    }

    var onPhonePaste = function (e) {
        var input = e.target,
            inputNumbersValue = getInputNumbersValue(input);
        var pasted = e.clipboardData || window.clipboardData;
        if (pasted) {
            var pastedText = pasted.getData('Text');
            if (/\D/g.test(pastedText)) {
                input.value = inputNumbersValue;
                return;
            }
        }
    }

    var onPhoneInput = function (e) {
        var input = e.target,
            inputNumbersValue = getInputNumbersValue(input),
            selectionStart = input.selectionStart,
            formattedInputValue = "";

        if (!inputNumbersValue) {
            return input.value = "";
        }

        if (input.value.length != selectionStart) {
            if (e.data && /\D/g.test(e.data)) {
                input.value = inputNumbersValue;
            }
            return;
        }

        if (inputNumbersValue[0] == "9") {
            inputNumbersValue = "7" + inputNumbersValue;
        }
        var firstSymbols = (inputNumbersValue[0] == "8") ? "8" : "+7";
        formattedInputValue = input.value = firstSymbols + " ";

        if (inputNumbersValue.length > 1) {
            formattedInputValue += '(' + inputNumbersValue.substring(1, 4);
        }
        if (inputNumbersValue.length >= 5) {
            formattedInputValue += ') ' + inputNumbersValue.substring(4, 7);
        }
        if (inputNumbersValue.length >= 8) {
            formattedInputValue += '-' + inputNumbersValue.substring(7, 9);
        }
        if (inputNumbersValue.length >= 10) {
            formattedInputValue += '-' + inputNumbersValue.substring(9, 11);
        }

        input.value = formattedInputValue;
    }

    var onPhoneKeyDown = function (e) {
        var inputValue = e.target.value.replace(/\D/g, '');
        if (e.keyCode == 8 && inputValue.length == 1) {
            e.target.value = "";
        }
    }

    for (var phoneInput of phoneInputs) {
        phoneInput.addEventListener('keydown', onPhoneKeyDown);
        phoneInput.addEventListener('input', onPhoneInput, false);
        phoneInput.addEventListener('paste', onPhonePaste, false);
    }
});

//   admin

document.addEventListener('DOMContentLoaded', function () {
    // --- Управление статусом бронирования ---
    document.querySelectorAll('.update-status').forEach(button => {
        button.addEventListener('click', function () {
            const bookingId = this.dataset.id;
            const newStatus = this.dataset.status;

            fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${bookingId}&status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById('booking-' + bookingId);
                    row.querySelector('.status').textContent = newStatus;
                    row.querySelectorAll('.update-status').forEach(btn => btn.remove());
                } else {
                    alert('Ошибка при обновлении статуса.');
                }
            });
        });
    });

    // --- Управление статусом номера ---
    document.querySelectorAll('.update-room-status').forEach(button => {
        button.addEventListener('click', function () {
            const roomId = this.dataset.id;
            const newStatus = this.dataset.status;

            fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `room_id=${roomId}&new_status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById('room-' + roomId);
                    row.querySelector('.status').textContent = newStatus;
                    alert(data.message);
                } else {
                    alert('Ошибка при обновлении статуса.');
                }
            });
        });
    });
});