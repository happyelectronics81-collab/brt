<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Mail;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index(): never
    {
        $this->adminView('admin/tickets/index', ['tickets' => (new Ticket())->listAll()]);
    }

    public function show(string $id): never
    {
        $t = (new Ticket())->find((int) $id);
        if (!$t) {
            Response::abort(404);
        }
        $this->adminView('admin/tickets/show', ['ticket' => $t]);
    }

    public function reply(string $id): never
    {
        $response = trim((string) Request::post('response', ''));
        if ($response === '') {
            Session::flash('danger', 'Please write a reply.');
            $this->back('/admin/tickets/' . $id);
        }
        $tm = new Ticket();
        $ticket = $tm->find((int) $id);
        if (!$ticket) {
            Response::abort(404);
        }
        $tm->update((int) $id, ['response' => $response, 'status' => 'answered']);
        Mail::send($ticket['email'], 'Re: ' . $ticket['subject'], nl2br(e($response)));
        Session::flash('success', 'Reply sent and ticket marked as answered.');
        $this->redirect('/admin/tickets/' . $id);
    }
}
