<?php 

namespace App\Service;

use App\Entity\Inwentarz\LokalizacjaSprzetu;
use App\Repository\Inwentarz\LokalizacjaSprzetuRepository;
use Doctrine\ORM\EntityManagerInterface;


class SprzetLokalizacjeService {
    
    public function __construct(protected LokalizacjaSprzetuRepository $repo) {
    }

    public $allLocations = [];
    public $parsedLocations = [];

    public function initLocations($jednostka) {
        if(!empty($this->allLocations)) return;
        $this->allLocations = $this->repo->getLokalizacje($jednostka);
    }

    //pobranie wszystkich lokalizacji 
    public function getLokalizacje($jednostka): array {
        $this->initLocations($jednostka);
        $locations = [];

        foreach ($this->allLocations as $l) {
            /** @var  LokalizacjaSprzetu */ $loc = $l;
            $idp = $loc->getIdparent()?->getId() ?? 0;
            $id = $loc->getId();
            if(empty($locations[$idp])) {
                $locations[$idp] = [];
            }
            $locations[$idp][] = [
                'id' => $id,
                'nazwa' => $loc->getNazwa(),
                'typ_lokalizacji' => $loc->getTypLokalizacji(),
                'pojazd' => $loc->getPojazd() ? $loc->getPojazd()->getId() : null,
                'sprzet' => $loc->getSprzet() ? $loc->getSprzet()->getId() : null,
            ];
        }
        
        return $locations;
    }

    public function getChildrenLocations(int $id_loc, $jednostka): array {
        $this->parsedLocations = $this->getLokalizacje($jednostka);
        $locations = [];
        $this->_addChildRecursive($id_loc, $locations);

        return $locations;
    }

    private function _addChildRecursive(int $id, array &$locations) {
        if(in_array($id, $locations)) return; 
        $locations[] = $id; 
        if(!empty($this->parsedLocations[$id])) {
            $children = $this->parsedLocations[$id];
            foreach ($children as $child) {
                $this->_addChildRecursive($child['id'], $locations);
            }
        }
    }

    // do {
    //     $children = array_filter($allLocations, function($loc) use ($id_loc) {
    //         return $loc->getIdparent() && $loc->getIdparent()->getId() === $id_loc;
    //     });
    //     $locations = array_map(function($loc) { return $loc->getId(); }, $allLocations);
    // } while(false);
    
}