<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Mail;
use App\Core\Request;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): never
    {
        $this->view('auth/login', [], 'auth');
    }

    public function login(): never
    {
        $email    = strtolower(trim((string) Request::post('email', '')));
        $password = (string) Request::post('password', '');
        $um = new User();
        $user = $um->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            Session::flash('danger', 'Invalid email or password.');
            $_SESSION['_old'] = ['email' => $email];
            $this->redirect('/login');
        }
        if ((int) $user['is_blocked'] === 1) {
            Session::flash('danger', 'This account has been blocked.');
            $this->redirect('/login');
        }
        Auth::login((int) $user['id']);
        Session::flash('success', 'Welcome back, ' . $user['name'] . '!');
        $intended = Session::get('_intended');
        if ($intended) {
            Session::forget('_intended');
            $this->redirect($intended);
        }
        $this->redirect($user['role'] === 'admin' || $user['role'] === 'editor' ? '/admin' : '/');
    }

    public function showSignup(): never
    {
        $this->view('auth/signup', [], 'auth');
    }

    public function signup(): never
    {
        $name     = trim((string) Request::post('name', ''));
        $email    = strtolower(trim((string) Request::post('email', '')));
        $password = (string) Request::post('password', '');
        $confirm  = (string) Request::post('password_confirm', '');

        $errors = [];
        if ($name === '' || mb_strlen($name) < 2) {
            $errors[] = 'Please enter your name.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        $um = new User();
        if (!$errors && $um->findByEmail($email)) {
            $errors[] = 'An account with this email already exists.';
        }

        if ($errors) {
            foreach ($errors as $e) {
                Session::flash('danger', $e);
            }
            $_SESSION['_old'] = ['name' => $name, 'email' => $email];
            $this->redirect('/signup');
        }

        $id = $um->create($name, $email, $password, 'user');
        Auth::login($id);
        Session::flash('success', 'Welcome to ohhyess, ' . $name . '!');
        $this->redirect('/');
    }

    public function showForgot(): never
    {
        $this->view('auth/forgot', [], 'auth');
    }

    public function forgot(): never
    {
        $email = strtolower(trim((string) Request::post('email', '')));
        $um = new User();
        $user = $um->findByEmail($email);
        if ($user) {
            $token   = bin2hex(random_bytes(32));
            $expires = time() + 3600;
            $um->setResetToken((int) $user['id'], $token, $expires);
            $link = (string) config('app.url') . '/reset/' . $token;
            Mail::send(
                $email,
                'Reset your ohhyess password',
                'Click here to reset your password: <a href="' . $link . '">' . $link . '</a><br>This link expires in 1 hour.'
            );
        }
        Session::flash('success', 'If an account with that email exists, we just sent a reset link.');
        $this->redirect('/forgot');
    }

    public function showReset(string $token): never
    {
        $user = (new User())->findByResetToken($token);
        if (!$user) {
            Session::flash('danger', 'This reset link is invalid or has expired.');
            $this->redirect('/forgot');
        }
        $this->view('auth/reset', ['token' => $token], 'auth');
    }

    public function reset(): never
    {
        $token    = (string) Request::post('token', '');
        $password = (string) Request::post('password', '');
        $confirm  = (string) Request::post('password_confirm', '');

        if (strlen($password) < 6 || $password !== $confirm) {
            Session::flash('danger', 'Passwords must match and be at least 6 characters.');
            $this->redirect('/reset/' . $token);
        }

        $um = new User();
        $user = $um->findByResetToken($token);
        if (!$user) {
            Session::flash('danger', 'This reset link is invalid or has expired.');
            $this->redirect('/forgot');
        }
        $um->updatePassword((int) $user['id'], $password);
        $um->clearResetToken((int) $user['id']);
        Session::flash('success', 'Your password has been reset. Please log in.');
        $this->redirect('/login');
    }

    public function logout(): never
    {
        Auth::logout();
        Session::destroy();
        $this->redirect('/');
    }
}
