<?
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 
    error_reporting(E_ALL);
    require_once('C:\OSPanel\domains\forum\link.php');
if (empty($_POST)) {
    ?>

        <form action="" method="POST">
            <h1>Создание темы</h1>
            <label for="">Название</label>
            <input name="title" required><br>
            <label for="link"> Текст:</label><br>
        <textarea cols="30" rows="10"  name="content" id="pTitle"></textarea><br>
            <input type="submit">
        </form>

    <?
}

