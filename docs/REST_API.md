# API REST JSON

## Point d'accès

`https://gsmdeblocageserveur.com/api.php`

Authentifiez chaque requête avec l'un des en-têtes suivants :

```http
X-API-Key: VOTRE_CLE_API
```

ou

```http
X-API-Token: VOTRE_TOKEN_API
```

L'API accepte aussi des paramètres d'authentification dans l'URL ou le corps de la requête pour compatibilité historique, mais cette méthode est déconseillée : les URL peuvent être enregistrées dans les journaux et historiques. Préférez toujours les en-têtes HTTPS.

Toutes les réponses suivent cette enveloppe :

```json
{
  "success": true,
  "message": "Message descriptif",
  "data": {}
}
```

## Actions de lecture

| Méthode | Paramètres | Fonction |
| --- | --- | --- |
| GET | `?action=balance` | Lire le solde et la devise |
| GET | `?action=services` | Lire le catalogue des services publiés |
| GET | `?action=service&id=123` | Lire le détail et les champs d'un service |

Exemple :

```bash
curl -s "https://gsmdeblocageserveur.com/api.php?action=balance" \
  -H "X-API-Key: $GSM_KEY"
```

La liste des services renvoie notamment `id`, `name`, `category`, `price`, `currency`, `mode` et `status`. Le détail renvoie aussi les champs de saisie actifs du service. Le prix retourné est le prix revendeur publié.

## Créer une commande

L'action `order` exige la méthode POST. Envoyez un corps JSON :

```http
POST /api.php?action=order
Content-Type: application/json
X-API-Key: VOTRE_CLE_API
```

```json
{
  "service_id": 123,
  "imei": "356789012345678",
  "fields": {
    "model": "SM-A525F"
  },
  "quantity": 1,
  "reference": "MA-REF-1"
}
```

- `service_id` est obligatoire.
- `fields` contient les champs propres au service, avec les clés renvoyées par le détail du service.
- `imei`, `serial`, `sn`, `serial_number` et `device_info` peuvent aussi être transmis directement.
- `quantity` est facultatif et vaut 1 par défaut.
- `reference` est facultatif ; une référence est générée si elle est absente.

Une commande réelle peut débiter le solde du compte. Le serveur contrôle les champs obligatoires avant de créer la commande.

## Consulter le statut

| Méthode | Paramètres | Fonction |
| --- | --- | --- |
| GET | `?action=status&order_id=1001` | Lire le statut et le résultat d'une commande |

Le compte authentifié ne peut consulter que ses propres commandes. La réponse contient notamment `order_id`, `service_id`, `status`, `amount`, `result`, `provider_order_id`, `created_at` et `updated_at`. Le serveur peut déclencher automatiquement le remboursement lorsqu'une commande est en échec ou annulée.

## Demander un remboursement

L'action `refund` exige POST. Envoyez `order_id` dans le corps du formulaire ou en paramètre de requête :

```bash
curl -X POST "https://gsmdeblocageserveur.com/api.php?action=refund" \
  -H "X-API-Key: $GSM_KEY" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  --data-urlencode "order_id=1001"
```

Le serveur vérifie que la commande appartient au compte authentifié, puis applique ses règles de remboursement. Une demande répétée pour une commande déjà remboursée renvoie une réponse indiquant que le remboursement a déjà été effectué. N'envoyez pas une demande de remboursement pour une commande terminée.

## Tests de lecture seule

```bash
export GSM_KEY="VOTRE_CLE_API"
php tests/rest_readonly_test.php
```

Le script vérifie le solde, la liste des services et le détail du premier service. Il ne passe aucune commande et ne demande aucun remboursement.

## Sécurité

- Ne transmettez jamais la clé dans une URL : utilisez les en-têtes.
- N'exposez pas la clé dans le code frontend ou une application mobile distribuée.
- Utilisez HTTPS.
- Ne partagez pas les journaux contenant les en-têtes d'authentification.
