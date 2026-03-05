<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    //
    public function create(Request $request){
        $arr = [
            [
                'name' => 'ООО "ТехноМир"',
                'email' => 'tehmir@mail.com',
            ],
            [
                'name' => 'АО "ПравоКонсалт"',
                'email' => 'pravconsalt@mail.com'
            ]
        ];
        foreach($arr as $item){
            Customer::create($item);
        }
        dd('added');
    }
    public function index(Request $request){
        $customers = Customer::all();
        return view('customer.index', compact('customers'));
    }
}
