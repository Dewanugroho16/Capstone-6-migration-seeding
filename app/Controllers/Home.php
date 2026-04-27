<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('pages/home');
    }

    public function about()
    {
        return view('pages/about');
    }
public function login()
{
    $session = session();

    $username = $this->request->getPost('username');

    $session->set([
        'username'   => $username,
        'role'       => 'Mahasiswa',
        'email'      => $username . '@gmail.com',
        'login_time' => date('d-m-Y H:i:s'),
        'logged_in'  => true
    ]);

    return redirect()->to('/dashboard');
}

public function dashboard()
{
    if (!session()->get('username')) {
        return redirect()->to('/');
    }

    return view('pages/dashboard');
}

public function logout()
{
    session()->destroy();
    return redirect()->to('/');
}

public function profile()
{
    return view('pages/profile');
}
}