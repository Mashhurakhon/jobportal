-- База данных сайта Career Finder для MySQL / MariaDB.
-- Импорт: phpMyAdmin -> Импорт -> выбрать этот файл.

SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS employment CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE employment;

CREATE TABLE professions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    profession VARCHAR(100) NOT NULL UNIQUE,
    icon VARCHAR(50) NOT NULL
);

CREATE TABLE regions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    locality VARCHAR(100) NOT NULL UNIQUE
);

-- role: applicant (соискатель), employer (работодатель), admin
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vacancies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    profession_id INT NOT NULL,
    region_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    company VARCHAR(150) NOT NULL,
    info TEXT NOT NULL,
    payment INT NOT NULL,
    experience INT NOT NULL DEFAULT 0,
    status VARCHAR(50) NOT NULL,
    education VARCHAR(50) NOT NULL,
    schedule VARCHAR(50) NOT NULL,
    occupation VARCHAR(50) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (profession_id) REFERENCES professions (id),
    FOREIGN KEY (region_id) REFERENCES regions (id)
);

-- у каждого соискателя одно резюме
CREATE TABLE resumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    lastname VARCHAR(50) NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    middlename VARCHAR(50) NOT NULL DEFAULT '',
    age INT NOT NULL,
    gender VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL,
    address VARCHAR(200) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    prof VARCHAR(100) NOT NULL,
    education VARCHAR(50) NOT NULL,
    experience INT NOT NULL DEFAULT 0,
    info TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- отклик: один соискатель откликается на вакансию один раз
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vacancy_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'новый',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (vacancy_id, user_id),
    FOREIGN KEY (vacancy_id) REFERENCES vacancies (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- сообщения со страницы "Контакты"
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Справочники
INSERT INTO professions (profession, icon) VALUES
    ('Информационные технологии', 'flaticon-high-tech'),
    ('Дизайн', 'flaticon-tour'),
    ('Продажи и маркетинг', 'flaticon-report'),
    ('Строительство', 'flaticon-helmet'),
    ('Образование', 'flaticon-content'),
    ('Медицина', 'flaticon-cms'),
    ('Финансы и бухгалтерия', 'flaticon-real-estate'),
    ('Транспорт и логистика', 'flaticon-app');

INSERT INTO regions (locality) VALUES
    ('Душанбе'),
    ('Худжанд'),
    ('Бохтар'),
    ('Куляб'),
    ('Хорог'),
    ('Истаравшан'),
    ('Турсунзаде'),
    ('Вахдат'),
    ('Гиссар'),
    ('Пенджикент');

-- Демонстрационные аккаунты, пароль у всех: demo12345 (на опубликованном сайте пароли другие)
INSERT INTO users (fullname, email, password, role) VALUES
    ('admin', 'admin@example.com', '$2y$10$EtzG2YijvEI7vDQAv0FfAuytFQ81k3Y5F3C4/WFoO3ugn34Hcistm', 'admin'),
    ('demo_employer', 'demo_employer@example.com', '$2y$10$EtzG2YijvEI7vDQAv0FfAuytFQ81k3Y5F3C4/WFoO3ugn34Hcistm', 'employer'),
    ('demo_applicant', 'demo_applicant@example.com', '$2y$10$EtzG2YijvEI7vDQAv0FfAuytFQ81k3Y5F3C4/WFoO3ugn34Hcistm', 'applicant');

-- Демонстрационные вакансии (компании вымышленные)
INSERT INTO vacancies (user_id, profession_id, region_id, title, company, info, payment, experience, status, education, schedule, occupation, created_at) VALUES
    (2, 1, 1, 'PHP-разработчик', 'Сомон Софт', 'Разработка и поддержка сайтов на PHP и MySQL.
Требования: знание PHP 8, SQL, HTML и CSS, умение работать с Git.', 7000, 1, 'частное', 'высшее', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '1' DAY),
    (2, 5, 1, 'Учитель английского языка', 'Лицей Дониш', 'Преподавание в 5-9 классах, подготовка учеников к олимпиадам.', 3000, 1, 'государственное', 'высшее', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '3' DAY),
    (2, 3, 1, 'Менеджер по продажам', 'Бозор Плюс', 'Консультация клиентов, оформление заказов, ведение базы клиентов.
Требования: грамотная речь, таджикский и русский языки.', 3500, 1, 'частное', 'среднее', '6/1', 'полная', CURRENT_TIMESTAMP - INTERVAL '5' DAY),
    (2, 6, 1, 'Медицинская сестра', 'Клиника Шифо', 'Выполнение назначений врача, уход за пациентами.
Требования: медицинское образование.', 2800, 1, 'государственное', 'техническое', 'сменный', 'полная', CURRENT_TIMESTAMP - INTERVAL '7' DAY),
    (2, 2, 1, 'Графический дизайнер', 'Студия Ранг', 'Логотипы, баннеры, оформление социальных сетей.
Требования: Figma, Photoshop, портфолио.', 5000, 2, 'частное', 'техническое', 'гибкий', 'полная', CURRENT_TIMESTAMP - INTERVAL '9' DAY),
    (2, 7, 1, 'Бухгалтер', 'Хисоб Консалт', 'Ведение учёта, расчёт зарплаты, подготовка отчётности.
Требования: знание 1С.', 4800, 2, 'частное', 'высшее', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '11' DAY),
    (2, 4, 1, 'Инженер-строитель', 'Кохсор Строй', 'Контроль качества работ на объекте, ведение документации.
Требования: чтение чертежей, AutoCAD.', 8000, 3, 'частное', 'высшее', '6/1', 'полная', CURRENT_TIMESTAMP - INTERVAL '13' DAY),
    (2, 8, 1, 'Водитель-курьер', 'Тез Доставка', 'Доставка заказов по городу. Права категории B.', 3300, 1, 'частное', 'среднее', '2/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '15' DAY),
    (2, 1, 1, 'Frontend-разработчик', 'Сомон Софт', 'Вёрстка адаптивных страниц и интерфейсов на JavaScript.
Требования: HTML, CSS, JavaScript, внимательность к деталям.', 6500, 1, 'частное', 'высшее', 'на дому', 'полная', CURRENT_TIMESTAMP - INTERVAL '17' DAY),
    (2, 5, 8, 'Учитель математики', 'Школа Маърифат', 'Ведение уроков в старших классах.', 2600, 0, 'государственное', 'высшее', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '19' DAY),
    (2, 3, 3, 'SMM-специалист', 'Бозор Плюс', 'Ведение страниц компании, съёмка коротких видео, работа с рекламой.', 3200, 1, 'частное', 'высшее', '5/2', 'частичная', CURRENT_TIMESTAMP - INTERVAL '21' DAY),
    (2, 1, 2, 'Системный администратор', 'Худжанд Телеком Сервис', 'Обслуживание компьютеров, серверов и локальной сети.
Требования: знание Windows и Linux, основы сетей.', 4500, 2, 'частное', 'техническое', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '23' DAY),
    (2, 6, 5, 'Врач-терапевт', 'Больница Памир', 'Приём пациентов, назначение обследований и лечения. Предоставляется жильё.', 5500, 3, 'государственное', 'высшее', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '25' DAY),
    (2, 2, 2, 'Дизайнер интерфейсов', 'Студия Ранг', 'Проектирование интерфейсов сайтов и мобильных приложений.
Требования: Figma, понимание принципов UX.', 6000, 2, 'частное', 'высшее', 'на дому', 'частичная', CURRENT_TIMESTAMP - INTERVAL '27' DAY),
    (2, 7, 1, 'Координатор проекта', 'Центр регионального сотрудничества', 'Планирование мероприятий, контроль бюджета, отчёты для партнёров.
Требования: английский язык.', 9500, 4, 'межгосударственное', 'высшее', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '29' DAY),
    (2, 4, 7, 'Электромонтажник', 'Кохсор Строй', 'Монтаж электропроводки в жилых домах. Инструмент предоставляется.', 4200, 2, 'частное', 'техническое', 'сменный', 'полная', CURRENT_TIMESTAMP - INTERVAL '31' DAY),
    (2, 3, 4, 'Продавец-консультант', 'Магазин Нур', 'Помощь покупателям, выкладка товара, работа на кассе.', 2200, 0, 'частное', 'среднее', '2/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '33' DAY),
    (2, 5, 2, 'Воспитатель детского сада', 'Детский сад Ситора', 'Занятия с детьми 3-6 лет, организация игр и прогулок.', 1900, 0, 'государственное', 'техническое', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '35' DAY),
    (2, 8, 6, 'Логист', 'Тез Доставка', 'Планирование маршрутов, работа с перевозчиками и документами.', 4700, 2, 'частное', 'высшее', '5/2', 'полная', CURRENT_TIMESTAMP - INTERVAL '37' DAY),
    (2, 1, 1, 'Стажёр-тестировщик', 'Сомон Софт', 'Ручное тестирование веб-сайтов под руководством наставника.
Опыт не нужен, всему научим.', 2000, 0, 'частное', 'среднее', 'гибкий', 'стажировка', CURRENT_TIMESTAMP - INTERVAL '39' DAY);

-- Пример резюме и отклика
INSERT INTO resumes (user_id, lastname, firstname, middlename, age, gender, city, address, phone, prof, education, experience, info) VALUES
    (3, 'Рахимов', 'Далер', 'Саидович', 23, 'мужской', 'Душанбе', 'ул. Примерная, 1', '+992 000 00 00 00', 'PHP-разработчик', 'высшее', 1, 'Знаю PHP, MySQL, HTML и CSS. Сделал несколько учебных сайтов.');
INSERT INTO applications (vacancy_id, user_id, message) VALUES
    (1, 3, 'Здравствуйте! Хочу работать в вашей команде.');
