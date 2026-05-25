
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container">
        <h2>Новая заявка на бронирование</h2>
        <form action="add_app_config.php" method="POST">
            <select name="room" required>
                <option>Аудитория</option>
                <option>Коворкинг</option>
                <option>Кинозал</option>
            </select>
            <input name="date" type="datetime-local" required>
            <select name="pay" required>
                <option>Безналичный расчет</option>
                <option>Банковская карта</option>
                <option>Наличные</option>
            </select>
            <button name="go">Отправить заявку</button>
        </form>
    </div>
</body>
</html>