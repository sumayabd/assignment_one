<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFormRequest;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(){
        return view('frontend.pages.home');
    }

    public function contact(){
        return view('frontend.pages.contact');
    }

    public function submitContact(Request $request){
    
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|min:5',
        ]);
        return redirect()->route('contact')->with('success', 'Message sent successfully!');
    }

    public function register(){
        return view('frontend.pages.register');
    }

    public function submitRegister(StoreFormRequest $request){
        // $request->validate([
        //     // 'first_name' => 'required|string|max:255',
        //     // 'last_name'  => 'required|string|max:255',
        //     // 'email'      => 'required|email|unique:users',
        //     // 'password'   => 'required|min:6',
        // ]);

        $request->validated();

        return redirect()->route('home')->with('success', 'Registration successful!');
    }
}
