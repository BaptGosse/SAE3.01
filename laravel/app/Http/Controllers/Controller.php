<?php

namespace App\Http\Controllers;

/**
 * Base controller class for the application.
 *
 * This class serves as the parent for all controllers in the application.
 * It contains OpenAPI documentation annotations that define the API structure,
 * security schemes, and tags for the entire application.
 *
 * @OA\Info(
 *     title="Orienteering Race Management API",
 *     version="1.0.0",
 *     description="Complete API for managing orienteering races, raids, teams and registrations",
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
