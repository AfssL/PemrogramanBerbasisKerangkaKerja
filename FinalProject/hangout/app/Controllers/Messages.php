<?php

namespace App\Controllers;

use App\Models\MessageModel;

class Messages extends BaseController
{
    public function contact()
    {
        return view('pages/contact');
    }

    public function send()
    {
        // Kolom "website" tersembunyi; hanya bot yang mengisinya.
        if ($this->request->getPost('website')) {
            return redirect()->to('/contact');
        }
        if (! service('throttler')->check('contact-' . md5($this->request->getIPAddress()), 5, MINUTE)) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak pesan. Coba lagi sebentar.');
        }

        $rules = [
            'name'    => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email'   => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]'],
            'subject' => ['label' => 'Subjek', 'rules' => 'required|max_length[150]'],
            'body'    => ['label' => 'Pesan', 'rules' => 'required|min_length[10]|max_length[3000]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new MessageModel())->insert($this->validator->getValidated());

        return redirect()->to('/contact')->with('success', 'Pesan terkirim ke admin HANGOUT.');
    }

    public function index()
    {
        $model = new MessageModel();

        return view('messages/index', [
            'messages' => $model->orderBy('is_read')->orderBy('id', 'DESC')->paginate(10),
            'pager'    => $model->pager,
        ]);
    }

    public function read(int $id)
    {
        (new MessageModel())->update($id, ['is_read' => 1]);

        return redirect()->to('/messages');
    }

    public function delete(int $id)
    {
        (new MessageModel())->delete($id);

        return redirect()->to('/messages')->with('success', 'Pesan dihapus.');
    }
}
