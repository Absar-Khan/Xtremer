<?php

namespace App\Http\Controllers\admin;

use App\Models\UserQuestion;
use Illuminate\Http\Request;
use App\Models\UserAclProfession;
use App\Http\Controllers\Controller;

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
        //
        return view('admin.questions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    $userAclProfessions = UserAclProfession::all(); // Fetch the professions

    return view('admin.questions.edit', compact('data', 'userAclProfessions'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
