<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
$formStartedAt = time();
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'example.ru';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$pageUrl = $scheme . '://' . $host . $uri;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$utmSource = $_GET['utm_source'] ?? '';
$utmMedium = $_GET['utm_medium'] ?? '';
$utmCampaign = $_GET['utm_campaign'] ?? '';

$services = [
    'Компьютерная диагностика автомобиля',
    'Диагностика осциллографом',
    'Ремонт автоэлектрики',
    'Ремонт автоэлектроники',
    'Ремонт генераторов',
    'Ремонт стартеров',
    'Зарядка аккумулятора',
    'Выездная диагностика автомобиля',
    'Заправка и ремонт автокондиционера',
    'Замена масла',
    'Другое / нужна консультация',
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Автоэлектрик-диагност в Домодедово — диагностика и ремонт автоэлектрики</title>
    <meta name="description" content="Автоэлектрик-Диагност в Домодедово: компьютерная диагностика, ремонт автоэлектрики, генераторов, стартеров, выездная диагностика. Ежедневно 09:00–20:00.">
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Автоэлектрик-диагност в Домодедово">
    <meta property="og:description" content="Диагностика автомобиля, ремонт автоэлектрики и автоэлектроники. Ежедневно 09:00–20:00.">
    <meta property="og:url" content="<?= e($pageUrl) ?>">
    <link rel="canonical" href="<?= e($scheme . '://' . $host . '/') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="assets/img/hero-industrial-diagnostics.jpg">
    <link rel="stylesheet" href="assets/css/style.css?v=10">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "AutoRepair",
      "name": "Автоэлектрик-Диагност",
      "telephone": "+7 (980) 000-66-62",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Домодедово",
        "addressRegion": "Московская область",
        "streetAddress": "улица Талалихина",
        "addressCountry": "RU"
      },
      "openingHours": "Mo-Su 09:00-20:00",
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.6",
        "ratingCount": "80",
        "reviewCount": "42"
      },
      "sameAs": "https://yandex.ru/maps/-/CPHGeE1l",
      "priceRange": "₽₽",
      "areaServed": "Домодедово"
    }
    </script>
</head>
<body>
<a class="skip-link" href="#main">Перейти к содержанию</a>

<header class="site-header" data-header>
    <div class="container header-inner">
        <a class="brand" href="#top" aria-label="Автоэлектрик-Диагност, на первый экран">
            <span class="brand-mark" aria-hidden="true">AD</span>
            <span>
                <strong>Автоэлектрик-Диагност</strong>
                <small>Домодедово</small>
            </span>
        </a>

        <nav class="main-nav" data-nav aria-label="Основная навигация">
            <a href="#services">Услуги</a>
            <a href="#prices">Цены</a>
            <a href="#reviews">Отзывы</a>
            <a href="#faq">FAQ</a>
            <a href="#contacts">Контакты</a>
        </nav>

        <div class="header-actions">
            <a class="header-phone" href="tel:+79800006662">+7 (980) 000-66-62</a>
            <a class="btn btn-small" href="#lead-form">Записаться</a>
            <button class="menu-toggle" type="button" data-menu-toggle aria-label="Открыть меню" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main id="main">
    <section class="hero section-dark" id="top">
        <div class="hero-bg" aria-hidden="true"></div>
        <div class="container hero-grid">
            <div class="hero-main">
                <div class="hero-content reveal">
                    <p class="eyebrow">Домодедово · ежедневно 09:00–20:00 · предварительная запись</p>
                    <h1>Автоэлектрик-диагност в Домодедово</h1>
                    <p class="hero-lead">Компьютерная диагностика, поиск неисправностей в электрике, ремонт автоэлектроники, генераторов, стартеров и выездная диагностика.</p>
                    <p class="hero-note">Поможем разобраться, почему машина не заводится, глохнет, горит Check Engine, появляются ошибки ABS, проблемы со светом, аккумулятором, генератором или проводкой.</p>

                    <div class="hero-actions" aria-label="Быстрые действия">
                        <a class="btn btn-accent" href="#lead-form">Записаться на диагностику</a>
                        <a class="btn btn-outline-light" href="tel:+79800006662">Позвонить +7 (980) 000-66-62</a>
                    </div>

                    <div class="diagnostic-rail" aria-label="Ключевые направления">
                        <span>Электрика</span>
                        <span>Ошибки ABS</span>
                        <span>Генератор</span>
                        <span>Стартер</span>
                    </div>
                </div>

                <div class="trust-row reveal" aria-label="Показатели доверия">
                    <div><strong>4,6</strong><span>рейтинг</span></div>
                    <div><strong>80</strong><span>оценок</span></div>
                    <div><strong>42</strong><span>отзыва</span></div>
                    <div><strong>2026</strong><span>Хорошее место</span></div>
                    <div><strong>1500 ₽</strong><span>комп. диагностика</span></div>
                </div>
            </div>

            <aside class="lead-card hero-form-card reveal" id="lead-form" aria-labelledby="hero-form-title">
                <div class="card-topline">Заявка</div>
                <h2 id="hero-form-title">Опишите проблему — перезвоним для записи</h2>
                <form class="lead-form js-lead-form" action="send.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="form_started_at" value="<?= e((string)$formStartedAt) ?>">
                    <input type="hidden" name="utm_source" value="<?= e((string)$utmSource) ?>">
                    <input type="hidden" name="utm_medium" value="<?= e((string)$utmMedium) ?>">
                    <input type="hidden" name="utm_campaign" value="<?= e((string)$utmCampaign) ?>">
                    <input type="hidden" name="page_url" value="<?= e($pageUrl) ?>">
                    <div class="hp-field" aria-hidden="true">
                        <label>Не заполняйте это поле <input type="text" name="honeypot" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <label for="hero-phone">Телефон *</label>
                    <input id="hero-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required maxlength="32">

                    <label for="hero-car">Марка/модель</label>
                    <input id="hero-car" name="car" type="text" autocomplete="off" placeholder="Например: Kia Rio, Ford Transit" maxlength="120">

                    <label for="hero-problem">Что случилось</label>
                    <textarea id="hero-problem" name="problem" rows="4" placeholder="Не заводится, горит ошибка, пропала зарядка..." maxlength="1000"></textarea>

                    <button class="btn btn-accent btn-full" type="submit">Отправить заявку</button>
                    <p class="form-consent">Нажимая кнопку, вы соглашаетесь на обработку персональных данных и обратную связь по заявке. <a href="privacy.html">Политика конфиденциальности</a></p>
                    <div class="form-message" role="status" aria-live="polite"></div>
                </form>
            </aside>
        </div>
    </section>

    <section class="section" id="problems">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow dark">Когда нужна диагностика</p>
                <h2>С какими проблемами обращаются</h2>
                <p>Автоэлектрика редко видна снаружи: сначала нужно понять симптом, проверить цепи и найти причину.</p>
            </div>
            <div class="problem-grid">
                <?php
                $problems = [
                    ['Машина не заводится или глохнет', 'Проверка питания, аккумулятора, стартера, генератора, датчиков и цепей.'],
                    ['Горит Check Engine или ошибки на панели', 'Компьютерная диагностика и расшифровка ошибок с объяснением возможной причины.'],
                    ['Плавающая неисправность', 'Когда проблема появляется не всегда: пропадает питание, нестабильно работает электроника, ошибка возвращается после ремонта.'],
                    ['Ошибки ABS, датчиков и блоков', 'Поиск причины ошибки, проверка проводки, датчиков и связанных цепей.'],
                    ['Проблемы со светом, ксеноном, лампами', 'Диагностика и помощь с неисправностями освещения и подключения.'],
                    ['Генератор, стартер, аккумулятор', 'Проверка зарядки, запуска, состояния аккумулятора и элементов пусковой системы.'],
                    ['Кондиционер и сервисные работы', 'Заправка кондиционера, замена масла, базовое обслуживание.'],
                    ['Выездная диагностика', 'В карточке сервиса указаны выездной сервис и выездная диагностика. Возможность выезда уточняйте при записи.'],
                ];
                foreach ($problems as $item): ?>
                    <article class="info-card reveal">
                        <span class="card-icon" aria-hidden="true"></span>
                        <h3><?= e($item[0]) ?></h3>
                        <p><?= e($item[1]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section-muted" id="services">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow dark">Услуги</p>
                <h2>Диагностика, автоэлектрика и обслуживание</h2>
                <p>Услуги сгруппированы по задачам, чтобы быстрее найти нужное направление.</p>
            </div>
            <div class="service-grid">
                <?php
                $serviceGroups = [
                    'Диагностика' => ['Компьютерная диагностика автомобиля', 'Диагностика осциллографом', 'Предрейсовый техосмотр', 'Выездная диагностика автомобиля'],
                    'Автоэлектрика и автоэлектроника' => ['Ремонт автоэлектрики', 'Ремонт автоэлектроники', 'Ремонт генераторов', 'Ремонт стартеров', 'Зарядка аккумулятора', 'Сигнализация', 'Установка парктроника', 'Ремонт подушек безопасности'],
                    'Ремонт и обслуживание' => ['Замена масла', 'Полное сервисное обслуживание', 'Ремонт двигателя', 'Ремонт ходовой части', 'Ремонт тормозной системы', 'Ремонт выхлопной системы', 'Промывка инжектора', 'Сварочные работы'],
                    'Дополнительные направления' => ['Заправка и ремонт автокондиционера', 'Чип-тюнинг', 'Дизельный автосервис', 'Ремонт гибридных автомобилей', 'Ремонт коммерческого транспорта'],
                ];
                foreach ($serviceGroups as $title => $items): ?>
                    <article class="service-card reveal">
                        <h3><?= e($title) ?></h3>
                        <ul>
                            <?php foreach ($items as $item): ?>
                                <li><?= e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="after-note reveal">Если не уверены, какая услуга нужна, опишите симптомы автомобиля в заявке. Мастер подскажет, с какой диагностики начать.</p>
        </div>
    </section>

    <section class="section" id="prices">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow dark">Цены</p>
                <h2>Базовые цены известны заранее</h2>
                <p>Для сложных неисправностей сначала нужна диагностика и объяснение причины, затем согласование работ.</p>
            </div>
            <div class="price-layout">
                <figure class="industrial-photo price-photo reveal">
                    <img src="assets/img/bench-oscilloscope-diagnostics.jpg" alt="Диагностическое оборудование, осциллограф и автомобильная проводка" loading="lazy" width="1536" height="1152">
                    <figcaption>Сложные неисправности требуют проверки цепей, датчиков и сигналов.</figcaption>
                </figure>
                <div>
                    <div class="price-table reveal" role="table" aria-label="Цены на базовые услуги">
                        <?php
                        $prices = [
                            ['Компьютерная диагностика', '1500 ₽'],
                            ['Диагностика осциллографом', '2500 ₽'],
                            ['Зарядка аккумулятора', '500 ₽'],
                            ['Замена масла ДВС', '1000 ₽'],
                            ['Заправка кондиционера', '3000 ₽'],
                        ];
                        foreach ($prices as $row): ?>
                            <div class="price-row" role="row">
                                <span role="cell"><?= e($row[0]) ?></span>
                                <strong role="cell"><?= e($row[1]) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="price-note reveal">
                        <p>По сложным неисправностям автоэлектрики точная стоимость зависит от причины поломки, модели автомобиля и объёма работ. Сначала проводится диагностика, затем мастер объясняет найденную причину и возможные варианты ремонта.</p>
                        <p>Стоимость зависит от неисправности, модели автомобиля и объёма работ. Точную цену мастер сможет назвать после диагностики или осмотра.</p>
                        <a class="btn btn-accent" href="#contact-form">Уточнить стоимость по моей проблеме</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-dark trust-section" id="trust">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow">Почему обращаются сюда</p>
                <h2>Доверие строится на понятном процессе и реальных отзывах</h2>
            </div>
            <div class="benefit-grid">
                <?php
                $benefits = [
                    ['Профильная работа с автоэлектрикой', 'Диагностика, поиск неисправностей, ремонт автоэлектрики и автоэлектроники.'],
                    ['Решают сложные и плавающие неисправности', 'В отзывах клиенты отмечают случаи, когда до обращения уже были в других сервисах, но причину не нашли.'],
                    ['Объясняют, что нашли', 'Клиенты пишут, что мастер подсказывает, рассказывает и объясняет неисправность.'],
                    ['Есть понятные базовые цены', 'На диагностику и часть сервисных работ указаны цены заранее.'],
                    ['Работают ежедневно', 'Сервис принимает заявки каждый день с 09:00 до 20:00.'],
                    ['Можно оплатить картой', 'В карточке сервиса указана оплата картой.'],
                ];
                foreach ($benefits as $benefit): ?>
                    <article class="benefit-card reveal">
                        <h3><?= e($benefit[0]) ?></h3>
                        <p><?= e($benefit[1]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="feature-pills reveal" aria-label="Особенности сервиса">
                <span>Предварительная запись</span>
                <span>Гарантия</span>
                <span>Выездной сервис</span>
                <span>Выездная диагностика</span>
                <span>Коммерческий транспорт</span>
                <span>Гибридные автомобили</span>
                <span>Дизельные автомобили</span>
            </div>
        </div>
    </section>

    <section class="section" id="process">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow dark">Порядок обращения</p>
                <h2>Как проходит диагностика</h2>
            </div>
            <div class="process-layout">
                <div class="steps">
                    <?php
                    $steps = [
                        ['Оставляете заявку или звоните', 'Укажите телефон, автомобиль и что произошло: не заводится, горит ошибка, пропала зарядка, не работает свет или другая проблема.'],
                        ['Уточняются симптомы', 'По телефону можно понять, с какой диагностики начать и когда удобнее подъехать.'],
                        ['Проводится диагностика', 'Компьютерная диагностика, проверка цепей, датчиков, генератора, стартера, аккумулятора или других узлов — по ситуации.'],
                        ['Получаете объяснение и решение', 'После диагностики мастер объясняет найденную причину и возможные дальнейшие действия.'],
                    ];
                    foreach ($steps as $index => $step): ?>
                        <article class="step-card reveal">
                            <span><?= e((string)($index + 1)) ?></span>
                            <h3><?= e($step[0]) ?></h3>
                            <p><?= e($step[1]) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
                <figure class="industrial-photo process-photo reveal">
                    <img src="assets/img/dashboard-obd-diagnostics.jpg" alt="Диагностический кабель и приборная панель автомобиля" loading="lazy" width="1536" height="1024">
                    <figcaption>Сначала симптомы и диагностика, затем объяснение причины и согласование работ.</figcaption>
                </figure>
            </div>
            <p class="after-note reveal">Во многих отзывах клиенты отмечают быстрое решение проблемы, но точные сроки зависят от неисправности и наличия деталей.</p>
        </div>
    </section>

    <section class="section section-muted" id="reviews">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow dark">Отзывы</p>
                <h2>Клиенты часто отмечают работу мастера Михаила</h2>
                <p>Рейтинг 4,6, 80 оценок и 42 отзыва в карточке сервиса. Ниже — реальные фрагменты отзывов.</p>
            </div>
            <div class="review-grid">
                <?php
                $reviews = [
                    ['Александр Крылов', '“Отличный мастер, нашёл и устранил проблему за 40 минут. До Михаила обращался к другим мастерам, но те только пожимали плечами.”', 'Поиск неисправности'],
                    ['Игорь Б.', '“Проблему решили за 20 минут. Машина заглохла на ходу.”', 'Машина заглохла'],
                    ['Татьяна Т.', '“Долго мучилась с машиной, неисправность была плавающей, много автосервисов объездила, никто не мог понять и найти причину. Обратилась к Михаилу — быстро определил причину неисправности и устранил.”', 'Плавающая неисправность'],
                    ['Александр Созинов', '“Проблемы были решены за 30 минут. Михаил всё подсказал, рассказал и сделал без каких-либо накручиваний.”', 'Объяснение работ'],
                    ['Оксана', '“Единственный в Домодедово, кто смог быстро определить проблему. Я ко многим обращалась.”', 'Сложный поиск причины'],
                    ['M I', '“До него был в других сервисах, где мне заменили 4 датчика ABS и сам блок, а ошибка не ушла. Михаил за 2–3 часа определил дефект и убрал его.”', 'Ошибка ABS'],
                    ['Ольга Фомина', '“Михаил приехал очень быстро, всё продиагностировал, нашёл проблему, устранил.”', 'Выездная диагностика'],
                    ['Сергей', '“Делал диагностику. Быстро. Удобно. Всё подробно объяснили и устранили неполадки.”', 'Диагностика'],
                ];
                foreach ($reviews as $review): ?>
                    <article class="review-card reveal">
                        <div class="review-meta">
                            <strong><?= e($review[0]) ?></strong>
                            <span><?= e($review[2]) ?></span>
                        </div>
                        <blockquote><?= e($review[1]) ?></blockquote>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="center reveal">
                <a class="btn btn-outline-dark" href="https://yandex.ru/maps/-/CPHGeE1l" target="_blank" rel="noopener">Смотреть отзывы на Яндекс.Картах</a>
            </div>
        </div>
    </section>

    <section class="section" id="cars">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow dark">Автомобили</p>
                <h2>Работаем с разными автомобилями</h2>
                <p>При записи назовите марку, модель и симптомы — так проще понять, какая диагностика нужна.</p>
            </div>
            <div class="car-tags reveal">
                <span>Китайские</span>
                <span>Корейские</span>
                <span>Японские</span>
                <span>Отечественные</span>
                <span>Европейские</span>
                <span>Импортные</span>
                <span>Легковые</span>
                <span>Коммерческие</span>
                <span>Дизельные</span>
                <span>Гибридные</span>
            </div>
        </div>
    </section>

    <section class="section section-muted" id="faq">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow dark">FAQ</p>
                <h2>Частые вопросы перед записью</h2>
            </div>
            <div class="faq-list reveal">
                <?php
                $faq = [
                    ['Сколько стоит диагностика?', 'Компьютерная диагностика — 1500 ₽, диагностика осциллографом — 2500 ₽. Если нужна дополнительная проверка цепей, датчиков или блоков, стоимость зависит от задачи.'],
                    ['Можно ли назвать точную цену ремонта по телефону?', 'По автоэлектрике точная причина часто становится понятна только после диагностики. По телефону можно уточнить симптомы и сориентировать, с чего начать.'],
                    ['Можно ли приехать без записи?', 'В карточке сервиса указана предварительная запись. Лучше заранее позвонить или оставить заявку, чтобы согласовать удобное время.'],
                    ['Есть ли выездная диагностика?', 'Да, в карточке указаны выездной сервис и выездная диагностика автомобиля. Возможность выезда и время нужно уточнить при обращении.'],
                    ['Что делать, если машина заглохла или не заводится?', 'Позвоните или оставьте заявку. Опишите, что произошло: заводится ли стартер, горят ли ошибки, есть ли питание, когда появилась проблема.'],
                    ['Работаете ли с коммерческими, дизельными и гибридными авто?', 'Да, в карточке указаны ремонт коммерческого транспорта, дизельный автосервис и ремонт гибридных автомобилей.'],
                    ['Можно ли оплатить картой?', 'Да, в карточке сервиса указана оплата картой.'],
                    ['Есть ли гарантия?', 'В карточке сервиса указана гарантия. Условия по конкретной работе лучше уточнить при записи.'],
                ];
                foreach ($faq as $index => $item): ?>
                    <details class="faq-item" <?= $index === 0 ? 'open' : '' ?>>
                        <summary><?= e($item[0]) ?></summary>
                        <p><?= e($item[1]) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section contacts section-dark" id="contacts">
        <div class="container contact-grid">
            <div class="contact-info reveal">
                <p class="eyebrow">Контакты</p>
                <h2>Автоэлектрик-Диагност</h2>
                <dl class="contact-list">
                    <div>
                        <dt>Телефон</dt>
                        <dd><a href="tel:+79800006662">+7 (980) 000-66-62</a></dd>
                    </div>
                    <div>
                        <dt>Адрес</dt>
                        <dd>Московская область, Домодедово, улица Талалихина</dd>
                    </div>
                    <div>
                        <dt>Режим работы</dt>
                        <dd>Ежедневно 09:00–20:00</dd>
                    </div>
                </dl>
                <div class="contact-actions">
                    <a class="btn btn-accent" href="tel:+79800006662">Позвонить мастеру</a>
                    <a class="btn btn-outline-light" href="https://yandex.ru/maps/-/CPHGeE1l" target="_blank" rel="noopener">Открыть в Яндекс.Картах</a>
                </div>
                <div class="map-card" aria-label="Адрес на карте">
                    <iframe
                        src="https://yandex.ru/map-widget/v1/?ll=37.761954%2C55.419368&mode=search&oid=16345584781&ol=biz&z=17.8"
                        title="Автоэлектрик-Диагност на Яндекс.Картах"
                        loading="lazy"
                        allowfullscreen>
                    </iframe>
                    <a class="map-fallback" href="https://yandex.ru/maps/-/CPHGeE1l" target="_blank" rel="noopener">Открыть маршрут в Яндекс.Картах</a>
                </div>
            </div>

            <aside class="lead-card contact-form-card reveal" id="contact-form" aria-labelledby="contact-form-title">
                <div class="card-topline">Запись</div>
                <h2 id="contact-form-title">Записаться на диагностику</h2>
                <p>Оставьте телефон и кратко опишите проблему. Вам перезвонят для уточнения записи.</p>
                <form class="lead-form js-lead-form" action="send.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="form_started_at" value="<?= e((string)$formStartedAt) ?>">
                    <input type="hidden" name="utm_source" value="<?= e((string)$utmSource) ?>">
                    <input type="hidden" name="utm_medium" value="<?= e((string)$utmMedium) ?>">
                    <input type="hidden" name="utm_campaign" value="<?= e((string)$utmCampaign) ?>">
                    <input type="hidden" name="page_url" value="<?= e($pageUrl) ?>">
                    <div class="hp-field" aria-hidden="true">
                        <label>Не заполняйте это поле <input type="text" name="honeypot" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <label for="contact-phone">Телефон *</label>
                    <input id="contact-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required maxlength="32">

                    <label for="contact-name">Имя</label>
                    <input id="contact-name" name="name" type="text" autocomplete="name" maxlength="80">

                    <label for="contact-car">Автомобиль</label>
                    <input id="contact-car" name="car" type="text" placeholder="Марка и модель" maxlength="120">

                    <label for="contact-service">Услуга</label>
                    <select id="contact-service" name="service">
                        <option value="">Выберите, если знаете</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?= e($service) ?>"><?= e($service) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="contact-problem">Проблема</label>
                    <textarea id="contact-problem" name="problem" rows="4" placeholder="Кратко опишите симптомы" maxlength="1000"></textarea>

                    <label for="contact-time">Удобное время для звонка</label>
                    <input id="contact-time" name="preferred_time" type="text" placeholder="Например: сегодня после 15:00" maxlength="120">

                    <button class="btn btn-accent btn-full" type="submit">Отправить заявку</button>
                    <p class="form-consent">Нажимая кнопку, вы соглашаетесь на обработку персональных данных и обратную связь по заявке. <a href="privacy.html">Политика конфиденциальности</a></p>
                    <div class="form-message" role="status" aria-live="polite"></div>
                </form>
            </aside>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>© <?= date('Y') ?> Автоэлектрик-Диагност</p>
        <a href="privacy.html">Политика конфиденциальности</a>
    </div>
</footer>

<div class="mobile-bar" aria-label="Быстрые действия">
    <a href="tel:+79800006662">Позвонить</a>
    <a href="#lead-form">Заявка</a>
</div>

<script src="assets/js/main.js" defer></script>
</body>
</html>
