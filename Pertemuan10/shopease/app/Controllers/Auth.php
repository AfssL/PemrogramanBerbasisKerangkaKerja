<?php
namespace App\Controllers;
use App\Models\UserModel;
class Auth extends BaseController
{
    private function destination() { return redirect()->to(url_to(session('role')==='customer'?'home':'panel')); }
    public function login() { return signed_in()?$this->destination():view('auth/form',['title'=>'Masuk','register'=>false]); }
    public function register() { return signed_in()?$this->destination():view('auth/form',['title'=>'Daftar','register'=>true]); }
    public function authenticate() {
        if (signed_in()) return $this->destination();
        if (!$this->validate(['email'=>'required|valid_email','password'=>'required'])) return $this->invalid();
        $u=(new UserModel())->where('email',trim($this->request->getPost('email')))->first();
        if (!$u || !password_verify((string)$this->request->getPost('password'),$u['password'])) return redirect()->back()->withInput()->with('error','Email atau password tidak sesuai.');
        session()->regenerate(true); session()->set(['uid'=>(int)$u['id'],'name'=>$u['name'],'role'=>$u['role']]);
        return $this->destination();
    }
    public function signup() {
        if (signed_in()) return $this->destination();
        if (!$this->validate(['name'=>'required|min_length[3]|max_length[100]','email'=>'required|valid_email|max_length[150]|is_unique[users.email]','password'=>'required|min_length[8]|max_length[72]','confirm'=>'required|matches[password]'])) return $this->invalid();
        (new UserModel())->insert(['name'=>trim($this->request->getPost('name')),'email'=>trim($this->request->getPost('email')),'password'=>password_hash($this->request->getPost('password'),PASSWORD_DEFAULT),'role'=>'customer']);
        return $this->go('login','Akun berhasil dibuat. Silakan masuk.');
    }
    public function logout() { session()->destroy(); return redirect()->to(url_to('home')); }
}
