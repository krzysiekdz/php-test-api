<?php

namespace App\Controller\Dokumenty;

use App\Controller\BaseController;
use App\Entity\BaseEntity;
use App\Entity\Strazak\Badanie;
use App\Entity\Strazak\Szkolenie;
use App\Entity\WydrukKonfig\SzkolenieSkierowanieKonfig;
use App\Entity\Wyjazdy\Wyjazd;
use App\Repository\WydrukKonfig\WydrukKonfigRepo;
use App\Repository\Wyjazdy\WyjazdRepository;
use App\Service\TokenService;
use App\Util\ResponseData;

use Dompdf\Dompdf;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: 'v1/dokumenty/gen', name: 'dokumenty_gen_')]
class DocGenController extends BaseController
{
    public function __construct(
        protected EntityManagerInterface $em,
        ) {
    }

    #[Route(methods:['GET'])]
    public function index(Request $req, TokenService $tokenService): Response
    {
        $m = $this->restoreSession( $req, $this->em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }

        //TODO - uprawnienia

        $doc = $req->query->get('doc');
        if( !$doc ) {
            return $this->json( ResponseData::messages( ['Nie podano nazwy szablonu!'] ) , 400);
        }
        $name = "docs/$doc/index.html.twig";
        $path = $this->getParameter('kernel.project_dir') . "/templates/$name";
        if( !file_exists( $path ) ) {
            return $this->json( ResponseData::messages( ['Brak takiego szablonu!'] ) , 404);
        }

        $data = [
            'jednostka' => $this->jednostka,
            'user' => $this->user,
            'strazak' => $this->strazak,
            'params' => $req->query->all(),
        ];

        $res = $this->fetchData( $doc, $req );
        if( $res === null ) {
            return $this->json( ResponseData::messages( ['Brak danych!'] ) , 404);
        }
        $data = array_merge( $data,  $res);

        $html = $this->renderView($name, $data);
        if( $req->query->get('debug') ) {
            return new Response($html, 200, ['Content-Type' => 'text/html']);
        }
        $pdf = new Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return new Response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf'
        ]);
    }

    protected function fetchData(string $doc, Request $req): array|null {
        $data = [];
        $class = null;
        $configClass = null;
        
        switch( $doc ) {
            case 'wniosek_akcja': $class = Wyjazd::class; break;
            case 'skierowanie_badanie': $class = Badanie::class; break;
            case 'skierowanie_szkolenie': $class = Szkolenie::class; 
                $configClass = SzkolenieSkierowanieKonfig::class; break;
            case 'szkolenie_oswiadczenie': $class = Szkolenie::class; 
                $configClass = SzkolenieSkierowanieKonfig::class; break;
        }

        if( !$class ) { return null; }
        $repo = $this->em->getRepository( $class ); 
        $row = $repo?->getOne( $this->jednostka, (int)$req->query->get('id') );
        if(!$row) { return null; }
        $data['d'] = $row;

        $data['c'] = [];
        /** @var WydrukKonfigRepo */ $repoConfig = ($configClass ? $this->em->getRepository( $configClass ) : null);
        if( $repoConfig ) {
            $data['c'] = $repoConfig->getKonfig( $this->jednostka, $row ); 
        }

        return $data;
    }
}
