<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Models\User;

class UserController extends Controller
{
    public function index(): never
    {
        $this->adminView('admin/users/index', ['users' => (new User())->listAll()]);
    }

    public function show(string $id): never
    {
        $um = new User();
        $user = $um->find((int) $id);
        if (!$user) {
            Response::abort(404);
        }
        $purchases = $um->purchases((int) $user['id']);
        $this->adminView('admin/users/show', ['user' => $user, 'purchases' => $purchases]);
    }

    public function toggleBlock(string $id): never
    {
        $um = new User();
        $user = $um->find((int) $id);
        if (!$user) {
            Response::abort(404);
        }
        $new = ((int) $user['is_blocked']) === 1 ? 0 : 1;
        $um->update((int) $id, ['is_blocked' => $new]);
        Session::flash('success', $new ? 'User blocked.' : 'User unblocked.');
        $this->back('/admin/users');
    }
}
