<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Ticket;

class SupportController extends Controller
{
    public function showContact(): never
    {
        $this->view('site/contact');
    }

    public function submitContact(): never
    {
        $name    = trim((string) Request::post('name', ''));
        $email   = trim((string) Request::post('email', ''));
        $subject = trim((string) Request::post('subject', ''));
        $message = trim((string) Request::post('message', ''));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
            Session::flash('danger', 'Please fill in every field with valid information.');
            $this->redirect('/contact');
        }

        $user = Auth::user();
        (new Ticket())->insert([
            'user_id' => $user ? (int) $user['id'] : null,
            'name'    => $name,
            'email'   => $email,
            'subject' => $subject,
            'message' => $message,
        ]);
        Session::flash('success', 'Thanks! We will get back to you within 24h.');
        $this->redirect('/contact');
    }
}
