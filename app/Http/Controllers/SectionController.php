<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sections; // Assuming you have a Section model

class SectionController extends Controller
{
    
    public function storesectionOrder(Request $request)
    {
        $position = $request->section_order;
        $i = 1;
        foreach ($position as $v) {
            // Check if a record exists for the current ID
            $section = Sections::where('section_order', $v)->first();
           
            if ($section) {
                // If the record exists, update its data_position
                $section->update([
                    'section_order' => $i, // Or assign $i if you have another logic for data_position
                ]);
                $i++;
            } else {
                // If no record exists, create a new entry
                $rec = new Sections();
                $rec->id = $v; // Assuming 'id' is fillable in the Sections model
                $rec->section_order = $v; // Or assign $i if needed
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            }
        }
        session()->flash('success', 'Section Order Updated successfully!');
        return response()->json([
            'success' => 'Section Order Updated Successfully!',
            'title' => 'Section',
            'type' => 'update',
        ]);
    
        // return response()->json(['message' => 'Section order updated successfully']);
    }
 
}