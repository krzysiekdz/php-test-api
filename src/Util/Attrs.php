<?php 

namespace App\Util;

use Attribute;

#[Attribute]
class ApiNoCreate {} 

#[Attribute]
class ApiNoUpdate {}

#[Attribute]
class ApiNoCreateUpdate {} 

#[Attribute]
class ApiNoList {}

#[Attribute]
class ApiNoShow {} //not show this field (get | list)

#[Attribute]
class ApiNoOp {} //no details, no list, no create, no update - this is system field

#[Attribute]
class ApiFormCreate {} //extra field on create

#[Attribute]
class ApiFormUpdate {} //extra field on update

#[Attribute]
class ApiFormField {}  //create and update extra field

#[Attribute]
class ApiShow {}  //show special field on get and list

#[Attribute]
class ApiShowGet {}  //show special field on get 

