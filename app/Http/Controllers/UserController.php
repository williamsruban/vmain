<?php

namespace App\Http\Controllers;

use Session;
use Exception;
use Carbon\Carbon;
use App\Models\Cart;
use App\Models\User;
use Razorpay\Api\Api;
use App\Models\Ticket;
use App\Models\Wishlist;
use App\Models\UserDomain;
use App\Models\UserHosting;
use Illuminate\Support\Str;
use App\Models\UserRecharge;
use Illuminate\Http\Request;
use App\Models\TicketHasImage;
use App\Models\TicketResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\UserRechargeProduct;
use App\Models\UserMailingPrefrence;
use App\Models\UserRegistrationInfo;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Redirect;
use App\Models\UserRechargeProductHasKeyfeature;
use App\Models\UserRechargeProductHasSpecification;
use App\Models\UserRechargeProductHasResourcefeature;

class UserController extends Controller
{   
    
    function __construct()
    {
      $this->middleware(function ($request, $next) {
        $uInfo = session()->get('USER');
        if (!isset($uInfo) && empty($uInfo)) {
          return redirect('/');
        }
       
        return $next($request);
      });
    }
  
    function wishlist_add($id){
        if(session()->has('USER')){
            $userId =session()->get('USER')['id'];
            //find if Item already in wishlist
           $check =  Wishlist::where('user_id',$userId)->where('plan_id',$id)->first();
            if($check){
                session()->put('question','Plan already in Wishlist');
               return redirect()->back();
            }else{
                //Add to wishlist
               $rec = new Wishlist();
               $rec->user_id = $userId;
               $rec->plan_id = $id;
               $rec->save();
               session()->put('success','Plan Added to Wishlist');
               return redirect()->back();
            }
            
        }
        else{
            
            return Redirect::away('https://payments.vnetindia.com');
        }
    }

    function wishlist(){
        $userId =session()->get('USER')['id']; 

        $data =  Wishlist::where('user_id',$userId)->orderby('id','DESC')->get();
        if($data){
                return view('user.wishlist',['data'=>$data]);
        }else{
            session()->put('question','Seems your Wishlist is Empty');
            return redirect()->back();
        }

    }
    
   
    

}