<?php
include 'components/header.php';
?>

<body>

<!-- HERO -->
<section class="hero">
    <div class="container-fluid g-0">
        <img style="max-height: 850px; object-fit: cover;" class="img-fluid w-100" src="assets/img/header.jpg" alt="Кафе Привал">
    </div>

    <div class="container p-5 bg-body position-relative rounded" style="margin-top: -15vh;">
        <div class="row">
            <div class="col-md-4 text-center align-self-center">
                <div class="lc-block border-lg-end border-2">
                    <div editable="rich">
                        <p class="display-4 fw-medium">ПРИВАЛ</p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="lc-block">
                    <div editable="rich">
                        <p class="display-4 text-center text-secondary">Уютный комплекс придорожного кафе</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container px-4">

    <!-- ABOUT -->
    <section class="about">
        <div class="py-5">
            <h1 class="text-center mb-5">О НАС</h1>
            <div class="row gy-4">
                <div class="col-lg-7 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <img src="assets/img/1.jpg" class="img-fluid mb-4" alt="">
                    <div class="book-a-table">
                        <h3>Свяжитесь с нами</h3>
                        <p>+7 800 555 35 35</p>
                        <p>Но «Привал» — это не только кафе. Для тех, кто хочет остаться подольше, мы предлагаем уютные номера в нашем придорожном мотеле. Чистое постельное бельё, удобные кровати и тишина — всё, что нужно уставшему путнику.</p>
                        <p>Мы работаем круглосуточно, чтобы каждый, кто оказался в пути, мог найти у нас тёплый приём и заслуженный отдых.</p>
                    </div>
                </div>
                <div class="col-lg-5 aos-init aos-animate" data-aos="fade-up" data-aos-delay="250">
                    <div class="content ps-0 ps-lg-5">
                        <p>Придорожное кафе «Привал» — это ваш островок уюта на трассе. Мы созданы для тех, кто ценит домашнюю кухню, горячий кофе и возможность отдохнуть с дороги в комфортной обстановке.</p>
                        <p>В нашем меню — только свежие блюда из местных продуктов: сытные завтраки, наваристые супы, горячее с пылу с жару и, конечно, фирменная выпечка, которую готовят каждое утро.</p>
                        <div class="position-relative mt-4">
                            <img src="assets/img/5.jpg" class="img-fluid" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GALLERY -->
    <section class="gallery">
        <div class="py-5">
            <div class="text-center mb-5">
                <h1>ГАЛЕРЕЯ</h1>
            </div>
            <div id="carouselExampleCaptions" class="carousel slide">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/img/2.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/3.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/4.jpg" class="d-block w-100" alt="...">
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

  <!-- MENU (только часть блюд для превью) -->
<section class="menu">
    <div class="menu py-5">
        <div class="text-center mb-5">
            <h1>НАШЕ МЕНЮ</h1>
            <p class="text-muted">Ознакомьтесь с нашими популярными блюдами</p>
        </div>
        <div class="row g-4">

            <!-- Салаты (2 шт) -->
            <div class="col-lg-6">
                <div class="menu-item d-flex align-items-center">
                    <div class="w-100 d-flex flex-column text-start">
                        <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                            <h4>Салат «Дорожный»</h4>
                            <h4>₽180 | 150г</h4>
                        </div>
                        <p class="mb-0">Нежная куриная печень с маринованным луком, майонезом и свежей зеленью</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="menu-item d-flex align-items-center">
                    <div class="w-100 d-flex flex-column text-start">
                        <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                            <h4>Салат «Дальнобойщик»</h4>
                            <h4>₽190 | 150г</h4>
                        </div>
                        <p class="mb-0">Сытный салат с говяжьим языком, яйцом, болгарским перцем и майонезом</p>
                    </div>
                </div>
            </div>

            <!-- Супы (2 шт) -->
            <div class="col-lg-6">
                <div class="menu-item d-flex align-items-center">
                    <div class="w-100 d-flex flex-column text-start">
                        <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                            <h4>Борщ</h4>
                            <h4>₽90 | 250г</h4>
                        </div>
                        <p class="mb-0">Классический красный борщ с капустой, свёклой, мясом и сметаной</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="menu-item d-flex align-items-center">
                    <div class="w-100 d-flex flex-column text-start">
                        <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                            <h4>Солянка сборная мясная</h4>
                            <h4>₽170 | 250г</h4>
                        </div>
                        <p class="mb-0">Наваристый суп с копченостями, оливками, лимоном и сметаной</p>
                    </div>
                </div>
            </div>

            <!-- Вторые блюда (2 шт) -->
            <div class="col-lg-6">
                <div class="menu-item d-flex align-items-center">
                    <div class="w-100 d-flex flex-column text-start">
                        <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                            <h4>Котлета домашняя</h4>
                            <h4>₽190 | 125г</h4>
                        </div>
                        <p class="mb-0">Сочная котлета из свинины и говядины, обжаренная до румяной корочки</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="menu-item d-flex align-items-center">
                    <div class="w-100 d-flex flex-column text-start">
                        <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                            <h4>Шашлык из свинины</h4>
                            <h4>₽350 | 1 шт.</h4>
                        </div>
                        <p class="mb-0">Сочная свинина, замаринованная с луком и специями</p>
                    </div>
                </div>
            </div>

            <!-- Напитки и выпечка (2 шт) -->
            <div class="col-lg-6">
                <div class="menu-item d-flex align-items-center">
                    <div class="w-100 d-flex flex-column text-start">
                        <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                            <h4>Кофе чёрный</h4>
                            <h4>₽80 | 200мл</h4>
                        </div>
                        <p class="mb-0">Натуральный молотый кофе с сахаром</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="menu-item d-flex align-items-center">
                    <div class="w-100 d-flex flex-column text-start">
                        <div class="d-flex justify-content-between border-bottom border-dark pb-2 mb-2">
                            <h4>Сырники</h4>
                            <h4>₽140 | 120г</h4>
                        </div>
                        <p class="mb-0">Нежные творожные сырники со сметаной</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="menu.php" class="btn btn-orange btn-lg px-5">Посмотреть полное меню</a>
        </div>
    </div>
</section>

    <!-- CONTACT -->
    <section class="contact">
        <div class="px-4 py-5">
            <div class="row gy-4 align-items-center justify-content-center">

                <div class="col-md-5">
                    <div class="info-item d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="BLACK" class="icon bi bi-geo-alt" viewBox="0 0 16 16">
                            <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
                            <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                        </svg>
                        <div>
                            <h3>Адрес</h3>
                            <p>Московское шоссе, д. 128, Санкт-Петербург</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="info-item d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="black" class="icon bi bi-telephone" viewBox="0 0 16 16">
                            <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                        </svg>
                        <div>
                            <h3>Телефон</h3>
                            <p>+7 800 555 35 35</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="info-item d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="black" class="icon bi bi-envelope" viewBox="0 0 16 16">
                            <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
                        </svg>
                        <div>
                            <h3>Email</h3>
                            <p>info@example.com</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="info-item d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="black" class="icon bi bi-clock" viewBox="0 0 16 16">
                            <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0"/>
                        </svg>
                        <div>
                            <h3>Часы работы</h3>
                            <p><strong>Пн-Вс:</strong> Открыты 24 часа; <strong>Круглосуточно</strong></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

<?php include 'components/footer.php'?>
</body>
</html>