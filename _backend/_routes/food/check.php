<?php //route: food/check

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Assign;

$packageid = Request::post("id");
$foodid = Request::post("food");

if(! $packageid || ! $foodid){
    Response::code(404)->message("Package id and Food id not found")->send();
}

$find = Assign::findOne(["package"=>$packageid, "food"=>$foodid]);

if($find){
    Response::code(200)->message("Already selected")->send();
}

Response::code(201)->message("Not yet selected")->send();








?>