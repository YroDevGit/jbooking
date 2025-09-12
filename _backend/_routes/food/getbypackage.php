<?php //route: food/getbypackage

//Add codes here...
use Classes\Request;
use Classes\Response;
use Classes\DB;
use Classes\File;


$package = Request::get("package");

if(! $package){
    Response::code(404)->message("param package not found.!")->send();
}

$param = [$package];
$getfoods = DB::query("select f.id,f.name, f.img as 'image', f.description, f.date_added, a.package from food f, assign a where f.id = a.food and f.status = 1 and a.status = 1 and a.package = ?", $param);

$getfoods = File::encode_blob($getfoods, "image");



Response::code(200)->data($getfoods)->send();






?>