.PHONY: setup up down test demo
setup up test:
	$(MAKE) -C backend $@
	$(MAKE) -C frontend $@
demo:
	cd backend && docker compose exec app php artisan talent:demo --full
down:
	$(MAKE) -C frontend down
	$(MAKE) -C backend down
