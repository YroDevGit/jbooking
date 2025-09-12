<?php //route: package/get

//Add codes here...

use Classes\Response;
use Tables\Package;

$all = Package::find(["status"=>1]);
Response::code(200)->data($all)->send();







?>