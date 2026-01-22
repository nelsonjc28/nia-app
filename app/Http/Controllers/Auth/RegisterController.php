<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\{User, AvailablePhotoCounter};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Where to redirect users after registration.
     */
    protected string $redirectTo = '/home';

    protected const ESTUDIANTE = 3;
    protected const ACTIVO = 1;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the application registration form.
     */
    public function showRegistrationForm()
    {
        $categories = Category::select(['id', 'name'])->get();
        return view('auth.register', compact('categories'));
    }

    /**
     * Handle a registration request for the application.
     */
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        $user = $this->create($request->all());

        Auth::login($user);

        return redirect($this->redirectTo);
    }

    /**
     * Get a validator for an incoming registration request.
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
     */
    protected function create(array $data): User
    {
        $user = User::create([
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
