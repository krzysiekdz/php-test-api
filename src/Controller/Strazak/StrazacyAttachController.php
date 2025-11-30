<?php

namespace App\Controller\Strazak;

use App\Controller\BaseController;
use App\Entity\Strazak\Strazak;
use App\Entity\tAttachment;
use App\Repository\Strazak\StrazakAttachRepository;
use App\Repository\Strazak\StrazakRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-strazak/strazacy-attach')]
class StrazacyAttachController extends BaseController {

    public function __construct(
        StrazakAttachRepository $repo,
        protected StrazakRepository $strazakRepo,
    ) {        
        $this->repo = $repo;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var tAttachment */ $d = $data;

        $strazak_id = $req->request->get('rel_id');
        /**@var Strazak */ $strazak = $this->strazakRepo->findOneBy(['id'=> $strazak_id]);
        if( !$strazak ) { return ['Strażak nie istnieje']; }
        if( !$strazak->czyNalezyDoJednostki( $this->jednostka ) ) return ['Nie możesz operować na tym strażaku'];

        $d->setStrazak($strazak);
        $d->setJednostka($this->jednostka);
        return [];
    }

    protected function checkPermissions(string $action, mixed &$data, Request $req): array {
        /** @var tAttachment */ $d = $data; 
        if( $this->user->isSuperAdmin() ) return [];

        if( !$this->session->getIsActiveLicense() ) return ['Licencja nieaktywna!']; 

        if( $action == 'list' ) { 
            if( $this->user->isNadzorca() || ( $this->strazak?->isAdmin() ) ) {
                return []; 
            }
            return ['Nie znaleziono']; //zwykły strazak nie moze listować
        }

        if( $action == 'create' ) {
            if( $this->strazak?->isAdmin() ) return [];
            return ['Brak uprawnień'];
        }

        //sprawdzenie, ze rekord na jakim chcemy operowac, nalezy do jednostki, do jakiej jestesmy zalogowani
        if( !$d->czyNalezyDoJednostki( $this->jednostka ) ) return ['Nieprawidłowa Jednostka OSP'];

        if( $action == 'get' ) { 
            if( $this->user->isNadzorca() || $this->strazak?->isAdmin() ) return [];
            // else if ( $this->belongsToStrazak( $d ) )  return [];
            return ['Brak uprawnień']; 
        }

        if( $action == 'update' ) {
            if( $this->strazak?->isAdmin() ) return [];
            return ['Brak uprawnień']; 
        }

        if( $action == 'delete' ) {
            if( $this->strazak?->isAdmin() ) return [];
            return ['Brak uprawnień'];
        }

        return ['Brak uprawnień'];
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'jednostka' => $this->jednostka ,
        ];

        if( isQueryParam('type', $req) ) $criteria['type'] = $req->query->get('type');

        return $criteria;
    }

    // protected abstract function belongsToStrazak(mixed $data): bool ;
    
}

