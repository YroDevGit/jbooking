<?php //route: order/getbyid

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Order;

$id = Request::get("id");
if(! $id){
    Response::code(404)->message("ID error")->send();
}

$order = Order::findOne(["id"=>$id]);

Response::code(200)->var(["order"=>$order])->send();










?>