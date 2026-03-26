<?php

namespace App\Http\Controllers;
use App\Models\Vendor;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class VendorController extends Controller
{
      public function index()
      {
        $vendors = vendor::all();
        return view('Vendors.index',compact('vendors'));
      }

      public function create()
      {
        return view('Vendors.create');
      }

      public function store(Request $request)
      {
             $validate = Validator::make($request->all(),[
                'name'=>'required',
                'slug'=>'required',
                'description'=>'required',
                'logo'=>'required',
                'status'=>'required',
             ]); 

             if($validate->fails())
                {
                    return back()->withErrors($validate)->withInput();
                }
 
        
            Vendor::create([
                 'name'=>$request->name,
           'slug'=>$request->slug,
           "description"=>$request->description,
           'logo'=>$request->logo,
           'status'=>$request->status,
            ]);

            return redirect()->route('vendorIndex');
      }
  
       
      public function edit($edit_id)
      {
        $brandRecord = Vendor::where('id',$edit_id)->first();
        return view('Vendors.edit',compact('brandRecord'));
      }


      public function update(Request $request)
      {
        $brandRecord = Vendor::where('id',$request->update_id)->first();
        $brandUpdate =  $brandRecord->update(
            [
           'name'=>$request->name,
           'slug'=>$request->slug,
           "description"=>$request->description,
           'logo'=>$request->logo,
           'status'=>$request->status,
            ]
        );
         return redirect()->route('vendorIndex')->with('success','Brand updated successfully');
      }
   

      public function destroy($delete_id)
      {
        Vendor::where('id',$delete_id)->first()->delete();
        return \redirect()->route('vendorIndex')->with('success','Brand deleted successfully');
      }
}
