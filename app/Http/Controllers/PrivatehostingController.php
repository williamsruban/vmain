<?php

namespace App\Http\Controllers;

use App\Models\PrivateFeature;
use App\Models\PrivateSingleContent;
use App\Models\Slider;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

class PrivatehostingController extends Controller
{
    
        function index(){
            $data = PrivateSingleContent::find(1);
            return view('admin.private.private-edit',['single'=>$data]);
        }
         //GLOBAL Updater
         function updater_Single($title,$request){
    
            PrivateSingleContent::where('id',1)->update(array(
               $title =>$request->desc,
        ));
         }
        function updater_Single_Title($title,$request){
    
            PrivateSingleContent::where('id',1)->update(array(
               $title =>$request->title,
        ));
    }
    
    function ImageCardAdd($request,$type){
        
        try{
                         
               $img = $request->pic;
               $newImageName = $img->getClientOriginalName();
           
               //add timestamp to stop duplication
               $filename =  Carbon::now()->timestamp . '_' . $newImageName;
               $filename = preg_replace('/\s+/', '', $filename);
               $image_resize = Image::make($img->getRealPath());
                          
            //    $image_resize->resize(190,190);
                     
               $image_resize->save(public_path('web/images/private/') . $filename);
           
               $rec = new PrivateFeature();
                $rec->title = $request->title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->status = 1;
                $rec->save();
                            
               session()->put('success', ' Added Successfully');
               return redirect('admin/privatehosting/edit');
    
     }catch(Exception $err){
            session()->put('info','ERROR in Upload ');
            return redirect('admin/privatehosting/edit');
     }
    
    
       
    
    }
    
    function CardAdd($request,$type){
    
        $rec = new PrivateFeature();
        $rec->title = $request->title;
        $rec->desc = $request->desc;
        $rec->icon = $request->icon;
        $rec->feature_type = $type;
        $rec->status = 1;
        $rec->save();
    
    }
    
    function updaterDual($title,$desc,$request){
        PrivateSingleContent::where('id',1)->update(array(
            $title =>$request->title,
            $desc =>$request->desc,
    ));
    
    }
    
    function FeatureDelete($id){
        PrivateFeature::find($id)->delete();
        session()->put('success','Deleted');
        return redirect('admin/privatehosting/edit');
    }
    
    function ImageFeatureDelete($id){
        $data = PrivateFeature::find($id);
        unlink('web/images/private/'.$data->pic);
        PrivateFeature::find($id)->delete();
        session()->put('success','Deleted');
        return redirect('admin/privatehosting/edit');
    }
    
    //GLOBAL UPDATER ENDS
    
    function update_banner(Request $request){
        $this->updater_Single('banner_desc',$request);
        session()->put('success','Update Done');
        return redirect('admin/privatehosting/edit');
        
     }
    
     function update_product_heading(Request $request){
        $this->updaterDual('product_title','product_desc',$request);
        session()->put('success','Update Done');
        return redirect('admin/privatehosting/edit');
     }
    
     function update_vnet_heading(Request $request){
        $this->updaterDual('why_vnet_title','why_vnet_desc',$request);
        session()->put('success','Update Done');
        return redirect('admin/privatehosting/edit');
    }
    
     function update_addon_heading(Request $request){
     $this->updaterDual('addon_title','addon_desc',$request);
     session()->put('success','Update Done');
     return redirect('admin/privatehosting/edit');
     }
    
    
     function update_feature_heading(Request $request){
         $this->updaterDual('feature_title','feature_desc',$request);
         session()->put('success','Update Done');
         return redirect('admin/privatehosting/edit');
      }
    
     
     function update_techspec_heading(Request $request){
        $this->updater_Single_Title('tech_spec_title',$request);
        session()->put('success','Update Done');
        return redirect('admin/privatehosting/edit');
        }
    
        function update_promise_heading(Request $request){
            $this->updaterDual('extra_promise_title','extra_promise_desc',$request);
            session()->put('success','Update Done');
            return redirect('admin/privatehosting/edit');
         }
       
    
     function update_anytime_heading(Request $request){
        $this->updaterDual('support_title','support_desc',$request);
        session()->put('success','Update Done');
        return redirect('admin/privatehosting/edit');
     }
    
    
     function update_testimonial_heading(Request $request){
        $this->updaterDual('testimonial_title','testimonial_desc',$request);
        session()->put('success','Update Done');
        return redirect('admin/privatehosting/edit');
     }
    
     function update_success_heading(Request $request){
        $this->updaterDual('success_title','success_desc',$request);
        session()->put('success','Update Done');
        return redirect('admin/privatehosting/edit');
     }
     
     ////CARD SECTION //////////////////////////
     function add_product(Request $request){
        $this->ImageCardAdd($request,'PRODUCT');
        session()->put('success','ADDED ');
        return redirect('admin/privatehosting/edit');
    }
    
     function add_feature(Request $request){
         $this->CardAdd($request,'FEATURE');
         session()->put('success','ADDED ');
         return redirect('admin/privatehosting/edit');
     }
    
     function add_vnet_card(Request $request){
         $this->CardAdd($request,'SUPPORT');
         session()->put('success','ADDED ');
         return redirect('admin/privatehosting/edit');
     }
    
     function add_addon_card(Request $request){
        $this->CardAdd($request,'ADDON');
        session()->put('success','ADDED ');
        return redirect('admin/privatehosting/edit');
    }
    
    function add_techspec_card(Request $request){
        $this->CardAdd($request,'CPANEL');
        session()->put('success','ADDED ');
        return redirect('admin/privatehosting/edit');
    }
    
    function add_promise_card(Request $request){
        $this->CardAdd($request,'PROMISE');
        session()->put('success','ADDED ');
        return redirect('admin/privatehosting/edit');
    }
    
    
     function add_anytime_card(Request $request){
         $this->CardAdd($request,'SUPPORT');
         session()->put('success','ADDED ');
         return redirect('admin/privatehosting/edit');
     }
    
     function add_testimonial_card(Request $request){
        $this->ImageCardAdd($request,'TESTIM');
        session()->put('success','ADDED ');
        return redirect('admin/privatehosting/edit');
    }
    
    function add_success_card(Request $request){
        $this->ImageCardAdd($request,'SUCCESS');
        session()->put('success','ADDED ');
        return redirect('admin/privatehosting/edit');
    }

    function addSlider(Request $request)
{
       try{
              if($request->title == null && $request->subtitle == null && $request->link == null) {
                session()->put('question', 'Atleast Add Some Info to Slider');
                return redirect('admin/privatehosting/edit');
               }              
                 $img = $request->pic;
                 $newImageName = $img->getClientOriginalName();
             
                 //add timestamp to stop duplication
                 $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                 $filename = preg_replace('/\s+/', '', $filename);
                 $image_resize = Image::make($img->getRealPath());
                            
                //  $image_resize->resize(790,690);
                       
                 $image_resize->save(public_path('web/images/slider/') . $filename);
             
                 $rec = new Slider();
                 $rec->title = ucfirst($request->title);
                 $rec->subtitle = strtolower($request->subtitle);
                 $rec->link = $request->link;
                 $rec->pic = $filename;
                 $rec->menu_type = 'PRIVATE';
                 $rec->save();
           
                         
                 session()->put('success', 'Slider Added Successfully');
                 return redirect('admin/privatehosting/edit');

      }catch(Exception $err){
              session()->put('info','ERROR in Upload ');
              return redirect('admin/privatehosting/edit');
       }
  
}
}