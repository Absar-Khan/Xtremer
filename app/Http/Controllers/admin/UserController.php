<?php

namespace App\Http\Controllers\admin;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BlockUsersExport;
use App\Exports\LeaverUsersExport;
use App\Exports\LastLoginUsersExport;
use App\Exports\LocumPrivateJobs;
use App\Exports\NewUserExport;
use App\Exports\EmployerJobReportExport;
use App\Exports\getLocumReportExport;
use App\Exports\LocumPrivateJobReport;
use App\Exports\LocumPrivateJobsExport;
use App\Models\User;
use App\Models\Leavers;
use Illuminate\Http\Request;
use App\Models\UserAclPackage;
use App\Models\UserAclProfession;
use App\Http\Controllers\Controller;
use App\Models\BlockUser;
use App\Models\FreelancerPrivateJob;
use App\Models\JobAction;
use App\Models\JobPost;
use App\Models\LastLoginUser;
use App\Models\UserAclRole;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{

    public $role, $profession, $professionslist;

    public function __construct(Request $request)
    {
        $this->role = $request->input('q', 'Locum');
        $this->profession = $request->input('c', null);
        $this->professionslist = UserAclProfession::where('is_active', 0)->get();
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
        $users = $usersQuery->paginate(15);
        $professions = UserAclProfession::where('is_active', '1')->get();

        return view('admin.users.index', compact('users', 'professions'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        $packages = UserAclPackage::latest()->get();
        $roles = UserAclRole::get();
        $professionslist = UserAclProfession::get();


        return view('admin.users.edit', compact('user', 'packages', 'roles', 'professionslist'));
    }

    public function update(Request $request, $id)
    {
        // $validatedData = $request->validate([
        //     'email' => 'required|email',
        //     'login' => 'required',
        //     'lastname' => 'required',
        //     'firstname' => 'required',
        // ]);
        $block_user = BlockUser::orwhere('freelancer_id', $id)->orwhere('employer_id', $id)->first();
        $model_user = User::find($id);
        if ($model_user->user_acl_role_id == 2 && ($request->active == 1 || $request->active == 0)) {
            $delte_block = $model_user->is_freelancer;
            if ($delte_block != null) {
                $delte_block->delete();
            }
        } else if ($model_user->user_acl_role_id == 3 && ($request->active == 1 || $request->active == 0)) {
            $delte_block = $model_user->is_employer;
            if ($delte_block != null) {
                $delte_block->delete();
            }
        } else if ($request->active == 2 && $model_user->user_acl_role_id == 2 && $block_user == null) {
            $new_user = new BlockUser();
            $new_user->freelancer_id = $model_user->id;
            $new_user->save();
        } else if ($request->active == 2 && $model_user->user_acl_role_id == 3 && $block_user == null) {
            $new_user = new BlockUser();
            $new_user->employer_id = $model_user->id;
            $new_user->save();
        }
        $user = User::find($id);
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->email = $request->email;
        $user->login = $request->login;
        $user->password = $request->password;
        $user->active = $request->active;
        $user->update();

        if ($user) {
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

    public function store(Request $request)
    {
        $rules = [
            'email' => 'required|email',
            'login' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
            'lastname' => 'required|string',
            'firstname' => 'required|string',
            'active' => 'required|in:1,2,3',
            'user_acl_role_id' => 'required|numeric',
            'user_acl_profession_id' => 'nullable|numeric',
            'user_acl_package_id' => 'nullable|required|numeric',

        ];


        $validatedData = $request->validate($rules);
        $user = User::create($validatedData);
        if ($request->active == 2 && $request->user_acl_role_id == 2) {
            $block_user = new BlockUser();
            $block_user->freelancer_id = $user->id;
            $block_user->save();
        } else if ($request->active == 2 && $request->user_acl_role_id == 3) {
            $block_user = new BlockUser();
            $block_user->employer_id = $user->id;
            $block_user->save();
        }
        if ($user) {
            if ($request->submit == "save") {
                return redirect()->back()->with("success", "added successfully");
            } else if ($request->submit == "Save & add new") {
                return redirect()->route('admin.users.create')->with("success", "added successfully");
            }
            return redirect()->route('admin.users.index');
        }

        abort(500);
    }


    public function getBlockUsers(Request $request)
    {

        $arr_ids = [];
        if ($request->startdate && $request->enddate) {
            $BlockUsers = [];
            $Users = User::all()->toArray();
            foreach ($Users as $key => $user) {
                if ($user['user_acl_role_id'] == 2 && $user['active'] == 2) {
                    $filterdate = $user['updated_at'];
                    $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                    if ($getResponse == TRUE) {
                        $BlockUsers[$key] = $user;
                        $arr_ids[] = $user['id'];
                    }
                } else if ($user['user_acl_role_id'] == 3 && $user['active'] == 2) {
                    $filterdate = $user['updated_at'];
                    $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                    if ($getResponse == TRUE) {
                        $BlockUsers[$key] = $user;
                        $arr_ids[] = $user['id'];
                    }
                }
            }

            $html = view('admin.reports.block-partial', compact('BlockUsers', 'arr_ids'))->render();
            return response()->json([
                'html' => $html,
            ], 200);
        }

        $BlockUsers = [];
        $Users = User::all()->toArray();
        foreach ($Users as $key => $user) {
            if ($user['user_acl_role_id'] == 2 && $user['active'] == 2) {
                $BlockUsers[$key] = $user;
                $arr_ids[] = $user['id'];
            } else if ($user['user_acl_role_id'] == 3 && $user['active'] == 2) {
                $BlockUsers[$key] = $user;
                $arr_ids[] = $user['id'];
            }
        }
        return view('admin.reports.block-users', compact('BlockUsers', 'arr_ids'));
    }
    public function getNewUsers(Request $request)
    {
        $users = User::paginate(10)->slice(1);
        $arr_ids = [];

        if ($request->startdate && $request->enddate) {
            foreach ($users as $key => $value) {
                $filterdate = $value->created_at;
                $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                if ($getResponse == TRUE) {
                    $arr_ids[] = $value->id;
                }
            }
            $html = view('admin.reports.new-user-partial', compact('users', 'arr_ids'))->render();
            return response()->json([
                'html' => $html,
            ], 200);
        }

        if ($users != null) {
            foreach ($users as $key => $value) {
                $arr_ids[] = $value->id;
            }
        }


        return view('admin.reports.new-users-reports', compact('users', 'arr_ids'));
    }
    public function getLeaverUsers(Request $request)
    {
        $users = User::where('active', 5)->get();
        // $users = Leavers::all();
        $arr_ids = [];
        if ($request->startdate && $request->enddate) {
            if ($users != null) {
                foreach ($users as $keys => $value) {
                    $filterdate = $value->updated_at;
                    $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                    if ($getResponse == TRUE) {
                        $arr_ids[] = $value->id;
                    }
                }
            }
            $html = view('admin.reports.leaver-user-partials', compact('users', 'arr_ids'))->render();
            return response()->json([
                'html' => $html,
            ], 200);
        }

        if ($users != null) {
            foreach ($users as $key => $value) {
                $arr_ids[] = $value->id;
            }
        }
        return view('admin.reports.leave-user', compact('users', 'arr_ids'));
    }

    public function getLastLogin(Request $request)
    {
        $perPage = 20;
        $usersQuery = User::query();

        if ($request->startdate && $request->enddate) {
            $usersQuery->whereHas('GetLastloginUsers', function ($query) use ($request) {
                $query->whereBetween('login_time', [$request->startdate, $request->enddate]);
            });
        }

        $users = $usersQuery->get();

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $users->slice(($currentPage - 1) * $perPage, $perPage)->all();

        $users = new LengthAwarePaginator($currentItems, count($users), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);

        $arr_ids = $users->pluck('id')->toArray();

        if ($request->ajax()) {
            $html = view('admin.reports.last-login-partial', compact('users', 'arr_ids'))->render();
            return response()->json([
                'html' => $html,
                'pagination' => $users->links()->toHtml(),
            ], 200);
        }

        return view('admin.reports.last-login', compact('users', 'arr_ids'));
    }


    public function getEmployerJobReport(Request $request)
    {
        $users = User::where('user_acl_role_id', 3)->where('active', 1)->get();
        // dd($users);
        $first_arr = [];
        $arr_ids = [];

        // Filter Data according to the Start and End Dates
        if ($request->startdate && $request->enddate) {
            if ($users != null) {
                foreach ($users as $key => $value) {

                    $filterdate = $value->created_at;
                    $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                    if ($getResponse == TRUE) {

                        $arr_ids[] = $value->id;
                        $job_accept = 0;
                        $job_completed = 0;
                        $JOB_STATUS_CANCELED = 0;
                        $invitation = 0;
                        $accept_job_iterator = $value->getJobPosts;
                        $job_counting = count($value->getJobPosts);

                        if ($accept_job_iterator != null && $job_counting != null) {
                            foreach ($accept_job_iterator as $keys => $values) {
                                $filterdate = $values->created_at;
                                $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                                $arr_ids[] = $value->id;
                                if ($values->getPrivateInviteUser != null) {
                                    if ($values->getPrivateInviteUser->invited_user_type == 'private_user') {
                                        $invitation = $invitation + 1;
                                    }
                                }
                                if ($values->getJobStatus) {
                                    if ($values->getJobStatus->action == 3) {
                                        $job_accept = $job_accept + 1;
                                    } else if ($values->job_status == 5) {
                                        $job_completed = $job_completed + 1;
                                    }
                                }
                            }
                            $job_success_rate = round(($job_accept / $job_counting) * 100, 2);
                            // dd($job_success_rate);
                            $job_cancel_rate = round(count($value->getJobCancelRate) * 100 / $job_counting);
                            $first_arr[$value->id] = [
                                'user_id' => $value->id,
                                'accept_job' => $job_accept,
                                'job_completed' => $job_completed,
                                'job_cancel' => $JOB_STATUS_CANCELED,
                                'job_suucess_rate' => $job_success_rate,
                                'job_cancel_rate' => $job_cancel_rate,
                                'job_listing' => $job_counting,
                                'invitation' => $invitation
                            ];
                        } else {
                            $first_arr[$value->id] = [
                                'user_id' => $value->id,
                                'accept_job' => 0,
                                'job_completed' => 0,
                                'job_cancel' => 0,
                                'job_suucess_rate' => 0,
                                'job_cancel_rate' => 0,
                                'job_listing' => 0,
                                'invitation' => 0
                            ];
                        }
                    }
                }
            }
            $html = view('admin.reports.employerJobReportPartials', compact('users', 'first_arr', 'arr_ids'))->render();
            return response()->json([
                'html' => $html,
            ], 200);
        }

        if ($users != null) {
            foreach ($users as $key => $value) {
                $arr_ids[] = $value->id;
                $job_accept = 0;
                $job_completed = 0;
                $JOB_STATUS_CANCELED = 0;
                $invitation = 0;
                $accept_job_iterator = $value->getJobPosts;
                $job_counting = count($value->getJobPosts);

                if ($accept_job_iterator != null && $job_counting != null) {
                    foreach ($accept_job_iterator as $keys => $values) {
                        if ($values->getPrivateInviteUser != null) {
                            if ($values->getPrivateInviteUser->invited_user_type == 'private_user') {
                                $invitation = $invitation + 1;
                            }
                        }
                        if ($values->getJobStatus) {
                            if ($values->getJobStatus->action == 3) {
                                $job_accept = $job_accept + 1;
                            } else if ($values->job_status == 5) {
                                $job_completed = $job_completed + 1;
                            }
                        }
                    }
                    // dd($job_accept);
                    $job_success_rate = round($job_accept * 100 / $job_counting, 2);
                    $job_cancel_rate = round(count($value->getJobCancelRate) * 100 / $job_counting);
                    $first_arr[$value->id] = [
                        'user_id' => $value->id,
                        'accept_job' => $job_accept,
                        'job_completed' => $job_completed,
                        'job_cancel' => $JOB_STATUS_CANCELED,
                        'job_suucess_rate' => $job_success_rate,
                        'job_cancel_rate' => $job_cancel_rate,
                        'job_listing' => $job_counting,
                        'invitation' => $invitation
                    ];
                } else {
                    $first_arr[$value->id] = [
                        'user_id' => $value->id,
                        'accept_job' => 0,
                        'job_completed' => 0,
                        'job_cancel' => 0,
                        'job_suucess_rate' => 0,
                        'job_cancel_rate' => 0,
                        'job_listing' => 0,
                        'invitation' => 0
                    ];
                }
            }
        }
        return view('admin.reports.getEmployerJobReport', compact('users', 'first_arr', 'arr_ids'));
    }
    public function getLocumReport(Request $request)
    {
        $users = User::where('user_acl_role_id', 2)->where('active', 1)->get();
        $data_arr = [];
        $arr_ids = [];

        if ($request->startdate && $request->enddate) {
            if ($users != null) {
                foreach ($users as $key => $value) {
                    $filterdate = $value->created_at;
                    $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                    if ($getResponse == TRUE) {
                        $arr_ids[] = $value->id;
                        $jobs_accept = 0;
                        $jobs_complete = 0;
                        $jobs_freeze = 0;
                        $job_freeze_accept = 0;
                        $private_job_added = count($value->private_jobs);
                        foreach ($value->getlocumjobs as $keys => $values) {
                            if ($values->action == 3) {
                                $jobs_accept = $jobs_accept + 1;
                            }
                            if ($values->action == 4) {
                                $jobs_complete = $jobs_complete + 1;
                            }
                            if ($values->freeze_notification_count > 0) {
                                $jobs_freeze = $jobs_freeze + 1;
                            }
                            if ($values->freeze_notification_count > 0 && $values->action == 3) {
                                $job_freeze_accept = $job_freeze_accept + 1;
                            }
                        }
                        if ($jobs_accept > 0) {
                            $success_rate = round($jobs_complete * 100 / $jobs_accept);
                            $cancel_rate = round(count($value->getJobCancelRate) * 100 / count($value->getlocumjobs));
                        } else {
                            $success_rate = 0;
                            $cancel_rate = 0;
                        }
                        if ($jobs_freeze > 0) {
                            $jobs_frozen_success_rate = round($job_freeze_accept * 100 / $jobs_freeze);
                        } else {
                            $jobs_frozen_success_rate = 0;
                        }
                        $data_arr[$value->id] = [
                            'user_id' => $value->id,
                            'jobs_applied' => count($value->getlocumjobs),
                            'jobs_accept' => $jobs_accept,
                            'jobs_complete' => $jobs_complete,
                            'success_rate' => $success_rate,
                            'cancel_rate' => $cancel_rate,
                            'jobs_freeze' => $jobs_freeze,
                            'job_freeze_accept' => $job_freeze_accept,
                            'jobs_frozen_success_rate' => $jobs_frozen_success_rate,
                            'private_job_added' => $private_job_added,
                        ];
                    }
                }
            }
            $html = view('admin.reports.getLocumReportPartials', compact('users', 'data_arr', 'arr_ids'))->render();
            return response()->json([
                'html' => $html,
            ], 200);
        }

        if ($users != null) {
            $arr_ids = [];
            foreach ($users as $key => $value) {
                $arr_ids[] = $value->id;
                $jobs_accept = 0;
                $jobs_complete = 0;
                $jobs_freeze = 0;
                $job_freeze_accept = 0;
                $private_job_added = count($value->private_jobs);
                foreach ($value->getlocumjobs as $keys => $values) {
                    if ($values->action == 3) {
                        $jobs_accept = $jobs_accept + 1;
                    }
                    if ($values->action == 4) {
                        $jobs_complete = $jobs_complete + 1;
                    }
                    if ($values->freeze_notification_count > 0) {
                        $jobs_freeze = $jobs_freeze + 1;
                    }
                    if ($values->freeze_notification_count > 0 && $values->action == 3) {
                        $job_freeze_accept = $job_freeze_accept + 1;
                    }
                }
                if ($jobs_accept > 0) {
                    $success_rate = round($jobs_complete * 100 / $jobs_accept);
                    $cancel_rate = round(count($value->getJobCancelRate) * 100 / count($value->getlocumjobs));
                } else {
                    $success_rate = 0;
                    $cancel_rate = 0;
                }
                if ($jobs_freeze > 0) {
                    $jobs_frozen_success_rate = round($job_freeze_accept * 100 / $jobs_freeze);
                } else {
                    $jobs_frozen_success_rate = 0;
                }
                $data_arr[$value->id] = [
                    'user_id' => $value->id,
                    'jobs_applied' => count($value->getlocumjobs),
                    'jobs_accept' => $jobs_accept,
                    'jobs_complete' => $jobs_complete,
                    'success_rate' => $success_rate,
                    'cancel_rate' => $cancel_rate,
                    'jobs_freeze' => $jobs_freeze,
                    'job_freeze_accept' => $job_freeze_accept,
                    'jobs_frozen_success_rate' => $jobs_frozen_success_rate,
                    'private_job_added' => $private_job_added,
                ];
            }
        }
        return view('admin.reports.getLocumJobReport', compact('users', 'data_arr', 'arr_ids'));
    }
    public function privatelocumReport(Request $request)
    {
        $users = User::where('user_acl_role_id', 3)->get();
        $arr_ids = [];

        if ($request->startdate && $request->enddate) {
            if ($users != null) {
                foreach ($users as $key => $value) {
                    if (count($value->PrivateUser) > 0) {
                        foreach ($value->PrivateUser as $keys => $values) {
                            $filterdate = $values->created_at;
                            $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                            if ($getResponse == TRUE) {
                                $arr_ids[] = $values->id;
                            }
                        }
                    }
                }
            }
            $html = view('admin.reports.getPrivateLocumsPartials', compact('users', 'arr_ids'))->render();
            return response()->json([
                'html' => $html,
            ], 200);
        }

        if ($users != null) {
            foreach ($users as $key => $value) {
                if (count($value->PrivateUser) > 0) {
                    foreach ($value->PrivateUser as $keys => $values) {
                        $arr_ids[] = $values->id;
                    }
                }
            }
        }
        return view('admin.reports.getPrivateLocums', compact('users', 'arr_ids'));
    }

    // Function To check the Start and End Dates of User Provided Dates
    public function isDateinRange($startdate, $enddate, $filterdate)
    {
        $startdate = Carbon::parse($startdate);
        $enddate = Carbon::parse($enddate);
        $filterdate = Carbon::parse($filterdate);

        return $filterdate->between($startdate, $enddate);
    }

    public function getLocumPraivateJobs(Request $request)
    {
        $users = User::where('user_acl_role_id', 2)->get();
        $arr_ids = [];
        // Filter Data according to the Start and End Dates
        if ($request->startdate && $request->enddate) {
            foreach ($users as $key => $value) {
                if (count($value->private_jobs) > 0) {
                    foreach ($value->private_jobs as $keys => $values) {
                        $filterdate = $values->job_date;
                        $getResponse = $this->isDateinRange($request->startdate, $request->enddate, $filterdate);
                        if ($getResponse == TRUE) {
                            $arr_ids[] = $values->id;
                        }
                    }
                }
            }

            $html = view('admin.reports.render_locam_private_jobs', compact('users', 'arr_ids'))->render();
            return response()->json([
                'html' => $html,
            ], 200);
        } else {
            foreach ($users as $key => $value) {
                if (count($value->private_jobs) > 0) {
                    foreach ($value->private_jobs as $keys => $values) {
                        $arr_ids[] = $values->id;
                    }
                }
            }
        }

        return view('admin.reports.getLocumPraivateJobs', compact('users', 'arr_ids'));
    }

    public function getBlockUsersExport(Request $request)
    {
        return Excel::download(new BlockUsersExport(json_decode($request->data, true)), 'BlockUsers.csv');
        ;
    }
    public function getNewUsersExport(Request $request)
    {
        return Excel::download(new NewUserExport(json_decode($request->data, true)), 'NewUsers.csv');
    }
    public function getLeaverUsersExport(Request $request)
    {
        return Excel::download(new LeaverUsersExport(json_decode($request->data, true)), 'LeaveUsers.csv');
    }
    public function getLastLoginUsersExport(Request $request)
    {
        // dd($request -> all(), json_decode($request -> data , true));
        return Excel::download(new LastLoginUsersExport(json_decode($request->data, true)), 'LastLoginUsers.csv');
    }
    public function getEmployerJobReportExport(Request $request)
    {
        return Excel::download(new EmployerJobReportExport(json_decode($request->data, true)), 'EmployerJobReport.csv');
    }
    public function getLocumReportExport(Request $request)
    {
        return Excel::download(new getLocumReportExport(json_decode($request->data, true)), 'LocumJobReport.csv');
    }
    public function privatelocumReportExport(Request $request)
    {
        return Excel::download(new LocumPrivateJobReport(json_decode($request->data, true)), 'LocumPrivateJobReport.csv');
    }
    public function getLocumPraivateJobsExport(Request $request)
    {
        return Excel::download(new LocumPrivateJobsExport(json_decode($request->data, true)), 'LocumPrivateJobs.csv');
    }
    public function BlogPost()
    {
        return view('admin.blog.test');
    }
    public function singleEmployerJobReport($id)
    {
        $jobs = JobPost::where('employer_id', $id)->get();
        return view('admin.reports.singleEmployerJobReport', compact('jobs'));
    }

    public function singleLocumJobReport($id)
    {
        $jobs = JobAction::where('freelancer_id', $id)->get();
        $freelancerJobs = FreelancerPrivateJob::where('freelancer_id', $id)->get();
        return view('admin.reports.singleLocumJobReport', compact('jobs','freelancerJobs'));
    }
}
