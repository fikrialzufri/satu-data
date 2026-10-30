<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Auth;
use Str;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view-user', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-user', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-user', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-user', ['only' => ['delete']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *
     */
    public function index()
    {
        $title =  "Pengguna";
        $search = request()->search;
        $query =  User::query();

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('username', 'like', "%" . $search . "%")->orWhere('email', 'like', "%" . $search . "%");
            });
        }

        $dataUser = $query->where('slug', '!=', 'superadmin')->orderBy('slug')->paginate(15);
        return view('user.index', ["title" => $title, "dataUser" => $dataUser, "search" => $search]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $title =  "Tambah Pengguna";
        $action = route('user.store');
        $roles = Role::where('slug', '!=', 'superadmin')->get();
        return view('user.create', compact(
            "title",
            "roles",
            "action"
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $messages = [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute tidak boleh sama',
            'same' => 'Password dan konfirmasi password harus sama',
        ];

        $this->validate(request(), [
            'name' => 'required|unique:users',
            'email' => 'required|unique:users',
            'password' => 'required|min:6',
            'passwordConfrim' => 'required|same:password|min:6',
        ], $messages);

        // return $request;
        $roles = $request->rule;

        $pass = bcrypt(request()->input('password'));
        $name = request()->input('name');

        $user = new User;
        $user->name = $name;
        $user->username = $request->username;
        $user->slug = Str::slug($request->username);
        $user->email = request()->input('email');
        $user->password = $pass;
        $user->save();

        $user->role()->attach($roles);
        return redirect()->route('user.index')->with('message', 'User berhasil ditambah');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    { }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        $title =  "Ubah Pengguna " . $user->nama;
        $action = route('user.update', $user->id);
        $roles = Role::where('slug', '!=', 'superadmin')->get();
        return view('user.edit', compact(
            'action',
            'title',
            'roles',
            'user'
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $messages = [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute tidak boleh sama',
            'same' => ':attribute password dan confrim password harus sama',
        ];

        $this->validate(request(), [
            'username' => 'required|unique:users,username,' . $id,
            'name' => 'required|unique:users,name,' . $id,
            'email' => 'required|unique:users,email,' . $id
        ], $messages);

        $user = User::find($id);
        $name = request()->input('name');
        if (request()->input('passwordNew')) {
            # code...
            $pass = bcrypt(request()->input('passwordNew'));
            $user->password = $pass;
            $this->validate(request(), [
                'username' => 'required|unique:users,username,' . $id,
                'name' => 'required|unique:users,name,' . $id,
                'email' => 'required|unique:users,email,' . $id,
                'passwordNew' => 'required|min:6',
                'passwordConfrim' => 'required|same:passwordNew|min:6',
            ], $messages);
        }

        $user->name = $name;
        $user->username = $request->username;
        $user->email = request()->input('email');

        $user->save();

        $roles = $request->rule;

        $permission = Role::find($roles)->permissions()->pluck('id');
        $user->role()->sync($roles);
        return redirect()->route('user.index')->with('message', 'User berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete();

        // $karyawan = Karyawan::find($user->karyawan_id);
        // if ($karyawan) {
        //     $karyawan->delete();
        // }
        return redirect()->route('user.index')->with('message', 'Pengguna berhasil dihapus');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function ubah()
    {
        $user = User::find(Auth::user()->id);
        $title =  "Edit Profile " . $user->name;
        $action = route('user.simpan');
        return view('user.ubah', compact('action', 'title', 'user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function simpan(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $messages = [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute tidak boleh sama',
            'passwordNew.required' => 'Password baru tidak boleh kosong',
            'passwordNew.min' => 'Password baru minimal 8 karakter',
            'passwordNew.regex' => 'Password harus memiliki huruf kecil, huruf besar, angka, dan karakter khusus',
            'passwordConfrim.required' => 'Konfirmasi password tidak boleh kosong',
            'passwordConfrim.same' => 'Konfirmasi password harus sama dengan password baru',
        ];

        $rules = [
            'name' => 'required|unique:users,name,' . $user->id,
            'email' => 'required|unique:users,email,' . $user->id,
        ];

        // Perubahan password wajib membuktikan penguasaan password saat ini.
        if ($request->filled('passwordNew') || $request->filled('passwordConfrim')) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        // Password hanya divalidasi jika pengguna memang ingin menggantinya.
        if ($request->filled('passwordNew') || $request->filled('passwordConfrim')) {
            $rules['passwordNew'] = [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ];
            $rules['passwordConfrim'] = ['required', 'same:passwordNew'];
        }

        $this->validate($request, $rules, $messages);

        $user->name = $request->input('name');
        $user->email = $request->input('email');

        if ($request->filled('passwordNew')) {
            $user->password = bcrypt($request->input('passwordNew'));
        }

        $user->update();

        return redirect()->route('home')->with('message', 'User berhasil diubah');
    }

    public function token(Request $request)
    {
        auth()->user()->update(['device_token' => $request->token]);
        return response()->json(['token saved successfully.']);
    }
}
