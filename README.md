# 🎬 FilmKeeper

**FilmKeeper** — це веб-додаток на PHP з використанням **PDO** для роботи з базою даних **MySQL**.  
Додаток дозволяє зберігати, переглядати та керувати інформацією про фільми.  
Передбачена система авторизації, щоб кожен користувач міг вести власну колекцію.

---

## 🚀 Функціонал

- 📝 Реєстрація користувача (**Sign Up**)
- 🔐 Авторизація користувача (**Sign In**)
- ➕ Додавання фільму вручну або через імпорт з файлу
- 📃 Відображення списку фільмів користувача
- 🔍 Пошук фільмів за назвою або актором
- 🗑 Видалення фільму
- 📌 Сесії PHP для збереження входу користувача
- ✅ Валідація даних перед додаванням у базу
- 🛡 Захист від SQL-ін’єкцій завдяки **Prepared Statements (PDO)**

---

## 🛠 Інструкція з запуску

### 1️⃣ Встановлення та налаштування MySQL
Якщо MySQL ще не встановлено:
1. Завантажити дистрибутив з [офіційного сайту MySQL](https://dev.mysql.com/downloads/).
2. Створити в кореневому каталозі папку **`data`**.
3. Створити файл **`my.ini`** (у кореневому каталозі MySQL) з вмістом:

   ```ini
   [mysqld]
   basedir="C:\Program Files\MySQL\mysql-8.0.43-winx64"
   datadir="C:\Program Files\MySQL\mysql-8.0.43-winx64\data\"
   port=3306
   max_connections=200
   character-set-server=utf8mb4
   default-storage-engine=INNODB

   [mysql]
   default-character-set=utf8mb4

   [client]
   port=3306
   default-character-set=utf8mb4
4. Додати шлях до папки bin у PATH змінних середовища.
5. У командному рядку виконати:
   mysqld --initialize --console
   mysqld --console
   mysqld -install MySQL
   net start MySQL
   mysql -u root -p

6. Розархівувати папку з додатком.
7. Імпортувати базу даних через phpMyAdmin або іншим зручним способом.
8. У директорії public виконати команду: Start-Process php -ArgumentList "-S localhost:8070 router.php"

Після цього додаток буде доступний за адресою: http://localhost:8070
