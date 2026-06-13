<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // public function index(){
    //     return view('about');
    // }
    public function Index(){
        // return 'Ini adalah halaman home';
        return view('home',[
            'title' => 'Home Page',
        ]);
    }
    // public function product($id){
    //     return 'Ini adalah halaman produk dengan id ' . $id;
    // }
}