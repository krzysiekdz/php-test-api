<?php

namespace App\Controller\Dashboard;

use App\Controller\BaseController;
use App\Repository\Dashboard\SzkolenieDashbRepo;
use App\Repository\Inwentarz\TerminSprzetRepository;
use App\Repository\Strazak\BadanieRepository;
use App\Service\TokenService;
use App\Util\ResponseData;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: 'v1/dashboard')]
class DashboardController extends BaseController {

    public function __construct(
        protected SzkolenieDashbRepo $szkolenieRepo,    
        protected TerminSprzetRepository $terminSprzetRepo,   
        protected BadanieRepository $badanieRepo,
    ) {        
    }

    protected function getSzkoleniaAfterTerm($days = 60): array {
        $szkolenia0AfterTerm = $this->szkolenieRepo->countAfterTerm( $this->jednostka, 0 );
        $szkolenia0CloseTerm = $this->szkolenieRepo->countCloseTerm( $this->jednostka, 0, $days );
        $szkolenia0All = $szkolenia0CloseTerm;
        $szkolenia0CloseTerm -= $szkolenia0AfterTerm;
        
        $szkolenia1AfterTerm = $this->szkolenieRepo->countAfterTerm( $this->jednostka, 1 );
        $szkolenia1CloseTerm = $this->szkolenieRepo->countCloseTerm( $this->jednostka, 1, $days );
        $szkolenia1All = $szkolenia1CloseTerm;
        $szkolenia1CloseTerm -= $szkolenia1AfterTerm;
        return [
            'szkolenia0' => [ 'afterTerm' => $szkolenia0AfterTerm, 'closeTerm' => $szkolenia0CloseTerm, 'all' => $szkolenia0All ],
            'szkolenia1' => [ 'afterTerm' => $szkolenia1AfterTerm, 'closeTerm' => $szkolenia1CloseTerm, 'all' => $szkolenia1All ],
        ];
    }

    protected function sprzetAfterTerm($days = 60): array {
        $afterTerm = $this->terminSprzetRepo->countAfterTerm( $this->jednostka);
        $closeTerm = $this->terminSprzetRepo->countCloseTerm( $this->jednostka, $days);
        $all = $closeTerm;
        $closeTerm -= $afterTerm;
        
        return [
            'sprzet_okresy' => [ 'afterTerm' => $afterTerm, 'closeTerm' => $closeTerm, 'all' => $all ],
        ];
    }

    protected function badaniaAfterTerm($days = 60): array {
        $afterTerm = $this->badanieRepo->countAfterTerm( $this->jednostka, 1);
        $closeTerm = $this->badanieRepo->countCloseTerm( $this->jednostka, 1, $days);
        $all = $closeTerm;
        $closeTerm -= $afterTerm;
        
        return [
            'badania' => [ 'afterTerm' => $afterTerm, 'closeTerm' => $closeTerm, 'all' => $all ],
        ];
    }

    #[Route(path:'/summary', methods: ['GET'])]
    public function summary(Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        $m = $this->restoreSession( $req, $em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }

        $szkolenia = $this->getSzkoleniaAfterTerm();
        $sprzet = $this->sprzetAfterTerm();
        $badania = $this->badaniaAfterTerm();
    
        $data = [...$szkolenia, ...$sprzet, ...$badania];

        return $this->json([ 
            'data' => $data,
        ]);
    }

    #[Route(path:'/summaryTerms', methods: ['GET'])]
    public function summaryTerms(Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        $m = $this->restoreSession( $req, $em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }

        $days = $req->query->getInt('days', 60);
        $szkolenia = $this->getSzkoleniaAfterTerm($days);
        $sprzet = $this->sprzetAfterTerm($days);
        $badania = $this->badaniaAfterTerm($days);

        $data = [...$szkolenia, ...$sprzet, ...$badania];

        return $this->json([ 
            'data' => [$data],
        ]);
    }

}

