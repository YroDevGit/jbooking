<?php 
namespace Models;
use Classes\DB;
class systemModel{
    
    public function __construct() {
        // Constructor code here
        // You can initialize properties or perform setup tasks
    }


    static function test(){
        echo 'Hello CodeTazer user. This is model file';
    }

    static function getLimit(){
        $data = DB::findOne("system",["key"=>"limit"]);
        if(! $data){
            return "+8 hours";
        }

        return $data['value'] ?? "+8 hours";
    }



}
?>