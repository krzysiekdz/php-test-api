<?php 

namespace App\Controller\System;

use App\Controller\BaseController;
use App\Entity\System\Jednostka;
use App\Entity\tAttachment;
use App\Repository\Inwentarz\SprzetAttachRepository;
use App\Repository\Inwentarz\SprzetRepository;
use App\Repository\Strazak\StrazakAttachRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\SessionRepository;
use App\Service\ImageService;
use App\Util\ResponseData;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: 'v1/system/attachments')]
class AttachmentsController extends BaseController {

    public function __construct(
        protected SessionRepository $sessionRepo,
        protected StrazakAttachRepository $strazakAttachRepo,
        protected SprzetAttachRepository $sprzetAttachRepository,
        protected SprzetRepository $sprzetRepo,
        protected StrazakRepository $strazakRepo,
        protected ImageService $imageService,
    ) {
    }

    #[Route('/{token}/{id_table}/{hash}',methods:['GET'])]
    public function getAttachment(string $token, int $id_table, string $hash, Request $req): Response {
        return $this->attachment($token , $id_table, $hash, $req, $req->query->get('m', 0));
    }

    // #[Route('/{token}/{id_table}/{hash}/{w}/{h}',methods:['GET'])]
    // public function getAttachmentScale(string $token, int $id_table, string $hash, int $w, int $h, Request $req): Response {
    //     return $this->attachment($token , $id_table, $hash, $req, $w, $h);
    // }

    protected function attachment(string $token, int $id_table, string $hash, Request $req, int $mode = 0 ): Response {
        /** @var Session */ $session = $this->sessionRepo->findOneBy(['token'=> $token]);
        if ( !$session?->isValid() ) {
            return new Response('', Response::HTTP_NOT_FOUND);
        }
        /** @var Jednostka*/ $jednostka = $session->getJednostka(); 
        if( !$jednostka ) {
            return new Response('', Response::HTTP_NOT_FOUND);
        }
        $jednostka_id = $jednostka->getId();
        $module = $this->getModule($id_table);
        if(!$module) {
            return new Response('', Response::HTTP_NOT_FOUND);
        }

        /** @var tAttachment  */ $attach = $this->getAttach( $id_table, $hash, $jednostka );
        //TODO: nalezy sprawdzic, czy zalacznik nalezy do strazaka lub jesli to admin, wystarczy czy nalezy do jednostki
        //TODO: cache
        if( !$attach ) {
            return new Response('', Response::HTTP_NOT_FOUND);
        }

        $item_id = $this->getItemId($id_table, $attach);
        $path = dirname(__DIR__, 3) . "/data_files/assets/$jednostka_id/$module/$item_id/";
        $fname = $attach->getFilename();
        $imgPath = $path.$fname;
        if( !file_exists($imgPath) ) {
            return new Response('', Response::HTTP_NOT_FOUND);
        }
        $disp = ResponseHeaderBag::DISPOSITION_INLINE;
        if( $req->query->get('download', 0) ) { $disp = ResponseHeaderBag::DISPOSITION_ATTACHMENT; }

        // if( $w <= 0 && $h > 0 ) { $w = $h; }
        // else if( $h <= 0 && $w > 0 ) { $h = $w; }

        // if($w > 2000) $w = 2000;
        // if($h > 2000) $h = 2000;

        if($this->imageService->isImage( $fname ) && ($mode == 1)) { //miniaturka
            $thumbName = $this->imageService->getFileName($fname) .'_thumb.'. $this->imageService->getExt($fname);
            $thumbPath = $path.$thumbName;
            if(!file_exists($thumbPath)) {
                $thumbPath = $this->imageService->resizeImage($imgPath, $path, $thumbName, 180, 180, 70);
            }
            return $this->file( $thumbPath, $thumbName, $disp );
        }
        else { 
            return $this->file( $imgPath , $fname, $disp );
        }
        // if( $this->imageService->isImage( $fname ) && ( $w > 0 && $h > 0) ) {
        //     $dst_name = $this->imageService->getFileName($fname) . $w . 'x' . $h . '.' . $this->imageService->getExt($fname);
        //     $path = $this->imageService->resizeImage($path . $fname, $path, $dst_name, $w, $h, 70);
        // }
        // else {
        //     $path .= $fname;
        // }
        // return $this->file( $path , $fname, $disp );
    }

    
    #[Route('/upload/{token}',methods:['POST'])]
    public function uploadAttachment(string $token, Request $req): Response {
        /** @var Session */ $session = $this->sessionRepo->findOneBy(['token'=> $token]);
        if ( !$session?->isValid() ) {
            return new Response('', Response::HTTP_NOT_FOUND);
        }
        /** @var Jednostka*/ $jednostka = $session->getJednostka(); 
        if( !$jednostka ) {
            return new Response('', Response::HTTP_NOT_FOUND);
        }
        
        if( isset( $_FILES['attach'] ) )  {
			$f = $_FILES['attach'];
			$dest = dirname(__DIR__, 3) . "/data_files/temp/";
			$dest_name =  substr($f['tmp_name'], 8); 
			move_uploaded_file($f['tmp_name'], $dest.$dest_name );
            return $this->json( ResponseData::data( ['tmp_name' => $dest_name]) );
		}
		else {
			return new Response('', Response::HTTP_BAD_REQUEST);
		}

    }
    
    protected function onCreate(mixed &$data, Request $req): array { 
        //nalezy przekazac nazwe uploadowanego zalcznika
        //sprawdzenie czy zalacznik istnieje w temp 
        //status ustawiamy na 1 - czyli ze jest w trakcie uploadu
        //ustawiam id sprzetu
        //byc moze zrobic pewne operacje w serwisie, zeby to moc wywolac z innego kontrolera
        return []; 
    }

    protected function afterCreate(mixed &$data, Request $req): array { 
        //jesli rekord zapisal sie, to przeniesiemy zalacznik do docelowej lokalizacji
        //nastepnie zmieniamy status na 2 - update rekordu, jesli pomyslnie
        return []; 
    }

    protected function getModule(int $id_table): string {
        switch ($id_table) {
            case ATTACH_STRAZAK: return 'strazacy';
            case ATTACH_BADANIE: return 'badania';
            case ATTACH_SZKOLENIE: return 'szkolenia';
            case ATTACH_UBEZPIECZENIE: return 'ubezpieczenia';
            case ATTACH_PRAWO_JAZDY: return 'prawo_jazdy';
            case ATTACH_SPRZET: return 'sprzet';
        }
        return '';
    }

    protected function getAttach(int $id_table, string $hash, Jednostka $jednostka): mixed {
        switch ($id_table) {
            case ATTACH_STRAZAK: return $this->strazakAttachRepo->getOneByHash($jednostka, $hash);
            case ATTACH_BADANIE: return null;
            case ATTACH_SZKOLENIE: return null;
            case ATTACH_UBEZPIECZENIE: return null;
            case ATTACH_PRAWO_JAZDY: return null;
            case ATTACH_SPRZET: return $this->sprzetAttachRepository->getOneByHash($jednostka, $hash);
        }
        return null;
    }

    protected function getItemId(int $id_table, mixed $attach): mixed {
        switch ($id_table) {
            case ATTACH_STRAZAK: return $attach->getStrazak()->getId();
            case ATTACH_BADANIE: return null;
            case ATTACH_SZKOLENIE: return null;
            case ATTACH_UBEZPIECZENIE: return null;
            case ATTACH_PRAWO_JAZDY: return null;
            case ATTACH_SPRZET: return $attach->getSprzet()->getId();
        }
        return null;
    }

    protected function getItem(int $id_table, Jednostka $jednostka, int $id_record): mixed {
        switch ($id_table) {
            case ATTACH_STRAZAK: return $this->strazakRepo->getStrazak($jednostka, $id_record);
            case ATTACH_BADANIE: return null;
            case ATTACH_SZKOLENIE: return null;
            case ATTACH_UBEZPIECZENIE: return null;
            case ATTACH_PRAWO_JAZDY: return null;
            case ATTACH_SPRZET: return $this->sprzetRepo->getSprzet($jednostka, $id_record);
        }
        return null;
    }
}