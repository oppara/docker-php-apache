# docker-php-apache

Docker を使った PHP 開発環境のボイラプレート。  

## 動作条件

1. [docker-nginx-proxy](https://github.com/oppara/docker-nginx-proxy) のコンテナが起動していること
2. `hosts` に対象 FQDN が `127.0.0.1` で設定されていること
3. make が利用できること
4. Docker / Docker Compose が利用できること

hosts 設定例:

```txt
127.0.0.1 try.dev.test
```

## 操作

各コマンドは `docker` ディレクトリに移動して実行する。

```bash
cd docker
```

### 起動

```bash
make up
```

起動後、ブラウザで以下にアクセスする。

```bash
open https://try.dev.test/
```

### 停止

```bash
make down
```

### 破棄

ボリューム・イメージも含めて破棄する。

```bash
make destroy
```

### コンテナにログイン

Web コンテナにログインする。

```bash
make bash
```

DB コンテナにログインする。

```bash
make mysql
```

### ログ確認

```bash
make logs
```

## 設定

- 各種設定は `docker/compose.yaml` で管理する
- 設定を変更したい場合は、`x-config` セクションを編集してから起動する
- 以下は、開発環境ごとに **必ず変更** が必要な項目
  - `virtual_host`
  - `web_service`
  - `db_service`
  - `db_data_volume`
- `virtual_host` は `dev.test` で終わる必要がある

### 主な設定値

| Setting                      | Default          | Description                        |
|------------------------------|------------------|------------------------------------|
| `virtual_host`               | `try.dev.test`   | 環境ごとに変更するホスト名。`dev.test` で終わる必要がある |
| `web_service`                | `try-web`        | 環境ごとに変更する Web サービス名  |
| `db_service`                 | `try-db`         | 環境ごとに変更する DB サービス名   |
| `db_data_volume`             | `try-mysql-data` | 環境ごとに変更する DB ボリューム名 |
| `php_tag`                    | `8.4-apache`     | PHP イメージタグ                   |
| `composer_tag`               | `2.8`            | Composer イメージタグ              |
| `xdebug_mode`                | `debug,develop`  | Xdebug の有効 mode                 |
| `mysql_tag`                  | `8.4`            | MySQL イメージタグ                 |
| `mysql_port`                 | `3306`           | MySQL ポート                       |
| `mysql_database`             | `app`            | 作成するデータベース名             |
| `mysql_user`                 | `user`           | DB ユーザー                        |
| `mysql_password`             | `pass`           | DB パスワード                      |
| `mysql_root_password`        | `pass`           | root パスワード                    |
| `mysql_character_set_server` | `utf8mb4`        | MySQL の server charset            |
| `mysql_collation_server`     | `utf8mb4_bin`    | MySQL の server collation          |

### 補足

- `mysql_character_set_server` / `mysql_collation_server` を変更した場合は環境をリセットする。コンテナ・イメージ・ボリュームを削除してから再作成する。

```bash
make reset
```

## 構成

```text
.
|-- docker/
|   |-- Makefile         # 起動・停止・再作成などの操作タスク
|   |-- compose.yaml     # 開発環境の Compose 定義
|   |-- db/
|   |   |-- Dockerfile   # MySQL コンテナのビルド定義
|   |   `-- my.cnf       # MySQL の文字コードなどの設定
|   `-- web/
|       |-- 000-default.conf  # Apache の設定
|       `-- Dockerfile        # PHP + Apache コンテナのビルド定義
`-- src/
    `-- webroot/              # Apache のドキュメントルート
        `-- index.php    
```
