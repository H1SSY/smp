<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Performer;

class PerformerController extends Controller
{

    
    public function create(Request $request){
        $arr = [
            [
                'name' => 'Алексей Петров',
                'position' => 'Frontend Developer',
                'rate' => 2500
            ],
            [
                'name' => 'Мария Сидорова',
                'position' => 'UI/UX Designer',
                'rate' => 2000
            ],
            [
                'name' => 'Дмитрий Иванов',
                'position' => 'Backend Developer',
                'rate' => 3500
            ]
        ];
        foreach($arr as $item){
            Performer::create($item);
        }
        dd('added');
    }
    public function index(Request $request){
        $performers = Performer::all();
        return view('performer.index', compact('performers'));
    }
}
