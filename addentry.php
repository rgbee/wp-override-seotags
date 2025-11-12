<?php

global $wpdb;

// Добавляем запись
if(isset($_POST['submit'])){
    $url = rtrim(sanitize_text_field($_POST['url']), '/');
    $new_title = sanitize_text_field($_POST['new_title']);
    $new_description = sanitize_text_field($_POST['new_description']);
    $new_h1 = sanitize_text_field($_POST['new_h1']);
    $tablename = $wpdb->prefix."rgbee_override_titles";

    if($url != ''){
        $check_data = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM ".$tablename." WHERE url = %s", 
            $url
        ));
        
        if(count($check_data) == 0){
            $wpdb->insert(
                $tablename,
                array(
                    'url' => $url,
                    'new_title' => $new_title,
                    'new_description' => $new_description,
                    'new_h1' => $new_h1
                ),
                array('%s', '%s', '%s', '%s')
            );
            echo "<div class='notice notice-success'><p>Запись добавлена</p></div>";
        } else {
            echo "<div class='notice notice-warning'><p>Запись для этого URL уже существует</p></div>";
        }
    }
}

?>
<h1>Добавить запись</h1>
<form method='post' action=''>
    <table>

        <tr>
            <td>URL</td>
            <td><input type='text' name='url'></td>
            <td><em>относительный путь (без домена), начиная со слеша. Например, "/category/page"</em></td>
        </tr>
        <tr>
            <td>Новый Title</td>
            <td><input type='text' name='new_title'></td>
        </tr>
        <tr>
            <td>Новый Description</td>
            <td><input type='text' name='new_description'></td>
        </tr>
        <tr>
            <td>Новый H1</td>
            <td><input type='text' name='new_h1'></td>
        </tr>

        <tr>
            <td>&nbsp;</td>
            <td><input type='submit' name='submit' value='Добавить'></td>
        </tr>
    </table>
</form>