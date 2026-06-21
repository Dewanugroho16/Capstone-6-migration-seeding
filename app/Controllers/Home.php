<?php

namespace App\Controllers;

use App\Models\UserModel;

class Home extends BaseController
{
public function index()
{
    $model = new UserModel();

    $data['users'] = $model->findAll();

    return view('users_view', $data);
}
    public function tambah()
    {
        return view('form_user');
    }

    public function simpan()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required|min_length[3]',
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
            'role'     => 'required'
        ];

        if (!$this->validate($rules)) {

            return redirect()->to('/tambah')
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $model = new UserModel();

        $model->save([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->to('/');
    }
    public function edit($id)
{
    $model = new \App\Models\UserModel();

    $data['user'] = $model->find($id);

    return view('edit_user', $data);
}

public function update($id)
{
    $model = new \App\Models\UserModel();

    $model->update($id, [
        'username' => $this->request->getPost('username'),
        'email'    => $this->request->getPost('email'),
        'role'     => $this->request->getPost('role')
    ]);

    return redirect()->to('/');
}

public function delete($id)
{
    $model = new \App\Models\UserModel();

    $model->delete($id);

    return redirect()->to('/');
}
}