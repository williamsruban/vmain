<?php

namespace App\Http\Controllers;

use Session;
use Exception;
use Carbon\Carbon;
use App\Models\Faq;
use App\Models\Menu;
use App\Models\User;
use App\Models\Slider;
use App\Models\Ticket;
use App\Models\ApiLogin;
use App\Models\HomePage;
use App\Models\Submenu;
use App\Models\SubmenuHasView;
use App\Models\TicketType;
use Illuminate\Support\Str;
use App\Models\UserRecharge;
use Illuminate\Http\Request;
use App\Models\TicketResponse;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;
use Symfony\Component\HttpFoundation\Response;

class AdminController extends Controller
{
    
    function faqs()
    {
        $data = Faq::orderByRaw('CAST(data_position AS UNSIGNED)')->paginate(10);
        return view('admin.pages.faqs', ['data' => $data]);
    }
    function addFaq(Request $request)
    {
        $rec = new Faq();        
        $rec->question = $request->question;
        $rec->answer = $request->answer;        
        $rec->slug = $request->slug;        
        $rec->status = 1;
        $rec->save();        
        return response()->json(['success'=>true, 'message' => 'FAQ Added successfully' , 'data'=> $rec]);
    }
    function editFaq(Request $request){
        $rec = Faq::find($request->faq_id);

        $rec->question = $request->question;
        $rec->answer = $request->answer;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true, 'message' => 'FAQ Updated successfully' , 'data'=> $rec]);
    }
    function deleteFaq($id)
    {
        Faq::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'FAQ Deleted successfully']);
    }
    public function storeFAQSortOrder(Request $request)
    {
        $position = $request->position;
        $i = 1;
        foreach ($position as $k => $v) {
            $faq = Faq::where('id', $v)->first();
            $faq->update([
                'data_position' => $i,
            ]);
            // dd($faq);
            $i++;
        }
        // session()->flash('success', 'FAQ Order Updated successfully!');
        // return response()->json([
        //     'success' => 'FAQ Order Updated Successfully!',
        //     'title' => 'FAQ',
        //     'type' => 'update',
        // ]);
    }
}
