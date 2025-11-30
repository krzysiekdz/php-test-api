<?php 

namespace App\Util;

function passwordValidate(?string $pass, ?string $pass2 = null) {
    $minPassLen = 6;
    if( $pass2 == null ) { $pass2 = $pass; }

    if( !$pass || (strlen( $pass ) < $minPassLen) ) {
        return ["Hasło musi posiadać co najmniej $minPassLen znaków."];
    }
    else if ( $pass != $pass2 ) {
        return ["Należy podać dwa razy to samo hasło."];
    }

    return [];
}