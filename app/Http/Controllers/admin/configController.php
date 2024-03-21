<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Mail\SendNewsLetterEmail;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendNewsLetterEmail as sendMail;
use App\Jobs\SendMailJobManager as sendMailManager;
use App\Mail\SendEmailManager;
use App\Models\coreConfigData;
use App\Models\Notification;
use App\Models\User;
use App\Models\UserAclProfession;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\File\Exception\NoFileException;

class configController extends Controller
{
    public function index(){
        $coreConfigData=coreConfigData::all();
        return view('admin.config.index',compact('coreConfigData'));
    }
    public function store(Request $request){
      //validator here

      $requestData = $request->except(['_token', 'submit']);
    
      foreach ($requestData as $identifier => $value) {
          coreConfigData::updateOrInsert(
              ['identifier' => $identifier],
              ['value' => $value]
          );
      }
  
      return redirect()->back()->with('success', 'Data saved successfully.');
      
    }
    public function EmailNewsletter(Request $request){
        if($request->ajax() && $request -> filter_id != 'all'){
            $prof = UserAclProfession::where('id', $request -> filter_id)->first();
            $users = $prof -> getPrfessionUsers -> pluck('email');
            return response()->json([
                'result' => $users
            ], 200);
        }
        else if($request -> ajax() && $request -> filter_id == 'all'){
            $users = User::all()->slice(1)->pluck('email');
            return response()->json([
                'result' => $users
            ], 200);
        }
        $users = User::all()->slice(1);
        $profession = UserAclProfession::all();
        return view('admin.config.emailNewsLetter', compact('users', 'profession'));
    }
    
    public function EmailNewsletterEmail(Request $request){
        if($request -> email == 'seperate_email'){
            $email = explode(',',$request -> user_marketing_mail_ids);
            $request->merge(['email' => $email]);
            $request->merge(['mail_subject' => $request -> user_marketing_mail_subjectss]);
            $request->merge(['mail_message' => $request -> user_marketing_mail_message]);
        }
        foreach($request -> email as $key => $email){
            dispatch(new sendMail($email, $request -> mail_subject, $request -> mail_message));
        }
        return redirect()->back()->with('success', 'Send successfully');
    }
    public function EmailNewsletterEmailManager(Request $request){
        foreach($request -> email as $key => $email){
            dispatch(new sendMailManager('faizi12570@gmail.com', $request -> user_mail_subject, $request -> user_mail_message));
        }
        return redirect()->back()->with('success', 'Send Successfully');
    }
    public function NotificationSettings(){
        $notification = Notification::first();
        return view('admin.config.notificatioSettings', compact('notification'));
    }
    public function NotiSetting(Request $request){
    $update = [
        'attend_job_notification'   => $request->attend_job_notification,
        'expenses_job_notification' => $request->expenses_job_notification,
        'feedback_job_notification' => $request->feedback_job_notification,
    ];
    $notification = Notification::first();
    $notification->update($update);
        return redirect()->back()->with('success', 'Updated Successfully');
    }
}
