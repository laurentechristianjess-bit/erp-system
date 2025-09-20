<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class HrController extends Controller {

	public function index(){

		return view('erp.hr');
	}

}
