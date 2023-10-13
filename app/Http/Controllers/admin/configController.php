<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\coreConfigData;
use Illuminate\Http\Request;

class configController extends Controller
{
    public function index(){
        $coreConfigData=coreConfigData::all();
        return view('admin.config.index',compact('coreConfigData'));
    }
    public function store(Request $request){
      //validator here

      $requestData = $request->except(['_token', 'submit']);
    
      foreach ($requestData as $identifier => $value) {
          coreConfigData::updateOrInsert(
              ['identifier' => $identifier],
              ['value' => $value]
          );
      }
  
      return redirect()->back()->with('success', 'Data saved successfully.');
      
    }
}
