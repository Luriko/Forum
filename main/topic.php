<?php
$id = $_GET['id'];
$query_comments = "SELECT t.title AS title,t.content AS content, u.login AS user,c.comment AS comment
FROM comments AS c
JOIN topics AS t ON t.id = c.topic_id
JOIN users AS u ON u.id = c.user_id
WHERE t.id = '$id' AND u.status != 'ban'";
$res_comments = mysqli_query($link_to_base, $query_comments) or die(mysqli_error($link));
$topic = mysqli_fetch_assoc($res_comments);
if ($topic) {
  $query_comments = "SELECT t.title AS title,t.content AS content, u.login AS user,c.comment AS comment, u.status AS status
FROM comments AS c
JOIN topics AS t ON t.id = c.topic_id
JOIN users AS u ON u.id = c.user_id
WHERE t.id = '$id'";
$res_comments = mysqli_query($link_to_base, $query_comments) or die(mysqli_error($link));
  for ($data = []; $row = mysqli_fetch_assoc($res_comments); $data[] = $row);
  
  $content = '';
  foreach ($data as $page) {
    $content .= '
      <div>
        <h2>' . $page["title"] . '</h2><p>
        ' . $page["content"] . '</p>';
        break;
  }
  
  foreach ($data as $page) {
    if ($page['status'] != 'ban') {
      $content .= '
          <p class="comment"><b class="name">' . $page["user"] . '</b><br>' . $page['comment'] . '</p>';
    }
  }
  $content .= "</div><form method='POST'><label for=''>Оставить комментарий<input type='text' name='comment'></label><input type='submit'></form>";
  $content .= '<a href="/main_page">Главная</a>';
  $page = [
    'title' => 'список всех топиков',
    'content' => $content
  ];
  
  return $page;
}
else{
  $query_topic = "SELECT t.title,t.content
FROM topics AS t 
JOIN users AS u ON t.users_id = u.id
WHERE u.status != 'ban' AND t.id = '$id'";
  $res_topic = mysqli_query($link_to_base, $query_topic) or die(mysqli_error($link_to_base));

  for ($data = []; $row = mysqli_fetch_assoc($res_topic); $data[] = $row);
  
  $content = '';
  foreach ($data as $page) {
    $content .= '
      <div>
        <h2>' . $page["title"] . '</h2><p>
        ' . $page["content"] . '</p></div>';
        break;
  }
  $content .= "<form method='POST'><label for=''>Оставить комментарий<input type='text' name='comment'></label><input type='submit'></form>";
  $content .= '<a href="/main_page">Главная</a>';
  $page = [
    'title' => 'список всех топиков',
    'content' => $content	
  ];
  
  return $page;
}