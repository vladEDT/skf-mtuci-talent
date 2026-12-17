.PHONY: setup up down test
setup up test:
	$(MAKE) -C backend $@
	$(MAKE) -C frontend $@
down:
	$(MAKE) -C frontend down
	$(MAKE) -C backend down
