<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="API Course d'Orientation",
 *     version="1.0.0",
 *     description="API complète pour la gestion des courses d'orientation, raids, équipes et inscriptions",
 *
 *     @OA\Contact(
 *         email="support@course-orientation.fr"
 *     )
 * )
 *
 * @OA\Server(
 *     url="/",
 *     description="Serveur API"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Utilisez le token JWT reçu après l'authentification"
 * )
 *
 * @OA\Tag(
 *     name="Authentication",
 *     description="Endpoints d'authentification (login, register, logout)"
 * )
 * @OA\Tag(
 *     name="Clubs",
 *     description="Gestion des clubs"
 * )
 * @OA\Tag(
 *     name="Raids",
 *     description="Gestion des raids (événements)"
 * )
 * @OA\Tag(
 *     name="Races",
 *     description="Gestion des courses individuelles"
 * )
 * @OA\Tag(
 *     name="Teams",
 *     description="Gestion des équipes"
 * )
 * @OA\Tag(
 *     name="Users",
 *     description="Gestion des utilisateurs"
 * )
 */
abstract class Controller
{
    //
}
