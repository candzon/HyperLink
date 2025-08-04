<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        // This method is currently empty.
        // You can implement contact-related functionality here in the future.
        return view('Main.contact');
    }
}
