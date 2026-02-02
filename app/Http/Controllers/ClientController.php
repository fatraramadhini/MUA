<?php

namespace App\Http\Controllers;

use App\Models\OrderModel;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function dashboard()
    {
        return view("client-views.dashboard");
    }
}
