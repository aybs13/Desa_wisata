<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to($this->home());
        }

        return view('auth/login', ['title' => 'Masuk', 'bare' => true]);
    }

    public function attempt()
    {
        if (! $this->validate(['email' => 'required|valid_email', 'password' => 'required|max_length[255]'])) {
            return redirect()->back()->withInput()->with('error', 'Masukkan email dan password yang valid.');
        }

        $users = new UserModel();
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $user  = $users->where('email', $email)->first();

        if (! $user || ! $this->passwordMatches($user, (string) $this->request->getPost('password'))) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $session = session();
        $target  = $session->get('redirect_after_login');
        $session->regenerate(true);
        $session->remove('redirect_after_login');
        $session->set([
            'user_id'  => (int) $user['id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ]);

        $allowed = $user['role'] === 'admin' ? 'admin' : 'penyewaan';

        return redirect()->to($target && str_contains($target, '/' . $allowed) ? $target : $this->home());
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Daftar', 'bare' => true]);
    }

    public function store()
    {
        $rules = [
            'username'         => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'email'            => ['is_unique' => 'Email ini sudah terdaftar.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak sama.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'username' => trim((string) $this->request->getPost('username')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user',
        ]);

        return redirect()->to('login')->with('message', 'Akun dibuat. Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }

    private function home(): string
    {
        return session()->get('role') === 'admin' ? 'admin' : 'penyewaan';
    }

    /** Old accounts stored plain text; they are verified once and re-saved as a hash. */
    private function passwordMatches(array $user, string $password): bool
    {
        $stored = (string) $user['password'];
        $users  = new UserModel();

        if (password_get_info($stored)['algo'] !== null) {
            if (! password_verify($password, $stored)) {
                return false;
            }
            if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                $users->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)]);
            }

            return true;
        }

        if ($stored === '' || ! hash_equals($stored, $password)) {
            return false;
        }

        $users->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)]);

        return true;
    }
}
