<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Usage: 'role:admin' or 'role:user'. */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('user_id')) {
            $session->set('redirect_after_login', current_url());

            return redirect()->to('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if ($arguments !== null && ! in_array($session->get('role'), $arguments, true)) {
            return redirect()->to($session->get('role') === 'admin' ? 'admin' : 'penyewaan')
                ->with('error', 'Anda tidak punya akses ke halaman itu.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
