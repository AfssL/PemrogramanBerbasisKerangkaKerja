<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null) {
        if (!session()->get('uid')) return redirect()->to(site_url('login'));
        if (session()->get('role') !== 'admin') return service('response')->setStatusCode(403)->setBody('403 — Hanya admin yang memiliki akses ini.');
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
