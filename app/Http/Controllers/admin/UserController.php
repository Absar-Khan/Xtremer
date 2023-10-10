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
        $this->role = $request->input('q','Locum');
        $this->profession = $request->input('c',null);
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

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'login' => 'required',
            'lastname' => 'required',
            'firstname' => 'required',
        ]);
    
        $user = User::find($id);
        if ($user) {
            $user->update($validatedData);
            return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
        } else {
            abort(500);
        }
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
        } else {
            abort(404);
        }
    }


    public function create()
    {
       return view('admin.users.create');
    }

    public function store(Request $request){
        // $rules = [
        //     'email' => 'required|email|users:unique',
        //     'login' => 'required|string|users:unique',
        //     'password' => 'required|string|min:8|confirmed',
        //     'lastname' => 'required|string',
        //     'firstname' => 'required|string',
        //     'active' => 'required|boolean',
        //     'user_acl_role_id' => 'required|numeric',
        //     'user_acl_profession_id' => 'nullable|numeric',
        //     'user_acl_package_id' => 'nullable|numeric',
        // ];
    
        // Validate the incoming request data
        // $validatedData = $request->validate($rules);
       $user=User::create($request->all());
        if($user){
            if($request->submit=="save"){
                return redirect()->back()->with("success","added successfully");
            }else if($request->submit=="Save & add new"){
                return redirect()->route('admin.users.create')->with("success","added successfully");

            }
            return redirect()->route('admin.users.index');
        }

        abort(500);
    }
    

    

}
