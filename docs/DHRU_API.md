# API Dhru Fusion 6.1

## Point d'accès

`POST https://gsmdeblocageserveur.com/public/api/index.php`

Le format de requête est un formulaire HTTP (`application/x-www-form-urlencoded`) avec les champs suivants :

| Champ | Description |
| --- | --- |
| `username` | Adresse e-mail du compte revendeur |
| `apiaccesskey` | Clé API du compte |
| `action` | Action demandée |
| `requestformat` | `JSON` |
| `parameters` | Paramètres de l'action, selon son format |

## Actions documentées

| Action | Utilisation |
| --- | --- |
| `accountinfo` | Lire le solde et les informations du compte |
| `imeiservicelist` | Lire le catalogue de services IMEI |
| `serverservicelist` | Lire le catalogue de services serveur |
| `getimeiservicedetails` | Lire le détail d'un service avec son `ID` |
| `placeimeiorder` | Soumettre une commande individuelle |
| `getimeiorder` | Lire le statut et le résultat d'une commande |
| `placeimeiorderbulk` | Soumettre des commandes groupées |
| `placebulkorder` | Soumettre des commandes groupées au format utilisé par l'exemple GSM Theme du dépôt |
| `getimeiorderbulk` | Lire plusieurs statuts |

La disponibilité effective d'une action dépend de l'implémentation active sur le serveur. Vérifiez la documentation en ligne avant de l'intégrer : https://gsmdeblocageserveur.com/api_docs.php.

## Catalogue et validation

Les services publiés contiennent notamment un identifiant, un nom, un type (`IMEI` ou `SERVER`), un prix revendeur (`CREDIT`) et un délai (`TIME`). Les champs additionnels sont décrits par `Requires.Custom`. Les services IMEI utilisent également `CUSTOM` pour décrire le champ principal.

Avant l'import, vérifiez au minimum :

- `SERVICEID` est un entier positif et unique ;
- `SERVICENAME` n'est pas vide ;
- `CREDIT` est numérique et strictement positif ;
- `SERVICETYPE` vaut `IMEI` ou `SERVER` ;
- `Requires.Custom` est un tableau ;
- pour un service IMEI, `CUSTOM` décrit le champ principal et sa longueur maximale.

Ne fabriquez pas de champ ou de valeur par défaut si la réponse ne respecte pas le schéma. Ignorez le service et signalez-le pour vérification.

## Commandes groupées

L'exemple client du dépôt utilise `placebulkorder`. Le paramètre `parameters` est un JSON encodé en base64, indexé par votre référence locale. Chaque élément comprend :

```json
{
  "1001": {
    "ID": 25,
    "QNT": 1,
    "CUSTOMFIELD": "eyJ1c2VybmFtZSI6ImV4YW1wbGUifQ=="
  }
}
```

`CUSTOMFIELD` contient les champs du service, eux-mêmes encodés en base64(JSON). Pour un service IMEI, l'exemple utilise la clé `IMEI`. Pour un service serveur, utilisez les noms `fieldname` retournés dans `Requires.Custom`.

La réponse groupée documentée dans le client PHP renvoie un objet `SUCCESS` indexé par votre référence locale. En cas de succès, conservez `referenceid`. En cas d'erreur, consultez `message`.

## Statuts

| Valeur | Sens |
| --- | --- |
| 0 | En attente |
| 1 | En cours |
| 3 | Rejetée (remboursement selon les règles du service) |
| 4 | Terminée |

Le champ `CODE` contient le résultat final ou le motif du rejet lorsque le traitement est terminé.

## Exemple de lecture seule

```bash
curl -s -X POST "https://gsmdeblocageserveur.com/public/api/index.php" \
  --data-urlencode "username=$GSM_USER" \
  --data-urlencode "apiaccesskey=$GSM_KEY" \
  -d "action=accountinfo" -d "requestformat=JSON"
```

## Attention

`examples/dhru_place_order.php` soumet une vraie commande et peut débiter le compte. Ne l'exécutez pas pour un simple test de connexion.
