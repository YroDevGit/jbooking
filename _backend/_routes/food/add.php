<?php //route: food/add

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Food;
use Classes\Validator;

$name = Validator::post("foodName")->label("Food Name")->required()->exec();
$description = Validator::post("foodDescription")->label("Description")->required()->minChars(15)->maxChars(200)->exec();

if($err = Validator::field_error("foodName")){
    Response::code(10)->message($err)->send();
}

if($err = Validator::field_error("foodDescription")){
    Response::code(10)->message($err)->send();
}


$img = Request::file("foodImageFile", "blob");

if(! $img){
    Response::code(10)->message("Food image is required")->send();
}

$find = Food::findOne(["name"=>$name]);

if($find){
    Response::code(10)->message("Food name already exist")->send();
}

$insert = Food::insert([
    "name" => $name,
    "img" => $img,
    "description" =>$description,
    "date_added" => now()
]);
 
Response::code(200)->message("OK")->send();










?>