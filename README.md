# API revendeurs — GSM Déblocage Serveur

Connectez votre site ou votre logiciel à **GSM Déblocage Serveur** pour consulter le catalogue revendeur, lire votre solde, soumettre des commandes et suivre leur traitement.

**Documentation développeur :** voir le dossier [docs](docs/GETTING_STARTED.md).

- Documentation en ligne : https://gsmdeblocageserveur.com/api_docs.php
- Tutoriel : https://gsmdeblocageserveur.com/api_tutorial.php
- Obtenir une clé API : https://gsmdeblocageserveur.com/api_access.php

## Choisir une interface

| Intégration | URL |
| --- | --- |
| Dhru Fusion / GSM Theme | `https://gsmdeblocageserveur.com/public/api/index.php` |
| REST JSON | `https://gsmdeblocageserveur.com/api.php` |

La compatibilité exacte dépend des actions réellement activées sur le serveur. Consultez les guides [Dhru](docs/DHRU_API.md) et [REST](docs/REST_API.md), puis vérifiez les actions prises en charge dans la documentation en ligne avant une intégration de production.

## Démarrage rapide

1. Créez votre clé API depuis la page [Accès API](https://gsmdeblocageserveur.com/api_access.php).
2. Configurez l'e-mail et la clé dans les variables d'environnement de votre serveur.
3. Lancez les tests en lecture seule décrits dans [Démarrage rapide](docs/GETTING_STARTED.md).
4. Importez uniquement les services dont les champs et le prix sont valides.

```env
GSMDS_API_URL=https://gsmdeblocageserveur.com/
GSMDS_API_USERNAME=votre@email.com
GSMDS_API_KEY=VOTRE_CLE_API
```

## Clients et exemples

| Fichier | Utilité |
| --- | --- |
| [Client PHP](php-client/GsmDeblocageApi.php) | Client PHP sans framework |
| [Exemple PHP](php-client/example.php) | Lecture du solde et du catalogue |
| [Client Laravel](app/Http/Controllers/GsmDeblocageApiController.php) | Exemple d'intégration Laravel |
| [Exemples cURL](examples/curl_examples.sh) | Requêtes de lecture seule |
| [Exemple commande Dhru](examples/dhru_place_order.php) | Exemple de commande réelle, potentiellement payante |
| [Test Dhru](tests/dhru_readonly_test.php) | Vérification lecture seule du format Dhru |
| [Test REST](tests/rest_readonly_test.php) | Vérification lecture seule du format REST |

Le fichier `routes/web.php` ne publie volontairement aucune route de test par défaut : ajoutez uniquement des routes de lecture dans votre espace d'administration protégé. Toute route de commande doit être en POST, validée côté serveur et protégée.

## Documentation et schémas

- [Démarrage rapide](docs/GETTING_STARTED.md)
- [Référence Dhru Fusion](docs/DHRU_API.md)
- [Référence REST JSON](docs/REST_API.md)
- [Dépannage](docs/ERRORS.md)
- [Schéma d'un service Dhru](schemas/dhru-service.json)
- [Exemple de schéma de commande REST](schemas/rest-order.json)

## Règles d'import des services

Le client doit contrôler les champs reçus avant d'enregistrer un service :

- `SERVICEID` entier strictement positif et unique ;
- `SERVICENAME` non vide ;
- `CREDIT` numérique et strictement positif (prix revendeur publié) ;
- `SERVICETYPE` égal à `IMEI` ou `SERVER` ;
- `Requires.Custom` présent sous forme de tableau ;
- pour un service IMEI, `CUSTOM` doit décrire le champ principal et sa longueur maximale.

Si un contrôle échoue, ignorez le service et signalez l'anomalie. Ne créez pas de valeurs fictives ou de champs par défaut. Le schéma JSON correspondant est fourni dans `schemas/dhru-service.json`.

## Avertissement sur le contrôleur de référence

`api-standard/PublicApiController.php` est un **modèle de référence Laravel**, pas le code de production du serveur GSM Déblocage Serveur. Ses méthodes d'authentification, de catalogue, de création et de recherche de commandes doivent être connectées à la base de données de l'intégrateur avant toute utilisation. Il ne faut pas le déployer tel quel.

## Sécurité

- Ne publiez jamais une clé API, un mot de passe, un fichier `.env` ou des identifiants de base de données.
- N'intégrez jamais la clé dans du JavaScript public ou une application cliente distribuée.
- Utilisez HTTPS et gardez les journaux d'authentification privés.
- Les scripts de test fournis sont en lecture seule.
- `examples/dhru_place_order.php` soumet une vraie commande et peut débiter le solde. Ne l'exécutez qu'après vérification du service, des paramètres et du coût.

Pour les erreurs, consultez [Dépannage](docs/ERRORS.md) ou contactez support@gsmdeblocageserveur.com.
