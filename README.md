# 📱 BileMo API

![Symfony](https://img.shields.io/badge/Symfony-000000?style=for-the-badge&logo=symfony&logoColor=white)
![API REST](https://img.shields.io/badge/API_REST-FF4F8B?style=for-the-badge&logo=api&logoColor=white)
![JWT](https://img.shields.io/badge/JWT-000000?style=for-the-badge&logo=JSON%20web%20tokens&logoColor=white)

> Une API Web RESTful B2B développée sous Symfony pour la consultation d'un catalogue de téléphones mobiles.

Ce projet met en œuvre les bonnes pratiques de création d'API : authentification JWT, pagination, sérialisation et gestion avancée des erreurs HTTP.

## 🚀 Fonctionnalités
* Consultation du catalogue de téléphones mobiles.
* Gestion des clients (ajout, suppression, consultation).
* Sécurisation complète des routes via JSON Web Token (JWT).
* Auto-découverte (HATEOAS) et pagination des résultats.
* Système de cache pour optimiser les performances.

## 🛠 Technologies utilisées
* **Framework :** Symfony 5.2 / API Platform
* **Authentification :** LexikJWTAuthenticationBundle
* **Documentation :** NelmioApiDocBundle (Swagger/OpenAPI)
* **Base de données :** MySQL (Doctrine)

## ⚙️ Installation

Prérequis : PHP >= 7.4, Composer et MySQL.

```bash
git clone https://github.com/Marc-Alban/bilemo-api.git
cd bilemo-api
composer install
cp .env.example .env
```

Dans `.env`, renseignez :
* `DATABASE_URL` avec vos accès MySQL ;
* `JWT_PASSPHRASE` avec la passphrase choisie pour les clés JWT.

Créez la base et le schéma :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Générez les clés SSL pour JWT :

```bash
php bin/console lexik:jwt:generate-keypair
```

Chargez les fixtures (données de test) :

```bash
php bin/console doctrine:fixtures:load
```

## ▶️ Lancement

```bash
symfony serve -d
```

ou, sans le client Symfony :

```bash
php -S localhost:8000 -t public/
```

## 📚 Documentation (Swagger)

L'interface Swagger est disponible sur **[/api/doc](http://localhost:8000/api/doc)**.

1. Récupérez un token JWT :
   ```bash
   curl -X POST http://localhost:8000/api/auth/login \
        -H "Content-Type: application/json" \
        -d '{"email":"<email>","password":"<mot-de-passe>"}'
   ```
2. Dans Swagger UI, cliquez sur **Authorize** et collez `Bearer <token>`.

## 🐳 Lancement avec Docker

```bash
docker-compose up -d --build
```

L'API est disponible sur `http://localhost:8080/`. Dans le conteneur, créez le schéma puis générez les clés JWT :

```bash
docker-compose exec web php bin/console doctrine:migrations:migrate
docker-compose exec --user www-data web php bin/console lexik:jwt:generate-keypair
docker-compose restart web
```

## ✅ Tests

```bash
php bin/phpunit
```

Les tests fonctionnels (`tests/Controller`) couvrent l'accès public et l'authentification de l'API ; ils ne nécessitent pas de base de données.
