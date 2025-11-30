<?php

namespace App\Controller\WydrukKonfig;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Repository\WydrukKonfig\WydrukKonfigRepo;
use App\Repository\WydrukKonfig\WydrukKonfigSectionsRepo;
use Symfony\Component\HttpFoundation\Request;

use function App\Util\isQueryParam;

abstract class WydrukKonfigSectionsController extends BaseController {

    use tStdController;

    protected WydrukKonfigRepo $wydrukKonfigRepo; //sprawdzic jako abstract oraz czy mozna w konstrutkorze to zdefiniowac

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'k.jednostka' => $this->jednostka,
            'r.konfig' => $req->query->get('konfig') ?? 0,
        ];

        if( isQueryParam('section', $req) ) $criteria['r.section'] = $req->query->get('section');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array
    {
        $konfig = $this->wydrukKonfigRepo->getOne($this->jednostka, (int)$req->request->get('konfig'));
        if(!$konfig) return ['Nie znaleziono konfiguracji'];
        $data->setKonfig($konfig);
        //przy dodawaniu nowej sekcji corder należy zmniejszyc o 1
        $data->setCorder( $data->getCorder() - 1 );
        return [];
    }

    protected function onUpdate(mixed &$data, Request $req): array { 
        //jeśli zmieniamy corder z nizszego na wyższy, to trzeba dodać 1 
        $corder = $data->getCorder();
        if($this->objBeforeUpdate['corder'] < $corder ) {
            $data->setCorder($corder + 1);
        }
        return []; 
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        $d = $data; 
        $this->reorderItems($d->getKonfig(), $d->getSection());
        return [];
    }

    protected function afterUpdate(mixed &$data, Request $req): array { 
        $d = $data; 
        $this->reorderItems($d->getKonfig(), $d->getSection());
        return [];
    }

    protected function afterDelete(mixed &$data, Request $req): array { 
        $d = $data; 
        $this->reorderItems($d->getKonfig(), $d->getSection());
        return [];
    }


    //przerobic potem na serwis oraz zrobic wspolny kontroler
    protected function reorderItems(mixed $konfig, string $section): void {
        /** @var WydrukKonfigSectionsRepo */ $repo = $this->repo;
        $sections =  $repo->getSections($this->jednostka, $konfig, $section);
        foreach($sections as $i => $s) {
            $s->setCorder($i+1);
            $repo->save($s);
        }
        $repo->flush();
    }

}

