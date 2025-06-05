<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Providers\RouteServiceProvider;
use App\Models\{User, Package, AvailablePhotoCounter};
use Carbon\Carbon;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    protected const ESTUDIANTE = 3;
    protected const ACTIVO = 1;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        $categories = Category::select(['id', 'name'])->get();
        return view('auth.register', compact('categories'));
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'category_id' => ['required'],
            'subcategory_id' => ['required'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $user =  User::create([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'role_id' => self::ESTUDIANTE,
            'state_id' => self::ACTIVO,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'category_id' => $data['category_id'],
            'subcategory_id' => $data['subcategory_id'],
        ]);

        $from = Carbon::now()->format('Y') - 1;
        $to = Carbon::now()->format('Y');

        AvailablePhotoCounter::create([
            'user_id' => $user->id,
            'package_id' => 1,
            'numb_img' => 0,
            'date_from' => $from . '-08-26',
            'date_to' => $to . '-07-15',
            'is_active' => 1,
        ]);

        return $user;
    }
}
