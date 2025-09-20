<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Inventory;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class ErpController extends Controller {


	public function __construct()
{
    $this->middleware('auth');
}
  public function dashboard()
    {
        $inventories = Inventory::all(); 

        $stockValue = $inventories -> sum(function($inventories){
            return $inventories->cost * $inventories ->qty;

        });
        $totalItem = $inventories ->count();

        return view('erp.dashboard', compact('inventories', 'stockValue', 'totalItem'));
    }



}


