FRONTEND_EXEC ?= docker compose exec -T frontend
.PHONY: setup up down test logs network
network:
	@docker network inspect mtuci-api >/dev/null 2>&1 || docker network create mtuci-api
setup: network
	docker compose run --rm --no-deps frontend corepack pnpm install --frozen-lockfile
	docker compose up -d
up: network
	docker compose up -d
down:
	docker compose down
test:
	$(FRONTEND_EXEC) npm run lint
	$(FRONTEND_EXEC) npm test
	$(FRONTEND_EXEC) npm run typecheck
logs:
	docker compose logs -f frontend
