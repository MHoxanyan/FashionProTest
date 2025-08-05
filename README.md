Запуск проекта 

```bash
    vendor/bin/sail up
```

либо (и запускать комадны в контайнере)
```bash
    docker compose up -it fashionpro-laravel-test.1
```

запускать миграции с сидером

```bash
    vendor/bin/sail artisan migrate --seed
```

и тесты 

```bash
    vendor/bin/sail test
```

[Документация тут](http://0.0.0.0/api/documentation)

