# Лабораторная работа №6: Изучение нереляционных баз данных (Elasticsearch)

## 👩‍💻 Автор
**ФИО:** Быкова Анастасия Игоревна  
**Группа:** 3МО-1

## 📌 Цель работы
- Изучить работу с нереляционными базами данных через HTTP API
- Настроить окружение с Elasticsearch в Docker
- Реализовать взаимодействие с Elasticsearch через GuzzleClient
- Создать систему управления фильмами
- Закрепить навыки работы с HTTP-запросами и API-интерфейсами

## 🚀 Функциональность
✅ Настройка Docker окружения с Elasticsearch  
✅ Создание индекса для хранения фильмов  
✅ Добавление документов в Elasticsearch через REST API  
✅ Реализация поиска по фильмам  
✅ Использование Guzzle HTTP Client для работы с API  
✅ Структурирование проекта с использованием классов PHP  
✅ Работа с nginx как веб-сервером  

## 📁 Структура проекта
/lab6
├── docker-compose.yml # Конфигурация Docker сервисов
├── Dockerfile # Образ PHP-FPM
├── nginx.conf # Конфигурация nginx
├── README.md # Документация
└── www/
├── index.php # Главная страница приложения
├── composer.json # Конфигурация Composer
├── composer.lock # Зависимости Composer
└── app/
├── Helpers/
│ └── ClientFactory.php # Фабрика HTTP-клиентов
└── MoviesService.php # Сервис для работы с фильмами

text

## 🔧 Технологии
- **PHP 8.2** с расширением curl
- **Elasticsearch 7.17.10** - поисковая система
- **Docker** - контейнеризация
- **nginx** - веб-сервер
- **Guzzle HTTP Client** - работа с HTTP запросами
- **Composer** - управление зависимостями

## ⚙️ Запуск проекта

### Требования
- Установленный Docker и Docker Compose

### Запуск
```bash
# Запуск контейнеров
docker-compose up -d --build
Доступ к приложению
Веб-приложение: http://localhost:8085

🎬 Система управления фильмами
Структура индекса movies
json
{
  "mappings": {
    "properties": {
      "title": {"type": "text"},
      "director": {"type": "text"}, 
      "genre": {"type": "keyword"},
      "year": {"type": "integer"},
      "rating": {"type": "float"},
      "description": {"type": "text"}
    }
  }
}
Пример данных фильмов
Крестный отец (1972) - криминал, рейтинг 9.2

Побег из Шоушенка (1994) - драма, рейтинг 9.3

Темный рыцарь (2008) - боевик, рейтинг 9.0

Форрест Гамп (1994) - драма, рейтинг 8.8

Матрица (1999) - фантастика, рейтинг 8.7

🔧 Классы PHP
ClientFactory
php
make(string $baseUri) - создание HTTP клиента
MoviesService
php
__construct() - инициализация клиента Elasticsearch
testConnection() - проверка подключения к Elasticsearch  
setupMovies() - создание индекса и добавление тестовых данных
searchMovies($query) - поиск фильмов по запросу
📊 Docker сервисы
Конфигурация docker-compose.yml
yaml
services:
  nginx:
    image: nginx:alpine
    ports: ["8085:80"]
    
  php:
    build: .
    volumes: ["./www:/var/www/html"]
    
  elasticsearch:
    image: elasticsearch:7.17.10
    environment:
      - discovery.type=single-node
      - xpack.security.enabled=false
    ports: ["9201:9200"]
🎯 Ключевые особенности реализации
REST API взаимодействие - все операции с Elasticsearch через HTTP запросы

Использование Guzzle Client для отправки запросов к API

Обработка ошибок при недоступности Elasticsearch

Структурированный код с разделением на классы и помощники

Гибкая конфигурация через Docker Compose

📸 Скриншоты
В отчете представлен скриншот:

Работающее приложение на localhost:8085


✅ Результат
Создано веб-приложение для управления каталогом фильмов с использованием нереляционной базы данных Elasticsearch. Реализовано полное взаимодействие с Elasticsearch через REST API с использованием Guzzle HTTP Client в Docker окружении.