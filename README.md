# docker-php-apache

PHP development environment boilerplate using Docker.

[日本語](README.ja.md)

## Requirements

1. The [docker-nginx-proxy](https://github.com/oppara/docker-nginx-proxy) container must be running.
2. The target FQDN must be mapped to `127.0.0.1` in your `hosts` file.
3. `make` must be available.
4. Docker / Docker Compose must be available.

Example `hosts` entry:

```txt
127.0.0.1 try.dev.test
```

## Usage

Run each command from the `docker` directory.

```bash
cd docker
```

### Start

```bash
make up
```

After startup, open the following URL in your browser:

```bash
open https://try.dev.test/
```

### Stop

```bash
make down
```

### Destroy

Remove the environment including volumes and images.

```bash
make destroy
```

### Log in to containers

Log in to the web container.

```bash
make bash
```

Log in to the DB container.

```bash
make mysql
```

### View logs

```bash
make logs
```

## Configuration

- All settings are managed in `docker/compose.yaml`.
- If you want to change the configuration, edit the `x-config` section before starting the environment.
- The following items **must be changed** for each development environment:
  - `virtual_host`
  - `web_service`
  - `db_service`
  - `db_data_volume`
- `virtual_host` must end with `dev.test`.

### Key settings

| Setting                      | Default          | Description                              |
|------------------------------|------------------|------------------------------------------|
| `virtual_host`               | `try.dev.test`   | Host name to change for each environment. Must end with `dev.test` |
| `web_service`                | `try-web`        | Web service name to change per environment |
| `db_service`                 | `try-db`         | DB service name to change per environment |
| `db_data_volume`             | `try-mysql-data` | DB volume name to change per environment |
| `php_tag`                    | `8.4-apache`     | PHP image tag                            |
| `composer_tag`               | `2.8`            | Composer image tag                       |
| `xdebug_mode`                | `debug,develop`  | Enabled Xdebug modes                     |
| `mysql_tag`                  | `8.4`            | MySQL image tag                          |
| `mysql_port`                 | `3306`           | MySQL port                               |
| `mysql_database`             | `app`            | Database name to create                  |
| `mysql_user`                 | `user`           | DB user                                  |
| `mysql_password`             | `pass`           | DB password                              |
| `mysql_root_password`        | `pass`           | Root password                            |
| `mysql_character_set_server` | `utf8mb4`        | MySQL server charset                     |
| `mysql_collation_server`     | `utf8mb4_bin`    | MySQL server collation                   |

### Notes

- If you change `mysql_character_set_server` or `mysql_collation_server`, reset the environment. This removes containers, images, and volumes before recreating them.

```bash
make reset
```

## Structure

```text
.
|-- docker/
|   |-- Makefile         # Operational tasks such as start, stop, and recreate
|   |-- compose.yaml     # Compose definition for the development environment
|   |-- db/
|   |   |-- Dockerfile   # Build definition for the MySQL container
|   |   `-- my.cnf       # MySQL settings such as character encoding
|   `-- web/
|       |-- 000-default.conf  # Apache configuration
|       `-- Dockerfile        # Build definition for the PHP + Apache container
`-- src/
    `-- webroot/              # Apache document root
        `-- index.php
```
