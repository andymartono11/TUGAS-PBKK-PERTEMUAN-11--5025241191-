<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    // ---------- REGISTRASI ----------
    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }
        return view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $passwordHash = password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        );

        (new UserModel())->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $passwordHash,
            'role'     => 'customer', // role dipaksa customer, jangan ambil dari form
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    // ---------- LOGIN ----------
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }
        return view('auth/login', ['title' => 'Login']);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->regenerate();
            session()->set([
                'user_id'   => $user['id'],
                'name'      => $user['name'],
                'role'      => $user['role'],
                'logged_in' => true,
            ]);

            // Akses area pengelolaan mengikuti peran admin.
            $target = $user['role'] === 'admin' ? '/admin/categories' : '/';
            return redirect()->to($target);
        }

        return redirect()->back()
            ->withInput()
            ->with('error', 'Email atau password salah.');
    }

    // ---------- LOGOUT ----------
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
