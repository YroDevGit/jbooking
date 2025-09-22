<?php //route: transaction/get

//Add codes here...
use Tables\Transaction;
use Classes\Response;

$all = Transaction::all();

Response::code(200)->data($all)->send();







?>