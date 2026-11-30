<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OpenFileController extends Controller {

    public function index($path) {

        $folder = explode('/',url()->current());
        $folder = $folder[count($folder)-2];

        return response()->download(storage_path("app/{$folder}/{$path}"));
        
    }

    public function index2(Request $request) {

        return response()->download(storage_path("app/{$request->path}"));
        
    }
}