<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\UserAclProfession;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories=UserAclProfession::latest()->get();
        return view('admin.category.index',compact('categories'));
    }
}
