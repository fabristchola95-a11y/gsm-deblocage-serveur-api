# Démarrage rapide — API GSM Déblocage Serveur

Cette documentation décrit l'intégration revendeur de GSM Déblocage Serveur. Les deux interfaces sont Dhru Fusion 6.1 et REST JSON.

## 1. Obtenir les identifiants

1. Connectez-vous à votre compte sur https://gsmdeblocageserveur.com.
2. Ouvrez la page Accès API : https://gsmdeblocageserveur.com/api_access.php.
3. Générez ou consultez votre clé API.
4. Conservez la clé dans la configuration serveur de votre application. Ne l'insérez jamais dans du JavaScript exécuté dans le navigateur, une application mobile distribuée ou un dépôt Git public.

## 2. Choisir l'interface

| Intégration | URL |
| --- | --- |
| Dhru Fusion / GSM Theme | `https://gsmdeblocageserveur.com/public/api/index.php` |
| REST JSON | `https://gsmdeblocageserveur.com/api.php` |

Pour une intégration Dhru, configurez l'URL de base `https://gsmdeblocageserveur.com/public`, puis saisissez l'e-mail (ou nom d'utilisateur) du compte et la clé API ou le token.

## 3. Tester sans passer de commande

Les tests fournis sont en lecture seule :

```bash
export GSM_USER="votre@email.com"
export GSM_KEY="VOTRE_CLE_API"
php tests/dhru_readonly_test.php
php tests/rest_readonly_test.php
bash examples/curl_examples.sh
```

Le test Dhru vérifie l'authentification, le catalogue et le détail d'un service. Le test REST vérifie le solde, la liste et le détail d'un service. Aucun de ces tests ne crée de commande.

## 4. Intégrer

- PHP sans framework : voir [le client PHP](../php-client/GsmDeblocageApi.php) et [son exemple](../php-client/example.php).
- Laravel : voir [le contrôleur client](../app/Http/Controllers/GsmDeblocageApiController.php). Les routes d'exemple sont volontairement désactivées dans `routes/web.php`. Si vous les ajoutez, placez-les dans un espace d'administration et protégez-les par authentification et autorisation.
- cURL : voir [les exemples lecture seule](../examples/curl_examples.sh).

## 5. Avant la production

- Stockez la clé dans une variable d'environnement ou un gestionnaire de secrets.
- Validez les champs requis d'un service avant de l'importer.
- Enregistrez chaque identifiant de commande renvoyé pour suivre le statut.
- Évitez les interrogations répétées : ne vérifiez pas une commande plus d'une fois par minute.
- Une commande réelle peut débiter le solde. N'utilisez l'exemple `examples/dhru_place_order.php` qu'après avoir contrôlé le service, les champs et le montant.

## Références du site

- [Documentation API en ligne](https://gsmdeblocageserveur.com/api_docs.php)
- [Tutoriel](https://gsmdeblocageserveur.com/api_tutorial.php)
- [Accès API](https://gsmdeblocageserveur.com/api_access.php)

Cette documentation publique ne contient aucun identifiant client. Les réponses et champs exacts doivent être confirmés avec la documentation en ligne et un compte API actif.
