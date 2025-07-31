<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function register()
    {
        return view('auth/register');
    }

    public function registerProcess()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'username' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'matches[password]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return view('auth/register', [
                'validation' => $validation,
            ]);
        }

        $userModel = new UserModel();
        $userModel->save([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'), // tanpa hash sesuai permintaan
            'role' => 'user',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login!');
    }

    public function login()
    {
        return view('auth/login', [
            'title' => 'Login'
        ]);
    }

    public function loginProcess()
    {
        $userModel = new UserModel();
        $user = $userModel->where('email', $this->request->getPost('email'))->first();

        if (!$user || $user['password'] !== $this->request->getPost('password')) {
            return redirect()->back()->with('error', 'Email atau password salah!');
        }

        session()->set([
            'logged_in' => true,
            'user_id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
        ]);

        if (session()->get('role') === 'admin') {
            return redirect()->to('/dashboard')->with('success', 'Selamat datang Admin!');
        } else {
            return redirect()->to('/penyewaan')->with('success', 'Login berhasil!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Berhasil logout.');
    }
}
