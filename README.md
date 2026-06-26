# 📱 BileMo API

![Symfony](https://img.shields.io/badge/Symfony-000000?style=for-the-badge&logo=symfony&logoColor=white)
![API REST](https://img.shields.io/badge/API_REST-FF4F8B?style=for-the-badge&logo=api&logoColor=white)
![JWT](https://img.shields.io/badge/JWT-000000?style=for-the-badge&logo=JSON%20web%20tokens&logoColor=white)

> Une API Web RESTful B2B développée sous Symfony pour la consultation d'un catalogue de téléphones mobiles.

Ce projet met en œuvre les bonnes pratiques de création d'API : authentification JWT, pagination, sérialisation, et gestion avancée des erreurs HTTP.

## 🚀 Fonctionnalités
*   Consultation du catalogue de téléphones mobiles.
*   Gestion des clients (ajout, suppression, consultation).
*   Sécurisation complète des routes via JSON Web Token (JWT).
*   Auto-découverte (HATEOAS) et pagination des résultats.
*   Système de cache pour optimiser les performances.

## 🛠️ Technologies Utilisées
*   **Framework :** Symfony
*   **Authentification :** LexikJWTAuthenticationBundle
*   **Documentation :** NelmioApiDocBundle (Swagger/OpenAPI)
*   **Base de données :** MySQL (Doctrine)

## ⚙️ Installation
1. `git clone https://github.com/Marc-Alban/bilemo-api.git`
2. `composer install`
3. Configurer `.env` pour la base de données.
4. Générer les clés SSL pour JWT :
   ```bash
   php bin/console lexik:jwt:generate-keypair
   ```
5. Charger les fixtures (données de test) : `php bin/console doctrine:fixtures:load`
