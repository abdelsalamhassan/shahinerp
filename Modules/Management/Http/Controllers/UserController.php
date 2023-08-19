<?php

namespace Modules\Management\Http\Controllers;

use function config;
use function env;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\Management\Emails\UserCreated;
use Modules\Management\Emails\PasswordReset;
use Modules\Management\Entities\Group;
use Modules\Management\Entities\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Users','Read') && !Auth::user()->hasPermission('Users','Create')){
            abort(403);
        }
        $pageTitle  = "Users Management";
        $groups     = Group::all();
        $users      = User::all();
        return view('management::users.index',compact(['pageTitle','users','groups']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Users','Create')){
            abort(403);
        }
        $request->validate([
            'name'          => 'required|string|max:190',
            'email'         => 'required|string|email|max:190|unique:users',
            'user_groups'   => 'required|array|exists:groups,id',
            //'password'      => 'required|string|min:6|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/|confirmed'
        ]/*,[
            'password.regex'=>'New Password Must Contain At Least One Capital Letter, One Small Letter, One Digit And One Special Charcter('.htmlspecialchars('#?!@$%^&*-').')'
        ]*/);
        try{
            DB::beginTransaction();
            $password = $this->random_password();
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($password),
            ]);
            $user->groups()->attach($request->user_groups);

            DB::commit();

            Mail::to($user)->cc(config('custom.userMailCC'))->bcc(config('custom.userMailBCC'))->queue(new UserCreated($user,$password));
            return back()->with('success_msg','User Account Has Been Created Successfully');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'Failed To Create User Account'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(User $user)
    {
        if(!Auth::user()->hasPermission('Users','Update')){
            abort(403);
        }
        $groups     = Group::all();
        $pageTitle  = 'Edit User Information';
        return view('management::users.edit',compact(['pageTitle','user','groups']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request,User $user)
    {
        if(!Auth::user()->hasPermission('Users','Update')){
            abort(403);
        }
        $request->validate([
            'name'          => 'required|string|max:190',
            'email' => [
                'required',
                'string',
                'email',
                'max:190',
                Rule::unique('users')->ignore($user->id),
            ],
//            'new_password'      => 'string|nullable|required_with:new_password_confirmation|min:6|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/|confirmed',
//            'new_password'      => 'string|nullable|required_with:new_password',
            'user_groups'   => 'required|array|exists:groups,id'
        ]/*,[
            'new_password.regex'=>'New Password Must Contain At Least One Capital Letter, One Small Letter, One Digit And One Special Charcter '.htmlspecialchars('#?!@$%^&*-').''
        ]*/);
        try{
            DB::beginTransaction();

            $user->name     =  $request->name;
            $user->email    =  $request->email;
            $user->save();

            $user->groups()->sync($request->user_groups);

            DB::commit();

            return  redirect(url('/management/users'))->with('success_msg','User Account Has Been Updated Successfully');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'Failed To Update User Account'])->withInput($request->input());
        }
    }


    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function resetUserPassword(Request $request,User $user)
    {
        if(!Auth::user()->hasPermission('Users','Update')){
            abort(403);
        }


        $password = $this->random_password();
        $user->password = Hash::make($password);

        if($user->save()){
            Mail::to($user)->bcc(config('custom.userMailBCC'))->queue(new PasswordReset($user,$password));
            return  redirect(url('/management/users'))->with('success_msg','User password has been reset successfully');
        }
        return back()->withErrors(['error_msg'=>'Failed To Update User Account'])->withInput($request->input());
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function activate(User $user)
    {
        if(!Auth::user()->hasPermission('Users','Update')){
            abort(403);
        }
        if(!$user->is_active){
            $user->is_active = true;
            if($user->save()){
                return back()->with('success_msg','User Account Has Been Activated Successfully');
            }else{
                return back()->withErrors(['error_msg'=>'Failed To Activate User Account']);
            }
        }
        return back()->withErrors(['error_msg'=>'User Account Is Already Active']);
    }
    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function deactivate(User $user)
    {
        if(!Auth::user()->hasPermission('Users','Update')){
            abort(403);
        }
        if($user->is_active){
            $user->is_active = false;
            if($user->save()){
                return back()->with('success_msg','User Account Has Been Deactivated Successfully');
            }else{
                return back()->withErrors(['error_msg'=>'Failed To Deactivate User Account']);
            }
        }
        return back()->withErrors(['error_msg'=>'User Account Is Already Inactive']);
    }

    private function random_password(){
        $random_characters = 2;

        $lower_case = "abcdefghijklmnopqrstuvwxyz";
        $upper_case = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $numbers = "1234567890";
//        $symbols = "!@#$%^&*";
        $symbols = "#?!@$%^&*-";

        $lower_case = str_shuffle($lower_case);
        $upper_case = str_shuffle($upper_case);
        $numbers = str_shuffle($numbers);
        $symbols = str_shuffle($symbols);

        $random_password = substr($lower_case, 0, $random_characters+1);
        $random_password .= substr($upper_case, 0, $random_characters);
        $random_password .= substr($numbers, 0, $random_characters);
        $random_password .= substr($symbols, 0, $random_characters);

        return  str_shuffle($random_password);
    }
}
