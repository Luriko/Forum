<?
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 
    error_reporting(E_ALL);
    require_once('C:\OSPanel\domains\forum\link.php');
if (empty($_POST)) {
    ?>

        <form action="" method="POST">
            <h1>Зарегистрироваться</h1>
            <label for="">Логин</label>
            <input name="login" required>
            <label for="">Пароль
                <input name="password" type="password" required>
            </label>
            <label for="">Подтвердите пароль
                <input name="confirm" type="password">
            </label>
            <label for="">Имя
                <input type="name" name="name" required>
            </label>
            <input type="submit">
        </form>
        <a href="exit">Уже зарегестрировались?</a>

    <?
}

