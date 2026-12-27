<?php
declare(strict_types=1);
/** Подвал сайта: контакты, навигация, служебные ссылки. */
?>
</main>

<footer class="site-footer">
    <div class="container footer__grid">
        <div class="footer__col">
            <a class="logo logo--footer" href="index.php">
                <span class="logo__mark" aria-hidden="true">Р</span>
                <span class="logo__text"><strong>Резонанс</strong><small>PR-агентство полного цикла</small></span>
            </a>
            <p class="footer__about">Стратегические коммуникации, медиа-рилейшнз, digital-реклама и брендинг для компаний, которые хотят слышать и слышать правильно.</p>
        </div>
        <div class="footer__col">
            <h4>Разделы</h4>
            <ul>
                <li><a href="about.php">О агентстве</a></li>
                <li><a href="services.php">Услуги</a></li>
                <li><a href="cases.php">Кейсы</a></li>
                <li><a href="blog.php">Блог</a></li>
                <li><a href="news.php">Новости</a></li>
            </ul>
        </div>
        <div class="footer__col">
            <h4>Клиентам</h4>
            <ul>
                <li><a href="contacts.php">Контакты и форма связи</a></li>
                <li><a href="search.php">Поиск по сайту</a></li>
                <li><a href="account.php">Личный кабинет</a></li>
                <li><a href="sitemap.php">Карта сайта</a></li>
                <li><a href="theme.php?to=<?= theme_is_blind() ? 'std' : 'blind' ?>&amp;back=<?= e(current_path()) ?>"><?= theme_is_blind() ? 'Обычная версия' : 'Версия для слабовидящих' ?></a></li>
            </ul>
        </div>
        <div class="footer__col">
            <h4>Контакты</h4>
            <ul class="footer__contacts">
                <li><a href="tel:+74951204567"><?= e(SITE_PHONE) ?></a></li>
                <li><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
                <li><?= e(SITE_ADDRESS) ?></li>
                <li>Пн–Пт с 10:00 до 19:00</li>
            </ul>
        </div>
    </div>
    <div class="container footer__bottom">
        <span>© 2026 PR-агентство «Резонанс». Учебный проект по производственной (эксплуатационной) практике.</span>
        <a href="sitemap.php">Карта сайта</a>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
