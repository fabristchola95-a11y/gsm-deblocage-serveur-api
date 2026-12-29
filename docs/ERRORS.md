# Dépannage et erreurs courantes

| Symptôme | Vérifications |
| --- | --- |
| `Authentication Failed` | Vérifiez l'e-mail, la clé API, l'état de l'accès API et l'en-tête utilisé. |
| Réponse JSON invalide | Vérifiez l'URL, le protocole HTTPS, le code HTTP et le corps brut renvoyé par le serveur. |
| Catalogue vide | Vérifiez que le compte est autorisé à utiliser l'API et que des services avec prix publiés sont disponibles. |
| Service ignoré à l'import | Vérifiez l'identifiant, le nom, le prix, le type et les champs requis retournés par l'API. |
| Commande refusée | Vérifiez le solde, l'identifiant du service et les champs obligatoires décrits dans le catalogue. |
| Statut non final | La commande peut être en attente ou en cours. Consultez le statut à intervalles raisonnables. |

## Bonnes pratiques de diagnostic

1. Commencez par `accountinfo` ou l'action REST `balance`.
2. Testez ensuite la liste des services.
3. Conservez la réponse JSON complète en supprimant les clés et données personnelles avant de la partager au support.
4. N'effectuez pas de commande payante pour diagnostiquer un problème d'authentification.

Support : support@gsmdeblocageserveur.com
