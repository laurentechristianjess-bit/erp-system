<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Inventory; 
use Validator;

use Illuminate\Http\Request;

class InventoryController extends Controller {

	 public function index()
    {
        // fetch all rows from inventory table
        $inventories = Inventory::all();

        // send to view
        return view('erp.inventory', compact('inventories'));
    }
    
    public function store(Request $request)
    {
        Inventory::create([
            'name' => $request->input('name'),
            'sku' => $request->input('sku'),
            'qty' => $request -> input('qty'),
            'cost' => $request -> input('cost'),

        ]);
         return redirect('/inventory')->with('success', 'Product added!');
    }

    public function delete($id){

        $item = Inventory::find($id);

        if($item){
            $item -> delete();
            return redirect('/inventory') -> with('success', 'Item Deleted Successfully');
        }else{
            return redirect('/inventory')->with('Failed', 'Item Not Found');
        }




    }

    public function update(Request $request, $id)
{
    $item = Inventory::find($id);

    if (!$item) {
        return redirect()->back()->with('error', 'Item not found!');
    }

    // Validation using Validator facade
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'sku' => 'required',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
                         ->withErrors($validator)
                         ->withInput();
    }

    // Update item
    $item->name = $request->input('name');
    $item->sku = $request->input('sku');
    $item->qty = $request->input('qty');
    $item->cost = $request->input('cost');

    $item->save();

    return redirect('/inventory')->with('success', 'Item updated successfully!');
}


    

}
