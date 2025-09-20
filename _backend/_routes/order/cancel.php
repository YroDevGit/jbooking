<?php //route: order/cancel

//Add codes here...
use Tables\Order;
use Classes\Request;
use Classes\Response;

$order = Request::get("order");

if(! $order){
    Response::code(404)->message("Order Error")->send();
}

$findOrder = Order::findOne(['id'=>$order]);

if(! $findOrder){
    Response::code(404)->message("Order not found")->send();
}

$paid = $findOrder['paid'];

if($paid == 1){
    Response::code(404)->message("Order already placed downpayment, if you want to cancel, please process your refund.")->send();
}
if($paid == 10){
    Response::code(404)->message("Unable to cancel order, Order is already paid")->send();
}
if($paid == 2){
    Response::code(404)->message("Order is already cancelled")->send();
}
if($paid != 0){
    Response::code(404)->message("Unable to Cancel order")->data($findOrder)->send();
}

Order::delete(["id"=>$order]);

Response::code(200)->message("Order Cancelled")->send();








?>