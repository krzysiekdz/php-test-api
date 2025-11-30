<?php 

namespace App\Entity\Wyjazdy;

use App\Entity\tDateTime;

trait tWyjazd  {

    use tDateTime;

    public function getCzasWyjazdu(): string {
        $d = $this->date_tm_start->diff($this->date_tm_end);
        $czas_wyjazdu = $d->h > 0 ? $d->h . 'godz.' . $d->i . 'min' : $d->i . 'min';
        return $czas_wyjazdu;
    }
}