<?php
namespace App\Controllers;
use App\Models\UserModel;
class Auth extends BaseController {
 public function index(){helper(['url','form']); return view('login');}
 public function login(){helper('url'); $u=(new UserModel())->where('email',trim((string)$this->request->getPost('email')))->first();
 if (!$u || !password_verify((string)$this->request->getPost('password'),$u['password'])) return redirect()->back()->with('error','Email atau password tidak sesuai.');
 session()->regenerate(true); session()->set(['uid'=>(int)$u['id'],'role'=>$u['role'],'name'=>$u['name']]); return redirect()->to(site_url('home'));}
 public function logout(){helper('url'); session()->destroy(); return redirect()->to(site_url('login'));}
}
