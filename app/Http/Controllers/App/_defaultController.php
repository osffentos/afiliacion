<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;

class defaultController extends Controller {

    public function asdf(Request $request) {
        try {

            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            $messageBag->add('success', '');
            
            $viewData = [

            ];

            return response()->view('App.'. ['viewData' => $viewData]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }
}