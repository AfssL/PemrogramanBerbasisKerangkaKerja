<?php
namespace App\Controllers;
use App\Models\UserModel;
class Auth extends BaseController
{
    public function index() { if(session()->get('uid')) return redirect()->to(site_url('panel')); return view('login',['title'=>'Masuk']); }
    public function login() {
        if (!$this->validate(['email'=>'required|valid_email|max_length[150]','password'=>'required|max_length[255]'])) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
        $user=(new UserModel())->where('email',trim((string)$this->request->getPost('email')))->first();
        if (!$user || !password_verify((string)$this->request->getPost('password'),$user['password'])) return redirect()->to(site_url('login'))->with('error','Email atau password salah.');
        session()->regenerate(true); session()->set(['uid'=>$user['id'],'name'=>$user['name'],'role'=>$user['role']]);
        return redirect()->to(site_url('panel'));
    }
    public function logout() { session()->destroy(); return redirect()->to(site_url('/')); }
}
