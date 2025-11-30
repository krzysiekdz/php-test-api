<?php

namespace App\Controller;

use App\Entity\BaseEntity;
use App\Entity\Inwentarz\Magazyn;
use App\Entity\Strazak\Strazak;
use App\Entity\System\Jednostka;
use App\Entity\System\Session;
use App\Entity\System\User;
use App\Repository\BaseRepository;
use App\Repository\Inwentarz\MagazynRepository;
use App\Repository\System\DictRepository;
use App\Repository\System\SessionRepository;
use App\Service\FileService;
use App\Service\TokenService;
use App\Util\ResponseData;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

use function App\Util\isQueryParam;
use function App\Util\toMethodName;
// use function App\Util\writeTextToFile;

class BaseController extends AbstractController {

    protected BaseRepository $repo;
    protected DictRepository $dictRepo;
    protected $dictFields = [];

    protected ?User $user = null;
    protected ?Session $session = null;
    protected ?Jednostka $jednostka = null;
    protected ?Strazak $strazak = null;
    protected ?Magazyn  $magazyn = null;

    protected $maxListLimit = 50;

    protected string $test = 'test998';
    protected string $param_prev_def_save = '__prev_def_save__'; //zapobieganie domyslnemu zachowaniu,np. zapisywaniu 
    protected string $param_multi_save = '__multi_save__';  //zapisywanie wielu wierszy na raz

    protected array $objBeforeUpdate = [];

    protected function canGetByIntId(): bool { return true; }

    protected function findItem(string $id, Request $req) { return null; }

    protected function onCreate(mixed &$data, Request $req): array { return []; }

    protected function afterCreate(mixed &$data, Request $req): array { return []; }

    protected function onUpdate(mixed &$data, Request $req): array { return []; }

    protected function afterUpdate(mixed &$data, Request $req): array { return []; }

    protected function afterDelete(mixed &$data, Request $req): array { return []; }

    protected function onCreateUpdateExtra(mixed &$data, Request $req): array { return []; }

    protected function onListItem(mixed &$item, Request $req): void {  }

    protected function onListData(mixed &$data, Request $req): mixed { return $data; }

    protected function onListExtra(Request $req): mixed { return null; }

    protected function onGet(mixed &$data, Request $req): array { return []; }

    protected function onDelete(mixed &$data, Request $req): array { return []; }

    protected function checkPermissions(string $action, mixed &$data, Request $req): array { return []; }

    protected function isSessionRequired(string $action): bool { return true; }

    protected function passTokenAsId() { return false; }

    protected function passListCriteria(Request $req): array { return []; }
    
    protected function passListOrderBy(Request $req): array { return ['id' => 'DESC']; }

    protected function restoreSession(Request $req, EntityManagerInterface $em, string $token = null, TokenService $tokenService): array { 
        /** @var SessionRepository */ $sessionRepo = $em->getRepository( Session::class ); 
        /** @var MagazynRepository */ $magazynRepo = $em->getRepository( Magazyn::class ); 
        
        if( $token == null ) {
            if( in_array($req->getMethod(), ['GET']) ){
                $token = $req->query->get('token', '');
            }
            else {
                $token = $req->request->get('token', '');
            }
        }
        $tokenService->setToken( $token );

        /** @var Session */ $session = $sessionRepo->findOneBy(['token' => $token]);
        if( !$session ) {
            return [ 'Twoja sesja wygasła' ];
        }
        else if( !$session->isValid() ) {
            // $sessionRepo->remove( $session, true ); //nie usuwamy wpisu, bo chcemy miec historie
            return [ 'Twoja sesja wygasła' ];
        }

        $this->session = $session;
        $this->user = $session->getUser();
        $this->jednostka = $session->getJednostka();
        if($this->jednostka) {
            $this->magazyn = $magazynRepo->getDefault( $this->jednostka );
        }
        if($this->user->isStrazak()) {
            $this->strazak = $this->user->getStrazakWJednostce( $this->jednostka );
        }
        
        return [];
    }

    #[Route(methods:['GET'])]
    public function list(Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        if( $this->isSessionRequired( 'list' ) ) {
            $m = $this->restoreSession( $req, $em, null, $tokenService );
            if( count( $m ) > 0 ) {
                return $this->json( ResponseData::messages( $m ) , 401);  //unauthorized
            }
        }

        // sleep(5);
        $empty = [];
        $m = $this->checkPermissions( 'list', $empty, $req );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 405);  //method not allowed
        }
       
        $limit = $req->query->get('limit') ?? 10;
        if( $limit > $this->maxListLimit ) $limit = $this->maxListLimit;
        $offset = $req->query->get('offset') ?? 0;
        $search = $req->query->get('search') ?? '';
        $orderby = $req->query->get('orderby') ?? '';
        $criteria =  $this->passListCriteria( $req );

        $data = $this->repo->list( offset: $offset, limit: $limit, orderBy: $orderby, search: $search, criteria: $criteria );

        $data = $this->onListData( $data, $req );
        
        foreach( $data[0] as &$item ) {
            $this->onListItem( $item, $req );
        }

        if( isQueryParam('get_extra', $req) ) {
            $extra = $this->onListExtra( $req );
        }
        else {
            $extra = null;
        }
        
        return $this->json( ResponseData::data( data: $data[0], count: $data[1], extra: $extra ));
    }

    #[Route('/{id}',methods:['GET'])]
    public function get(string $id, Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        if( $this->isSessionRequired( 'get' ) ) {
            $m = $this->restoreSession( $req, $em, $this->passTokenAsId() ? $id:null, $tokenService );
            if( count( $m ) > 0 ) {
                return $this->json( ResponseData::messages( $m ) , 401); //unauthorized
            }
        }

        if( preg_match( "/^\d+$/", $id ) && $this->canGetByIntId() ) { //id to liczba
            $data = $this->repo->find( (int)$id );
        }
        else {
            $data = $this->findItem( $id, $req );
        } 
        
        if($data == null) {
            return $this->json( ResponseData::messages( 'Nie znaleziono' ) , 404);
        }

        $m = $this->checkPermissions( 'get', $data, $req );
        if( count( $m ) > 0 ) {
            return $this->json( ResponseData::messages( $m ) , 405); //method not allowed
        }

        // sleep(5);
        $messages = $this->onGet( $data, $req );

        if( count($messages) > 0 ) {
            return $this->json( ResponseData::messages( $messages ) , 400); 
        }

        return $this->json( ResponseData::data( $data , true) );
    }

    protected function dictOps(mixed &$data, Request $req) {
        foreach( $this->dictFields as $d ) {
            $ident = $req->request->get($d);

            if( $ident === '' ) {
                $method = toMethodName( $d );
                $data->$method( null );
            }
            else if( $ident ) {
                if( $dict = $this->dictRepo->findOneBy(['ident' => $ident]) ) {
                    $method = toMethodName( $d );
                    $data->$method( $dict );
                }
            }
        }
    } 

    protected function isTest(Request $req): mixed {
        return $req->request->get($this->test, false);
    }

    protected function isPrevSave(Request $req): bool {
        return $req->request->get($this->param_prev_def_save, null) !== null;
    }

    protected function isMultiSave(Request $req): bool {
        return $req->request->get($this->param_multi_save, null) !== null;
    }

    #[Route(methods:['POST'])]
    public function create(Request $req, ValidatorInterface $validator, EntityManagerInterface $em, TokenService $tokenService): Response {
        try {
            $sessReq = $this->isSessionRequired( 'create' );
            if( $sessReq ) {
                $m = $this->restoreSession( $req, $em , null, $tokenService);
                if( count( $m ) > 0 ) {
                    return $this->json( ResponseData::messages( $m ) , 401); //unauthorized
                }
            }

            //tworzenie modelu
            /** @var BaseEntity  */ $data = new ($this->repo->getEntityClass())(); 
            $data->createModel( $req->request->all() );

            $m = $this->checkPermissions( 'create', $data, $req );
            if( count( $m ) > 0 ) {
                return $this->json( ResponseData::messages( $m ) , 405); //method not allowed
            }

            // if( $this->user && in_array( 'App\Entity\tUserMeta', class_uses( $data ) ) )  {
            if( $this->user && method_exists( $data, 'setUserCreated' ) ) {
                $data->{'setUserCreated'}( $this->user );
            }
            // if( $this->jednostka && in_array( 'App\Entity\tJednostkaMember', class_uses( $data ) ) )  {
            if( $this->jednostka && method_exists( $data, 'setJednostka' ) ) {
                $data->{'setJednostka'}( $this->jednostka );
            }

            //walidacja
            $messages1 = [];
            $errors = $validator->validate( $data ); //walidacja na podstawie atrybutów
            if( count($errors) > 0 ) {
                foreach( $errors as $e ) { $messages1[] = $e->getMessage(); }    
            }
            $messages2 = $data->validateBeforeInsert(); //dodatkowa własna walidacja - opcjonalna

            $this->dictOps( $data, $req );
            $messages3 = $this->onCreateUpdateExtra( $data, $req );
            $messages0 = $this->onCreate( $data, $req );
            
            $messages = array_merge( $messages0, $messages1, $messages2, $messages3 );
            if( count($messages) > 0 ) {
                return $this->json( ResponseData::messages( $messages ) , 400);    
            }

            if( !$this->isTest($req) && !$this->isPrevSave($req) && !$this->isMultiSave($req) ) { //zapisanie w bazie
                $this->repo->save($data, true);
            }
            
            $res = $this->afterCreate( $data, $req );
            if( $res ) { 
                $d = null;
                $extra = null;
                $temp = null;
                if( isset($res[0]) ) $d = $res[0];
                if( isset($res[1]) ) $extra = $res[1];
                if( isset($res[2]) ) $temp = $res[2];

                return $this->json( ResponseData::data( data: $d, full:true, extra: $extra, temp: $temp ) );
            }

            if( $this->isTest($req) ) {
                return $this->json( ResponseData::data( $data, true, extra: $req->request->all() ) );
            }

            return $this->json( ResponseData::data( $data, true ) );
        } catch(Exception $e) {
            return $this->json( 
                ResponseData::messages( 'Operacja zakończona niepowodzeniem', $e->getMessage() ) , 
                500
            );
        }
    }


    #[Route('/{id}', methods:['PUT'])]
    public function update(string $id, Request $req, ValidatorInterface $validator, EntityManagerInterface $em, TokenService $tokenService): Response {
        try {
            $sessReq = $this->isSessionRequired( 'update' );
            if( $sessReq ) {
                $m = $this->restoreSession( $req, $em, $this->passTokenAsId() ? $id:null, $tokenService );
                if( count( $m ) > 0 ) {
                    return $this->json( ResponseData::messages( $m ) , 401); //unauthorized
                }
            }

            if( preg_match( "/^\d+$/", $id ) && $this->canGetByIntId() ) { //id to liczba
                $data = $this->repo->find( (int)$id );
            }
            else {
                $data = $this->findItem( $id, $req );
            }
            
            if( $data == null ) {
                return $this->json( ResponseData::messages( 'Nie można edytować' ) , 404); 
            }

            $m = $this->checkPermissions( 'update', $data, $req );
            if( count( $m ) > 0 ) {
                return $this->json( ResponseData::messages( $m ) , 405); //method not allowed
            }

            $this->objBeforeUpdate = $data->asArray(true);
            $data->updateModel( $req->request->all() );
            // if( $this->user && in_array( 'App\Entity\tUserMeta', class_uses( $data ) ) )  {
            if( $this->user && method_exists( $data, 'setUserEdited' ) ) {
                $data->{'setUserEdited'}( $this->user );
            }

            //walidacja
            $messages1 = [];
            $errors = $validator->validate( $data ); //walidacja na podstawie atrybutów
            if( count($errors) > 0 ) {
                foreach( $errors as $e ) { $messages1[] = $e->getMessage(); }    
            }

            $messages2 = $data->validateBeforeUpdate(); //dodatkowa własna walidacja - opcjonalna
            
            $this->dictOps( $data, $req );
            $messages3 = $this->onCreateUpdateExtra( $data, $req );
            $messages0 = $this->onUpdate( $data, $req );

            $messages = array_merge( $messages0, $messages1, $messages2, $messages3 );
            if( count($messages) > 0 ) {
                return $this->json( ResponseData::messages( $messages ) , 400);    
            }

            if( $this->isTest($req) ) {
                // return $this->json( ResponseData::data( $data, true, extra: $req->request->all() ) );
                return $this->json( ResponseData::data( $data, true, extra: $this->objBeforeUpdate ) );
            }

            if(!$this->isPrevSave($req) && !$this->isMultiSave($req) ) {
                //zapisanie w bazie
                $this->repo->save($data, true);
            }

            $res = $this->afterUpdate( $data, $req );
            if( $res ) { 
                $d = null;
                $extra = null;
                $temp = null;
                if( isset($res[0]) ) $d = $res[0];
                if( isset($res[1]) ) $extra = $res[1];
                if( isset($res[2]) ) $temp = $res[2];

                return $this->json( ResponseData::data( data: $d, full:true, extra: $extra, temp: $temp ) );
            }

            return $this->json( ResponseData::data( $data, true ) );
        } catch(Exception $e) {
            return $this->json( 
                ResponseData::messages( 'Operacja zakończona niepowodzeniem', $e->getMessage() ) , 
                500
            );
        }
    }

    #[Route('/{id}', methods: ['DELETE'] )]
    public function delete(string $id, Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        try {
            if( $this->isSessionRequired( 'delete' ) ) {
                $m = $this->restoreSession( $req, $em, $this->passTokenAsId() ? $id:null, $tokenService );
                if( count( $m ) > 0 ) {
                    return $this->json( ResponseData::messages( $m ) , 401); //unauthorized
                }
            }
            if( preg_match( "/^\d+$/", $id ) && $this->canGetByIntId() ) { //id to liczba
                $data = $this->repo->find( (int)$id );
            }
            else {
                $data = $this->findItem( $id, $req );
            }

            if( $data == null ) {
                return $this->json( ResponseData::messages( 'Nie można usunąć' ) , 404); 
            }

            $m = $this->checkPermissions( 'delete', $data, $req );
            if( count( $m ) > 0 ) {
                return $this->json( ResponseData::messages( $m ) , 405); //method not allowed
            }

            $messages = $this->onDelete( $data, $req );

            if( count($messages) > 0 ) {
                return $this->json( ResponseData::messages( $messages ) , 400);    
            }

            // if( method_exists( $data, 'setSysField' ) ) {
            //     $data->{'setSysField'}( 100 );
            //     $this->repo->save($data, true);
            // } else {
            //     $this->repo->remove($data, true);
            // }
            $this->repo->remove($data, true);
            $this->afterDelete( $data, $req );
        } catch(Exception $e) {
            return $this->json( 
                ResponseData::messages( 'Operacja zakończona niepowodzeniem', $e->getMessage() ) , 
                500
            );
        }
        
        return $this->json( ResponseData::create( ['id' => $id] ) );
    }
}

