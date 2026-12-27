<?php
declare(strict_types=1);

/**
 * Конфигурация сайта PR-агентства «Резонанс».
 * Проект учебный (производственная эксплуатационная практика, 38.03.05).
 */

const SITE_NAME     = 'Резонанс';
const SITE_TAGLINE  = 'PR-агентство полного цикла';
const SITE_EMAIL    = 'hello@rezonans-agency.ru';
const SITE_PHONE    = '+7 (495) 120-45-67';
const SITE_ADDRESS  = '101000, г. Москва, ул. Мясницкая, д. 24/7, офис 312';
const DATA_DIR      = __DIR__ . '/data';

const ROLE_TITLES = [
    'admin'  => 'Администратор',
    'editor' => 'Контент-менеджер',
    'user'   => 'Клиент',
];
