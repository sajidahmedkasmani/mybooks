<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    function index() {
        $searchTerm = request()->get('q');
        $categories = Category::where('title', 'LIKE', "%$searchTerm%")->latest()->paginate(15);
        return view('admin/category/index')
            ->with(compact('categories'));
    }

    function create() {
        return view('admin/category/create');
    }

    function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required',
            'slug' => 'required'
        ],[
            'title.required' => 'Title shouldnt be empty!',
            'slug.required' => 'Slug shouldnt be empty!',
        ]);

        Category::create([
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'description' => $request->get('description'),
            'status' => 'DEACTIVE',
        ]);

        return redirect()->to('/admin/category');
    }

    function edit($id) {
        $category = Category::findOrFail($id);

        return view('admin/category/edit')
            ->with(compact('category'));
    }

    function update($id, Request $request) {
        $category = Category::findOrFail($id);
        $category->update([
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'description' => $request->get('description'),
        ]);

        return redirect()->to('/admin/category');
    }

    function delete($id) {
        $category = Category::findOrFail($id);
        $category->delete();
        echo 'true';
        // return redirect()->back();
    }

    function status($id) {
        sleep(1);
        $category = Category::findOrFail($id);
        $newStatus = ($category->status == 'DEACTIVE') ? 'ACTIVE' : 'DEACTIVE';
        $category->update([
            'status' => $newStatus
        ]);
        echo $newStatus;
        // return redirect()->back();
    }

    function active_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Category::where('id', $id)->update([
                'status' => 'ACTIVE'
            ]);
        }
    }

    function deactive_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Category::where('id', $id)->update([
                'status' => 'DEACTIVE'
            ]);
        }
    }

    function delete_all(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Category::where('id', $id)->delete();
        }
    }
}
