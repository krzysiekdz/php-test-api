<?php 

namespace App\Entity\Inwentarz;

use App\Entity\System\Dict;
use App\Entity\tWartosci;
use App\Entity\System\Jednostka;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

use function App\Util\asArray;

trait tSprzetRel {
   
    use tWartosci;

    public array $magazyny = [];
    public array $pojazdy = [];
    public array $strazacy = [];
    public array $params = [];
    public array $kategorie = [];

    #[ORM\Column]
    private ?float $ilosc = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_op = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $uwagi = null;

    // #[ORM\OneToOne]
    // #[ORM\JoinColumn(nullable: true)]
    // private ?InwentarzHistoria $historia = null;

    public function getMagazyn(): ?Magazyn
    {
        return $this->magazyn;
    }

    public function setMagazyn(?Magazyn $magazyn): static
    {
        $this->magazyn = $magazyn;

        return $this;
    }

    public function getSprzet(): ?Sprzet
    {
        return $this->sprzet;
    }

    public function setSprzet(?Sprzet $sprzet): static
    {
        $this->sprzet = $sprzet;

        return $this;
    }

    public function getIlosc(): ?float
    {
        return $this->ilosc;
    }

    public function setIlosc(float $ilosc): static
    {
        $this->ilosc = $ilosc;

        return $this;
    }

    public function subIlosc(float $ilosc): static
    {
        $this->ilosc -= $ilosc;

        return $this;
    }

    public function addIlosc(float $ilosc): static
    {
        $this->ilosc += $ilosc;

        return $this;
    }

    
    public function czyNalezyDoJednostki(Jednostka $jednostka): bool {
        if( !$jednostka ) return false;
        /** @var Jednostka */ $j = $this->getJednostka();
        if( !$j ) return false; 
        return $j->getId() == $jednostka->getId();
    }

    public function getDataOp(): ?\DateTimeInterface
    {
        return $this->data_op;
    }

    public function setDataOp(?\DateTimeInterface $data_op): static
    {
        $this->data_op = $data_op;

        return $this;
    }

    public function getUwagi(): ?string
    {
        return $this->uwagi;
    }

    public function setUwagi(?string $uwagi): static
    {
        $this->uwagi = $uwagi;

        return $this;
    }

    // public function getHistoria(): ?InwentarzHistoria
    // {
    //     return $this->historia;
    // }

    // public function setHistoria(?InwentarzHistoria $historia): static
    // {
    //     $this->historia = $historia;

    //     return $this;
    // }


    public function arraySprzetRel(): array {
        $res = [];
        $res['magazyn_id'] =  $this->magazyn?->getId() ;
        $res['magazyn'] = $this->magazyn?->getNazwa();
        $res['sprzet_id'] =  $this->sprzet?->getId() ;
        $res['sprzet'] =  $this->sprzet?->getNazwa() ;

        //mapowanie pól ze sprzetu
        $res['nazwa'] =  $this->sprzet?->getNazwa();
        $res['data_wpr'] =  $this->sprzet?->getDataWpr()?->format('Y-m-d') ?? '';
        $res['data_op'] =  $this->getDataOp()?->format('Y-m-d') ?? '';
        $res['data_produkcji'] =  $this->sprzet?->getDataProdukcji()?->format('Y-m-d') ?? '';
        $res['data_przydatnosci'] =  $this->sprzet?->getDataPrzydatnosci()?->format('Y-m-d') ?? '';
        $res['nr_inwent'] =  $this->sprzet?->getNrInwent() ;
        /** @var Dict  */ $jm = $this->sprzet?->getJM(); 
        $res['jm_nazwa'] = $jm?->getNazwa() ?? '';
        $res['jm'] = $jm?->getIdent();
        // $res['marka'] =  $this->sprzet?->getMarka();
        $res['typ_srodka'] =  $this->sprzet?->getTypSrodka();
        $res['wlasciciel'] =  $this->sprzet?->getWlasciciel();
        $res['kat_1'] =  $this->sprzet?->getKat1();
        $res['kat_2'] =  $this->sprzet?->getKat3();
        $res['kat_3'] =  $this->sprzet?->getKat4();
        $res['kat_4'] =  $this->sprzet?->getKat4();
        $res['nr_seryjny'] =  $this->sprzet?->getNrSeryjny();
        $res['img_url'] =  $this->sprzet?->getImgUrl();
        $res['img_url_thumb'] =  $this->sprzet?->getImgUrlThumb();
        $res['producent'] =  $this->sprzet?->getProducent();
        $res['model'] =  $this->sprzet?->getModel();
        $res['opis_dodatkowy'] =  $this->sprzet?->getOpisDodatkowy();
        $res['kolor'] =  $this->sprzet?->getKolor();
        $res['material'] =  $this->sprzet?->getMaterial();
        $res['dlugosc'] =  $this->sprzet?->getDlugosc();
        $res['waga'] =  $this->sprzet?->getWaga();
        $res['srednica'] =  $this->sprzet?->getSrednica();
        $res['cena_b'] =  $this->sprzet?->getCenaB();
        $res['cena_n'] =  $this->sprzet?->getCenaN();
        $res['cena_v'] =  $this->sprzet?->getCenaV();
        $res['uwagi'] =  $this->sprzet?->getUwagi();
        $res['uwagi_przypisanie'] =  $this->getUwagi();
        $res['barcode'] =  $this->sprzet?->getBarcode();
        $res['custom_barcode'] =  $this->sprzet?->getCustomBarcode();

        // $res['magazyny_rel'] = asArray($this->magazyny ?? []);
        $res['magazyny_rel'] = [];
        // $res['pojazdy_rel'] = asArray($this->pojazdy ?? []);
        $res['pojazdy_rel'] = [];
        $res['strazacy_rel'] = asArray($this->strazacy ?? []);
        $res['ilosc_rel'] = count( $res['magazyny_rel'] ) + count( $res['pojazdy_rel'] ) + count( $res['strazacy_rel'] );
        // $res['lokalizacje'] = asArray($this->lokalizacje);

        $res['params'] = $this->params;
        $res['kategorie'] = $this->kategorie;
        return $res;
    }
}