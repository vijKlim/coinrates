up:
	docker compose up -d --build
down:
	docker compose down

logs:
	docker compose logs -f

init-symfony:
	mkdir -p app
	docker compose run --rm composer create-project symfony/skeleton ./
	docker compose run --rm composer require symfony/http-client symfony/orm-pack symfony/maker-bundle symfony/monolog-bundle doctrine/doctrine-migrations-bundle
	mkdir -p app/var && chmod -R 777 app/var

reset-database:
	- docker exec -it coinrates php bin/console doctrine:database:drop --force
	docker exec -it coinrates php bin/console doctrine:database:create