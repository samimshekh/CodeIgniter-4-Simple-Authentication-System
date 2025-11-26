<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        return view('auth/register');
    }

    public function registerPost()
    {
        $validation =  \Config\Services::validation();

        // Validation Rules
        $validation->setRules([
            'username' => 'required|min_length[3]|max_length[50]|alpha_numeric',
            'password' => 'required|min_length[6]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            // Validation fail hua
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Safe Input Filtering
        $username = $this->request->getPost('username', FILTER_SANITIZE_STRING);
        $password = password_hash($this->request->getPost('password', FILTER_SANITIZE_STRING), PASSWORD_DEFAULT);
        
        $model = new \App\Models\UserModel();

        // check if username exists
        if ($model->where('username', $username)->first()) {
            return redirect()->back()
                            ->with('errors', ['Username already exists!']);
        }

        // Save user
        $model->save([
            'username' => $username,
            'password' => $password
        ]);

        return redirect()->to('/login')->with('msg', 'Registration successful!');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function loginPost()
    {
        $validation =  \Config\Services::validation();

        // Validation Rules
        $validation->setRules([
            'username' => 'required|min_length[3]|max_length[50]|alpha_numeric',
            'password' => 'required|min_length[6]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            // Validation fail hua
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $model = new UserModel();

        $username = $this->request->getPost('username', FILTER_SANITIZE_STRING);
        $password = $this->request->getPost('password', FILTER_SANITIZE_STRING);

        $user = $model->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Invalid username or password');
        }

        session()->set('user', $user);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
