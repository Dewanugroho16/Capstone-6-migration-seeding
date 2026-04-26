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

    $session->set('username', $username);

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
}