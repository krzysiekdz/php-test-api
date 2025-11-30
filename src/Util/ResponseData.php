<?php 
namespace App\Util;

use App\Entity\BaseEntity;

class ResponseData {

    public static function create($data = null, $count = null, $messages = null, $logs = null, $extra = null, $temp = null) {
        $result = [];
        if( $data !== null ) { $result['data'] = $data; }
        if( $count !== null ) { $result['count'] = $count; }
        if( $messages !== null ) { $result['messages'] = $messages; }
        if( $logs !== null ) { $result['logs'] = $logs; }
        if( $extra !== null ) { $result['extra'] = $extra; }
        if( $temp !== null ) { $result['temp'] = $temp; }
        return $result;
    }

    public static function data($data, $full = false, $extra = null, $count = null, $temp = null) {
        if( is_array( $data ) ) {
            $res = [];
            foreach( $data as $d ) {
                if( $d instanceof BaseEntity ) { $res[] = $d->asArray( $full ); }
                else if( is_array( $d ) ) {
                    $res2 = [];
                    foreach( $d as $k2 => $d2 ) {
                        if( $d2 instanceof BaseEntity ) { $res2[$k2] = $d2->asArray( $full ); }
                        else {$res2[$k2] = $d2;}
                    }
                    $res[] = $res2;
                }
                else {$res[] = $d;}
            }

            return self::create( data: $res, count: ($count ? $count : count($res)), extra: $extra, temp: $temp );
        }
        else if ( $data instanceof BaseEntity) {
            return self::create( data: $data->asArray( $full ), extra: $extra, temp: $temp );
        }
        else return self::create( data: $data, extra: $extra, temp: $temp );
    }

    public static function messages($m, $logs = null) {
        if( $logs ) {
            if(!is_array( $logs )) $logs = [$logs];
        }
        if( is_array( $m ) ) return self::create( messages: $m, count: count($m), logs: $logs );
        else return self::create( messages: [$m], count: 1, logs: $logs );
    }
}