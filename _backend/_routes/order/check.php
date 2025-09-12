<?php //route: order/check

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Order;
use Tables\Package;
use Tables\Schedule;

$id = Request::get("id");

if (! $id) {
    Response::code(404)->message("ID not found")->send();
}

$find = Order::findOne([
    "customer" => $id,
    "status" => 1
]);

if ($find) {
    $schedule = Schedule::findOne(["customer" => $id, "status" => 1]);
    $package = Package::findOne(["id" => $find['package']]);
    $colors = $find['colors'];
    $exp = explode(", ", $colors);
    $data = [
        "schedule" => $schedule,
        "package" => $package,
        "order" => $find,
        "colors"=>$exp
    ];
    Response::code(400)->message("Customer order has already been set")->variable($data)->send();
}

$schedule = Schedule::findOne(["customer" => $id, "status" => 1]);
$data = [
    "schedule" => $schedule
];
Response::code(200)->message("OK")->variable($data)->send();
