<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\UserAclPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(){
        $packages=UserAclPackage::latest()->get();
        return view('admin.package.index',compact('packages'));
    }
}
