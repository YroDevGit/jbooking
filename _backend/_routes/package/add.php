<?php //route: package/add

//Add codes here...
use Tables\Package;
use Classes\Validator;
use Classes\Response;
use Classes\TimeZone;
use Models\downpaymentModel;

TimeZone::set_default_timezone();

$name = Validator::input("name")->label("Package name")->required()->run();
$description = Validator::input("description")->label("Description")->required()->min(5)->run();
$price = Validator::input("price")->required()->label("Price")->number()->run();

if($err = Validator::field_error("name")){
    Response::code(404)->message($err)->send();
}
if($err = Validator::field_error("description")){
    Response::code(404)->message($err)->send();
}
if($err = Validator::field_error("price")){
    Response::code(404)->message($err)->send();
}

$downpayment = downpaymentModel::calculate($price);

Package::insert([
    "name" => $name,
    "description" => $description,
    "price" => $price,
    "downpayment" => $downpayment,
    "status" => 1,
    "date_added" => now()
]);

Response::code(200)->message("OK")->send();










?>