<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class ChangePasswordController extends Controller
{
    public function updatePassword(Request $request, User $post)
    { 
        $request->validate(
            [
                'password'          =>      'required|alpha_num|min:6',
                'confirm_password'  =>      'required|same:password'
            ]
        );
        $user = User::find(auth()->user()->id)->update(array('password' => Hash::make(request('password'))));

        if(!is_null($user)) {
            return redirect('user/change-password')->with('success','password updated successfully');
        }
        else {
            return redirect('user/change-password')->with("failed", "Alert! Failed to update");
        }
    }
}
