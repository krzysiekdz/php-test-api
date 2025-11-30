<?php

namespace App\Controller\Strazak;

use App\Controller\BaseController;
use App\Entity\Strazak\Strazak;
use App\Entity\Strazak\tStrazakDoc;
use App\Repository\Strazak\StrazakAttachRepository;
use App\Repository\Strazak\StrazakRepository;
use Symfony\Component\HttpFoundation\Request;

use function App\Util\isQueryParam;

abstract class StrazacyDocController extends BaseController {

    protected StrazakRepository $strazakRepo;
    protected StrazakAttachRepository $attachRepo;

    protected $dictFields = ['type'];

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var tStrazakDoc */ $d = $data;

        $strazak_id = (int)$req->request->get('strazak');
        if($strazak_id == 0) $strazak_id = (int)$req->request->get('strazak_id');
        /**@var Strazak */ $strazak = $this->strazakRepo->findOneBy(['id'=> $strazak_id]);
        if( !$strazak ) { return ['Nie ma takiego strażaka!']; }
        if( !$strazak->czyNalezyDoJednostki( $this->jednostka ) ) return ['Ten strażak nie należy do Twojej jednostki!'];

        $d->setStrazak($strazak);
        return [];
    }

    protected function checkPermissions(string $action, mixed &$data, Request $req): array {
        /** @var tStrazakDoc */ $d = $data; 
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
            else if ( $this->belongsToStrazak( $d ) )  return [];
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

    protected function getStrazakImg(mixed &$data)
    {
        /** @var tStrazakDoc */ $s = $data; 
        $originalUrl = $this->attachRepo->getStrazakImg($s->getStrazak(), 0);
        $thumbUrl = $this->attachRepo->getStrazakImg($s->getStrazak(), 1);
        $s->getStrazak()->setImgUrl($originalUrl);
        $s->getStrazak()->setImgUrlThumb($thumbUrl);
    }

     protected function onGet(mixed &$data, Request $req): array
    {
        $this->getStrazakImg($data);
        return [];
    }

    protected function onListItem(mixed &$data, Request $req): void
    {
        $this->getStrazakImg($data);
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            's.jednostka' => $this->jednostka ,
        ];

        if( isQueryParam('status', $req) ) $criteria['status'] = (int)$req->query->get('status');
        if( isQueryParam('_status', $req) ) $criteria['#._status'] = (int)$req->query->get('_status');
        if( isQueryParam('type', $req) ) $criteria['type'] = $req->query->get('type');
        if( isQueryParam('strazak', $req) ) $criteria['strazak'] = $req->query->get('strazak');
        if (isQueryParam('czy_archiwalny', $req)) $criteria['#.czy_archiwalny'] = ($req->query->get('czy_archiwalny') == 'true') ? 1 : 0;
        if( isQueryParam('closeTerm', $req) ) $criteria['#.closeTerm'] = $req->query->get('closeTerm');
        return $criteria;
    }

    protected abstract function belongsToStrazak(mixed $data): bool ;
    
}

