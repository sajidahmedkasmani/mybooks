<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Rules\MatchOldPassword;
use Auth;
use File;
use App\Models\User;

class HomeController extends Controller
{
    function profile() {
        return view('admin.profile.detail');
    }

    function profile_update(Request $request) {
        $user = Auth::user();

        $fileName = null;
        if (request()->hasFile('user_img')) 
        {
            $file = request()->file('user_img');
            $fileName = md5($file->getClientOriginalName()) . time() . "." . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);

            File::delete('./uploads/' . $user->user_img);
        }

        $data = $request->all();
        $data['user_img'] = $fileName;
        $user->update($data);

        return redirect()->back();
    }

    function update_password(Request $request) {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        User::find(auth()->user()->id)->update([
            'password'=> Hash::make($request->new_password)
        ]);

        return response()->json(['status' => TRUE, 'msg' => 'Password Updated']);
        // return redirect()->back();
    }
}
