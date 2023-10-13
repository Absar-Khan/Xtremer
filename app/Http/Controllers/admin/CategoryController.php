<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\UserAclProfession;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Calculation\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = UserAclProfession::latest()->get();
        return view('admin.category.index', compact('categories'));
    }
    public function edit($id)
    {
        $category = UserAclProfession::find($id);
        return view('admin.category.edit',compact('category'));
    }
    public function create()
    {
        return view('admin.category.create');
    }
    public function categoryUpdate(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        $userAclProfession = UserAclProfession::find($id);
        $userAclProfession->update([
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],

        ]);


        return redirect()->back()->with('Success', 'Data has been updated');
    }

    public function categoryCreate(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        UserAclProfession::create([
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
        ]);
        return redirect()->back()->with('success','category created successfully');



    }

}
