<?php

namespace App\Http\Controllers\admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UserAclPackage;
use App\Models\UserAclProfession;
use App\Http\Controllers\Controller;
use App\Models\UserAclRole;

class UserController extends Controller
{

    public $role,$profession,$professionslist;

    public function __construct(Request $request)
    {
        $this->role = $request->input('q');
        $this->profession = $request->input('c');
        $this->professionslist=UserAclProfession::where('is_active',0)->get();
    }

    public function index()
    {
        // Assuming you have a User model, you can use a query to filter users.
        $usersQuery = User::query();

        if ($this->role) {
            $usersQuery->whereHas('role', function ($query) {
                $query->where('name', $this->role);
            });
        }

        if ($this->profession) {
            $usersQuery->where('user_acl_profession_id', $this->profession);
        }

        // Paginate the results
        $users = $usersQuery->paginate(1); 

        return view('admin.users.index', compact('users'));
    }

    public function edit($id){
        $user=User::find($id);
        $packages=UserAclPackage::latest()->get();
        $roles=UserAclRole::get();
        $professionslist=UserAclProfession::get();


        return view('admin.users.edit',compact('user','packages','roles','professionslist'));
    }

    public function update(Request $request,$id){
        dd($request->all());
    }
}
