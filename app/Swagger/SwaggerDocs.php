<?php

namespace App\Swagger;

/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         title="My API",
 *         version="1.0.0"
 *     )
 * )
 *
 * @OA\PathItem(
 *     path="/ping",
 *     @OA\Get(
 *         tags={"Test"},
 *         summary="Ping test",
 *         @OA\Response(response=200, description="pong")
 *     )
 * )
 */
class SwaggerDocs {}
