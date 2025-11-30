<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Entity\Inwentarz\Params\SprzetKategorie;
use App\Entity\Inwentarz\Pojazd;
use App\Entity\Inwentarz\Sprzet;
use App\Entity\Inwentarz\SprzetAttach;
use App\Entity\Inwentarz\SprzetWLokalizacji;
use App\Entity\Inwentarz\StrazakSprzet;
use App\Repository\Inwentarz\InwentarzHistoriaRepository;
use App\Repository\Inwentarz\LokalizacjaSprzetuRepository;
use App\Repository\Inwentarz\MagazynRepository;
use App\Repository\Inwentarz\MagazynSprzetRepository;
use App\Repository\Inwentarz\PojazdLokalizacjaRepository;
use App\Repository\Inwentarz\PojazdRepository;
use App\Repository\Inwentarz\PojazdSprzetRepository;
use App\Repository\Inwentarz\SprzetAttachRepository;
use App\Repository\Inwentarz\SprzetKategorieRepository;
use App\Repository\System\DictRepository;
use App\Repository\Inwentarz\SprzetRepository;
use App\Repository\Inwentarz\SprzetWLokalizacjiRepository;
use App\Repository\Inwentarz\StrazakSprzetRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\NumeracjeRepository;
use App\Service\FileService;
use App\Service\SprzetLokalizacjeService;
use App\Service\SprzetParams\SprzetParamsService;
use App\Service\TokenService;
use App\Util\ResponseData;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Picqer\Barcode\Renderers\HtmlRenderer;
use Picqer\Barcode\Types\TypeCode39;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\asArray;
use function App\Util\genHash;
use function App\Util\isQueryParam;

#[Route(path: 'v3/mod-inwentarz/sprzet')]
class SprzetController3 extends BaseController {

    protected $dictFields = ['kategoria', 'jm'];
    protected $moduleName = 'sprzet';

    public function __construct(
        DictRepository $dictRepo,
        protected SprzetRepository $sprzetRepo,
        protected SprzetAttachRepository $attachRepo,
        protected MagazynRepository $magazynRepo,
        protected StrazakRepository $strazakRepo,
        protected PojazdRepository $pojazdRepo,
        protected PojazdLokalizacjaRepository $pojazdLokRepo,
        protected MagazynSprzetRepository $msr,
        protected PojazdSprzetRepository $psr,
        protected StrazakSprzetRepository $ssr,
        protected FileService $fileService,
        protected NumeracjeRepository $numeracjeRepository,
        protected InwentarzHistoriaRepository $historiaRepo, 
        protected SprzetKategorieRepository $sprzetKategorieRepo,
        protected SprzetParamsService $sprzetParamsService,
        protected SprzetWLokalizacjiRepository $sprzetWLokalizacjiRepo,
        protected LokalizacjaSprzetuRepository $lokalizacjaSprzetuRepo,
        protected SprzetLokalizacjeService $sprzetLokalizacjeService,
    ) {        
        $this->repo = $sprzetRepo;
        $this->dictRepo = $dictRepo;
    }

    protected function checkPermissions(string $action, mixed &$data, Request $req): array {
        /** @var Sprzet */ $d = $data;  
        if( $this->user->isSuperAdmin() ) return [];

        if( !$this->session->getIsActiveLicense() ) return ['Licencja nieaktywna!']; 

        if( $action == 'list' ) { 
            if( $this->user->isNadzorca() || ( $this->strazak?->isAdmin() ) ) {
                return []; 
            }
            return ['Brak uprawnień']; //zwykły strazak nie moze listować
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
            'jednostka' => $this->jednostka,
        ];
        
        if( isQueryParam('id_lokalizacja', $req) ) $criteria['#.id_lokalizacja'] = $req->query->get('id_lokalizacja');
        if( isQueryParam('typ_srodka', $req) ) $criteria['r.typ_srodka'] = $req->query->get('typ_srodka');
        if( isQueryParam('kat1', $req) ) $criteria['#.kat1'] = $req->query->get('kat1');
        if( isQueryParam('kat2', $req) ) $criteria['#.kat2'] = $req->query->get('kat2');
        if( isQueryParam('kat3', $req) ) $criteria['#.kat3'] = $req->query->get('kat3');
        if( isQueryParam('kat4', $req) ) $criteria['#.kat4'] = $req->query->get('kat4');
        if( isQueryParam('kat5', $req) ) $criteria['#.kat5'] = $req->query->get('kat5');
        if( isQueryParam('kat6', $req) ) $criteria['#.kat6'] = $req->query->get('kat6');
        

        return $criteria;
    }

    protected function onGet(mixed &$data, Request $req): array
    {
        $this->getSprzetImg($data);
        $this->onItemExtra($data);
        return [];
    }

    protected function onListItem(mixed &$data, Request $req): void
    {
        $this->getSprzetImg($data);
        $this->onItemExtra($data);
    }

    protected function getSprzetImg(mixed &$data)
    {
        /** @var Sprzet */ $sp = $data; 
        if(! ($data instanceof Sprzet)) {
            $sp = $data->getSprzet();
        }
        $originalUrl = $this->attachRepo->getSprzetMainImgUrl($sp, 0);
        $thumbUrl = $this->attachRepo->getSprzetMainImgUrl($sp, 1);
        $sp->setImgUrl($originalUrl);
        $sp->setImgUrlThumb($thumbUrl);
    }

    protected function onItemExtra(mixed &$data)
    {
        /** @var Sprzet */ $sprzet = $data; 
        // if(! ($data instanceof Sprzet)) {
        //     $this->fillSprzetRel($data);
        //     $data->params = $this->sprzetParamsService->decorateWithParams( $data ) ?? [];
        //     $data->kategorie = $data->getSprzet()->kategorie?->map(fn(SprzetKategorie $k) => $k->asArray())->toArray() ?? [];
        // } else {
            $this->sprzetParamsService->decorateWithParams( $sprzet );
        // }
    }

    protected function onListExtra(Request $req): mixed {
        return [
            'strazacy' => $this->getStrazacy(),
            'strazacy_full' => $this->getStrazacyFull(),
            'lokalizacje' => (object)$this->sprzetLokalizacjeService->getLokalizacje( $this->jednostka ),
        ];
    }

    protected function getMagazyny(): array {
        $magazyny = $this->magazynRepo->getMagazyny( $this->jednostka?->getId() ?? 0 );
        return asArray( $magazyny );
    }

    protected function getPojazdy(): array {
        $pojazdy = $this->pojazdRepo->getPojazdy( $this->jednostka?->getId() ?? 0 );
        return asArray( $pojazdy );
    }

    protected function getStrazacy(): array {
        $strazacy = $this->strazakRepo->getStrazacy( $this->jednostka?->getId() ?? 0 );
        return asArray( $strazacy );
    }

     protected function getStrazacyFull(): array {
        $strazacy = $this->strazakRepo->getStrazacyFull( $this->jednostka?->getId() ?? 0 );
        return asArray( $strazacy );
    }

    protected function getPojazdySkrytki(): array {
        $v = $this->pojazdLokRepo->getLokalizacje( $this->jednostka?->getId() ?? 0 );
        return asArray( $v );
    }

    protected function getSprzetMagazynRel(Sprzet $sp): array {
        $v = $this->msr->getRelations($sp);
        return asArray( $v );
    }

    protected function getSprzetPojazdRel(Sprzet $sp): array {
        $v = $this->psr->getRelations($sp);
        return asArray( $v );
    }

    protected function getSprzetStrazakRel(Sprzet $sp): array {
        $v = $this->ssr->getRelations($sp);
        return asArray( $v );
    }

    protected function fillSprzetRel(mixed $data): void {
        $sp = $data->getSprzet();
        // $data->magazyny = $this->getSprzetMagazynRel($sp);
        // $data->pojazdy = $this->getSprzetPojazdRel($sp);
        // $data->strazacy = $this->getSprzetStrazakRel($sp);

        $data->magazyny = [];
        $data->pojazdy = [];
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var Sprzet */ $sprzet = $data;
        $sprzet->setWartoscB( $sprzet->getIlosc() * $sprzet->getCenaB() );

        //ustawienie barcode
        $barcode = $this->numeracjeRepository->nextSprzetBarcode($this->jednostka);//pobranie i zwiekszenie barcode 
        $sprzet->setCustomBarcode($barcode);

        //ustawienie nr inwent 
        $nr = $sprzet->getNrInwent();
        if(!$nr || strlen(trim($nr)) == 0 ) {
            $nr = $this->numeracjeRepository->nextSprzetNrInwent($this->jednostka);//pobranie i zwiekszenie nr inwent
            $j = $this->jednostka->getSkrot();
            if(!$j || strlen(trim($j)) == 0 ) {
                $j = strtoupper(mb_substr($this->jednostka->getMiejscowosc(), 0, 3));
            }
            $nr_inwent = 'OSP/' . $j . '/' .$nr;
            $sprzet->setNrInwent($nr_inwent);
        }

        $this->sprzetParamsService->updateWithParams( $sprzet, $req );
        
        return [];
    }

    protected function onUpdate(mixed &$data, Request $req): array { 
        /** @var Sprzet */ $sprzet = $data;
        $sprzet->setWartoscB( $sprzet->getIlosc() * $sprzet->getCenaB() );
        $this->sprzetParamsService->updateWithParams( $sprzet, $req );
        return []; 
    }
    

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Sprzet */ $sprzet = $data;

        $p = $req->request->all();
        //nie dodajemy juz do pojazdow ani do magazynow - teraz sa lokalizacje
        //TODO: przypisanie do strazakow?
        // $this->dodajDoStrazakow($p, $sprzet);//przypisanie do strazakow
        $this->updateCategories($p, $sprzet);
        $this->updateLocations($p, $sprzet);
        $this->updateVehicle($p, $sprzet);

        $isCopied = $this->handleCopyAttach($data, $req);//przypadek kopiowania zdjecia z innego sprzetu
        if(!$isCopied) $this->handleAttachments($data, $req);   
        
        $this->getSprzetImg($data);
        $this->sprzetParamsService->decorateWithParams( $sprzet );
        return [];
    }

    protected function afterUpdate(mixed &$data, Request $req): array { 
        /** @var Sprzet */ $sprzet = $data;
        $p = $req->request->all();
        $this->updateCategories($p, $sprzet);
        $this->updateLocations($p, $sprzet);
        $this->updateVehicle($p, $sprzet);

        $this->handleAttachments($data, $req);   
        $this->getSprzetImg($data);
        $this->sprzetParamsService->decorateWithParams( $sprzet );
        return []; 
    }

     protected function updateVehicle(array $params, Sprzet $sprzet) {
        if(!isset($params['pojazd']) || !is_array($params['pojazd']) ) return;

        $p = $params['pojazd'];
        $id = isset($p['id']) ? (int)$p['id'] : 0;
        if($id == 0) {
            $pojazd = new Pojazd();
            $pojazd->createModel($p);
            $pojazd->setUserCreated($this->user);
            $pojazd->setJednostka($this->jednostka);
            $pojazd->setSprzetRel($sprzet);
        } else {
            $pojazd = $this->pojazdRepo->getPojazd($this->jednostka, $id);
            if(!$pojazd) return;
            $pojazd->updateModel($p);
            $pojazd->setUserEdited($this->user);
        }

        // if(isset($p['producent'])) $pojazd->setProducent($p['producent']);
        // if(isset($p['marka'])) $pojazd->setMarka($p['marka']);
        // if(isset($p['model'])) $pojazd->setModel($p['model']);
        // if(isset($p['nr_rej'])) $pojazd->setNrRej($p['nr_rej']);
        // if(isset($p['nr_vin'])) $pojazd->setNrVin($p['nr_vin']);
        // if(isset($p['poj_zb_paliwa'])) $pojazd->setPojZbPaliwa($p['poj_zb_paliwa']);
        // if(isset($p['poj_zb_wody'])) $pojazd->setPojZbWody($p['poj_zb_wody']);
        // if(isset($p['poj_zb_sr_pianotw'])) $pojazd->setPojZbSrPianotw($p['poj_zb_sr_pianotw']);
        // if(isset($p['rok_produkcji'])) $pojazd->setRokProdukcji($p['rok_produkcji']);

        $this->pojazdRepo->save($pojazd, true);
    }

    protected function handleCopyAttach(mixed &$data, Request $req) {
        /** @var Sprzet */ $sprzet = $data;
        $copyFrom = (int)$req->request->get('copy_attach_from', 0);
        if($copyFrom) {
            $sprzetCopy = $this->sprzetRepo->getSprzet($this->jednostka, $copyFrom);
            if(!$sprzetCopy) return false;
            $attachCopy = $sprzetCopy->getAttachmentOfType(1); //sprawdzenie czy zalacznik istnieje 
            if(!$attachCopy) return false;

            $isCopied = $this->fileService->copyAttachFile($this->jednostka->getId(), $this->moduleName, $copyFrom, 
                $attachCopy->getFilename(), $sprzet->getId());
            if(!$isCopied) return false;

            $attach = new SprzetAttach();
            $attach->userInitDefaults($this->user);
            $attach->setSprzet($sprzet);
            $attach->setType(1);
            $attach->setStatus(2);
            $attach->setFilename($attachCopy->getFilename());
            $attach->setName($attachCopy->getName());
            $attach->setExt($attachCopy->getExt());
            $attach->setSize($attachCopy->getSize());            
            $this->attachRepo->save($attach, true);
            
            $attach->setHash(genHash($attach->getFilename(), $attach->getId()));
            $this->attachRepo->save($attach, true);
            return true;
        }
        return false;
    }

    protected function handleAttachments(mixed &$data, Request $req) {
        /** @var Sprzet */ $sprzet = $data;
        if(empty($_FILES['img_upload'])) return;

        $f = $_FILES['img_upload'];//img_upload to glowne zdjecie, type = 1
        $attach = $sprzet->getAttachmentOfType(1); //sprawdzenie czy zalacznik juz istnieje - powinien byc tylko jeden zalacznik o typie 1
        if($attach) {
            $this->fileService->removeUploadedFile($attach->getFilename(), $this->jednostka->getId(), $this->moduleName, $sprzet->getId());
            $this->fileService->removeUploadedFile($this->fileService->getThumbName($attach->getFilename()), $this->jednostka->getId(), $this->moduleName, $sprzet->getId());
            $attach->userUpdateDefaults($this->user);
        } else {
            $attach = new SprzetAttach();
            $attach->userInitDefaults($this->user);
            $attach->setSprzet($sprzet);
            $attach->setType(1);
            $attach->setStatus(2);
        }
        $this->fileService->moveUploadedFile($f, $this->jednostka->getId(), $this->moduleName, $sprzet->getId());

        $attach->setFilename($f['name']);
        $attach->setName($this->fileService->getFilename($f['name']));
        $attach->setExt($this->fileService->getFileExt($f['name']));
        $attach->setSize($f['size']/1000);
        if($attach->getId() == null) {
            $this->attachRepo->save($attach, true);
        }
        $attach->setHash(genHash($attach->getFilename(), $attach->getId()));
        $this->attachRepo->save($attach, true);
    }
 

    //teraz to przypisanie do strażaków
    // protected function dodajDoStrazakow(array $params, Sprzet $sprzet) {
    //     if(!isset($params['strazacy'])) return;

    //     $i = 0;
    //     foreach( $params['strazacy'] as $p ) {
    //         $q = (float)$p['ilosc'];
    //         if( $q <= 0 ) continue;
    //         $strazak = $this->strazakRepo->getStrazak($this->jednostka, (int)$p['id']);
    //         if(!$strazak) continue;

    //         $item = new StrazakSprzet();
    //         $item->initDefaults();
    //         $item->setUserCreated($this->user);
    //         $item->setSprzet($sprzet);
    //         $item->setStrazak($strazak);
    //         $item->setIlosc($q);
    //         $item->setWartoscB( $q * $sprzet->getCenaB() );
    //         if(isset($p['data_op'])) $item->setDataOp( new \DateTime($p['data_op']) );
    //         else $item->setDataOp( new \DateTime('now') );
    //         if(isset($p['uwagi'])) $item->setUwagi( $p['uwagi'] );

    //         $i++;
    //         $this->ssr->save($item);
    //         // $this->logInHistory($item, type: '103', strazak_dst: $strazak);
    //     }

    //     if($i > 0) { 
    //         $this->ssr->flush();
    //         $this->historiaRepo->flush();
    //     }
    // }

    protected function updateCategories(array $params, Sprzet $sprzet) {
        if(!isset($params['kategorie'])) return;

        $i = 0;
        foreach( $params['kategorie'] as $p ) {
            if(!isset($p['id'])) { $id = 0; }
            else { $id = (int)$p['id'];}

            if($id == 0) {
                $item = new SprzetKategorie();
            } else {
                $item = $this->sprzetKategorieRepo->getKategoria($sprzet, $id);
                if($item == null) continue;
                $item->reset();
            }
            
            $item->setSprzet($sprzet);
            if(!empty($p['k1'])) $item->setK1($p['k1']);
            if(!empty($p['k2'])) $item->setK2($p['k2']);
            if(!empty($p['k3'])) $item->setK3($p['k3']);    
            if(!empty($p['k4'])) $item->setK4($p['k4']);
            if(!empty($p['k5'])) $item->setK5($p['k5']);
            if(!empty($p['k6'])) $item->setK6($p['k6']);

            $keys = ['k6', 'k5', 'k4', 'k3', 'k2', 'k1'];
            foreach ($keys as $key) {
                if (isset($p[$key]) && !empty($p[$key])) {
                    $last = $p[$key];
                    break;
                }
            }
            
            $item->setK($last);

            $i++;
            $this->sprzetKategorieRepo->save($item);
        }

        if($i > 0) { 
            $this->sprzetKategorieRepo->flush();
        }
    }

    protected function updateLocations(array $params, Sprzet $sprzet) {
        if(!isset($params['lokalizacje'])) return;

        $i = 0;
        foreach( $params['lokalizacje'] as $p ) {
            if(!isset($p['__id__'])) { $id = 0; }
            else { $id = (int)$p['__id__'];}

            $id_lok = 0;
            if(!isset($p['id'])) continue;
            else { $id_lok = (int)$p['id'];}

            if($id == 0) {
                $item = new SprzetWLokalizacji();
                $item->setSprzet($sprzet);
            } else {
                $item = $this->sprzetWLokalizacjiRepo->getItem($sprzet, $id);
                if($item == null) continue;
            }

            $lok = $this->lokalizacjaSprzetuRepo->getLokalizacja($this->jednostka, $id_lok);
            if($lok == null) continue;

            $item->setLokalizacja($lok);
            $i++;
            $this->sprzetWLokalizacjiRepo->save($item);
        }

        if($i > 0) { 
            $this->sprzetWLokalizacjiRepo->flush();
        }
    }

    protected function onDelete(mixed &$data, Request $req): array { 
        /** @var Sprzet */ $sprzet = $data;
        $res = $this->historiaRepo->findBy(['sprzet' => $sprzet, 'jednostka' => $this->jednostka]);
        if($res) {
            foreach($res as $r) {
                $this->historiaRepo->remove($r);
            }
            $this->historiaRepo->flush();
        }
        //usuwanie folderu z zalacznikami oraz informacji o zalacznikach z bazy
        $attach = $sprzet->getAttachmentOfType(1); 
        if($attach) {
            $this->fileService->removeFolderData($this->jednostka->getId(), $this->moduleName, $sprzet->getId());
            $this->attachRepo->remove($attach, true);
        }
        return []; 
    }

    #[Route('/params/{id}', methods:['GET'])]
    public function getSprzetParams(string $id, Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        $m = $this->restoreSession( $req, $em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }
        if($id != 0) {
            $sp = $this->sprzetRepo->getSprzet($this->jednostka, $id);
            if($sp == null) {
                return $this->json( ResponseData::messages( 'Nie znaleziono' ) , 404);
            }
        } else {
            $sp = new Sprzet();
        }
        
        $k1 = $req->query->get('k1');
        $k2 = $req->query->get('k2');
        $k3 = $req->query->get('k3');
        $k4 = $req->query->get('k4');
        $k5 = $req->query->get('k5');
        $k6 = $req->query->get('k6');
        $targetCategories = [$k1, $k2, $k3, $k4, $k5, $k6];
        $this->sprzetParamsService->decorateWithParams( $sp, $targetCategories );
        return $this->json( ResponseData::create( data: ["params" => $sp->params] ) );
    }

    #[Route('/barcode/{id}', methods:['GET'])]
    public function renderBarcode(string $id, Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        $m = $this->restoreSession( $req, $em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }
        $sp = $this->sprzetRepo->getSprzet($this->jednostka, $id);
        if($sp == null) {
            return $this->json( ResponseData::messages( 'Nie znaleziono' ) , 404);
        }

        $b = $sp->getCustomBarcode();
        if($b == null) {
            $barcode = $this->numeracjeRepository->nextSprzetBarcode($this->jednostka);//pobranie i zwiekszenie barcode 
            $sp->setCustomBarcode($barcode);
            $this->sprzetRepo->save($sp, true);
        }
        
        $c = $this->getConfig($req);
        $data = $this->singleBarcodeData($sp, $c);
        $html = $this->renderView('barcodes/multi.html.twig', ['data' => [$data], 'c' => $c]);
        $pdf = new Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return new Response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf'
        ]);
    }

    #[Route('/barcodes', methods:['POST'])]
    public function renderBarcodes(Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        $m = $this->restoreSession( $req, $em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }
        $params = $req->request->all();
        if(empty($params['ids']) || !count($params['ids']) ) {
            return $this->json( ResponseData::messages( 'Nie znaleziono' ) , 400);
        }
        $ids = [];
        foreach($params['ids'] as $id) {
            if(!in_array($id, $ids)) $ids[] = $id;
        }
        $sprzetWiele = $this->sprzetRepo->getSprzetWiele($this->jednostka, $ids);
        if($sprzetWiele == null || !count($sprzetWiele)) {
            return $this->json( ResponseData::messages( 'Nie znaleziono' ) , 404);
        }

        $doFlush = false;
        foreach($sprzetWiele as $sp) {
            $b = $sp->getCustomBarcode();
            if($b == null) {
                $barcode = $this->numeracjeRepository->nextSprzetBarcode($this->jednostka);//pobranie i zwiekszenie barcode 
                $sp->setCustomBarcode($barcode);
                $this->sprzetRepo->save($sp);
                $doFlush = true;
            }
        }
        if($doFlush) $this->sprzetRepo->flush();

        $data = [];
        $c = $this->getConfig($req);
        foreach($sprzetWiele as $sp) {
            $data[] = $this->singleBarcodeData($sp, $c);
        }

        $col = $c['col'];
        $d = [];
        $j = 0;
        $row = 0;
        for($i = 0; $i < count($data); $i++) {
            if($j == 0) { $d[] = []; }
            $d[$row][] = $data[$i];
            $j++;
            if($j == $col) {
                $j = 0;
                $row++;
            }
        }

        $output = $this->renderView('barcodes/multi.html.twig', ['data' =>$d, 'c'=>$c ]);
        if($c['render'] == 'pdf') {
            $pdf = new Dompdf();
            $pdf->loadHtml($output);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();
            $output = $pdf->output();
        }

        $contentType = 'text/html';
        if($c['render'] == 'pdf') {
            $contentType = 'application/pdf';
        }
        
        return new Response($output, 200, [
            'Content-Type' => $contentType,
        ]);
    }

    protected function singleBarcodeData(Sprzet $sp, array $c) {
        $barcode = $sp->getCustomBarcode();

        $code = (new TypeCode39())->getBarcode($barcode);//ewnetualnie sprawdzic inny typ kodu
        $r = new HtmlRenderer();
        // $r->setBackgroundColor([0,255,255]);
        // $r->setForegroundColor([255,0,0]);
        $html_barcode = $r->render($code, $c['w'], $c['h']);

        $params = [
            'html_barcode' => $html_barcode,
            'barcode'=> $barcode,
            'nazwa' => $sp->getNazwa() . ' ' . $sp->getProducent() . ' ' . $sp->getModel(),
            'nr_inwent' => $sp->getNrInwent(),
            'jednostka' => $this->jednostka->getShortName(),
        ];
        return $params;
    }

    protected function getConfig(Request $req) {
        //config
        $c = [];
        $c['w'] = (float)$req->request->get('w', 150);
        $c['h'] = (float)$req->request->get('h', 40);
        $c['nr_inwent_size'] = (float)$req->request->get('nr_inwent_size', 11);
        $c['nazwa_size'] = (float)$req->request->get('nazwa_size', 10);
        $c['col'] = (int)$req->request->get('col', 3);
        $c['render'] = $req->request->get('render', 'html');

        return $c;
    }

    #[Route('/rel/{id}',methods:['GET'])]
    public function getSprzetRel(int $id, Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        $m = $this->restoreSession( $req, $em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }

        $sp = $this->sprzetRepo->getSprzet($this->jednostka, $id);
        if($sp == null) {
            return $this->json( ResponseData::messages( 'Nie znaleziono' ) , 404);
        }
        $magazyny = $this->getSprzetMagazynRel($sp);
        $pojazdy = $this->getSprzetPojazdRel($sp);
        $strazacy = $this->getSprzetStrazakRel($sp);

        return $this->json( ResponseData::create( [
            'magazyny_rel' => $magazyny, 
            'pojazdy_rel' => $pojazdy, 
            'strazacy_rel' => $strazacy, 
        ] ) );
    }


     #[Route('/lokalizacja-spis', methods:['POST'])]
    public function renderLokalizacjaSpis(Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        $m = $this->restoreSession( $req, $em, null, $tokenService );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
        }
        $params = $req->request->all();
        if(empty($params['ids']) || !count($params['ids']) ) {
            return $this->json( ResponseData::messages( 'Nie znaleziono' ) , 400);
        }
        $ids = [];
        foreach($params['ids'] as $id) {
            if(!in_array($id, $ids)) $ids[] = $id;
        }
        $sprzetWiele = $this->sprzetRepo->getSprzetWiele($this->jednostka, $ids);
        if($sprzetWiele == null || !count($sprzetWiele)) {
            return $this->json( ResponseData::messages( 'Nie znaleziono' ) , 404);
        }

        $c = $this->getLokalizacjaSpisConfig($req);
        $data = [];
        foreach($sprzetWiele as $d) {
            $n = [];
            $n[] = trim($d->getNazwa());
            if($d->getProducent()) $n[] = trim($d->getProducent());
            if($d->getModel()) $n[] = trim($d->getModel());
            $data[] = [
                'nazwa' => implode(' | ', $n),
                'nr_inwent' => $d->getNrInwent(),
            ];
        }

        $output = $this->renderView('spis_sprzetu/sprzet_lokalizacja.html.twig', ['data' =>$data, 'c'=>$c ]);
        if($c['render'] == 'pdf') {
            $pdf = new Dompdf();
            $pdf->loadHtml($output);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();
            $output = $pdf->output();
        }

        $contentType = 'text/html';
        if($c['render'] == 'pdf') {
            $contentType = 'application/pdf';
        }
        
        return new Response($output, 200, [
            'Content-Type' => $contentType,
        ]);
    }

    protected function getLokalizacjaSpisConfig(Request $req) {
        //config
        $c = [];
        $c['lokalizacja'] = $req->request->get('lokalizacja', 'Inwentarz');
        $c['render'] = $req->request->get('render', 'html');

        return $c;
    }

}

