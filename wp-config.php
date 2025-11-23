<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'wordpress' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'root' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', '' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '>}o)&`qCP@@%Gag>DLQknuXs3/EN3?P(CEuDPo(iwFH;hC.$;vG;wXTt1lI4NB ;' );
define( 'SECURE_AUTH_KEY',  'eB)C7c;q:a]z+7b(0%XlI&,Oh+fY:0YS6rFd@uJ7$t9tbFKp>lW%]|ekQ*%gr<@*' );
define( 'LOGGED_IN_KEY',    'TCa6Td*-mm_DkN]o~cX75m16&`ohQx0WsG{Uye*{-%:IT-^,2 Q8_}`6Wsc}7MS=' );
define( 'NONCE_KEY',        '4-8..#^ae5-g%5qFiRF+)Zptg!KkBB&|$wvk_PilM!{cR=nBa)p-lG+WuBcUKwI,' );
define( 'AUTH_SALT',        'al[,c@D3=7Q7eDqV#x)|eEi4!ik*pSaXn&d#}r|vs3,h8xbP8w(nf1T#sz$l-E|N' );
define( 'SECURE_AUTH_SALT', 'X:r[rLok`5YP>%FQA/&r(}<KJv(ki?*~`i[^w=--5^oMZK9cX_2p,l8WysHje@(G' );
define( 'LOGGED_IN_SALT',   'Va2_sy>@cvd?U{m5dyPt#hu40Z^5;bh*N8a>BCIgk9Rk#j,#=MY.#V^7zLs3!a/#' );
define( 'NONCE_SALT',       'RB~xo4m$j:Ml(V3{c03w[{*)*GBF#/Zl%gCk~X_Fk[Esk7+v*>9(gkY9yk@LgM+p' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 *
 * В процессе установки указанный префикс добавляется к именам таблиц базы данных.
 * Если изменить это значение после установки WordPress, то сайт снова перейдёт
 * в режим установки.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
