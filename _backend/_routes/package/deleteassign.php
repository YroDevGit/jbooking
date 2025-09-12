<?php //route: package/deleteassign

//Add codes here...
use Classes\Request;
use Tables\Assign;

$id = Request::get("id");

Assign::delete(["package"=>$id]);








?>