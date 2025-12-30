<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\gift_card_template;
use App\Models\addonservice;
use App\Models\Service;
use Hash;
use Session;
use Response;

class CustomAuthController extends Controller{
    public function index(){
        return view('auth.login');
    }  

    public function indexUser(){
        return view('auth.user-login');
    }  

    public function customLogin(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required',
            'user_type' => 'required',
        ]);

        $credentials = $request->only('email', 'password', 'user_type');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('manage/dashboard')->withSuccess('Signed in');
        }
        return redirect("manage/login")->withSuccess('Login details are not valid');
    }

    public function customUserLogin(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required',
            'user_type' => 'required',
        ]);

        $credentials = $request->only('email', 'password','user_type');

        if (Auth::attempt($credentials)) {
            if(!empty(session('gift_amount'))){
                return redirect()->intended('user/gift-certificate')->withSuccess('Signed in');
            }
            return redirect()->intended('user/dashboard')->withSuccess('Signed in');
        }
        return redirect("user/login")->withWarning('Login details are not valid');
    }

    public function registration(){
        return view('auth.registration');
    }

    public function registrationUser(){
        return view('auth.user-registration');
    }


    public function updateUserDetails(Request $request){
        $request->validate([
            'city' => 'required',
            'state' => 'required',
            'address' => 'required',
            'postal_code' => 'required',
            'country' => 'required',
        ]);
        $alldata = User::find(auth()->user()->id);
        $alldata->update([
            'city'=>$request->city,
            'state'=>$request->state,
            'address'=>$request->address,
            'postal_code'=>$request->postal_code,
            'country'=>$request->country,
        ]);
        if(!empty(session('gift_amount'))){
            $data=array('user_id'=> auth()->user()->id,
                'occasion_id'=> session('occasion_id'),
                'template_id'=> session('template_id'),
                'recipient_name'=> session('recipient_name'),
                'recipient_message'=> session('recipient_message'),
                'gift_amount'=> session('gift_amount'), 
                'user_name'=> session('user_name'),
                'Send_via_email'=> session('Send_via_email'),
                'user_email_address'=> session('user_email_address'),
                'date'=> session('date'),
                'print_upon_purchase'=> session('print_upon_purchase'),
                'gift_card_number'=> session('gift_card_number')
            );
                $templateDataInsert = gift_card_template::insert($data);
            return redirect()->intended('user/payment')->withSuccess('Address details added.');
        }
        return redirect("user/update")->withSuccess('Details Updated.');
    }

    public function customRegistration(Request $request){  

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'user_type' => '1',
        ]);

        $data = $request->all();
        $check = $this->create($data);
        return redirect("manage/dashboard")->withSuccess('You have signed-in');
    }


    public function userRegistration(Request $request){  
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'user_type' => '2',
        ]);

        $data = $request->all();
        $check = $this->createUser($data);
        
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if(!empty(session('gift_amount'))){
                return redirect()->intended('user/gift-certificate')->withSuccess('Signed in');
            }
            return redirect()->intended('user/dashboard')->withSuccess('Signed in');
        }
        return redirect("user/dashboard")->withSuccess('You have signed-in');
    }

    public function create(array $data) {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);
    } 

    public function createUser(array $data) {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'user_type' => '2',
        ]);
    }    

    public function dashboard() {
        if(Auth::check()){

            $count_addon = DB::table('addonservices')->count();
            $count_service = DB::table('services')->count();
            $count_tag = DB::table('tags')->count();
            // dd($count);
            $count_data=[$count_service,$count_addon,$count_tag];
            return view('dashboard')->with(compact('count_data'));
        }
        return redirect("login")->withSuccess('You are not allowed to access');
    }

    public function userDashboard() {
        if(Auth::check()){
            return view('user.user-dashboard');
        }
        // return redirect("user/")->withSuccess('You are not allowed to access');
        return redirect('user/')
        ->with('error','You are not allowed to access this page.');
    }

    public function signOut() {

        Session::flush();
        Auth::logout();
        return Redirect('manage/login');

    }


    public function signOutUser() {

        Session::flush();
        Auth::logout();
        return Redirect('user/login');

    }

}
