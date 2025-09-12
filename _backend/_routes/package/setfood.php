<?php //route: package/setfood

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Assign;

$packageid = Request::post("id");
$foodid = Request::post("food");


$find = Assign::delete(["package" => $packageid]);

if(! $packageid || ! $foodid){
    Response::code(200)->message("All food removed")->send();
}

foreach ($foodid as $f) {
    $result = Assign::create([
        "package" => $packageid,
        "food" => $f,
        "date_added" => now()
    ]);
}



Response::code(200)->message("Food updated")->data(["good"=>"yes"])->send();
