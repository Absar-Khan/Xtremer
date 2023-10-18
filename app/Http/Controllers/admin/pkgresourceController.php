<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Models\UserAclPackage;
use App\Http\Controllers\Controller;
use App\Models\UserAclPackageResource;

class pkgresourceController extends Controller
{

    // protected $name = 'user_acl_package_resources';
    // resource_key must be uniqque

    public function index()
    {
        $packages = UserAclPackageResource::latest()->get();
        return view('admin.packageResources.index', compact('packages'));
    }
    public function edit($id)
    {
        $resources = UserAclPackageResource::find($id);
        return view('admin.packageResources.edit', compact('resources'));
    }
    public function update(Request $request, $id)
    {
        // dd($request);
        // Find the UserAclPackage by ID
        $package = UserAclPackageResource::find($id);
        $validatedData = $request->validate([
            'resource_key' => 'required|max:255',
            'resource_value' => 'required',
            'allow_count' => 'required|numeric',

        ]);
        $package->update($validatedData);


        return redirect()->route('admin.pkgresource.index');
    }

    public function store(Request $request)
    {

        // resource_key must be uniqid
        ///validation here

        UserAclPackageResource::create(array_merge($request->except(['user_acl_package_resources_ids_list', 'addNew']), ['user_acl_package_resources_ids_list' => json_encode($request->user_acl_package_resources_ids_list)]));

        return redirect()->back()->with('success', 'Package added successfully');
    }

    public function destroy($id)
    {

        $package = UserAclPackageResource::find($id);
        $package->delete();
        return redirect()->route('admin.pkgresource.index')->with('success','deleted successfully');
    }


    public function create(Request $request)
    {

        return view('admin.packageResources.create');
    }
}
