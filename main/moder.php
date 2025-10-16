<?php
    $query = "SELECT * FROM `topics`";
    $res = mysqli_query($link_to_base, $query) or die(mysqli_error($link));
    for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

$content = '';
foreach ($data as $page) {
	$content.='<form method="POST" action="">
			    <h2>' . $page["title"] . '</h2><p>
                ' . $page["content"] . '</p>
		        </div>
                <input type="checkbox" name="checkboxes['.$page['id'].']" class="del">
        <br> ';
}
  $content.='<input type="submit" name="delete_btn" value="Удалить"> </form> ';
  $query_user = "SELECT * FROM `users` WHERE status='user' or  status='ban'";
  $res_user = mysqli_query($link_to_base, $query_user) or die(mysqli_error($link));
  for ($data = []; $row = mysqli_fetch_assoc($res_user); $data[] = $row);
  foreach ($data as $page) {
	$content.='<form method="POST" action="">
    <<p> Логин: '.$page['login'].'</p>
    <p>Имя: '.$page['name'].'</p>
    <p>Статус: '.$page['status'].'</p>
        <input type="checkbox" name="checkboxes['.$page['id'] .'] class="del">';
}
$content.='<input type="submit" name="BAN" value="Банить"> </form> ';
        $page = [
            'title' => 'Модератор',
            'content' => $content . '<br><a href="exit">Назад</a>'
        ];
        
        return $page;