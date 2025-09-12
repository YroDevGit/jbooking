<?php //route: order/status

//Add codes here...
//Check status of order if paid or pending or done

use Classes\Request;
use Classes\Response;
use Tables\Order;

$customer = Request::post("customer");
$package = Request::post("package");

if(! $customer){
    Response::code(404)->message("customer not found")->send();
}
if(! $package){
    Response::code(404)->message("package not found")->send();
}

$find = Order::findOne([
    "customer"=>$customer,
    "package" =>$package,
]);

if(! $find){
    Response::code(404)->message("Order not found")->send();
}

$status = $find['status'];

Response::code(200)->var(["status"=>$status, "order"=>$find])->send();










?>