<?php 
namespace Tables;
use Classes\BaseTable;

class Food extends BaseTable {
    
    protected $table = "food";

    protected $fillable = [];

    protected $guarded = [];

    protected $hidden = [];

    protected $timestamps = false;
}
?>