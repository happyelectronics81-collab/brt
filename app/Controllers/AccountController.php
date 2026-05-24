<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\User;

class AccountController extends Controller
{
    public function profile(): never
    {
        $this->view('account/profile', ['user' => Auth::user()]);
    }

    public function updateProfile(): never
    {
        $user = Auth::user();
        $name  = trim((string) Request::post('name', ''));
        $email = strtolower(trim((string) Request::post('email', '')));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('danger', 'Please provide a valid name and email.');
            $this->redirect('/account');
        }
        $um = new User();
        $other = $um->findByEmail($email);
        if ($other && (int) $other['id'] !== (int) $user['id']) {
            Session::flash('danger', 'That email is already in use.');
            $this->redirect('/account');
        }
        $um->update((int) $user['id'], ['name' => $name, 'email' => $email]);
        Session::flash('success', 'Profile updated.');
        $this->redirect('/account');
    }

    public function updatePassword(): never
    {
        $user = Auth::user();
        $current = (string) Request::post('current_password', '');
        $new     = (string) Request::post('new_password', '');
        $confirm = (string) Request::post('new_password_confirm', '');

        if (!password_verify($current, $user['password_hash'])) {
            Session::flash('danger', 'Current password is incorrect.');
            $this->redirect('/account');
        }
        if (strlen($new) < 6 || $new !== $confirm) {
            Session::flash('danger', 'New password must be at least 6 characters and match the confirmation.');
            $this->redirect('/account');
        }
        (new User())->updatePassword((int) $user['id'], $new);
        Session::flash('success', 'Password updated.');
        $this->redirect('/account');
    }
}
