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
        $categories = UserAclProfession::find($id);
        return view('admin.category.edit');
    }
    public function create()
    {
        return view('admin.category.create');
    }
    public function update(Request $request, $id)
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


        return redirect()->route('admin.categories.index')->with('Success', 'Data has been updated');
    }

}
