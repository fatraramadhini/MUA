<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrasiRequest;
use App\Mail\RegistrasiMail;
use App\Models\UserDataModel;
use App\Models\UsersModel;
use App\Services\AuthService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    public function login()
    {
        return view('auth.login');
    }

    public function registrasi()
    {
        return view('auth.registrasi');
    }

    public function verifikasi_email($userId)
    {
        $user = UsersModel::find($userId);
        if ($user) {
            $user->status = "Verified";
            $user->save();
            return redirect('/login')->with("message", "Berhasil verifikasi email");
        }
        return redirect('/login')->with("error-message", "Gagal verifikasi email!");
    }

    public function auth(Request $request)
    {
        $credentials = $request->only(['username', 'password']);
        $user = $this->authService->login($credentials);

        if ($user) {

            if ($user->status == "Suspend") {
                return redirect('/login')->with("warning-message", "Email belum diverifikasi! silahkan klik link pada email yang sudah dikirim");
            }
            $userData = UserDataModel::where(['users_id' => $user->id])->get();
            if ($user->role_id == 1) {
                return redirect('/admin/dashboard');
            }
            if ($user->role_id == 2) {
                if ($userData->count() <= 0) {
                    return view('auth.form-data-diri');
                }
                return redirect('/');
            }
        }
        return back()->with("message", "Gagal login, user tidak ditemukan!");
    }
    public function register(RegistrasiRequest $request)
    {
        try {
            $dataRegistrasi = $request->validated(); //$request->validated();
            $dataRegistrasi['password'] = Hash::make($dataRegistrasi['password']);
            $dataRegistrasi['role_id'] = 2;
            $dataRegistrasi['status'] = "Suspend";
            $user = $this->authService->registrasi($dataRegistrasi);
            if ($user) {
                Mail::to($dataRegistrasi['email'])->send(new RegistrasiMail($user));
                return redirect('/login')->with('message', "Berhasil registrasi akun!");
            }

            return back()->with("message", "Gagal registrasi akun!");
        } catch (Exception $ex) {
            throw $ex;
        }
    }

    public function store_data_diri(Request $request)
    {

        $dataDiri = $request->except('_token');
        $dataDiri['users_id'] = session('id');
        $dataDiri['role_id'] = 2;
        // return response()->json($dataDiri);

        $resultStore = UserDataModel::create($dataDiri);

        if ($resultStore) {
            return redirect('/');
        }
        return back()->with("message", 'Mohon lengkapi data diri anda!');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
