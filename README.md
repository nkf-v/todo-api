# TODO API

API сервис для работы с задачами.

# Установка и запуск

## Окружение

- PHP 8.4
- PostgreSQL 18

## Настройка окружения

Устанавливаем PHP и Composer если нет в системе

### Mac

```shell
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.4)"
```

### Linux
```shell
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.4)"
```

Устанавливаем зависимости и настраиваем `.env`

```shell
composer install
cp .env.example .env
php artisan key:generate
```


### Docker

Можно поднять сервис с БД через Docker. Тогда не придется прописывать креды в `.env`.

```shell
./vendor/bin/sail up -d
```

### Локальный запуск

```shell
php artisan server
```

### Накатывание миграций

```shell
php artisan migrate
```

# Аутентификация

Для получения токена пройти регистрацию. При регистрации цказать E-mail и пароль. Сразу после нее быдет выдан токен для выполнения запросов в API

Если у вы уже зарегестрированы, то можно залогироваться с уже имеющимеся E-mail и пароль.

При выходе из системы токен будет недействителен.

**Формат токена** `id|hash_token`

- `id` - ID токена в БД
- `hash_token` - Hash токена в БД

При сравнении сервис по ID берет токен из БД и сравнивает его hash с тем что пришел в запросе если все совпдает, то запрос прошел авторизацию

**Пример токена** `1|wHAHAwrmx2mVXKp8lI3xj47jZiuXTOPGv90FeSy260a3ea0e`

## Получение токена

### При регистрации

Запрос
```shell
curl --location 'http://localhost/api/register' \
--header 'Content-Type: application/json' \
--data-raw '{
"email": "example@email.com",
"password": "qwerty"
}'
```

Ответ
```json
{
    "message": "Регистрация прошла успешно",
    "token_type": "Bearer",
    "token": "1|wHAHAwrmx2mVXKp8lI3xj47jZiuXTOPGv90FeSy260a3ea0e",
    "user": {
        "id": 1,
        "email": "example@email.com"
    }
}
```

### При аутентификации

Запрос
```shell
curl --location 'http://localhost/api/login?XDEBUG_SESSION_START=PHPSTORM' \
--header 'Content-Type: application/json' \
--data-raw '{
    "email": "example@email.com",
    "password": "qwerty"
}'
```

Ответ
```json
{
    "message": "Вход успешно выполнен",
    "user": {
        "id": 1,
        "email": "example@email.com"
    },
    "token": "3|FduFrDEY3gO4F2zJXFLTS8TfdeiScBpxHzuLs9LI68d2b99f",
    "token_type": "Bearer"
}
```

# Endpoints

Вся информацию по имеющемся ЕП находится в [коллекции Postman](docs/todo.postman_collection.json).

Перд использованием необходимо в Variables указать token выданный после авторизации и по необходимости поменять domain
