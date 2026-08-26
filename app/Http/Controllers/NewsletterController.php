<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contactus;
use Illuminate\Http\Request;
use App\Models\Newsletter;

class NewsletterController extends Controller
{
    public function addSubscription(Request $request){
        $request->validate([
            'email' => 'required|email'
        ]);
        $subscribe = new Newsletter();
        $subscribe->email = $request->email;
        $subscribe->save();
        return response()->json(['success'=>true,'message' => 'Subscribe to newsletter successfully']);
    }
    public function index()
    {
        $data = Contactus::orderBy('id', 'desc')->paginate(10);
        return view("admin.contactus.offers", ['data' => $data]);
    }

}
