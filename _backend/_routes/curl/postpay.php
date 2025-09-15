<?php //route: curl/postpay

//Add codes here...

use Classes\Response;
use Classes\Tyrux;
use Classes\Request;
use Tables\Order;
use Tables\Transaction;

$phone = Request::post("phone");
$merchant = "EBooking";
$amount = Request::post("amount");
$mynumber = "9104254959";
$otp = Request::post("otp");
$customer =  Request::post("customer");
$ordernum = Request::post("order");

if(! $phone){
    Response::code(404)->message("Phone number is required")->send();
}
if(! $amount){
    Response::code(404)->message("Amount is required")->send();
}

if(! $otp){
    Response::code(404)->message("Please enter your OTP")->send();
}

if(! $customer){
    Response::code(404)->message("Customer ID is required")->send();
}

if(! $ordernum){
    Response::code(404)->message("Order error")->send();
}


$post = Tyrux::post([
    "url" => "https://gcash.alwaysdata.net/?be=transaction/prepay?ptype=postpayment",
    "headers" => ["apikey"=>"yt763d435436fcfgcv3654v"],
    "data" => [
        "phone"=>$phone,
        "amount"=>floatval($amount),
        "merchant"=>"Ebooking",
        "mynumber" => $mynumber,
        "otp" => $otp
        ]
]);

if(! $post){
    $error =Tyrux::lastError();
    Response::code(404)->message($error)->send();
}


Order::update(["customer"=>$customer, "status"=>1], ["paid"=>1]);

Transaction::insert([
    "order" => $ordernum,
    "type" => "dp",
    "amount" => $amount,
    "date" => now(),
]);

Response::code(200)->message("OK")->data($post)->send();









?>