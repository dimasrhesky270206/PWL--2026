<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
   public function index() {
    return 'Selamat Datang';
    }

     public function about() {
    return 'Dimas HandaRhesky Irianto <br> 244107020209';
    }

    public function articles($id) {
    return 'Halaman ini dengan artikel';
    }

 //
}



