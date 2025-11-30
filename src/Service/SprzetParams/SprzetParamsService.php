<?php 

namespace App\Service\SprzetParams;

use App\Entity\Inwentarz\Params\SprzetKategorie;
use App\Entity\Inwentarz\Params\SprzetParamsFloat;
use App\Entity\Inwentarz\Params\SprzetParamsInt;
use App\Entity\Inwentarz\Params\SprzetParamsString;
use App\Entity\Inwentarz\Sprzet;
use Symfony\Component\HttpFoundation\Request;

class SprzetParamsService {

    private array $params;

    public function __construct() {
        $this->params = $this->getParams();
    }

    public function getParams() {
        return [
            ...SprzetGasniczyP::getParams(),
            ...SprzetWyposOsobP::getParams(),
            ...SprzetOswietlP::getParams(),
            ...SprzetOchrDrogOddP::getParams(),
            ...SprzetMedycznyP::getParams(),
        ];
    }

    //sprawdzenie na podstawie kategorii, jakie parametry naleza do tego sprzetu
    //targetCategories - jesli chcemy sprawdzic, jakie parametry ma przekazana kategoria (wtedy pomijamy kategorie przypisane do sprzetu)
    public function decorateWithParams(mixed $item, array $targetCategories = [])
    {
        //parametry sa ustalane na podstawie przynaleznosci do kategorii; 

        if(! ($item instanceof Sprzet)) {
            $item = $item->getSprzet();
        }

        if(!empty($targetCategories)) { 
            $param_types = $this->getSprzetParamsInArray($targetCategories); 
        }
        else {
            if( $item->getKategorie()->count() == 0 ) return; //jesli brak kategorii, to sprzet nie ma parametrów
            // tutaj jednak złe podejscie - muszę sprawdzic kategorie i na ich podstawie wyznaczyc mozliwe parametry dodatkowe , czyli getSprzetParamsInCategories
            // $param_types = $this->getSprzetParamCategoryTypes($item); //jakie typy parametrów (kategorii) są w tym sprzęcie
            // $param_types = $this->filterSprzetParamCategoryTypes($item, $param_types); //przefiltrowanie parametrów-kategorii, aby zostawić tylko te, które pasuja do kategorii

            //tutaj właściwe podejscie - pobieram parametry na podstawie kategorii, do których należy sprzęt
            $param_types = $this->getSprzetParamsInCategories($item); 
        }
        
        $res = [];
        if( count($param_types) == 0 ) return; 
        else if( count($param_types) == 1 ) {
            $res = $this->resolveSingleParamType($item, $param_types[0]);
        }
        else {
            $res = $this->resolveManyParamTypes($item, $param_types);
        }

       $item->params = $res;
       return $res;
    }

    private function getSprzetParamsInCategories(Sprzet &$item) {
         $res = [];
         $p = $this->params;

        //kategoria (drzewko) do jakiej należy sprzęt - może być wiele 
        foreach($item->getKategorie() as $kat) {
            /** @var SprzetKategorie */ $k = $kat;
            if(isset($p[$k->getK1()]) && !in_array($k->getK1(), $res)) {
                $res[] = $k->getK1();
            }
            if(isset($p[$k->getK2()]) && !in_array($k->getK2(), $res)) {
                $res[] = $k->getK2();
            }
            if(isset($p[$k->getK3()]) && !in_array($k->getK3(), $res)) {
                $res[] = $k->getK3();
            }
            if(isset($p[$k->getK4()]) && !in_array($k->getK4(), $res)) {
                $res[] = $k->getK4();
            }
            if(isset($p[$k->getK5()]) && !in_array($k->getK5(), $res)) {
                $res[] = $k->getK5();
            }
            if(isset($p[$k->getK6()]) && !in_array($k->getK6(), $res)) {
                $res[] = $k->getK6();
            }
        }
        
        return $res;
    }

    private function getSprzetParamsInArray(array $categories) {
         $res = [];
         $p = $this->params;

        //kategoria (drzewko) do jakiej należy sprzęt - może być wiele 
        foreach($categories as $kat) {
            if(!$kat) continue;
            if(isset($p[$kat]) && !in_array($kat, $res)) {
                $res[] = $kat;
            }
        }
        
        return $res;
    }

    // private function getSprzetParamCategoryTypes(Sprzet &$item) {
    //    $item_params = []; //jakie typy parametrów (kategorii) są w tym sprzęcie
    //    foreach($item->pfloat as $pp) {
    //     /** @var SprzetParamsFloat */ $p = $pp;
    //     if(!in_array($p->getKat(), $item_params)) {
    //         $item_params[] = $p->getKat();
    //     }
    //    }
    //    foreach($item->pstr as $pp) {
    //     /** @var SprzetParamsString */ $p = $pp; 
    //     if(!in_array($p->getKat(), $item_params)) {
    //         $item_params[] = $p->getKat();
    //     }
    //    }
    //     foreach($item->pint as $pp) {
    //     /** @var SprzetParamsInt */ $p = $pp;  
    //     if(!in_array($p->getKat(), $item_params)) {
    //         $item_params[] = $p->getKat();
    //     }
    //    }

    //    return $item_params;
    // }

    //przefiltrowanie parametrów-kategorii, aby zostawić tylko te, które pasuja do kategorii
    // private function filterSprzetParamCategoryTypes(Sprzet &$item, array $param_types) 
    // {
    //     $res = [];
    //     //kategoria (drzewko) do jakiej należy sprzęt - na razie uwzgledniamy jedną kategorię
    //     /** @var SprzetKategorie */ $k = $item->getKategorie()[0]; 
    //     foreach($param_types as $p) {
    //         if($this->inCategory($k, $p)) {
    //             $res[] = $p; 
    //         }
    //     }
    //     return $res;
    // }

    // private function inCategory(SprzetKategorie $kat, $name) {
    //     if($kat->getK1() == $name) return true;
    //     if($kat->getK2() == $name) return true;
    //     if($kat->getK3() == $name) return true;
    //     if($kat->getK4() == $name) return true;
    //     if($kat->getK5() == $name) return true;
    //     if($kat->getK6() == $name) return true;
    //     return false;
    // }

    //rozwiązywanie pojedynczego typu parametru;
    private function resolveSingleParamType(Sprzet $item, $param_type) {
        $p = $this->params;
        if(!isset($p[$param_type])) return []; //brak takiego typu parametru
        $param = $p[$param_type];
        if(!isset($param['layout'])) return ['error' => 'Brak pola layout!' ]; //brak layoutu dla tego typu parametru

        $res = [];
        //przekopiowanie opisu struktury plus uzupełnienie wartosci 
        foreach($param['layout'] as $l) {
            $section = [];
            $section['label'] = $l['label'];

            $fields = [];
            foreach($l['fields'] as $f) {
                if(isset($f['key'])) {
                    $fields[] = $this->fillParam($item, $f, $param_type);
                }
                else {
                    $fields[] = $f;
                }
            }

            $section['fields'] = $fields;
            $res[] = $section;
        }
        return $res;
    }

    private function fillParam(Sprzet $item, $f, $default_param_type) {
        $key = $f['key']; //np. 'SPRZET_SILNIKOWY.str.01' lub 'float.11'
        $parts = explode('.', $key);
        $len = count($parts);
        if( ($len != 2) && ($len != 3) ) return ['error' => 'Niepoprawny klucz = ' . $key]; //niepoprawny klucz
        if($len == 3) {
            $kat = $parts[0]; //np. 'SPRZET_SILNIKOWY'
            $type = $parts[1]; // str, float, int
            $id = $parts[2]; //np. 01,02,11 itd
        }
        else {
            $kat = $default_param_type; //domyślny typ parametru, jeśli nie podano kategorii
            $type = $parts[0]; // str, float, int
            $id = $parts[1]; //np. 01,02,11 itd
        }

        if(!isset($this->params[$kat])) return ['error' => 'Nie ma takiej kategorii = ' . $kat]; //brak takiej kategorii
        $param = $this->params[$kat];
        if(!isset($param[$type])) return ['error' => 'Nie ma takiego typu parametru = ' . $type]; //brak takiego typu parametru
        $type_params = $param[$type];
        if(!isset($type_params[$id])) return ['error' => 'Nie ma takiego parametru = ' . $id]; //brak takiego parametru

        //tutaj pobralismy metadane odnosnie konkretnego parametru 
        $param_data = $type_params[$id];
        $param_data = array_merge($param_data, $f); //łączymy z dodatkowymi danymi z layoutu, np. 'col'
        $param_data['type'] = $type; //typ parametru - str, float, int
        $param_data['key'] = "$kat.$type.$id"; //zachowujemy klucz, bo jest potrzebny w wyniku
        $param_data['value'] = $this->getParamValue($item, $kat, $type, $id[0], $id[1]); //pobieramy wartość parametru
        return $param_data; //zwracamy dane parametru
    }

    //key eg. 'SPRZET_SILNIKOWY.str.01' or 'float.11'
    private function getParamValue(Sprzet $item, $kat, $type, $corder, $no) {
        $value = null;
        if($type == 'str') {
            foreach($item->pstr as $p) {
                /** @var SprzetParamsString */ $pp = $p;
                if(($pp->getKat() == $kat) && ($pp->getCorder() == $corder)) {
                    if($no == 1) $value = $pp->getPs1();
                    else if($no == 2) $value = $pp->getPs2();
                    else if($no == 3) $value = $pp->getPs3();
                    else if($no == 4) $value = $pp->getPs4();
                    else if($no == 5) $value = $pp->getPs5();
                    break;
                }
            }
        }
        else if($type == 'float') {
            foreach($item->pfloat as $p) {
                /** @var SprzetParamsFloat */ $pp = $p;
                if(($pp->getKat() == $kat) && ($pp->getCorder() == $corder) ) {
                    if($no == 1) $value = $pp->getPf1();
                    else if($no == 2) $value = $pp->getPf2();
                    else if($no == 3) $value = $pp->getPf3();
                    else if($no == 4) $value = $pp->getPf4();
                    else if($no == 5) $value = $pp->getPf5();
                    break;
                }
            }
        }
        else if($type == 'int') {
            foreach($item->pint as $p) {
                /** @var SprzetParamsInt */ $pp = $p;
                if(($pp->getKat() == $kat) && ($pp->getCorder() == $corder)) {
                    if($no == 1) $value = $pp->getPi1();
                    else if($no == 2) $value = $pp->getPi2();
                    else if($no == 3) $value = $pp->getPi3();
                    else if($no == 4) $value = $pp->getPi4();
                    else if($no == 5) $value = $pp->getPi5();
                    break;
                }
            }
        }

        return $value; //zwracamy wartość parametru
    }

    public function getParamValueFromKey(Sprzet $item, $key, $default_cat = 'BRAK_KATEGORII') {
        $parts = explode('.', $key);
        $count = count($parts);
        if($count != 3 && $count != 2) return null; //niepoprawny klucz
        if($count == 2) {
            $kat = $default_cat; //np. 'SPRZET_SILNIKOWY'
            $type = $parts[0]; // str, float, int
            $id = $parts[1]; //np. 01,02,11 itd
        }
        else {
            $kat = $parts[0]; //np. 'SPRZET_SILNIKOWY'
            $type = $parts[1]; // str, float, int
            $id = $parts[2]; //np. 01,02,11 itd
        } 
        return $this->getParamValue($item, $kat, $type, $id[0], $id[1]);
    }

    
    public function resolveManyParamTypes($item, $param_types) {
        //patrzec na parametry nalezace do tego samego drzewka kategorii - dziedziczenie parametrow
        //wtedy patrzymy tylko na najglebszy poziom - layout brany jest tylko stad

        //na razie zakladam, ze istnieje tylko 1 kategoria 

        $ptype = $param_types[count($param_types) - 1]; //zwracam ostatni element, bo to on ma najgłębszy layout
        return $this->resolveSingleParamType($item, $ptype);
    }

    public function updateWithParams(Sprzet &$item, Request $req)
    {
        $d = $req->request->all();
        if(!isset($d['params'])) return;
        if(!is_array($d['params'])) return;

        foreach( $d['params'] as $pr ) {
            if(!isset($pr['fields'])) { continue; }
            foreach($pr['fields'] as $f) {
                if(empty($f['key'])) continue; 
                $k = $f['key'];
                if(empty($f['value'])) continue; 
                $v = $f['value'];

                $parts = explode('.', $k);
                $count = count($parts);
                if($count != 3 ) continue; //niepoprawny klucz
                $kat = $parts[0]; //np. 'SPRZET_SILNIKOWY'
                $type = $parts[1]; // str, float, int
                $id = $parts[2]; //np. 01,02,11 itd
                $order = $id[0]; //np. 0,1,2,3,4
                $no = $id[1]; //np. 1,2,3,4,5
            
                if($type == 'str') {
                    $p = $item->getPstr()->filter(fn($p) => ($p->getKat() == $kat) && ($p->getCorder() == $order))->first();
                    if(!$p) {
                        $p = new SprzetParamsString();
                        $p->setKat($kat)->setCorder($order);
                        $item->addPstr($p);
                    }
                    if($no == 1) $p->setPs1($v);
                    else if($no == 2) $p->setPs2($v);
                    else if($no == 3) $p->setPs3($v);
                    else if($no == 4) $p->setPs4($v);
                    else if($no == 5) $p->setPs5($v);
                }
                else if($type == 'float') {
                    $p = $item->getPfloat()->filter(fn($p) => ($p->getKat() == $kat) && ($p->getCorder() == $order))->first();
                    if(!$p) {
                        $p = new SprzetParamsFloat();
                        $p->setKat($kat)->setCorder($order);
                        $item->addPfloat($p);
                    }
                    if($no == 1) $p->setPf1((float)$v);
                    else if($no == 2) $p->setPf2((float)$v);
                    else if($no == 3) $p->setPf3((float)$v);
                    else if($no == 4) $p->setPf4((float)$v);
                    else if($no == 5) $p->setPf5((float)$v);
                }
                else if($type == 'int') {
                    $p = $item->getPint()->filter(fn($p) => ($p->getKat() == $kat) && ($p->getCorder() == $order))->first();
                    if(!$p) {
                        $p = new SprzetParamsInt();
                        $p->setKat($kat)->setCorder($order);
                        $item->addPint($p);
                    }
                    if($no == 1) $p->setPi1((int)$v);
                    else if($no == 2) $p->setPi2((int)$v);
                    else if($no == 3) $p->setPi3((int)$v);
                    else if($no == 4) $p->setPi4((int)$v);
                    else if($no == 5) $p->setPi5((int)$v);
                }
                else {
                    continue; //nieznany typ parametru
                }
            }  
        }
    }
    
}