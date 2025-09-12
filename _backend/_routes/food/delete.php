<?php //route: food/delete

//Add codes here...

use Classes\Response;
use Classes\Request;
use Tables\Food;
use Models\customerModel;

$id = Request::post("id");

if(! $id){
    Response::code(10)->message("id is required")->send();
}

$result = Food::update(["id"=>$id], ["status"=>0]);

if($result == 0){
    Response::code(10)->message("No data has been deleted")->send();
}

Response::code(200)->message("Deleted Successfully")->send();













?>