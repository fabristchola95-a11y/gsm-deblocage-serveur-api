# Démarrage rapide — API GSM Déblocage Serveur

Cette documentation décrit l'intégration revendeur de GSM Déblocage Serveur. Les deux interfaces publiées sont Dhru Fusion 6.1 et REST JSON.

## 1. Obtenir les identifiants

1. Connectez-vous à votre compte sur https://gsmdeblocageserveur.com.
2. Ouvrez la page Accès API : https://gsmdeblocageserveur.com/v2/api_access.php.
3. Générez ou consultez votre clé API.
4. Conservez la clé dans la configuration serveur de votre application. Ne l'insérez jamais dans du JavaScript exécuté dans le navigateur, une application mobile distribuée ou un dépôt Git public.

## 2. Choisir l'interface

| Intégration | URL |
| --- | --- |
| Dhru Fusion / GSM Theme | `https://gsmdeblocageserveur.com/public/api/index.php` |
| REST JSON | `https://gsmdeblocageserveur.com/api.php` |

Pour une intégration Dhru, configurez l'URL de base `https://gsmdeblocageserveur.com/public`, puis saisissez l'e-mail du compte et la clé API.

## 3. Tester sans passer de commande

Les tests suivants sont en lecture seule :

```bash
export GSM_USER="votre@email.com"
export GSM_KEY="VOTRE_CLE_API"
php tests/dhru_readonly_test.php
php tests/rest_readonly_test.php
bash examples/curl_examples.sh
```

Le test REST et le test Dhru vérifient l'authentification et la lecture des données. Ils ne valident pas une commande payante.

## 4. Intégrer

- PHP sans framework : voir [le client PHP](../php-client/GsmDeblocageApi.php) et [son exemple](../php-client/example.php).
- Laravel : voir [le contrôleur client](../app/Http/Controllers/GsmDeblocageApiController.php). Les routes d'exemple dans `routes/web.php` sont des routes de démonstration : protégez-les par authentification et autorisation avant tout déploiement.
- cURL : voir [les exemples lecture seule](../examples/curl_examples.sh).

## 5. Avant la production

- Stockez la clé dans une variable d'environnement ou un gestionnaire de secrets.
- Validez les champs requis d'un service avant de l'importer.
- Enregistrez chaque identifiant de commande renvoyé pour suivre le statut.
- Évitez les interrogations répétées : le guide du site recommande au plus une vérification par minute et par commande.
- Une commande réelle peut débiter le solde. N'utilisez l'exemple `examples/dhru_place_order.php` qu'en connaissance de cause.

## Références officielles du site

- [Documentation API en ligne](https://gsmdeblocageserveur.com/api_docs.php)
- [Tutoriel](https://gsmdeblocageserveur.com/api_tutorial.php)
- [Accès API](https://gsmdeblocageserveur.com/api_access.php)

Cette documentation publique ne contient aucun identifiant client. Les réponses et champs exacts doivent toujours être confirmés avec la documentation en ligne et un compte API actif.
