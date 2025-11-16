<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;
use File;

class TeamController extends Controller
{
    function index() {
        $searchTerm = request()->get('q');
        $teams = Team::where('fullname', 'LIKE', "%$searchTerm%")->latest()->paginate(15);
        return view('admin/team/index')
            ->with(compact('teams'));
    }

    function create() {
        return view('admin/team/create');
    }

    function store(Request $request) {
        $validated = $request->validate([
            'fullname' => 'required',
            'designation' => 'required',
            'email' => 'required|email',
            'team_img' => 'required|max:20000|mimes:jpg,jpeg,gif,png',
            'facebook_id' => 'required',
            'twitter_id' => 'required',
            'pinterest_id' => 'required',
        ],[
            'fullname.required' => 'Full Name shouldnt be empty!',
            'designation.required' => 'Designation shouldnt be empty!',
            'email.required' => 'Email shouldnt be empty!',
            'email.email' => 'Write correct Email Address',
            'team_img.required' => 'Select a file for uploading',
            'team_img.max' => 'Exceed Limit',
            'team_img.mimes' => 'Only JPG, JPEG, PNG, GIF are allowed',
            'facebook_id.required' => 'Facebook ID shouldnt be empty!',
            'twitter_id.required' => 'Twitter ID shouldnt be empty!',
            'pinterest_id.required' => 'Pinterest ID shouldnt be empty!',
        ]);

        $fileName = null;
        if (request()->hasFile('team_img')) 
        {
            $file = request()->file('team_img');
            $fileName = md5($file->getClientOriginalName()) . time() . "." . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);
        }

        Team::create([
            'fullname' => $request->get('fullname'),
            'designation' => $request->get('designation'),
            'telephone' => $request->get('telephone'),
            'mobile' => $request->get('mobile'),
            'email' => $request->get('email'),
            'facebook_id' => $request->get('facebook_id'),
            'twitter_id' => $request->get('twitter_id'),
            'profile' => $request->get('profile'),
            'pinterest_id' => $request->get('pinterest_id'),
            'team_img' => $fileName,
            'status' => 'DEACTIVE',
        ]);

        return redirect()->to('/admin/team');
    }

    function edit($id) {
        $team = Team::findOrFail($id);

        return view('admin/team/edit')
            ->with(compact('team'));
    }

    function update($id, Request $request) {
        $team = Team::findOrFail($id);
        $currentImage = $team->team_img;

        $fileName = null;
        if (request()->hasFile('team_img')) 
        {
            $file = request()->file('team_img');
            $fileName = md5($file->getClientOriginalName()) . time() . "." . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);
        }

        $team->update([
            'fullname' => $request->get('fullname'),
            'designation' => $request->get('designation'),
            'telephone' => $request->get('telephone'),
            'mobile' => $request->get('mobile'),
            'email' => $request->get('email'),
            'facebook_id' => $request->get('facebook_id'),
            'twitter_id' => $request->get('twitter_id'),
            'profile' => $request->get('profile'),
            'pinterest_id' => $request->get('pinterest_id'),
            'team_img' => ($fileName) ? $fileName : $currentImage,
        ]);

        if ($fileName)
            File::delete('./uploads/' . $currentImage);

        return redirect()->to('/admin/team');
    }

    function delete($id) {
        $team = Team::findOrFail($id);
        $currentImage = $team->team_img;
        $team->delete();
        File::delete('./uploads/' . $currentImage);
        echo 'true';
        // return redirect()->back();
    }

    function status($id) {
        sleep(1);
        $team = Team::findOrFail($id);
        $newStatus = ($team->status == 'DEACTIVE') ? 'ACTIVE' : 'DEACTIVE';
        $team->update([
            'status' => $newStatus
        ]);
        echo $newStatus;
        // return redirect()->back();
    }

    function active_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Team::where('id', $id)->update([
                'status' => 'ACTIVE'
            ]);
        }
    }

    function deactive_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Team::where('id', $id)->update([
                'status' => 'DEACTIVE'
            ]);
        }
    }

    function delete_all(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Team::where('id', $id)->delete();
        }
    }
}
