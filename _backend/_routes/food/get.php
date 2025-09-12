<?php //route: food/get

//Add codes here...

use Classes\Response;
use Tables\Food;
use Classes\File;

$foods = Food::find(["status"=>1]);

$foods = File::encode_blob($foods, "img");
Response::code(200)->data($foods)->send();








?>