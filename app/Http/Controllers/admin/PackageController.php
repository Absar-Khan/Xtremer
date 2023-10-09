<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\UserAclPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = UserAclPackage::latest()->get();
        return view('admin.package.index', compact('packages'));
    }
    public function edit($id)
    {
        $packages = UserAclPackage::find($id);
        return view('admin.package.edit');
    }
    public function update(Request $request, $id)
    {
        // Find the UserAclPackage by ID
        $package = UserAclPackage::find($id);
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'description' => 'required',
            'user_acl_package_resources_ids_list' => 'required|array',
        ]);
        $package->update([
            'name' => $validatedData['name'],
            'price' => $validatedData['price'],
            'description' => $validatedData['description'],
            'user_acl_package_resources_ids_list' => $validatedData['user_acl_package_resources_ids_list'],

        ]);


        return redirect()->route('admin.package.index');
    }
    public function destroy($id)
    {
        $package = UserAclPackage::find($id);
        $package->destroy();
        return redirect()->route('admin.package.index');
    }
}
