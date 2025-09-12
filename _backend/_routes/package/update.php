<?php //route: package/update

//Add codes here...

use Classes\Request;
use Classes\Validator;
use Classes\Response;
use Tables\Package;
use Classes\TimeZone;
use Models\downpaymentModel;

TimeZone::set_default_timezone();

$name = Validator::input("name")->label("Package name")->required()->run();
$description = Validator::input("description")->label("Description")->required()->min(5)->run();
$price = Validator::input("price")->required()->label("Price")->number()->run();
$id = Request::get("id");

if($err = Validator::field_error("name")){
    Response::code(404)->message($err)->send();
}
if($err = Validator::field_error("description")){
    Response::code(404)->message($err)->send();
}
if($err = Validator::field_error("price")){
    Response::code(404)->message($err)->send();
}
if(! $id){
    Response::code(404)->message("Param id not found.!")->send();
}

$downpayment = downpaymentModel::calculate($price);
$where = ["id"=>$id];
$set = [
    "name" => $name,
    "description" => $description,
    "price" => $price,
    "downpayment" => $downpayment
];

$upd = Package::update($where, $set);


Response::code(200)->message("OK")->send();




?>