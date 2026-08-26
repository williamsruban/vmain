<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\OfferFeature;
use Carbon\Carbon;
use Intervention\Image\Facades\Image;
use Exception;
use Validator;

class OffersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Offer::orderBy('id', 'desc')->paginate(10);
        return view("admin.offers.offers", ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("admin.offers.offer-form");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {  
        // dd($request->all());
        if ($request->cid == "0") {
            try {
                $validator = Validator::make($request->all(), [
                    'offer' => 'required|string',
                    'offer_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                ]);
        
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
                }
        
                $img = $request->file('offer_image');
                $newImageName = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('web/images/offers/'), $newImageName);
        
                $rec = new Offer();
                $rec->offer_image = $newImageName;
                $rec->offer = $request->offer;
                $rec->status = "active";
                $rec->save();
        
                return response()->json(['success' => true, 'message' => 'Offer added successfully', 'data' => $rec]);
            } catch (Exception $exception) {
                return response()->json(['success' => false, 'message' => $exception->getMessage()]);
            }
        } 
        else {

            $rec = Offer::find($request->cid);

            if ($request->offer_image) {
                $img = $request->file('offer_image');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/offers/'), $filename);

                $rec->offer_image = $filename;
                $rec->offer =  $request->offer;
                $rec->status =  $request->status;
                $rec->save();
            } else {
                $img = $request->old_pic;
                $rec->offer =  $request->offer;
                $rec->status =  $request->status;
                $rec->save();
            }
            return response()->json(['success'=>true, 'message' => 'Offer Updated successfully' , 'data'=> $rec]);
        }  
       
    }
    function deleteOffer($id)
    {
        Offer::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Offer Deleted successfully']);
    }
    public function storeOfferSortOrder(Request $request)
    {
        $position = $request->position;
        $i = 1;
        foreach ($position as $k => $v) {
            $faq = Offer::where('id', $v)->first();
            $faq->update([
                'data_position' => $i,
            ]);
            $i++;
        }
    }
    function CardAdd($request, $type)
    {
        if ($request->cid == "0") {

            $rec = new OfferFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->feature_type = $type;
            $rec->slug = 'offer';
            $rec->status = 1;
            $rec->save();
            return $rec;
        } else {
            $rec = OfferFeature::find($request->cid);

            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->feature_type = $type;
            $rec->slug = 'offer';
            $rec->status = 1;
            $rec->save();
            return $rec;
        }
    }

    function add_seo_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SEO');
        return response()->json(['success'=>true, 'message' => 'SEO card added successfully' , 'data'=> $data]);
    }
    
    function FeatureDelete($id)
    {
        // dd($id);
        OfferFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Card deleted successfully']);
    }
}
