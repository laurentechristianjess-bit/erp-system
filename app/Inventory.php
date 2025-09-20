<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model {

	 // Table name (optional if plural "inventories" is used)
     // Tell Laravel the correct table
    protected $table = 'inventory';

    // Allow mass-assignment for these columns
    protected $fillable = ['name', 'sku', 'qty', 'cost'];
}
