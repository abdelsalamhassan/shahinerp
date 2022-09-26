<?php

namespace Modules\Management\Http\Controllers;

use function back;
use function compact;
use function htmlspecialchars;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Management\Entities\User;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $user       = Auth::user();
        $pageTitle  = "User Profile";
        return view('management::profile.index',compact(['pageTitle','user']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'old_password'      => [
                'required',
                'string',
                function ($attribute, $value, $fail) use($request,$user){
                    if(!Hash::check($request->old_password,$user->password)){
                        $fail('Old Password Is Not Correct');
                    }
                },
                'min:6',
            ],
            'new_password'      => 'required|string|min:6|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/|confirmed',
        ],[
            'new_password.regex'=>'New Password Must Contain At Least One Capital Letter, One Small Letter, One Digit And One Special Charcter('.htmlspecialchars('#?!@$%^&*-').')'
        ]);

        $user->password = Hash::make($request->new_password);
        if($user->save()){
            return back()->with('success_msg','Password has been changed successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed To Change Password']);
        }
    }

    public function changePicture(Request $request){
        $user = Auth::user();
        $request->validate([
            'profile_pic'   => 'required|file|image|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:20480'
        ]);
        if($request->hasFile('profile_pic')){
            $filePath = $request->file('profile_pic')->store('public/profile_pics');
            if($filePath){
                $user->profile_pic = $filePath;
                if($user->save()){
                    return back()->with('success_msg','Profile picture has been changed successfully');
                }
            }
        }
        return back()->withErrors(['error_msg'=>'Failed To Change Profile Picture']);
    }
}
