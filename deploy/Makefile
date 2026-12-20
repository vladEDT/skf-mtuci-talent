SHELL := /bin/bash
.DEFAULT_GOAL := help
.PHONY: help env status logs backup restart rollback ready demo

help:
	@echo 'make demo      — заполнить пустой стенд для защиты'
	@echo 'make env       — открыть настройки сервера'
	@echo 'make restart   — применить .env и проверить HTTPS'
	@echo 'make status    — показать релиз и контейнеры'
	@echo 'make logs      — последние 100 строк каждого сервиса'
	@echo 'make backup    — создать копию базы и файлов'
	@echo 'make rollback  — вернуть предыдущий релиз без отката базы'

env:
	@umask 077; flock -w 10 deploy.lock "$${EDITOR:-nano}" .env

status:
	@if [[ -L current ]]; then \
		echo "Релиз $$(basename "$$(readlink -f current)")"; \
		bash current/deploy/compose.sh backend ps && bash current/deploy/compose.sh frontend ps; \
	else echo 'Первого успешного релиза пока нет'; fi

ready:
	@test -f current/images.env || { echo 'Сначала нужен успешный деплой'; exit 1; }

demo: ready
	@flock -w 120 deploy.lock bash current/deploy/compose.sh backend exec app php artisan talent:demo --full

logs: ready
	@bash current/deploy/compose.sh backend logs --tail 100
	@bash current/deploy/compose.sh frontend logs --tail 100

backup: ready
	@flock -w 120 deploy.lock bash current/deploy/backup.sh

restart: ready
	@flock -w 120 deploy.lock bash current/deploy/restart.sh

rollback: ready
	@test -f previous/images.env || { echo 'Предыдущего релиза пока нет'; exit 1; }
	@bash current/deploy/release.sh rollback
