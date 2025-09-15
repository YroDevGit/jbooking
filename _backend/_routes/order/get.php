<?php //route: order/get

//Add codes here...

use Tables\Order;
use Classes\Request;
use Classes\Response;

$customer = Request::get("customer");

if(! $customer){
    Response::code(404)->message("Customer ERROR")->send();
}

$findOrder = Order::find([
    "customer" => $customer
]);

$status = $findOrder['status'] ?? null;

if(! $status || $status == 0){
    Response::code(404)->message("Order is already expired or out of date")->send();
}

if(! $findOrder){
    Response::code(404)->message("Customer doesn't have an order")->send();
}

Response::code(200)->var(["order"=>$findOrder])->send();







?>