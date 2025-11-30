<?php 

namespace App\Entity;

use App\Entity\System\User;
use ReflectionClass;
use ReflectionProperty;

use Doctrine\ORM\Mapping\MappedSuperclass;

use function App\Util\toMethodName;

#[MappedSuperclass()]
class BaseEntity {

  
    protected ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    //z przekazanej tablicy $d, kopiujemy wszystkie pola o nazwach pól publicznych tego obiektu
    public function createModel(array $d = []) {
        $this->_updateModelFromArray( $d, $this->getApiCreateKeys() );
        $this->initDefaults();
    }

    public function initDefaults() {
        if( property_exists( $this, 'date_created' ) ) {
            $this->{'setDateCreated'}( new \DateTime('now'));
        } 
    }

    public function updateModel(array $d = []) {
        $this->_updateModelFromArray( $d, $this->getApiUpdateKeys() );
        $this->updateDefaults();
    }

    public function updateDefaults() {
        if( property_exists( $this, 'date_edited' ) ) {
            $this->{'setDateEdited'}( new \DateTime('now'));
        }
    }

    protected function _updateModelFromArray(array $d, array $keys) {
        foreach( $keys as $key ) {
            if( isset( $d[$key] ) ) {
                $method = toMethodName( $key );

                if( strpos( $method, 'setDate' ) === 0 || strpos( $method, 'setData' ) === 0 ) {
                    if($d[$key]) $this->$method( new \DateTime( $d[ $key ] ) );
                    else $this->$method( null );
                }
                else {
                    $this->$method( $d[ $key ] );
                }
            }
        }
    }

    protected function getClass() { return self::class;  }

    //zwraca pola obiektu oznaczone atrybutami $attr_in oraz pomija oznaczone $attr_not_in
    protected function _getKeys($getId = false, $attr_in = [], $attr_not_in = []) : array {
        $obj = $this;
        $cl = $this->getClass();
        if( $cl ) $obj = new ($cl)();
        $refl = new ReflectionClass( $obj );
        $props = $refl->getProperties();
        $res = [];

        // print_r( array_map( fn($item) => $item->getName(), $props ) ); exit;

        foreach( $props as $p ) {
            $key = $p->getName();
            if( !$getId && $key == 'id' ) continue;

            $rp = new ReflectionProperty($obj, $key);
            $attr = $rp->getAttributes();
            if( count($attr) > 0 ) { 
                $canAdd = false;
                $cannotAdd = false;

                foreach($attr as $a) { //sprawdzenie atrybutów 
                    $aname = $a->getName(); 
                    if(  in_array( $aname, $attr_in ) ) { $canAdd = true; }
                    else if(  in_array( $aname, $attr_not_in ) ) { $cannotAdd = true; }
                }

                if( $canAdd && !$cannotAdd ) { $res[] = $key; }
            }
        }

        return $res;
    }

    //jakie pola pobierac z api przy automatycznym create
    protected function getApiCreateKeys() : array {
        return $this->_getKeys( false, 
            ['Doctrine\ORM\Mapping\Column', 'App\Util\ApiFormCreate', 'App\Util\ApiFormField'], 
            ['App\Util\ApiNoCreate', 'App\Util\ApiNoCreateUpdate', 'App\Util\ApiNoOp' ]
         );
    }

    //jakie pola pobierac z api przy automatycznym update
    protected function getApiUpdateKeys() : array {
        return $this->_getKeys( false, 
            ['Doctrine\ORM\Mapping\Column', 'App\Util\ApiFormUpdate', 'App\Util\ApiFormField'], 
            ['App\Util\ApiNoUpdate', 'App\Util\ApiNoCreateUpdate', 'App\Util\ApiNoOp' ]
         );
    }

    //jakie pola wyświetlać przy automatycznym listowaniu
    protected function getApiShortListKeys() : array {
        return $this->_getKeys( true, 
            ['Doctrine\ORM\Mapping\Column', 'App\Util\ApiShow'], 
            ['App\Util\ApiNoList', 'App\Util\ApiNoShow', 'App\Util\ApiNoOp' ]
         );
    }

    //jakie pola wyświetlać przy automatycznym GET
    protected function getApiFullListKeys() : array {
        return $this->_getKeys( true, 
            ['Doctrine\ORM\Mapping\Column', 'App\Util\ApiShow', 'App\Util\ApiShowGet'], 
            ['App\Util\ApiNoShow', 'App\Util\ApiNoOp' ]
         );
    }

    //zwraca tablicę utworzoną z tego obiektu 
    public function asArray(bool $full = false) : array {
        if( $full ) { $keys = $this->getApiFullListKeys(); }
        else { $keys = $this->getApiShortListKeys(); }
        $res = [];
        // $ro = new ReflectionObject($this);

        foreach($keys as $key)  {
            // $p = $ro->getProperty($key);
            $method = toMethodName( $key, 'get' ) ;
            if( strpos( $key, 'date_' ) === 0 || strpos( $key, 'data_' ) === 0 || strpos( $key, 'last_' ) === 0  
                || strpos( $key, 'date_tm_' ) === 0 || strpos( $key, 'data_cz_' ) === 0
            )  {
                // $date = $p->getValue($this) ;
                $date = $this->{$method}();

                if( $date && 
                    ( strpos( $key, 'data_cz' ) === 0  || strpos( $key, 'date_tm' ) === 0 ) 
                ) { 
                    $res[ $key ] = $date->format('Y-m-d H:i:s'); 
                }
                else if( $date && 
                    ( strpos( $key, 'data_' ) === 0  || strpos( $key, 'date_' ) === 0 ) 
                ) { 
                    if($key == 'date_created' || $key == 'date_edited') $res[ $key ] = $date->format('Y-m-d H:i:s'); 
                    else $res[ $key ] = $date->format('Y-m-d'); 
                }
                else { $res[ $key ] = $date; }
            }
            else if( $key == 'user_created' || $key == 'user_edited' ) {
                /** @var User */ $user = $this->{$method}();
                $res[$key] = $user?->shortInfoArray();
            }
            else {
                // $res[ $key ] = $p->getValue($this);
                $res[ $key ] = $this->{$method}();
            }
            
        }

        return $res;
    }

    public function beforeInsertToDb() {} //wywoływane w repozytorium

    public function beforeUpdateToDb() {} //wywoływane w repozytorium

    public function validateBeforeInsert(): array { return []; } //wywoływane w kontrolerze  

    public function validateBeforeUpdate(): array { return []; } //wywoływane w kontrolerze 

    public function equals( BaseEntity $e ):bool {
        return $this->getId() == $e->getId();
    }

}