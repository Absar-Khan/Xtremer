<?php

namespace App\Http\Controllers\admin;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\FinanceIncome;
use App\Models\FinanceTaxRecord;
use App\Models\FinanceNiTaxRecord;
use App\Models\UserAclProfession;
use App\Http\Controllers\Controller;

class FinanceController extends Controller
{

    public $year, $profession, $professionslist;

    public function __construct(Request $request)
    {

        $this->year = $request->input('y', 2023);
        $this->profession = $request->input('c', null);
        $this->professionslist = UserAclProfession::where('is_active', 0)->get();
    }








    //     public function index(){
    // Assuming you have a User model, you can use a query to filter users.
    // $usersQuery = User::query();


    public function index()
    {
        // Get the current year
        $year = date('Y');

        // Get the profession category ID (you may get it from the request, for example)
        $catId = 3; // Set to your desired category ID

        // Retrieve users who meet the financial income criteria
        $filteredUsers = User::where('user_acl_role_id', User::USER_ROLE_LOCUM) // Assuming 2 is the role for freelancers
            ->where('active', 1)
            ->with(['financeIncomes' => function ($query) use ($year) {
                $query->whereYear('job_date', $year);
            }])
            ->get();

        // Filter users based on the category and financial income criteria
        $filteredUsers = $filteredUsers->filter(function ($user) use ($catId) {
            return $user->user_acl_profession_id == $catId && !$user->financeIncomes->isEmpty();
        });

        return view('admin.finance.index', ['filteredUsers' => $filteredUsers]);
    }





    // public function index()
    // {
    //     ///  freelancer list first
    //     $year = $this->year;
    //     $freelancer = User::where(['user_acl_role_id' => 2, 'active' => 1])->latest()->get();
    //     $year = date('Y');
    //     $currentMonth = date('n');
    //     $startMonth = 4; // Adjust this as needed

    //     $userModel = new User(); // Instantiate the User model
    //     return  $users = $userModel->getUsersWithFinancialCriteria($year, $currentMonth, $startMonth);

    //     // Now, the $users collection contains users who meet the financial income criteria

    //     return view('admin.dashboard', ['users' => $users]);
    //     // SELECT freelancer_id
    //     // FROM finance_incomes
    //     // WHERE
    //     //   (
    //     //     YEAR(job_date) = :year
    //     //     AND freelancer_id = :uid
    //     //   )
    //     //   OR (
    //     //     (
    //     //       YEAR(job_date) = :year
    //     //       OR YEAR(job_date) = :nextYear
    //     //     )
    //     //     AND freelancer_id = :uid
    //     //     AND :currentMonth >= :startMonth
    //     //   )
    //     //   OR (
    //     //     (
    //     //       YEAR(job_date) = :year
    //     //       OR YEAR(job_date) = :prevYear
    //     //     )
    //     //     AND freelancer_id = :uid
    //     //     AND :currentMonth < :startMonth
    //     //   )
    //     //   OR (
    //     //     YEAR(job_date) = :year
    //     //   )
    //     // GROUP BY freelancer_id;



    //     // Assuming you have a User model, you can use a query to filter users.
    //     // $usersQuery = User::query();

    //     // if ($this->role) {
    //     //     $usersQuery->whereHas('role', function ($query) {
    //     //         $query->where('name', $this->role);
    //     //     });
    //     // }

    //     // if ($this->profession) {
    //     //     $usersQuery->where('user_acl_profession_id', $this->profession);
    //     // }

    //     // // Paginate the results
    //     // $users = $usersQuery->paginate(1);

    //     return view('admin.finance.index');
    // }

    // // Paginate the results
    // $users = $usersQuery->paginate(1);

    //         return view('admin.finance.index');
    //     }

    public function listSupplier()
    {
        $suppliers = Supplier::all();
        return view('admin.finance.allSuppliers', compact('suppliers'));
    }

    public function record()
    {
        return view('admin.finance.record');
    }

    public function profitAndLoss(){
        return view('admin.finance.profitloss');
    }
    public function balanceSheet(){
        return view('admin.finance.balancesheet');
    }
    public function transactions(){
        return view('admin.finance.alltransactions');
    }
    public function supplierList(){
        return view('admin.finance.supplierlist');
    }
    public function taxList(){
        //
        $financetaxrecord = FinanceTaxRecord::all();
        return view('admin.taxSetting.index',compact('financetaxrecord'));
    }
    public function taxdelete($id){
        //
        $financetaxrecord = FinanceTaxRecord::find($id)->delete();
        return redirect()->back();
    }
    public function taxCreate(){
        return view('admin.taxSetting.create');
    }
    public function taxEdit($id){
        return view('admin.taxSetting.edit');
    }
    public function niTaxList(){
        //dalta
        $niTaxSetting = FinanceNiTaxRecord::all();
        return view('admin.niTaxSetting.index',compact('niTaxSetting'));
    }
    public function niTaxCreate(){
        return view('admin.niTaxSetting.create');
    }
    public function niTaxEdit($id){
        return view('admin.niTaxSetting.edit');
    }
    public function nitaxdelete($id){
        $financetaxrecord = FinanceNiTaxRecord::find($id)->delete();
        return redirect()->back();
    }
}