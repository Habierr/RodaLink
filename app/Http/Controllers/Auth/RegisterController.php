<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerProfileRules;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest');
    }

    /** Customers must fill in every identity detail and upload IC + licence when registering */
    protected function validator(array $data)
    {
        return Validator::make($data, array_merge(
            CustomerProfileRules::rules(),
            ['password' => ['required', 'string', 'min:8', 'confirmed']]
        ), CustomerProfileRules::messages());
    }

    protected function create(array $data)
    {
        // $data includes the uploaded files. They go to the private disk (storage/app/documents).
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'],
            'ic_number' => $data['ic_number'],
            'address' => $data['address'],
            'emergency_contact_name' => $data['emergency_contact_name'],
            'emergency_contact_phone' => $data['emergency_contact_phone'],
            'ic_image' => $data['ic_image']->store('documents/ic', 'local'),
            'license_image' => $data['license_image']->store('documents/license', 'local'),
        ]);
    }
}