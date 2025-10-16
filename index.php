<?php
require('link.php');
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL);

$url = $_SERVER['REQUEST_URI'];



// echo $layout;
$layout = file_get_contents('layout.php');
// $layout = str_replace('{{ header }}', "<a href='registrarion'>Войти</a>", $layout);

if ($_SESSION['status'] == 'ban') {
	echo '<p class="ban">вы были забанены</p>';
}

if (preg_match('#^/$#', $url, $params)) {
	header('Location: reg');
}
if (preg_match('#^/reg$#', $url, $params)) {
	session_destroy();
	session_start();
	$layout  = file_get_contents('layout.php');
	$content = file_get_contents('main' . $url . '.php');



	$layout = file_get_contents('layout.php');
	$layout = str_replace('{{ title }}', $content, $layout);
	$layout = str_replace('{{ content }}', $content, $layout);
	echo $layout;

	if (!empty($_POST)) {
		if ($_POST['password'] == $_POST['confirm']) {
			$login = mysqli_real_escape_string($link_to_base, $_POST['login']);
			$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
			$name = mysqli_real_escape_string($link_to_base, $_POST['name']);


			$query_add = "INSERT INTO `users`(login, pass, name) VALUES ('$login','$pass','$name')";
			$res_add = mysqli_query($link_to_base, $query_add);

			$query_get_status = "SELECT * FROM `users` WHERE login = '$login' LIMIT 1";
			$res_get_status = mysqli_query($link_to_base, $query_get_status);

			$user = mysqli_fetch_assoc($res_get_status);
			$_SESSION['login'] = $login;
			$_SESSION['status'] = $user['status'];
			$_SESSION['id'] = $user['id'];


			var_dump($_SESSION['status']);
			$_POST = array();

			header('Location: main_page');
			die();
		} else {
			echo "не совпадают пароли";
		}
	}
}

if (preg_match('#^/main_page$#', $url, $params)) {
	$page = include __DIR__ . '/main/main_page.php';
	$layout  = file_get_contents('layout.php');
	$content = file_get_contents('main' . $url . '.php');



	$layout = file_get_contents('layout.php');
	$layout = str_replace('{{ title }}', $page['title'], $layout);
	$layout = str_replace('{{ content }}', $page['content'], $layout);

	echo $layout;
}
if (preg_match('#^/topic#', $url, $params)) {
	$page = include __DIR__ . '/main/topic.php';
	$layout  = file_get_contents('layout.php');
	$content = file_get_contents('main' . "/topic" . '.php');

	$layout = file_get_contents('layout.php');
	$layout = str_replace('{{ title }}', $page['title'], $layout);
	$layout = str_replace('{{ content }}', $page['content'], $layout);
	if (isset($_POST['comment']) && !empty($_POST['comment']) && isset($_SESSION['id']) && !empty($_SESSION['id']) && isset($_SESSION['status']) && !empty($_SESSION['status'])) {
		if ($_SESSION['status'] != 'banned') {
			$comment = $_POST['comment'];
			$user_id = $_SESSION['id'];
			$topic_id = $_GET['id'];

			$query_add_comment = "INSERT INTO `comments`(`user_id`, `topic_id`, `comment`) VALUES ('$user_id','$topic_id','$comment')";
			$res_add_comment = mysqli_query($link_to_base, $query_add_comment) or die(mysqli_error($link_to_base));

			header("Refresh:0");
		}
	}
	echo $layout;
}
if (preg_match('#^/exit#', $url, $params)) {

	$content = file_get_contents('main' . $url . '.php');



	$layout = str_replace('{{ title }}', $content, $layout);
	$layout = str_replace('{{ content }}', $content, $layout);
	echo $layout;

	if (!empty($_POST)) {
		$login = $_POST['login'];
		$query = "SELECT * FROM users WHERE login='$login'"; // получаем юзера по логину

		$res = mysqli_query($link_to_base, $query);
		$user = mysqli_fetch_assoc($res);


		if (!empty($user)) {
			$hash = $user['pass']; // соленый пароль из БД
			$_SESSION['login'] = $login;
			$_SESSION['status'] = $user['status'];
			$_SESSION['id'] = $user['id'];
			// Проверяем соответствие хеша из базы введенному паролю
			if (password_verify($_POST['pass'], $hash)) {
				$login = mysqli_real_escape_string($link_to_base, $_POST['login']);
				$pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

				$query = "SELECT * FROM users WHERE login = '$login' AND pass = '$pass'";
				$res = mysqli_query($link_to_base, $query) or die(mysqli_error($link_to_base));
				$query_get_status = "SELECT status , login FROM users  WHERE login = '$login'";
				$res_get_status = mysqli_query($link_to_base, $query) or die(mysqli_error($link_to_base));
				$row = $res_get_status->fetch_assoc();
				echo $row[' status'];
				echo $row['login'];
				header('Location: main_page');
				die();
			} else {
				echo "не совпадают пароли";
			}
		}
	}
}

if (preg_match('#^/create#', $url, $params)) {
	$layout  = file_get_contents('layout.php');
	$content = file_get_contents('main' . $url . '.php');

	$layout = file_get_contents('layout.php');
	$layout = str_replace('{{ title }}', $content, $layout);
	$layout = str_replace('{{ content }}', $content, $layout);
	echo $layout;
	if (!empty($_POST)) {
		$h1Title = $_POST['title'];
		$pTitle = $_POST['content'];
		$user_id = $_SESSION['id'];
		$query_add = "INSERT INTO `topics` (`title`, `content`,`users_id`) VALUES ('$h1Title', '$pTitle','$user_id')";
		$result_add = $link_to_base->query($query_add);

		//$result = mysqli_query($link_to_base, $query_add) or die(mysqli_error($link_to_base));

		if ($result_add) {
			if (isset($_POST['title'])) {

				header("Location: main_page");
			}
			die();
		} else {
			echo 'Ошибка при создании статьи: ' . $link_to_base->error;
		}
	}
}
if (preg_match('#^/moder#', $url, $params)) {
	if ($_SESSION['status'] == 'moderator' || $_SESSION['status'] == 'admin') {
		$page = include __DIR__ . '/main/moder.php';
		$layout  = file_get_contents('layout.php');
		$content = file_get_contents('main' . $url . '.php');



		$layout = file_get_contents('layout.php');
		$layout = str_replace('{{ title }}', $page['title'], $layout);
		$layout = str_replace('{{ content }}', $page['content'], $layout);

		echo $layout;
		if (isset($_POST['delete_btn'])) {
			$checkboxes = $_REQUEST['checkboxes'];
			$deleteIds = [];
			foreach ($checkboxes as $id => $value) {
				if ($value) {
					$deleteIds[] = $id;
				}
			}

			if (!empty($deleteIds)) {
				$deleteIdsStr = implode(',', $deleteIds);


				$delete_query = "DELETE FROM `topics` WHERE id IN ($deleteIdsStr)";
				$result = mysqli_query($link_to_base, $delete_query);

				if ($result) {
					header("Location: moder");
				}
				die();
			}
		}
		if (isset($_POST['BAN'])) {
			$checkboxes = $_REQUEST['checkboxes'];
			$deleteIds = [];
			foreach ($checkboxes as $id => $value) {
				if ($value) {
					$deleteIds[] = $id;
				}
			}

			if (!empty($deleteIds)) {
				$deleteIdsStr = implode(',', $deleteIds);


				$delete_query = "UPDATE `users` SET `status`='ban' WHERE id IN ($deleteIdsStr)";
				$result = mysqli_query($link_to_base, $delete_query);

				if ($result) {
					header("Location: moder");
				}
				die();
			}
		}
	} else {
		header("Location: main_page");
	}
}

if (preg_match('#^/admin#', $url, $params)) {
	if ($_SESSION['status'] == 'admin') {

		$page = include __DIR__ . '/main/admin.php';
		$layout  = file_get_contents('layout.php');
		$content = file_get_contents('main' . $url . '.php');



		$layout = file_get_contents('layout.php');
		$layout = str_replace('{{ title }}', $page['title'], $layout);
		$layout = str_replace('{{ content }}', $page['content'], $layout);

		// echo $layout;
		if (isset($_POST['delete_btn_Mess'])) {
			$checkboxes = $_REQUEST['checkboxes'];
			$deleteIds = [];
			foreach ($checkboxes as $id => $value) {
				if ($value) {
					$deleteIds[] = $id;
				}
			}

			if (!empty($deleteIds)) {
				$deleteIdsStr = implode(',', $deleteIds);


				$delete_query = "DELETE FROM `topics` WHERE id IN ($deleteIdsStr)";
				$result = mysqli_query($link_to_base, $delete_query);

				if ($result) {
					header("Location: admin");
				}
				die();
			}
		}
		if (isset($_POST['saveButton_Mess'])) {
			$query_update = "SELECT * FROM `topics`";
			$res = $link_to_base->query($query_update);
			while ($row = $res->fetch_assoc()) {
				$h1Title = $row['title'];
				$pTitle = $row['content'];
				$id = $row['id'];

				if ($h1Title != $_POST["title"][$id] || $pTitle != $_POST["content"][$id]) {
					$title_ins = $_POST["title"][$id];
					$text_ins = $_POST["content"][$id];
					$sql = "UPDATE `topics` SET `title`='$title_ins', `content`='$text_ins' WHERE `id`='$id'";
					if ($link_to_base->query($sql) === true) {
						header("Refresh:0");
					} else {
						echo "<p>Ошибка при обновлении данных</p>" . $link->error;
					}
				}
			}
		}
		if (isset($_POST['delete_btn_User'])) {
			$checkboxes = $_REQUEST['checkboxes'];
			$deleteIds = [];
			foreach ($checkboxes as $id => $value) {
				if ($value) {
					$deleteIds[] = $id;
				}
			}

			if (!empty($deleteIds)) {
				$deleteIdsStr = implode(',', $deleteIds);


				$delete_query = "DELETE FROM `users` WHERE id IN ($deleteIdsStr)";
				$result = mysqli_query($link_to_base, $delete_query);

				if ($result) {
					header("Refresh:0");
					die();
				}
			}
		}
		if (isset($_POST['saveButton_User'])) {
			$query_update = "SELECT * FROM `users`";
			$res = $link_to_base->query($query_update);
			while ($row = $res->fetch_assoc()) {
				$login = $row['login'];
				$name = $row['name'];
				$status = $row['status'];
				$id = $row['id'];

				if ($login != $_POST["login"][$id] || $name != $_POST["name"][$id] || $status != $_POST["status"][$id]) {
					$login = $_POST["login"][$id];
					$name = $_POST["name"][$id];
					$status = $_POST["status"][$id];
					$sql = "UPDATE `users` SET `login`='$login', `name`='$name',`status`='$status' WHERE `id`='$id'";
					if ($link_to_base->query($sql) === true) {
						header("Location: admin");
					} else {
						echo "<p>Ошибка при обновлении данных</p>" . $link->error;
					}
				}
			}
		}
		if (isset($_POST['delete_btn_Comment'])) {
			$checkboxes = $_REQUEST['checkboxes'];
			$deleteIds = [];
			foreach ($checkboxes as $id => $value) {
				if ($value) {
					$deleteIds[] = $id;
				}
			}

			if (!empty($deleteIds)) {
				$deleteIdsStr = implode(',', $deleteIds);


				$delete_query = "DELETE FROM `comments` WHERE id IN ($deleteIdsStr)";
				$result = mysqli_query($link_to_base, $delete_query);

				if ($result) {
					header("Location: admin");
				}
				die();
			}
		}
		if (isset($_POST['saveButton_Comment'])) {

			$query_update = "SELECT c.id ,c.user_id,u.login AS user,c.comment AS comment
										  FROM comments AS c
										  JOIN topics AS t ON t.id = c.topic_id 
										  JOIN users AS u ON u.id = c.user_id";
			$res = $link_to_base->query($query_update);
			while ($row = $res->fetch_assoc()) {
				$comment = $row['comment'];
				$id = $row['id'];

				if ($comment != $_POST["comment"][$id]) {
					$comment = $_POST["comment"][$id];
					$sql = "UPDATE `comments` SET `comment`='$comment' WHERE `id`='$id'";
					if ($link_to_base->query($sql) === true) {
						echo "<p>Данные успешно изменено</p>";
					} else {
						echo "<p>Ошибка при обновлении данных</p>" . $link->error;
					}
				}
			}
		}
		echo $layout;
	} else {
		header("Location: main_page");
	}
}
