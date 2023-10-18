<?php

namespace App\Http\Controllers\admin;

use Carbon\Carbon;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\UserAclProfession;
use App\Http\Controllers\Controller;

class FinanceController extends Controller
{

    public $year,$profession,$professionslist;

    public function __construct(Request $request)
    {

        $this->year = $request->input('y',2023);
        $this->profession = $request->input('c',null);
        $this->professionslist=UserAclProfession::where('is_active',0)->get();
    }





    public function index(){
        // Assuming you have a User model, you can use a query to filter users.
        // $usersQuery = User::query();

        // if ($this->role) {
        //     $usersQuery->whereHas('role', function ($query) {
        //         $query->where('name', $this->role);
        //     });
        // }

        // if ($this->profession) {
        //     $usersQuery->where('user_acl_profession_id', $this->profession);
        // }

        // // Paginate the results
        // $users = $usersQuery->paginate(1);

        return view('admin.finance.index');
    }

    public function listSupplier()
    {
        $suppliers=Supplier::all();
        return view('admin.finance.allSuppliers',compact('suppliers'));
    }
}
