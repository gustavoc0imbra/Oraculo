<?php

namespace App\Http\Controllers;

use OpenApi\Attributes\Contact;
use OpenApi\Attributes\Info;
use OpenApi\Attributes\License;

#[Info(version: '1.0.0',
        title: "Oraculo API",
        description: "API que integra ao Gemini",
)]
#[Contact(
    name: "Gustavo Coimbra"
)]
#[License(
    name: "Apache 2.0",
    url: "https://www.apache.org/licenses/LICENSE-2.0.html"
)]
abstract class Controller
{
    //
}
