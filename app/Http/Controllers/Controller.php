<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA; // Pastikan import ini ada

#[OA\Server(url: 'http://127.0.0.1:8000', description: 'Local Server')]
abstract class Controller
{
    //
}