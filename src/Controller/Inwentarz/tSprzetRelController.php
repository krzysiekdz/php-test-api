<?php

namespace App\Controller\Inwentarz;

use Symfony\Component\HttpFoundation\Request;

trait tSprzetRelController {

    protected function checkPermissions(string $action, mixed &$data, Request $req): array {
        $d = $data;   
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

    
}