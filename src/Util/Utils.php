<?php 

namespace App\Util;

use App\Entity\BaseEntity;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

function toMethodName(string $key, $prefix = 'set') {
    $mname = $prefix . strtoupper($key[0]);
    $key = substr($key, 1);

    $res = [];
    $nextToUpper = false;
    foreach( str_split( $key ) as $ch ) {
        if( $ch == '_' ) {
            $nextToUpper = true;
        }
        else if ($nextToUpper) {
            $res[] = strtoupper( $ch );
            $nextToUpper = false;
        }
        else {
            $res[] = $ch;
        }
    }

    return $mname . implode('', $res);
}

function isQueryParam(string $name, Request $req) {
    return $req->query->get($name, null) !== null;
}

function isReqParam(string $name, Request $req) {
    return $req->request->get($name, null) !== null;
}

function asArray(array|Collection $items, bool $full = false): array {
    if( !$items ) return [];

    $res = [];
    foreach( $items as $item ) {
        if( $item instanceof BaseEntity ) { $res[] = $item->asArray( $full ); }
        else $res[] = $item;
    }

    return $res;
}

function getEmailView(string $name, array $params) {
    $templ = $_SERVER['DOCUMENT_ROOT'] . "/emails/$name.php";
    extract( $params );
    ob_start();
    include( $templ );
    $html = ob_get_clean();
    return $html;
}

function createHtmlEmail(string $to, string $title, mixed $html): Email {
    $email = (new Email())
        ->from(new Address(APP_EMAIL, APP_NAME) )
        ->to( $to )
        ->subject( $title )
        ->html( $html )
    ;
    return $email;
}

function isLocal():bool {
    //check if running on local server
    // return $_SERVER['REMOTE_ADDR'] == '::1' ;
    $host = $_SERVER['HTTP_HOST'];
    return in_array( $host, ['localhost', '127.0.0.1'] );
}

function getAttachUrl(string $token, int $id_table, string $hash, bool $download = false, int $w = 0, int $h = 0): ?string {
    $http = 'http';
    if( !isLocal() ) { $http = 'https'; };
    $host = $_SERVER['HTTP_HOST'];
    $url = "$http://$host/v1/system/attachments/$token/$id_table/$hash";
    if( $w > 0 || $h > 0) {
        $url .= "/$w/$h";
    }
    if( $download ) { $url .= "?download=1"; }
    return $url;
}

//mode = 0 - oryginalne zdjecie, mode = 1 - zdjecie na liste ("thumb")
function getAttachUrl2(string $token, int $id_table, string $hash, bool $download = false, int $mode = 0): ?string {
    $http = 'http';
    if( !isLocal() ) { $http = 'https'; };
    $host = $_SERVER['HTTP_HOST'];
    $url = "$http://$host/v1/system/attachments/$token/$id_table/$hash?m=$mode";
    if( $download ) { $url .= "&download=1"; }
    return $url;
}



function genHash($name, $id): string {
    return substr(hash('sha256', $name.$id.'pozarnik2025'), 0, 16);
}

function incStringYearNo(?string $v) : string {
    $parts = explode('/', $v);

    if (count($parts) !== 2) {
        return date('Y') . '/1'; // Invalid format, return current year/1
    }

    $year = $parts[0];
    $ordinal = $parts[1];

    $currentYear = date('Y');

    if ($year == $currentYear) {
        if (is_numeric($ordinal)) {
            $next = intval($ordinal);
            $next++;
            return $currentYear . '/' . $next;
        } else {
            return $currentYear . '/1'; // Invalid ordinal, return current year/1
        }
    } else {
        return $currentYear . '/1'; // Year changed, return current year/1
    }
}

function incStringYearMonthNo(?string $v) : string {
    $parts = explode('/', $v);

    if (count($parts) !== 3) {
        return date('Y') . '/' . date('m') . '/1'; // Invalid format, return current year/month/1
    }

    $year = $parts[0];
    $month = $parts[1];
    $ordinal = $parts[2];

    $currentYear = date('Y');
    $currentMonth = date('m');

    if ($year == $currentYear && $month == $currentMonth) {
        if (is_numeric($ordinal)) {
            $next = intval($ordinal);
            $next++;
            return $currentYear . '/' . $currentMonth . '/' . $next;
        } else {
            return $currentYear . '/' . $currentMonth . '/1'; // Invalid ordinal, return current year/month/1
        }
    } else {
        return $currentYear . '/' . $currentMonth . '/1'; // Year or month changed, return current year/month/1
    }
}

function incStringValue(string $v): string {
    $v = strtoupper($v);
    $len = strlen($v);
    $arr = [];

    for($i = 0; $i < $len; $i++) {
        $arr[] = mapCharToInt($v[$i]);
    }

    $carry = 1;

    // Increment the integer array
    for ($i = $len - 1; $i >= 0; $i--) {
        if ($arr[$i] !== -1) { // Skip invalid chars
            $arr[$i] += $carry;

            if ($arr[$i] > 32) {
                $arr[$i] = 0;
                $carry = 1;
            } else {
                $carry = 0;
            }
        }

        if ($carry === 0) {
            break;
        }
    }

    if ($carry === 1) {
        array_unshift($arr, 1); // Prepend 1 if carry remains
    }

    // Map integer array back to string
    $result = '';
    foreach ($arr as $val) {
        $result .= mapIntToChar($val);
    }

    return $result;
}

function mapCharToInt(string $char): int {
    switch ($char) {
        case '0': return 0;
        case '1': return 1;
        case '2': return 2;
        case '3': return 3;
        case '4': return 4;
        case '5': return 5;
        case '6': return 6;
        case '7': return 7;
        case '8': return 8;
        case '9': return 9;
        case 'A': return 10;
        case 'B': return 11;
        case 'C': return 12;
        case 'D': return 13;
        case 'E': return 14;
        case 'F': return 15;
        case 'G': return 16;
        case 'H': return 17;
        case 'I': return 18;
        case 'J': return 19;
        case 'K': return 20;
        case 'L': return 21;
        case 'M': return 22;
        case 'N': return 23;
        case 'O': return 24;
        case 'P': return 25;
        case 'R': return 26;
        case 'S': return 27;
        case 'T': return 28;
        case 'U': return 29;
        case 'W': return 30;
        case 'Y': return 31;
        case 'Z': return 32;
        case 'a': return 10;
        case 'b': return 11;
        case 'c': return 12;
        case 'd': return 13;
        case 'e': return 14;
        case 'f': return 15;
        case 'g': return 16;
        case 'h': return 17;
        case 'i': return 18;
        case 'j': return 19;
        case 'k': return 20;
        case 'l': return 21;
        case 'm': return 22;
        case 'n': return 23;
        case 'o': return 24;
        case 'p': return 25;
        case 'r': return 26;
        case 's': return 27;
        case 't': return 28;
        case 'u': return 29;
        case 'w': return 30;
        case 'y': return 31;
        case 'z': return 32;
        default: return -1;
    }
}

function mapIntToChar(int $int): string {
    switch ($int) {
        case 0: return '0';
        case 1: return '1';
        case 2: return '2';
        case 3: return '3';
        case 4: return '4';
        case 5: return '5';
        case 6: return '6';
        case 7: return '7';
        case 8: return '8';
        case 9: return '9';
        case 10: return 'A';
        case 11: return 'B';
        case 12: return 'C';
        case 13: return 'D';
        case 14: return 'E';
        case 15: return 'F';
        case 16: return 'G';
        case 17: return 'H';
        case 18: return 'I';
        case 19: return 'J';
        case 20: return 'K';
        case 21: return 'L';
        case 22: return 'M';
        case 23: return 'N';
        case 24: return 'O';
        case 25: return 'P';
        case 26: return 'R';
        case 27: return 'S';
        case 28: return 'T';
        case 29: return 'U';
        case 30: return 'W';
        case 31: return 'Y';
        case 32: return 'Z';
        default: return '';
    }
}

// function charToInt(string $char): int {
//     $ord = ord($char);

//     if (ctype_digit($char)) {
//         return $ord - ord('0');
//     } elseif (ctype_upper($char)) {
//         return $ord - ord('A') + 10;
//     } elseif (ctype_lower($char)) {
//         return $ord - ord('a') + 10; // Handle lowercase as well
//     } else {
//         // Handle invalid characters (e.g., return -1 or throw an exception)
//         return -1; // Or throw new InvalidArgumentException("Invalid character: $char");
//     }
// }

// function intToChar(int $int): string {
//     if ($int >= 0 && $int <= 9) {
//         return chr($int + ord('0'));
//     } elseif ($int >= 10 && $int <= 35) {
//         return chr($int - 10 + ord('A'));
//     } else {
//         return ''; // Or throw an exception for invalid input
//     }
// }