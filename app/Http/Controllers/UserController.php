<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class UserController extends Controller
{
    function getUser(){
        return "Shehzonia Fatima";
    }
    

    function okUser($val){
        return view('User', ['val1'  => $val]);
    }

    function getUserName($name){
        return "This is your name: $name";
    }

    function adminLogin(){
        $name= "Sheh";
        if(View::exists('admin.login')){
            return view('admin.login', ["name"=> $name]);
        }
        else{
            return view('404');
        }
    }


    function userArrayPrint(){
        $usersList = ['Shehzonia', 'Shainza', 'Faiqa', 'Laiba'];
        if(View::exists('userArray')){
            return view('userArray', ['users' => $usersList]);
        }

        else{
            return view('404');
        }
    }
}
