<?php

namespace App\Http\Controllers\admin;
use Illuminate\Support\Facades\Validator;


use App\Http\Controllers\Controller;
use App\Models\UserAclPackage;
use App\Models\UserAclPackageResource;
use Illuminate\Http\Request;

class PackageController extends Controller
{

//  ### table name ------- user_acl_packages
    public function index()
    {
        $packages = UserAclPackage::latest()->get();
        return view('admin.package.index', compact('packages'));
    }
    public function edit($id)
    {
        $package = UserAclPackage::find($id);
        $resources = UserAclPackageResource::all();
        return view('admin.package.edit', compact('resources', 'package'));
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
            'user_acl_package_resources_ids_list' => json_encode($validatedData['user_acl_package_resources_ids_list']),

        ]);


        return redirect()->route('admin.package.index');
    }

    public function store(Request $request)
    {

 $rules = [
    'name' => 'required|string|max:255',
    'price' => 'required|numeric',
    'description' => 'required|string',
];

// Custom validation error messages
$messages = [
    'name.required' => 'The name field is required.',
    'price.required' => 'The price field is required.',
    'description.required' => 'The description field is required.',
];

$validator = Validator::make($request->all(), $rules, $messages);

if ($validator->fails()) {
    return redirect()
        ->back()
        ->withErrors($validator)
        ->withInput();
}



        UserAclPackage::create(array_merge($request->except(['user_acl_package_resources_ids_list', 'addNew']), ['user_acl_package_resources_ids_list' => json_encode($request->user_acl_package_resources_ids_list)]));

        return redirect()->back()->with('success', 'Package added successfully');
    }

    public function destroy($id)
    {

        $package = UserAclPackage::find($id);
        $package->delete();
        return redirect()->route('admin.package.index');
    }
    public function  packageDestroy($id)
    {

        $package = UserAclPackage::find($id);
        $package->delete();
        return redirect()->route('admin.package.index');
    }


    public function create(Request $request)
    {
        $resources = UserAclPackageResource::all();

        return view('admin.package.create', compact('resources'));
    }
}
