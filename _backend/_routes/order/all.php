<?php //route: order/all

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Order;
use Tables\Schedule;
use Classes\Date;
use Tables\Package;
use Models\downpaymentModel;

$all = Order::find(["status"=>1]);
$data = [];
foreach ($all as $row => $order) {
    $scheduleId = $order["schedule"];
    $packageId = $order["package"];
    $dateset = Schedule::findOne(['id' => $scheduleId]);
    $package = Package::findOne(["id"=>$packageId]);

    $order['dateset'] = Date::get_name($dateset['date_sched'], "F d, Y");
    $order["price"] = $package['price'];
    $order['dp'] = downpaymentModel::calculate($package['price']);
    $order['pack'] = $package;
    $topay = 0;
    if($order['status']==0){
        $topay =  $order['price'];
    }
    if($order['status']==1){
        $topay =  $order['price'] - $order['dp'];
    }
    if($order['status']==3){
        $topay =  0;
    }
    if($order['status']==10){
        $topay =  0;
    }
    $order['topay'] = $topay;
    $data[$row] = $order;
}



Response::code(200)->data($data)->send();







?>