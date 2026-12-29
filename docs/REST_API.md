# API REST JSON

## Point d'accès

`https://gsmdeblocageserveur.com/api.php`

Authentifiez les appels avec l'en-tête :

```http
X-API-Key: VOTRE_CLE_API
```

Le site accepte également l'en-tête `X-API-Token` selon la documentation publiée.

## Actions de lecture

| Méthode | Paramètres | Fonction |
| --- | --- | --- |
| GET | `?action=balance` | Lire le solde |
| GET | `?action=services` | Lire le catalogue |
| GET | `?action=service&id=123` | Lire un service |

Exemple :

```bash
curl -s "https://gsmdeblocageserveur.com/api.php?action=balance" \
  -H "X-API-Key: $GSM_KEY"
```

## Actions avec modification

La documentation du site annonce également les actions suivantes :

| Méthode | Paramètres | Fonction |
| --- | --- | --- |
| POST | `?action=order` | Soumettre une commande JSON |
| GET | `?action=status&order_id=1001` | Lire le statut d'une commande |
| POST | `?action=refund` | Demander un remboursement d'une commande échouée |

Exemple de corps JSON de commande publié :

```json
{
  "service_id": 123,
  "imei": "356789012345678",
  "fields": {
    "model": "SM-A525F"
  },
  "reference": "MA-REF-1"
}
```

Les champs obligatoires et la structure détaillée des réponses dépendent du service et de la version active de l'API. Consultez https://gsmdeblocageserveur.com/api_docs.php avant de mettre en production une intégration de commande ou de remboursement.

## Test lecture seule

```bash
export GSM_KEY="VOTRE_CLE_API"
php tests/rest_readonly_test.php
```

Le script vérifie uniquement le solde, la liste des services et le détail du premier service. Il ne passe pas de commande et ne demande pas de remboursement.

## Sécurité

- Ne transmettez jamais la clé dans une URL.
- N'exposez pas la clé dans le code frontend.
- Utilisez HTTPS.
- Ne partagez pas les journaux contenant les en-têtes d'authentification.
