<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
class RoleFilter implements FilterInterface {
 public function before(RequestInterface $request,$arguments=null) {
  helper('url');
  if (!session('uid')) return redirect()->to(site_url('login'))->with('error','Silakan masuk terlebih dahulu.');
  if ($arguments && !in_array(session('role'),$arguments,true)) return service('response')->setStatusCode(403)->setBody('403 — Akses tidak diizinkan.');
 }
 public function after(RequestInterface $request,ResponseInterface $response,$arguments=null) {}
}
