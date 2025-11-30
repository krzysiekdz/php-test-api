<?php

namespace App\Controller\Admin;

use App\Controller\BaseController;
use App\Repository\Inwentarz\SprzetRepository;
use App\Service\FileService;
use App\Service\InitialDataService;
use App\Service\SprzetKategorie2\CategoriesService;
use App\Service\SprzetParams\SprzetParamsService;
use App\Service\TokenService;
use App\Util\ResponseData;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\getRootDir;
use function App\Util\incStringValue;
use function App\Util\incStringYearNo;
use function App\Util\isLocal;
use function App\Util\writeTextToFile;

#[Route(path: 'v1/admin/test')]
class TestController extends BaseController
{

    public function __construct(protected InitialDataService $initialDataService) {
    }

    #[Route(path:'/run', methods:['GET'])]
    public function run(Request $req, EntityManagerInterface $em, TokenService $tokenService): Response
    {
        $m = $this->restoreSession( $req, $em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }

        $data = [
           'jednostka' => $this->jednostka,
        ];

        $this->initialDataService->createSzkolenieSkierowanieKonfig( $this->jednostka );
        return $this->json([]);
    }

    #[Route(path:'/case', methods:['GET'])]
    public function test(CategoriesService $c, SprzetParamsService $p, SprzetRepository $repo): Response {
        $cat = $c->getFlatCategories();
        $params = $p->getParams();
        $sprzet = $repo->getSprzet_Test( 1, 2 );
        $p->decorateWithParams( $sprzet );
        $data = $sprzet->asArray();
        return $this->json(['data'=> $data]);
    }

}
