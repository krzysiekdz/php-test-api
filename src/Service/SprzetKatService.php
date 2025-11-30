<?php 

namespace App\Service;

use App\Service\SprzetKategorie\AllCategories;
use App\Service\SprzetKategorie\ButyKat;
use App\Service\SprzetKategorie\MotopompyKat;
use App\Service\SprzetKategorie\WezeStrazackieKat;

class SprzetKatService {
    
    public function getKategorie(): array {
        // return [
        //     ButyKat::getKategorie(),
        //     MotopompyKat::getKategorie(),
        //     WezeStrazackieKat::getKategorie(),
        // ];
        return AllCategories::getKategorie();
    }
    
}