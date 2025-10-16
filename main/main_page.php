<?php

$query = "SELECT t.title AS title,t.content AS content,t.id AS id
			FROM topics AS t 
			JOIN users AS u ON t.users_id = u.id
			WHERE u.status != 'ban'";	
$res = mysqli_query($link_to_base, $query) or die(mysqli_error($link));

for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

$content = '';
foreach ($data as $page) {
	$content .= '
		<div>
			<a href="/topic?id=' . $page['id'] . '"><h2>' . $page["title"] . '</h2></a><p>
            ' . $page["content"] . '</p>
		</div>
	';
}

$page = [
	'title' => 'список всех топиков',
	'content' => $content . '<a href="create">Создать тему</a>'
];

return $page;
