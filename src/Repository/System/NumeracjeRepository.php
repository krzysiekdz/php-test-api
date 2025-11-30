<?php

namespace App\Repository\System;

use App\Entity\System\Jednostka;
use App\Entity\System\Numeracje;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

use function App\Util\incStringValue;
use function App\Util\incStringYearMonthNo;
use function App\Util\incStringYearNo;

class NumeracjeRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Numeracje::class);
    }

    public function getNumeracje(Jednostka $jednostka): ?Numeracje {
        $num = $this->findOneBy(['jednostka' => $jednostka]);
        if(!$num) {
            $num = $this->createNumeracje($jednostka);
        }
        return $num;
    }

    //wywolac, tylko gdy nie istnieje numeracja dla danej jednostki
    private function createNumeracje(Jednostka $jednostka): ?Numeracje {
        $num = new Numeracje();
        $num->setJednostka($jednostka);
        $num->setSprzetBarcode('1A00');
        $num->setSprzetNrInwent(date('Y') . '/' . date('m') . '/1');
        $num->setNrWyjazdu(date('Y') . '/' . date('m') . '/1');
        $this->save($num, true);
        return $num;
    }

    public function nextSprzetBarcode(Jednostka $jednostka): string {
        $num = $this->getNumeracje($jednostka);
        $barcode = $num->getSprzetBarcode();
        $num->setSprzetBarcode(incStringValue($barcode));
        $this->save($num, true);
        return $barcode;
    }

    public function nextSprzetNrInwent(Jednostka $jednostka): string {
        $num = $this->getNumeracje($jednostka);
        $nr = $num->getSprzetNrInwent();
        if(!$nr) {
            $nr = date('Y') .'/'. date('m') . '/1';
        }
        $num->setSprzetNrInwent(incStringYearMonthNo($nr));
        $this->save($num, true);
        return $nr;
    }

    public function nextNrWyjazdu(Jednostka $jednostka): string {
        $num = $this->getNumeracje($jednostka);
        $nr = $num->getNrWyjazdu();
        if(!$nr) {
            $nr = date('Y') .'/'. date('m') . '/1';
        }
        $num->setNrWyjazdu(incStringYearMonthNo($nr));
        $this->save($num, true);
        return $nr;
    }
}
