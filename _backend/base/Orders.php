<?php 
namespace Tables;
use Classes\BaseTable;

class Orders extends BaseTable {
    
    protected $table = "orders";

    protected $fillable = [];

    protected $guarded = [];

    protected $hidden = [];

    protected $timestamps = false;
}
?>