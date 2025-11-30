<?php 

namespace App\Entity\WydrukKonfig;

use App\Entity\tStd;
use Doctrine\Common\Collections\Collection;


trait tWydrukKonfig  {

    use tStd;

    protected array $sectionGroups = [];
   
    public function getSectionsBy(string $section_id): Collection
    {
        if( !isset( $this->sectionGroups[$section_id] ) ) {
            $this->sectionGroups[$section_id] = $this->sections->filter( function( $section ) use ($section_id) {
                return ($section->getSection() == $section_id) && ($section->getIsHidden() != true);
            });
        }
        return $this->sectionGroups[$section_id];
    }

}