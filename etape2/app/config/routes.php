<?php
use App\Controllers\AuthController;
use App\Controllers\CoopController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /', [CoopController::class, 'interventions']);
    Flight::route('GET /activite', [CoopController::class, 'activite']);
}, [new AuthMiddleware()]);
