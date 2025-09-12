<?php 
namespace Tables;
use Classes\BaseTable;

class Venue extends BaseTable {
    
    protected $table = "venue";

    protected $fillable = [];

    protected $guarded = [];

    protected $hidden = [];

    protected $timestamps = false;
}
?>