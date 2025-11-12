<?php

global $wpdb;
$tablename = $wpdb->prefix."rgbee_override_titles";

// Удаляем запись
if(isset($_GET['delete_id'])){
    $delid = $_GET['delete_id'];
    $wpdb->query("DELETE FROM ".$tablename." WHERE id=".$delid);
}

?>
<h1>Все замены</h1>

<table width='100%' border='1' style='border-collapse: collapse;'>
    <tr>
        <th>№</th>
        <th>URL</th>
        <th>Новый Title</th>
        <th>Новый Description</th>
        <th>Новый H1</th>
    </tr>
    <?php
    // Получаем записи и, если они есть, выводим
    $entriesList = $wpdb->get_results("SELECT * FROM ".$tablename." order by id desc");
    if(count($entriesList) > 0){
        $count = 1;
        foreach($entriesList as $entry){
            $id = $entry->id;
            $url = $entry->url;
            $new_title = $entry->new_title;
            $new_description = $entry->new_description;
            $new_h1 = $entry->new_h1;
            echo "<tr>
      <td>".$count."</td>
      <td>".$url."</td>
      <td>".$new_title."</td>
      <td>".$new_description."</td>
      <td>".$new_h1."</td>
      <td><a href='?page=allentries&delete_id=".$id."'>Удалить</a></td>
      </tr>
      ";
            $count++;
        }
    }else{
        echo "<tr><td colspan='5'>Нет записей</td></tr>";
    }
    ?>
</table>