<?php //route: events/get

//Add codes here...

use Classes\Response;
use Tables\Events;

$all = Events::find([
    "status" => 1
]);


Response::code(success_code)->data($all)->exec();







?>