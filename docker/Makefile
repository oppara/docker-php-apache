SHELL := /bin/bash

MAKEFILE_DIR := $(dir $(abspath $(lastword $(MAKEFILE_LIST))))
COMPOSE := docker compose -f $(MAKEFILE_DIR)compose.yaml
WEB_SERVICE := $(shell $(COMPOSE) config | awk '/^services:$$/ { in_services=1; next } in_services && /^  [^[:space:]].*:$$/ { service=$$1; sub(/:$$/, "", service); if (first == "") first=service } in_services && /VIRTUAL_HOST:/ { print service; found=1; exit } END { if (!found && first != "") print first }')
MYSQL_SERVICE := $(shell $(COMPOSE) config | awk '/^services:$$/ { in_services=1; next } in_services && /^  [^[:space:]].*:$$/ { service=$$1; sub(/:$$/, "", service); if (first == "") first=service } in_services && /MYSQL_ROOT_PASSWORD:/ { print service; found=1; exit } END { if (!found && first != "") print first }')

all: help

.PHONY: up
up: ## 動作確認用コンテナ起動
	@$(MAKE) down
	@$(COMPOSE) up -d

.PHONY: down
down: ## コンテナ終了
	@$(COMPOSE) down

.PHONY: bash
bash: ## コンテナにログイン
	@$(COMPOSE) exec $(WEB_SERVICE) bash

.PHONY: mysql
mysql: ## MySQL に root でログイン
	@$(COMPOSE) exec $(MYSQL_SERVICE) sh -lc 'exec mysql -uroot -p"$${MYSQL_ROOT_PASSWORD}" "$${MYSQL_DATABASE}"'

.PHONY: logs
logs: ## コンテナのログを表示
	@$(COMPOSE) logs --follow

.PHONY: destroy
destroy: ## コンテナを終了しイメージ、ボリュームも削除
	@$(COMPOSE) down --rmi all --volumes

.PHONY: reset
reset: ## コンテナを破棄して初期化
	@$(MAKE) destroy
	@$(MAKE) up

.PHONY: help
help: ## Display this help screen
	@grep -E '^[a-zA-Z0-9_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'
