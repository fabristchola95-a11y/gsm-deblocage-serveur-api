<?php

use App\Http\Controllers\GsmDeblocageApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| IMPORTANT — ROUTES DE DÉMONSTRATION NON PUBLIÉES PAR DÉFAUT
|--------------------------------------------------------------------------
| Ne déclarez pas ces routes dans une zone publique : elles utilisent les
| identifiants API du propriétaire et exposent le solde / catalogue de son compte.
| Ajoutez-les uniquement dans votre espace d'administration, avec les middlewares
| d'authentification ET d'autorisation adaptés à votre application.
|
| Exemple (à adapter à votre guard/permission admin) :
|
| Route::middleware(['auth', 'can:manage-api'])->prefix('admin/api-test')->group(function () {
|     Route::get('/account', [GsmDeblocageApiController::class, 'getAccountInfo']);
|     Route::get('/services', [GsmDeblocageApiController::class, 'getServiceList']);
| });
|
| Ne créez jamais de route GET pour placeOrder : une commande peut débiter le solde.
| Pour créer une commande, utilisez une route POST protégée, un jeton CSRF,
| une validation serveur stricte et une confirmation explicite du montant.
|--------------------------------------------------------------------------
*/

// Aucune route de test n'est activée automatiquement.
