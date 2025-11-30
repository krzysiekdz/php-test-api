<?php

namespace App\Controller\Wyjazdy;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Dokumenty\CommonAttach;
use App\Repository\Dokumenty\CommonAttachRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-wyjazdy/wyjazd-sprzet')]
class WyjazdSprzetController extends BaseController {
}



