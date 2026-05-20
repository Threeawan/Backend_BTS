<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Backend BTS API",
    description: "API Documentation Laravel 12"
)]

#[OA\Server(
    url: "http://127.0.0.1:8000/api",
    description: "Local Server"
)]

class Swagger
{
}