<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мастерская Память</title>
    <meta name="viewport" content="width=1024, user-scalable=no"> <!-- Установлена фиксированная ширина -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Header -->
    <header>
        <div class="logo-group">
            <img src="img/logo1.png" alt="Мастерская Память" class="logo">
          
        </div>
        <nav>
            <ul>
                <li><a href="#services">Услуги</a></li>
                <li><a href="#ritual">Ритуальные принадлежности</a></li>
                <li><a href="#appointment">Заявка на прием</a></li>
                <li><a href="#contacts">Контакты</a></li>
            </ul>
        </nav>
    </header>

    <!-- Main -->
    <main>
        <!-- About section -->
        <section class="about">
            <div class="about-title">О нашей мастерской</div>
            <div class="about-flex">
                <div class="map-section">
                    <div class="map-title">Мы на карте</div>
                    <div class="map-img">
                        <!-- Внедряем код карты здесь -->
                        <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Aea20666ddd18d83a6e3419320332b66695e99a0000e20f0398764bdfffd87e9b&amp;width=250&amp;height=280&amp;lang=ru_RU&amp;scroll=true"></script>
                    </div>
                </div>
                <div class="red-block">
                    <div class="red-block-title">ЗАБОТА И ПОДДЕРЖКА В ЧАС СКОРБИ</div>
                    <div class="red-block-big">
                        МЕСТО, ГДЕ ПАМЯТЬ<br>
                        ОБРЕТАЕТ ВЕЧНОСТЬ
                    </div>
                    <div class="red-block-text">ОТ ПРОЩАНИЯ К ВЕЧНОСТИ – МЫ ЧТИМ ИХ ИСТОРИЮ</div>
                    <a href="#services" class="catalog-btn">ПЕРЕЙТИ В КАТАЛОГ</a>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section id="services" class="services">
            <h2>Виды предоставляемых услуг</h2>
            <div class="services-list">
                <div class="service-card" data-title="Ленты" data-photo="img/lenta" data-price="от 500 руб." data-description="Ритуальные ленты с нанесением и вышивкой слов. Качественные материалы, индивидуальный подход.">
                    <img src="img/icon-lenta1.svg" alt="">
                    <div>
                        <span class="service-title">Ленты</span>
                        <span class="service-desc">Ритуальные ленты, нанесение и вышивка слов</span>
                    </div>
                </div>
                <div class="service-card" data-title="Памятники" data-photo="img/pam" data-price="от 15000 руб." data-description="Вечные памятники из камня и мрамора. Гарантия качества, паспорта на изделия.">
                    <img src="img/icon-gravestone1.svg" alt="">
                    <div>
                        <span class="service-title">Памятники</span>
                        <span class="service-desc">Вечные памятники: камень, мрамор, паспорта, гарантия</span>
                    </div>
                </div>
                <div class="service-card" data-title="Венки и корзинки" data-photo="img/venok" data-price="от 2000 руб." data-description="Венки и корзинки из живых и искусственных цветов. Символ памяти и уважения.">
                    <img src="img/icon-wreath.svg" alt="">
                    <div>
                        <span class="service-title">Венки и корзинки</span>
                        <span class="service-desc">Венки и корзинки: живые и искусственные цветы памяти</span>
                    </div>
                </div>
                <div class="service-card" data-title="Гробы" data-photo="img/grob" data-price="от 10000 руб." data-description="Гробы высокого качества. Соблюдение традиций и участие в церемонии.">
                    <img src="img/icon-coffin1.svg" alt="">
                    <div>
                        <span class="service-title">Гробы</span>
                        <span class="service-desc">Гробы: достойное качество, участие, традиции</span>
                    </div>
                </div>
                <div class="service-card" data-title="Фотокерамика" data-photo="img/fotok" data-price="от 3000 руб." data-description="Фотокерамика на памятниках. Портреты, которые оживают в памяти.">
                    <img src="img/icon-photo.svg" alt="">
                    <div>
                        <span class="service-title">Фотокерамика</span>
                        <span class="service-desc">Портреты на памятниках: память оживает</span>
                    </div>
                </div>
                <div class="service-card" data-title="Транспорт" data-photo="img/avtob" data-price="от 5000 руб." data-description="Ритуальный транспорт с деликатностью и безопасностью.">
                    <img src="img/icon-bus.svg" alt="">
                    <div>
                        <span class="service-title">Транспорт</span>
                        <span class="service-desc">Ритуальный транспорт: деликатность и безопасность</span>
                    </div>
                </div>
            </div>
            <div class="services-note">
                О возможности предоставления дополнительных услуг уточняйте в офисе или по телефону
            </div>
        </section>

        <!-- Ritual stuff -->
        <section id="ritual" class="ritual">
            <h2 class="section-title">Ритуальные принадлежности</h2>
            <div class="ritual-list">
                <div class="ritual-card" data-title="Костюмы мужские" data-photo="img/kostym" data-price="от 3000 руб." data-description="Мужские костюмы для ритуальных церемоний. Качественные ткани, классический стиль.">
                    <img src="img/icon-suit.svg" alt="Костюмы мужские">
                    <div class="ritual-content">
                        <h3 class="ritual-title">Костюмы мужские</h3>
                    </div>
                </div>
                <div class="ritual-card" data-title="Платья женские" data-photo="img/platie" data-price="от 2500 руб." data-description="Женские платья для ритуалов. Элегантные модели, комфорт и уважение.">
                    <img src="img/platt" alt="Платья женские">
                    <div class="ritual-content">
                        <h3 class="ritual-title">Платья женские</h3>
                    </div>
                </div>
                <div class="ritual-card" data-title="Свечи и лампады" data-photo="img/svecha" data-price="от 200 руб." data-description="Свечи и лампады для ритуальных обрядов. Символ света и памяти.">
                    <img src="img/icon-candle.svg" alt="Свечи и лампады">
                    <div class="ritual-content">
                        <h3 class="ritual-title">Свечи и лампады</h3>
                    </div>
                </div>
                <div class="ritual-card" data-title="Большие и малые иконы" data-photo="img/ikon" data-price="от 500 руб." data-description="Большие и малые иконы. Религиозные атрибуты для церемоний.">
                    <img src="img/icon-icon.svg" alt="Большие и малые иконы">
                    <div class="ritual-content">
                        <h3 class="ritual-title">Большие и малые иконы</h3>
                    </div>
                </div>
                <div class="ritual-card" data-title="Подушки, покрывала, наволочки" data-photo="img/pod" data-price="от 1000 руб." data-description="Подушки, покрывала и наволочки. Комфорт и уважение в час скорби.">
                    <img src="img/icon-pillow.svg" alt="Подушки, покрывала, наволочки">
                    <div class="ritual-content">
                        <h3 class="ritual-title">Подушки, покрывала, наволочки</h3>
                    </div>
                </div>
                <div class="ritual-card" data-title="Майки, трусы, носки" data-photo="img/trys" data-price="от 300 руб." data-description="Майки, трусы и носки. Необходимые принадлежности для ритуалов.">
                    <img src="img/icon-tshirt.svg" alt="Майки, трусы, носки">
                    <div class="ritual-content">
                        <h3 class="ritual-title">Майки, трусы, носки</h3>
                    </div>
                </div>
            </div>
        </section>

        <!-- Заявка на приём -->
        <section id="appointment" class="appointment">
            <h2>Заявка на приём</h2>
            <div class="appointment-form">
               <form id="appointmentForm">
    <div class="form-group">
        <input type="text" id="name" name="name" placeholder="Введите имя" required>
    </div>
    <div class="form-group">
        <input type="email" id="email" name="email" placeholder="Введите почту" required>
    </div>
    <div class="form-group">
        <input type="tel" id="phone" name="phone" placeholder="Введите телефон" required>
    </div>
    <button type="submit" class="submit-btn">Оставить заявку на приём</button>
    <p class="form-note">Все поля обязательны к заполнению</p>
    <div id="form-message" style="margin-top: 10px; text-align: center; color: #C1121F; font-weight: 600;"></div>
</form>
            </div>
        </section>
        
        <!-- Contacts -->
        <section id="contacts" class="contacts">
            <h2>Контакты</h2>
            <div class="contacts-main">
                <div class="contacts-left">
                    <div class="contacts-address">
                        <b>АДРЕС:</b><br>
                        Россия, Брянская обл., г.Новозыбков,<br>
                        ул.Наримановская, д.35
                    </div>
                    <div class="contacts-phone">
                        <b>СВЯЖИТЕСЬ С НАМИ:</b><br>
                        телефон(факс): 8(48343) 3-28-11<br>
                        моб.(Сергей): +7 (906) 697-63-52<br>
                        моб.(Галина): +7 (980) 332-15-58<br>
                        эл.почта: info@masterskaya-pamyat.ru
                    </div>
                    
                </div>
                <div class="contacts-right">
                    <div class="contacts-info">
                        <b>Юр. информация</b><br>
                        Мастерская по изготовлению памятников "ПАМЯТЬ"<br>
                        ИП Криволап Галина Петровна<br>
                        Свидетельство: №32 042437 от 28 сентября 2004 года<br>
                        ИНН: 320400685362<br>
                        номер: 243020
                    </div>
                </div>
            </div>
            <div class="contacts-footer-note">
                † По вопросам об оказании дополнительных услуг и уточнении цен обращайтесь в офис или по номеру телефона
            </div>
            
        </section>
    </main>
    <style>
/* ==== Заявка на приём ==== */
.appointment {
    background: #E8F1F5;
    padding: 28px 0 20px 0;
}
.appointment h2 {
    font-size: 22px;
    font-weight: 700;
    color: #07374a;
    text-align: center;
    border-bottom: 2px solid #0a233a;
    padding-bottom: 10px;
    margin-bottom: 26px;
    max-width: 370px;
    margin: 0 auto 26px auto;
}
.appointment-form {
    max-width: 500px;
    margin: 0 auto;
    background: #fff;
    padding: 24px;
    border-radius: 6px;
    box-shadow: 0 3px 14px rgba(7, 55, 74, 0.07);
   
}
.form-group {
    margin-bottom: 16px;
}
.form-group input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    font-family: 'Arial', 'Helvetica Neue', Helvetica, sans-serif;
    color: #07374a;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.form-group input:focus {
    outline: none;
    border-color: #07374a;
    box-shadow: 0 0 0 2px rgb(7, 55, 74);
}
.submit-btn {
    width: 100%;
    padding: 12px;
    background: #0a233a;
    color: #E8F1F5;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s;
    font-family: inherit;
}
.submit-btn:hover {
    background: #a00f1a;
}
.form-note {
    color:rgba(193, 18, 30, 0.51);
    font-size: 14px;
    margin-top: 12px;
    text-align: center;
    font-weight: 600;
}

/* ==== Модальное окно ==== */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
    animation: modalFadeIn 0.3s ease;
}

@keyframes modalFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background: #fff;
    max-width: 500px;
    width: 90%;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(7, 55, 74, 0.15);
    padding: 24px;
    position: relative;
    animation: modalSlideIn 0.3s ease;
    text-align: center;
}

@keyframes modalSlideIn {
    from { transform: translateY(-20px) scale(0.95); opacity: 0; }
    to { transform: translateY(0) scale(1); opacity: 1; }
}

.modal-content #modal-photo {
    width: 100%;
    max-height: 250px;
    object-fit: contain; /* Изменено на contain, чтобы фото полностью помещалось без обрезки */
    border-radius: 8px;
    margin-bottom: 16px;
    display: block;
}

.modal-content #modal-title {
    color: #07374a;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 12px;
}

.modal-content #modal-price {
    color: #C1121F;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 16px;
}

.modal-content #modal-description {
    color: #07374a;
    font-size: 16px;
    line-height: 1.5;
    margin-bottom: 0;
}

.modal-close {
    position: absolute;
    top: 12px;
    right: 16px;
    font-size: 28px;
    color: #07374a;
    cursor: pointer;
    background: none;
    border: none;
    transition: color 0.2s;
}

.modal-close:hover {
    color: #C1121F;
}
    </style>

    <!-- Modal -->
    <div id="modal" class="modal" style="display:none;">
        <div class="modal-content">
            <button class="modal-close" id="modal-close">&times;</button>
            <img id="modal-photo" src="" alt="" style="display:none;">
            <h2 id="modal-title"></h2>
            <p id="modal-price" style="font-weight:bold;"></p>
            <p id="modal-description"></p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-text">© 2025 Мастерская Память. Все права защищены.</div>
    </footer>

    <script>
        // Получаем элементы
        const modal = document.getElementById('modal');
        const modalTitle = document.getElementById('modal-title');
        const modalPhoto = document.getElementById('modal-photo');
        const modalPrice = document.getElementById('modal-price');
        const modalDescription = document.getElementById('modal-description');
        const modalClose = document.getElementById('modal-close');

        // Функция открытия модального окна
        function openModal(card) {
            const title = card.getAttribute('data-title');
            const photo = card.getAttribute('data-photo');
            const price = card.getAttribute('data-price');
            const description = card.getAttribute('data-description');

            modalTitle.textContent = title || '';
            if (photo) {
                modalPhoto.src = photo + '.jpg'; // Добавляем расширение файла (предполагаем .jpg; если другой формат — измените)
                modalPhoto.style.display = 'block';
                modalPhoto.alt = title || '';
            } else {
                modalPhoto.style.display = 'none';
            }
            modalPrice.textContent = price || '';
            modalDescription.textContent = description || '';

            modal.style.display = 'flex'; // Открываем модал
        }

        // Обработчики для карточек услуг
        document.querySelectorAll('.service-card').forEach(card => {
            card.style.cursor = 'pointer';
            card.addEventListener('click', () => openModal(card));
        });

        // Обработчики для карточек ритуальных принадлежностей
        document.querySelectorAll('.ritual-card').forEach(card => {
            card.style.cursor = 'pointer';
            card.addEventListener('click', () => openModal(card));
        });

        // Закрытие модального окна
        modalClose.addEventListener('click', () => modal.style.display = 'none');
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
     
        
  document.getElementById('appointmentForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const form = e.target;
    const messageDiv = document.getElementById('form-message');
    const submitBtn = form.querySelector('.submit-btn');
    
    // Собираем данные
    const formData = new FormData(form);
    
    // Блокируем кнопку
    submitBtn.disabled = true;
    submitBtn.textContent = 'Отправка...';
    messageDiv.textContent = '';
    
    try {
        const response = await fetch('submit_application.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (response.ok) {
            messageDiv.style.color = '#07374a';
            messageDiv.textContent = result.message;
            form.reset();
        } else {
            messageDiv.textContent = result.error || 'Ошибка отправки';
        }
    } catch (err) {
        messageDiv.textContent = 'Ошибка соединения с сервером';
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Оставить заявку на приём';
    }
});
    </script>
</body>
</html>

