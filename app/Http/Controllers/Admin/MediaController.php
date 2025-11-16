<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use File;

class MediaController extends Controller
{
    function index() {
        $searchTerm = request()->get('q');
        $medias = Media::where('title', 'LIKE', "%$searchTerm%")->latest()->paginate(15);
        return view('admin/media/index')
            ->with(compact('medias'));
    }

    function create() {
        return view('admin/media/create');
    }

    function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'media_type' => 'required|not_in:none',
            'media_img' => 'required|max:20000|mimes:jpg,jpeg,gif,png'
        ],[
            'title.required' => 'Title shouldnt be empty!',
            'slug.required' => 'Slug shouldnt be empty!',
            'media_type.required' => 'Media Type shouldnt be empty!',
            'media_img.required' => 'Select a file for uploading',
            'media_img.max' => 'Exceed Limit',
            'media_img.mimes' => 'Only JPG, JPEG, PNG, GIF are allowed',
        ]);

        $fileName = null;
        if (request()->hasFile('media_img')) 
        {
            $file = request()->file('media_img');
            $fileName = md5($file->getClientOriginalName()) . time() . "." . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);
        }

        Media::create([
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'media_type' => $request->get('media_type'),
            'description' => $request->get('description'),
            'media_img' => $fileName,
            'status' => 'DEACTIVE',
        ]);

        return redirect()->to('/admin/media');
    }

    function edit($id) {
        $media = Media::findOrFail($id);

        return view('admin/media/edit')
            ->with(compact('media'));
    }

    function update($id, Request $request) {
        $media = Media::findOrFail($id);
        $currentImage = $media->media_img;

        $fileName = null;
        if (request()->hasFile('media_img'))
        {
            $file = request()->file('media_img');
            $fileName = md5($file->getClientOriginalName()) . time() . "." . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);
        }

        $media->update([
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'media_type' => $request->get('media_type'),
            'description' => $request->get('description'),
            'media_img' => ($fileName) ? $fileName : $currentImage,
        ]);

        if ($fileName)
            File::delete('./uploads/' . $currentImage);

        return redirect()->to('/admin/media');
    }

    function delete($id) {
        $media = Media::findOrFail($id);
        $currentImage = $media->media_img;
        $media->delete();
        File::delete('./uploads/' . $currentImage);
        echo 'true';
        // return redirect()->back();
    }

    function status($id) {
        sleep(1);
        $media = Media::findOrFail($id);
        $newStatus = ($media->status == 'DEACTIVE') ? 'ACTIVE' : 'DEACTIVE';
        $media->update([
            'status' => $newStatus
        ]);
        echo $newStatus;
        // return redirect()->back();
    }

    function active_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Media::where('id', $id)->update([
                'status' => 'ACTIVE'
            ]);
        }
    }

    function deactive_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Media::where('id', $id)->update([
                'status' => 'DEACTIVE'
            ]);
        }
    }

    function delete_all(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Media::where('id', $id)->delete();
        }
    }
}
