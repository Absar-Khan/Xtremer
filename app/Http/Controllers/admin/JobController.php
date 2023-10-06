<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(){
        $jobs=JobPost::latest()->get();
        return view('admin.job.index',compact('jobs'));
    }
}
