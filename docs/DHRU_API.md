# API Dhru Fusion 6.1

## Point d'accès

`POST https://gsmdeblocageserveur.com/public/api/index.php`

Le chemin `/public/api/index.php` est un petit point d'entrée qui transmet la requête au contrôleur Dhru actif du site.

Envoyez un formulaire HTTP (`application/x-www-form-urlencoded`) :

| Champ | Description |
| --- | --- |
| `username` | E-mail ou nom d'utilisateur enregistré sur le compte |
| `apiaccesskey` | Clé API ou token API |
| `action` | Action demandée |
| `requestformat` | Envoyez `JSON` |
| `parameters` | Paramètres XML, JSON ou encodés en base64 |

Le nom d'utilisateur et la clé/token doivent tous les deux être fournis. Le compte et l'accès API doivent être actifs.

## Actions réellement prises en charge

| Action | Paramètres | Utilisation |
| --- | --- | --- |
| `accountinfo` | Aucun | Lire le solde et les informations du compte |
| `imeiservicelist` | Aucun | Catalogue IMEI et serveur, hors services de type FILE |
| `serverservicelist` | Aucun | Catalogue des services de type SERVER |
| `fileservicelist` | Aucun | Catalogue des services de type FILE |
| `getimeiservicedetails` | `ID` | Détail d'un service importable |
| `placeimeiorder` | `ID` et champs de commande | Soumettre une commande individuelle |
| `placeserverorder` | `ID` et champs de commande | Alias pour une commande de service serveur |
| `getimeiorder` | `ID` (= identifiant de commande retourné) | Lire le statut et le résultat |
| `getserverorder` | `ID` (= identifiant de commande retourné) | Alias pour consulter une commande serveur |
| `placeimeiorderbulk` | Objet JSON/base64 indexé par référence | Soumettre plusieurs commandes |
| `getimeiorderbulk` | Objet JSON/base64 indexé par référence | Lire plusieurs statuts |
| `placebulkorder` | Objet JSON/base64 indexé par référence | Format groupé utilisé par le client Laravel/GSM Theme de ce dépôt |

Les actions et les noms ci-dessus sont repris du contrôleur actuellement installé. Les services de type FILE sont disponibles via `fileservicelist`, pas via `imeiservicelist`.

## Structure du catalogue

Chaque service importable expose notamment :

- `SERVICEID` : identifiant du service ;
- `SERVICETYPE` : `IMEI` ou `SERVER` ;
- `SERVICENAME` : nom public ;
- `CREDIT` : prix revendeur publié ;
- `TIME` et `INFO` : délai et informations ;
- `Requires.Custom` : champs additionnels ;
- `CUSTOM` : description du champ principal pour un service IMEI.

Le serveur filtre les services qui ne respectent pas le format Dhru : identifiant positif, nom non vide, prix positif, type pris en charge et structure des champs valide. Les services FILE sont servis séparément.

Pour les champs additionnels, envoyez un objet dont les clés correspondent exactement aux valeurs `fieldname` du catalogue. Le contrôleur accepte `CUSTOMFIELD` sous forme de JSON, de base64(JSON), ou de tableau. Pour une intégration portable, utilisez base64(JSON).

## Commande individuelle

Exemple de requête XML :

```bash
curl -s -X POST "https://gsmdeblocageserveur.com/public/api/index.php" \
  --data-urlencode "username=$GSM_USER" \
  --data-urlencode "apiaccesskey=$GSM_KEY" \
  -d "action=placeimeiorder" \
  -d "requestformat=JSON" \
  --data-urlencode "parameters=<PARAMETERS><ID>123</ID><IMEI>356789012345678</IMEI></PARAMETERS>"
```

Pour les champs personnalisés, placez `CUSTOMFIELD` dans les paramètres et encodez l'objet JSON en base64. Le serveur traduit ensuite la demande vers l'action REST interne `order`.

En cas de succès, la réponse contient `SUCCESS[0].REFERENCEID`. Conservez cet identifiant : il sert au suivi. Une commande peut débiter le solde du compte.

## Commandes groupées

Le client PHP et le contrôleur Laravel de ce dépôt utilisent `placebulkorder`. Le paramètre `parameters` est un objet JSON encodé en base64, indexé par votre référence locale :

```json
{
  "7": {
    "ID": 25,
    "QNT": 1,
    "CUSTOMFIELD": "eyJ1c2VybmFtZSI6ImV4YW1wbGUifQ=="
  }
}
```

Ici, `ID` est le SERVICEID du catalogue. `CUSTOMFIELD` est lui-même un objet JSON encodé en base64. La réponse `SUCCESS` contient un résultat par référence locale, avec `status` égal à `success` ou `error`. En cas de succès, enregistrez `referenceid`.

Le serveur accepte au maximum 100 éléments par requête groupée.

## Suivi des commandes

Pour `getimeiorder`, envoyez dans `parameters` un objet contenant `ID` égal au `REFERENCEID` retourné lors de la création.

| STATUS | Signification |
| --- | --- |
| 0 | En attente |
| 1 | En cours |
| 3 | Rejetée ; le serveur déclenche le remboursement selon les règles internes |
| 4 | Terminée ; le résultat est dans `CODE` |

Le serveur vérifie que la commande appartient au compte authentifié. Pour éviter les appels inutiles, n'interrogez pas une commande plus d'une fois par minute.

## Test de lecture seule

```bash
export GSM_USER="votre@email.com"
export GSM_KEY="VOTRE_CLE_API"
php tests/dhru_readonly_test.php
```

Le test vérifie l'authentification, le catalogue, les détails d'un service et le rejet d'une clé incorrecte. Il ne crée aucune commande.

## Sécurité

- Gardez la clé ou le token uniquement côté serveur.
- Utilisez HTTPS.
- Ne placez pas les identifiants dans le code frontend ou un dépôt public.
- Ne partagez jamais les réponses contenant des données personnelles sans les nettoyer.
- L'exemple `examples/dhru_place_order.php` passe une vraie commande et peut débiter le solde.
