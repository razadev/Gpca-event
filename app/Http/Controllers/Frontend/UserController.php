<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use DB;

class UserController extends Controller
{
   public function index(Request $request) {
		//store application log[+]//
		$User = User::get()->toArray();
		print_r($User);
		//store application log[-]//
    }
}
