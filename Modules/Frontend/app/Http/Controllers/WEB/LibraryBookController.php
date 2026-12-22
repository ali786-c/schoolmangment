<?php
namespace Modules\Frontend\Http\Controllers\WEB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
class LibraryBookController extends Controller {
    private function instituteId(): int { return (int) (auth()->user()->institute_id ?? 1); }
    public function index() {
        $books = Schema::hasTable('library_books')
            ? DB::table('library_books')->where('institute_id', $this->instituteId())->orderByDesc('id')->get()
            : collect();
        return view('frontend::library-books.index', compact('books'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|max:255',
            'author' => 'nullable|max:255',
            'category' => 'nullable|max:100',
            'description' => 'nullable|max:2000',
            'cover' => 'nullable|image|max:4096',
            'pdf' => 'required|file|mimes:pdf|max:51200',
            'is_active' => 'nullable|boolean',
        ]);
        $pdf = $request->file('pdf');
        $row = [
            'institute_id' => $this->instituteId(),
            'title' => $data['title'],
            'author' => $data['author'] ?? null,
            'category' => $data['category'] ?? null,
            'description' => $data['description'] ?? null,
            'cover_path' => $request->hasFile('cover') ? $request->file('cover')->store('library-books/covers', 'public') : null,
            'pdf_path' => $pdf->store('library-books/pdf', 'public'),
            'pdf_name' => $pdf->getClientOriginalName(),
            'is_active' => $request->boolean('is_active', true),
            'created_at' => now(), 'updated_at' => now(),
        ];
        DB::table('library_books')->insert($row);
        return back()->with('success', 'Book added to the library.');
    }
    public function edit($id) {
        $book = DB::table('library_books')->where('institute_id', $this->instituteId())->find($id);
        abort_if(!$book, 404);
        return view('frontend::library-books.edit', compact('book'));
    }
    public function update(Request $request, $id) {
        $book = DB::table('library_books')->where('institute_id', $this->instituteId())->find($id);
        abort_if(!$book, 404);
        $data = $request->validate([
            'title' => 'required|max:255',
            'author' => 'nullable|max:255',
            'category' => 'nullable|max:100',
            'description' => 'nullable|max:2000',
            'cover' => 'nullable|image|max:4096',
            'pdf' => 'nullable|file|mimes:pdf|max:51200',
            'is_active' => 'nullable|boolean',
        ]);
        $row = [
            'title' => $data['title'],
            'author' => $data['author'] ?? null,
            'category' => $data['category'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'updated_at' => now(),
        ];
        if ($request->hasFile('cover')) {
            if ($book->cover_path) Storage::disk('public')->delete($book->cover_path);
            $row['cover_path'] = $request->file('cover')->store('library-books/covers', 'public');
        }
        if ($request->hasFile('pdf')) {
            if ($book->pdf_path) Storage::disk('public')->delete($book->pdf_path);
            $row['pdf_path'] = $request->file('pdf')->store('library-books/pdf', 'public');
            $row['pdf_name'] = $request->file('pdf')->getClientOriginalName();
        }
        DB::table('library_books')->where('id', $id)->update($row);
        return redirect()->route('library-books.index')->with('success', 'Book updated.');
    }
    public function destroy($id) {
        $book = DB::table('library_books')->where('institute_id', $this->instituteId())->find($id);
        abort_if(!$book, 404);
        if ($book->cover_path) Storage::disk('public')->delete($book->cover_path);
        if ($book->pdf_path) Storage::disk('public')->delete($book->pdf_path);
        DB::table('library_books')->where('id', $id)->delete();
        return back()->with('success', 'Book deleted.');
    }
    public function publicPage(Request $request) {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));
        $books = collect(); $categories = collect();
        if (Schema::hasTable('library_books')) {
            $categories = DB::table('library_books')->where('institute_id', 1)->where('is_active', 1)
                ->whereNotNull('category')->where('category', '!=', '')->distinct()->orderBy('category')->pluck('category');
            $query = DB::table('library_books')->where('institute_id', 1)->where('is_active', 1);
            if ($category !== '') $query->where('category', $category);
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $like = '%' . $search . '%';
                    $q->where('title', 'like', $like)->orWhere('author', 'like', $like)
                      ->orWhere('category', 'like', $like)->orWhere('description', 'like', $like);
                });
            }
            $books = $query->orderBy('title')->get();
        }
        return view('themes.theme-one.pages.library', compact('books', 'categories', 'search', 'category'));
    }
}
