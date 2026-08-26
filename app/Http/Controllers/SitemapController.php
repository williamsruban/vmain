<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sitemap;
use Exception;
use Validator;


class SitemapController extends Controller
{
    public function index()
    {
        $data = Sitemap::orderBy('id', 'desc')->paginate(10);
        return view("admin.sitemap.sitemap", ['data' => $data]);
    }
    public function store(Request $request)
    {  
        // dd($request->all());
        if ($request->cid == "0") {
            try {
                $rec = new Sitemap();
                $rec->title =  $request->title;
                $rec->parent_id = $request->parent_id;
                $rec->save();
        
                return response()->json(['success' => true, 'message' => 'Sitemap added successfully', 'data' => $rec]);
            } catch (Exception $exception) {
                return response()->json(['success' => false, 'message' => $exception->getMessage()]);
            }
        } 
        else {
            $rec = Sitemap::find($request->cid);
            $rec->title =  $request->title;
            $rec->parent_id = $request->parent_id;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Sitemap Updated successfully' , 'data'=> $rec]);
        }  
       
    }

    function deleteSitemap($id)
    {
        Sitemap::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Sitemap Deleted successfully']);
    }
    public function storeSitemapSortOrder(Request $request)
    {
        $position = $request->position;
        $i = 1;
        foreach ($position as $k => $v) {
            $faq = Sitemap::where('id', $v)->first();
            $faq->update([
                'data_position' => $i,
            ]);
            $i++;
        }
    }
}
