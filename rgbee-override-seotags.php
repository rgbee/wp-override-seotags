<?php
/**
 * Plugin Name: RGBee Override SEO Tags
 * Description: Простой плагин для перезаписи тегов Title, Description, H1
 * Version:     1.0.0
 * Author: Александр Курков
 * Author URI: https://rgbee.ru
 */

// Создаем таблицу
function rgbee_override_titles_table() {
    global $wpdb;

    $charset_collate = $wpdb->get_charset_collate();
    $tablename = $wpdb->prefix . "rgbee_override_titles";

    $sql = "CREATE TABLE $tablename (
        id int(11) NOT NULL AUTO_INCREMENT,
        url varchar(255) NOT NULL,
        new_title varchar(255) NOT NULL,
        new_description varchar(255) NOT NULL,
        new_h1 varchar(255) NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

register_activation_hook(__FILE__, 'rgbee_override_titles_table');

// Добавляем меню
add_action("admin_menu", "rgbee_override_titles_menu");
function rgbee_override_titles_menu() {
    add_menu_page(
        "Override SEO Tags",
        "Override SEO Tags",
        "manage_options",
        "rgbee_override_titles",
        "displayList",
        "dashicons-email-alt"
    );
    add_submenu_page(
        "rgbee_override_titles",
        "Все записи",
        "Все записи",
        "manage_options",
        "allentries",
        "displayList"
    );
    add_submenu_page(
        "rgbee_override_titles",
        "Добавить запись",
        "Добавить запись",
        "manage_options",
        "addnewentry",
        "addEntry"
    );
    remove_submenu_page('rgbee_override_titles', 'rgbee_override_titles');
}

// Функции вывода
function displayList() {
    include "displaylist.php";
}

function addEntry() {
    include "addentry.php";
}

// Основная функция проверки и применения правил
function rgbee_check_override_titles() {
    // Получаем текущий URL
    $request_uri = $_SERVER['REQUEST_URI'];
    $request_uri = rtrim($request_uri, '/');
    
    // Если главная страница - используем "/"
    if ($request_uri == '') {
        $request_uri = '/';
    }

    global $wpdb;
    $tablename = $wpdb->prefix . "rgbee_override_titles";
    
    // Экранируем URL для безопасности
    $escaped_url = esc_sql($request_uri);
    $entriesList = $wpdb->get_results("SELECT * FROM " . $tablename . " WHERE url = '" . $escaped_url . "'");

    if (!empty($entriesList)) {
        $new_title = $entriesList[0]->new_title . ' - ' . get_bloginfo();
        $new_description = $entriesList[0]->new_description;
        $new_h1 = $entriesList[0]->new_h1;
        
        // Фильтр для Title
        add_filter('pre_get_document_title', function($title) use ($new_title) {
            return $new_title;
        }, 999);
        
        // Мета-description
        add_action('wp_head', function() use ($new_description) {
            echo "<meta name=\"description\" content=\"" . esc_attr($new_description) . "\">";
        });
        
        // Фильтры для H1
        if( is_singular() ){
            // Для одиночных записей и страниц
            add_filter('the_title', function($title, $id = null) use ($new_h1) {
                if (in_the_loop() && is_main_query()) {
                    return $new_h1;
                }
                return $title;
            }, 10, 2);
        } else {
            // Для архивов, категорий и т.д.
            add_filter('woocommerce_page_title', function($title) use ($new_h1) {
                return $new_h1;
            });
            
            add_filter('get_the_archive_title', function($title) use ($new_h1) {
                return $new_h1;
            });
            
            add_filter('avada_page_title_bar_contents', function($title) use ($new_h1) {
                return $new_h1;
            });
            
            add_filter('post_type_archive_title', function($title) use ($new_h1) {
                return $new_h1;
            });
            
            add_filter('elementor/utils/get_the_archive_title', function($title) use ($new_h1) {
                return $new_h1;
            });
            
            add_filter('single_cat_title', function($title) use ($new_h1) {
                return $new_h1;
            });
            
            add_filter('single_tag_title', function($title) use ($new_h1) {
                return $new_h1;
            });
            
            add_filter('single_term_title', function($title) use ($new_h1) {
                return $new_h1;
            });
        }
    }
}

// Запускаем проверку на правильном хуке
add_action('wp', 'rgbee_check_override_titles');