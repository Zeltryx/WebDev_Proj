<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Author;
use App\Models\Status;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $statusId = $request->query('status_id');

        $users = Author::query()
            ->with('status')
            ->withCount('blogs')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . strtolower($q) . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(email_address) LIKE ?', [$like]);
                });
            })
            ->when(!empty($statusId), function ($query) use ($statusId) {
                $query->where('status_id', $statusId);
            })
            ->orderByDesc('id')
            ->get();

        $statuses = Status::orderBy('id')->get();

        return view('Users.users', compact('users', 'statuses', 'q', 'statusId'));
    }

    public function create()
    {
        $user = new Author();
        $statuses = Status::orderBy('id')->get();

        return view('Users.form', compact('user', 'statuses'));
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['blog_count'] = 0;

        Author::create($data);

        return redirect()->route('users.index')->with('success', 'User saved');
    }

    public function edit($id)
    {
        $user = Author::findOrFail($id);
        $statuses = Status::orderBy('id')->get();

        return view('Users.form', compact('user', 'statuses'));
    }

    public function update(UserRequest $request, $id)
    {
        $user = Author::findOrFail($id);
        $user->update($request->validated());

        return redirect()->route('users.index')->with('success', 'User updated');
    }

    public function destroy($id)
    {
        $user = Author::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User moved to trash');
    }
}