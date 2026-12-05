<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CustomerAccountController extends Controller
{
    public function show(): View
    {
        return view('customer.account.profile');
    }
}
