<?php

namespace App\Http\Controllers\admin;

use App\Models\UserQuestion;
use Illuminate\Http\Request;
use App\Models\UserAclProfession;
use App\Http\Controllers\Controller;
use Database\Seeders\UserQuestionSeeder;

class questionController extends Controller
{
    public $role,$profession,$professionslist;

    public function __construct(Request $request)
    {
        $this->role = $request->input('q','Locum');
        $this->profession = $request->input('c',null);
        $this->professionslist=UserAclProfession::where('is_active',0)->get();
    }
    // public function index()
    // {

    //   $UserQuestion=UserQuestion::latest()->get();
    //    return view('admin.questions.index',compact('UserQuestion'));

    // }


    public function index()
{
    // $userQuestionsQuery = UserQuestion::query();
    $UserQuestion=UserQuestion::latest()->get();

   $data=UserQuestion::all();
   $role=$this->role;



    // Paginate the results
    // $userQuestions = $userQuestionsQuery->paginate(10); // Adjust the number of items per page as needed

    return view('admin.questions.index', compact('UserQuestion','data','role'));
}




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $get_category = UserAclProfession::where('is_active', 1)->get();

        return view('admin.questions.create', compact('get_category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        if($request -> type == 1){

            $newquestion = new UserQuestion;
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values = '[""]';
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = null;
            $newquestion -> range_type_condition = null;

            $newquestion -> save();
        }
        else if($request -> type == 2 || $request -> type == 3){
            $arr_value = [];
            foreach ($request->values as $key => $value) {
                if ($value != null) {
                    array_push($arr_value, $value);
                }
            }
            $arr_value = json_encode($arr_value);
            $newquestion = new UserQuestion;
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values =  $arr_value;
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = null;
            $newquestion -> range_type_condition = null;
            $newquestion -> save();
        }
        else if($request -> type == 4){
            $arr_value = [];
            foreach ($request->values as $key => $value) {
                if ($value != null) {
                    array_push($arr_value, $value);
                }
            }
            $arr_value = json_encode($arr_value);
            $newquestion = new UserQuestion;
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values =  $arr_value;
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = $request -> range_type_unit;
            $newquestion -> range_type_condition = $request -> range_type_condition;
            $newquestion -> save();
            
        }
        else if($request -> type == 5){
            $arr_value = [];
            foreach ($request->values as $key => $value) {
                if($key >= 8){
                    if ($value != null) {
                        array_push($arr_value, $value);
                    }
                }
            }
            $arr_value = json_encode($arr_value);
            $newquestion = new UserQuestion;
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values =  $arr_value;
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = $request -> range_type_unit;
            $newquestion -> range_type_condition = $request -> range_type_condition;
            $newquestion -> save();
        }
        else if($request -> type == 6){
            
            $newquestion = new UserQuestion;
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values = '["Yes","No"]';
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = null;
            $newquestion -> range_type_condition = null;

            $newquestion -> save();
        }
            
        if($request -> submit == 'Save' ){
            return redirect()->route('viewQuestionindex')->with("Success", "Question have been Added.");
        }
        else if($request -> submit == 'Save & add new'){
            return redirect()->route('admin.question.create')->with("Sucess","Question have been Added.");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit(int $id)
{
    $data = UserQuestion::findOrFail($id);
    $userAclProfessions = UserAclProfession::where('is_active','1')->get();

    return view('admin.questions.edit', compact('data', 'userAclProfessions'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $newquestion = UserQuestion::where('id', $id)->first();

        if($request -> type == 1){

            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values = '[""]';
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = null;
            $newquestion -> range_type_condition = null;

            $newquestion -> save();
        }
        else if($request -> type == 2 || $request -> type == 3){
            $arr_value = [];
            foreach ($request->values as $key => $value) {
                if ($value != null) {
                    array_push($arr_value, $value);
                }
            }
            $arr_value = json_encode($arr_value);
            $newquestion = new UserQuestion;
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values =  $arr_value;
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = null;
            $newquestion -> range_type_condition = null;
            $newquestion -> save();
        }
        else if($request -> type == 4){
            $arr_value = [];
            foreach ($request->values as $key => $value) {
                if ($value != null) {
                    array_push($arr_value, $value);
                }
            }
            $arr_value = json_encode($arr_value);
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values =  $arr_value;
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = $request -> range_type_unit;
            $newquestion -> range_type_condition = $request -> range_type_condition;
            $newquestion -> save();
            
        }
        else if($request -> type == 5){
            $arr_value = [];
            foreach ($request->values as $key => $value) {
                if($key >= 8){
                    if ($value != null) {
                        array_push($arr_value, $value);
                    }
                }
            }
            $arr_value = json_encode($arr_value);
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values =  $arr_value;
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = $request -> range_type_unit;
            $newquestion -> range_type_condition = $request -> range_type_condition;
            $newquestion -> save();
        }
        else if($request -> type == 6){
            
            $newquestion -> user_acl_profession_id = $request -> category;
            $newquestion -> employer_question = $request -> employer_question;
            $newquestion -> freelancer_question = $request -> freelancer_question;
            $newquestion -> type = $request -> type;
            $newquestion -> values = '["Yes","No"]';
            $newquestion -> sort_order = $request -> sort_order;
            $newquestion -> is_required = $request -> is_required;
            $newquestion -> is_active = $request -> is_activated;
            $newquestion -> range_type_unit = null;
            $newquestion -> range_type_condition = null;

            $newquestion -> save();
        }
            
        if($request -> submit == 'Save' ){
            return redirect()->route('viewQuestionindex')->with("Success", "Question have been Added.");
        }
        else if($request -> submit == 'Save & add new'){
            return redirect()->route('admin.question.create')->with("Success","Question have been Added.");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        UserQuestion::where('id', $id)->delete();
        return  redirect()->back()->with("Success", "Successfully Deleted");
    }
}
