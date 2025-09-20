<?php //route: transaction/pay

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Transaction;
use Tables\Order;
use Models\downpaymentModel;
use Tables\Package;

$order = Request::post("order");
$amount = Request::post("amount");

if(! $order){
    Response::code(404)->message("Order error")->send();
}

$findOrder = Order::findOne(["id"=>$order]);
if(! $findOrder){
    Response::code(404)->message("Order not found")->send();
}

$packgeID = $findOrder['package'];

$findPackage = Package::findOne(['id'=>$packgeID]);

if(! $findPackage){
    Response::code(404)->message("Package not found")->send();
}

$price = $findPackage['price'];

$downpayment = downpaymentModel::calculate($price);

$net = $price - $downpayment;

if($amount<$net){
    Response::code(404)->message("Insuficient amount")->send();
}

Transaction::insert([
    "order" => $order,
    "type" => "paid",
    "amount" => $amount,
    "date" => now(),
]);

Order::update(["id"=>$order], ["paid"=>10]);

$change = $amount - $net;

Response::code(200)->message("OK")->var([
    "change" => doubleval($change),
    "topay" => $net,
    "amount" => $amount
])->send();








?>