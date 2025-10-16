<?php
    $query = "SELECT * FROM `topics`";
    $res = mysqli_query($link_to_base, $query) or die(mysqli_error($link));
    for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

$content = '';
foreach ($data as $page) {
	$content.='<form method="POST" action="">
			    
        <label for="title">Заголовок:</label>
        <input type="text" name="title['.$page['id'] .']" id="h1Title" value="'.$page['title'] .'" onchange="activateButton()"><br>
  
        <label for="link"> Текст:</label><br>
        <textarea cols="30" rows="10" name="content['.$page['id'] .']" id="p_get" onchange="activateButton()">'. $page['content'] .'</textarea><br> 
        <input type="checkbox" name="checkboxes['.$page['id'] .']" class="del">
        <br> ';
}
  $content.='<input type="submit" name="delete_btn_Mess" value="Удалить"> <input type="submit" name="saveButton_Mess" value="Сохранить"id="saveButton"></form> ';

  $query_user = "SELECT * FROM `users`";
$res_user = mysqli_query($link_to_base, $query_user) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res_user); $data[] = $row);

foreach ($data as $page) {
	$content.='<form method="POST" action="">
    <label for="">Логин</label>
    <input name="login['.$page['id'] .']" value="'.$page['login'].'">
    <label for="">Имя
        <input type="name" name="name['.$page['id'] .']"  value="'.$page['name'].'">
    </label>
    <label for="">Статус
        <input type="name" name="status['.$page['id'] .']"  value="'.$page['status'].'">
    </label>
        <input type="checkbox" name="checkboxes['.$page['id'] .']" class="del">
        <br> ';
}
  $content.='<input type="submit" name="delete_btn_User" value="Удалить"> <input type="submit" name="saveButton_User" value="Сохранить"id="saveButton"></form> ';
  
$query_topics = "SELECT c.id ,c.user_id,u.login AS user,c.comment AS comment
FROM comments AS c
JOIN topics AS t ON t.id = c.topic_id 
JOIN users AS u ON u.id = c.user_id";
$res_topics = mysqli_query($link_to_base, $query_topics) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res_topics); $data[] = $row);

foreach ($data as $page) {
	$content.='<form method="POST" action="">
    <label for="">Пользователь</label>
    <input name="user['.$page['user_id'] .']" value="'.$page['user'].'">
    <label for="">Коммент
        <input name="comment['.$page['id'] .']"  value="'.$page['comment'].'">
    </label>

        <input type="checkbox" name="checkboxes['.$page['id'] .']" class="del">
        <br> ';
}
  $content.='<input type="submit" name="delete_btn_ Comment" value="Удалить"> <input type="submit" name="saveButton_Comment" value="Сохранить"id="saveButton"></form> ';
        $page = [
            'title' => 'admin',
            'content' => $content . '<br><a href="exit">Назад</a>'
        ];
        
        return $page;