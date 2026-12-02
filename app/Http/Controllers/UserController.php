<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Auth;
use Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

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
        $user = Auth::user();
        $unit = $user->hasRole('admin-unit') ? $user->unit : null;
        $title =  "Edit Profile " . $user->name;
        $action = route('user.simpan');
        return view('user.ubah', compact('action', 'title', 'user', 'unit'));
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
        $user = Auth::user();
        $unit = $user->hasRole('admin-unit') ? $user->unit : null;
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

        if ($unit) {
            $rules = array_merge($rules, [
                'unit_nama' => 'required|string|unique:unit,nama,' . $unit->id,
                'unit_nama_singkat' => 'required|string|unique:unit,nama_singkat,' . $unit->id,
                'unit_email' => 'nullable|email|unique:unit,email,' . $unit->id,
                'unit_telepon' => 'nullable|string|max:13',
                'unit_alamat' => 'nullable|string',
                'unit_detail_alamat' => 'nullable|string',
                'unit_keterangan' => 'nullable|string',
                'unit_logo' => 'nullable|image|mimes:jpeg,bmp,png,jpg|max:5120',
            ]);
        }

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

        if ($unit) {
            $unit->nama = $request->input('unit_nama');
            $unit->nama_singkat = $request->input('unit_nama_singkat');
            $unit->email = $request->input('unit_email');
            $unit->telepon = $request->input('unit_telepon');
            $unit->alamat = $request->input('unit_alamat');
            $unit->detail_alamat = $request->input('unit_detail_alamat');
            $unit->keterangan = $request->input('unit_keterangan');

            if ($request->hasFile('unit_logo')) {
                $this->replaceUnitLogo($unit, $request->file('unit_logo'));
            }

            $unit->save();
        }

        return redirect()->route('home')->with(
            'message',
            $unit ? 'Profil dan detail unit berhasil diubah' : 'User berhasil diubah'
        );
    }

    private function replaceUnitLogo(Unit $unit, $logo): void
    {
        $disk = Storage::disk('public');
        $extension = strtolower($logo->getClientOriginalExtension());
        $filename = Str::slug($unit->nama) . '-' . Str::uuid() . '.' . $extension;

        $disk->makeDirectory('unit');
        $disk->makeDirectory('unit/thumbnail');

        $original = Image::make($logo)->resize(720, 720)->encode($extension);
        $thumbnail = Image::make($logo)->resize(360, 360)->encode($extension);

        $disk->put('unit/' . $filename, (string) $original);
        $disk->put('unit/thumbnail/' . $filename, (string) $thumbnail);

        if ($unit->logo) {
            $disk->delete([
                'unit/' . $unit->logo,
                'unit/thumbnail/' . $unit->logo,
            ]);
        }

        $unit->logo = $filename;
    }

    public function token(Request $request)
    {
        auth()->user()->update(['device_token' => $request->token]);
        return response()->json(['token saved successfully.']);
    }
}
