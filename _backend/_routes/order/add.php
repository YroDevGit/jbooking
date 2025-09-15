<?php //route: order/add

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Order;

$all = Order::find(["status"=>1]);

Response::code(200)->data($all)->send();









?>