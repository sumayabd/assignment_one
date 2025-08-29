<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\StoreRegisterRequest;


class PageController extends Controller
{
    //Home page
    public function home(){
        return view('frontend.pages.home');
    }

    //Contact Page
    public function contact(){
        return view('frontend.pages.contact');
    }

    //SubmitContact Page
    public function submitContact(StoreContactRequest $request){
       $request->validated();
        return redirect()->route('home')->with('success', 'Message sent successfully!');
    }

    //Register Page
    public function register(){
        return view('frontend.pages.register');
    }

    //SubmitRegister Page
    public function submitRegister(StoreRegisterRequest $request){
       $request->validated();
        return redirect()->route('home')->with('success', 'Registration successful!');
    }
}
