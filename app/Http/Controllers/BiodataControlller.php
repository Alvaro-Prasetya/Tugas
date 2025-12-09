<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;

class BiodataControlller extends Controller
{
    public function index()
    { //function index
        $data = Biodata::orderBy('name', 'asc')

        ->paginate(4);

        return view(
            'home', //path route
            [
                "data" => $data
            ]
        );
    }
}
