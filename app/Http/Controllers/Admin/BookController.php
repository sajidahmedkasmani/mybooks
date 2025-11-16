<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use App\Models\Country;
use File;

class BookController extends Controller
{
    function index() {
        $searchTerm = request()->get('q');
        $books = Book::where('title', 'LIKE', "%$searchTerm%")->latest()->paginate(15);
        return view('admin/book/index')
            ->with(compact('books'));
    }

    function create() {
        $categories = Category::get();
        $authors = Author::get();
        $countries = Country::get();
        return view('admin/book/create')
            ->with(compact('categories', 'authors', 'countries'));
    }

    function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'category_id' => 'required|not_in:0',
            'author_id' => 'required|not_in:0',
            'availability' => 'required',
            'price' => 'required',
            'publisher' => 'required',
            'country_of_publisher' => 'required|not_in:none',
            'book_img' => 'required|max:20000|mimes:jpg,jpeg,gif,png',
            'book_upload' => 'required|max:20000|mimes:pdf,doc,docx'
        ],[
            'title.required' => 'Title shouldnt be empty!',
            'slug.required' => 'Slug shouldnt be empty!',
            'category_id.required' => 'Select any category',
            'author_id.required' => 'Select a Author',
            'availability.required' => 'Availability shouldnt be empty!',
            'price.required' => 'Price shouldnt be empty!',
            'publisher.required' => 'Publisher shouldnt be empty!',
            'country_of_publisher.required' => 'Select a country of publisher',
            'book_img.required' => 'Select a file for uploading',
            'book_img.max' => 'Exceed Limit',
            'book_img.mimes' => 'Only JPG, JPEG, PNG, GIF are allowed',
            'book_upload.required' => 'Select a file for uploading',
            'book_upload.max' => 'Exceed Limit',
            'book_upload.mimes' => 'Only PDF, DOC, DOCX are allowed',
        ]);

        $fileName = null;
        if (request()->hasFile('book_img'))
        {
            $file = request()->file('book_img');
            $fileName = md5($file->getClientOriginalName()) . time() . "." . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);
        }

        Book::create([
            'category_id' => $request->get('category_id'),
            'author_id' => $request->get('author_id'),
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'availability' => $request->get('availability'),
            'price' => $request->get('price'),
            'rating' => $request->get('rating'),
            'publisher' => $request->get('publisher'),
            'country_of_publisher' => $request->get('country_of_publisher'),
            'isbn' => $request->get('isbn'),
            'isbn-10' => $request->get('isbn-10'),
            'audience' => $request->get('audience'),
            'format' => $request->get('format'),
            'language' => $request->get('language'),
            'description' => $request->get('description'),
            'book_upload' => 'No pdf found',
            'book_img' => $fileName,
            'total_pages' => $request->get('total_pages'),
            'downloaded' => $request->get('downloaded'),
            'edition_number' => $request->get('edition_number'),
            'recommended' => $request->get('recommended'),
            'status' => 'DEACTIVE',
        ]);

        return redirect()->to('/admin/book');
    }

    function edit($id) {
        $book = Book::findOrFail($id);
        $categories = Category::get();
        $authors = Author::get();
        $countries = Country::get();

        return view('admin/book/edit')
            ->with(compact('book', 'categories', 'authors', 'countries'));
    }

    function update($id, Request $request) {
        $book = Book::findOrFail($id);
        $currentImage = $book->book_img;

        $fileName = null;
        if (request()->hasFile('book_img')) {
            $file = request()->file('book_img');
            $fileName = md5($file->getClientOriginalName()) . time() . "." . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);
        }

        $book->update([
            'category_id' => $request->get('category_id'),
            'author_id' => $request->get('author_id'),
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'availability' => $request->get('availability'),
            'price' => $request->get('price'),
            'rating' => $request->get('rating'),
            'publisher' => $request->get('publisher'),
            'country_of_publisher' => $request->get('country_of_publisher'),
            'isbn' => $request->get('isbn'),
            'isbn-10' => $request->get('isbn-10'),
            'audience' => $request->get('audience'),
            'format' => $request->get('format'),
            'language' => $request->get('language'),
            'description' => $request->get('description'),
            'book_upload' => 'No pdf found',
            'book_img' => ($fileName) ? $fileName : $currentImage,
            'total_pages' => $request->get('total_pages'),
            'downloaded' => $request->get('downloaded'),
            'edition_number' => $request->get('edition_number'),
            'recommended' => $request->get('recommended'),
        ]);

        if ($fileName) 
        File::delete('./uploads/' . $currentImage);

        return redirect()->to('/admin/book');
    }

    function delete($id) {
        $book = Book::findOrFail($id);
        $currentImage = $book->book_img;
        $book->delete();
        File::delete('./uploads/' . $currentImage);
        echo 'true';
        // return redirect()->back();
    }

    function status($id) {
        sleep(1);
        $book = Book::findOrFail($id);
        $newStatus = ($book->status == 'DEACTIVE') ? 'ACTIVE' : 'DEACTIVE';
        $book->update([
            'status' => $newStatus
        ]);
        echo $newStatus;
        // return redirect()->back();
    }

    function active_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Book::where('id', $id)->update([
                'status' => 'ACTIVE'
            ]);
        }
    }

    function deactive_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Book::where('id', $id)->update([
                'status' => 'DEACTIVE'
            ]);
        }
    }

    function delete_all(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Book::where('id', $id)->delete();
        }
    }
}
