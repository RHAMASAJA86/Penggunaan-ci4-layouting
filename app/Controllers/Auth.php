<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/mahasiswa');
        }

        helper('form');

        return view('auth/login');
    }

    public function prosesLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Username dan password wajib diisi.');
        }

        $user = (new UserModel())->where('username', $username)->first();

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Username atau password salah.');
        }

        $session = session();
        $session->regenerate();
        $session->set([
            'user_id' => $user['id'],
            'nama' => $user['nama'],
            'username' => $user['username'],
            'logged_in' => true,
        ]);

        return redirect()->to('/mahasiswa');
    }

    public function logout()
    {
        $session = session();
        $session->remove(['user_id', 'nama', 'username', 'logged_in']);
        $session->regenerate(true);
        //session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}