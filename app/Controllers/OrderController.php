<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Core\Signer;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(): never
    {
        $user = Auth::user();
        $orders = (new Order())->userOrders((int) $user['id']);
        $this->view('account/orders', ['orders' => $orders]);
    }

    public function show(string $id): never
    {
        $user = Auth::user();
        $om = new Order();
        $order = $om->findForUser((int) $id, (int) $user['id']);
        if (!$order) {
            Response::abort(404);
        }
        $items = $om->items((int) $order['id']);

        $tokens = [];
        if ($order['status'] === 'paid') {
            foreach ($items as $it) {
                $tokens[(int) $it['product_id']] = Signer::sign([
                    'u' => (int) $user['id'],
                    'p' => (int) $it['product_id'],
                    'o' => (int) $order['id'],
                ], 60 * 60 * 24 * 7);
            }
        }
        $this->view('account/order_show', ['order' => $order, 'items' => $items, 'tokens' => $tokens]);
    }

    public function invoice(string $id): never
    {
        $user = Auth::user();
        $om = new Order();
        $order = $om->findForUser((int) $id, (int) $user['id']);
        if (!$order) {
            Response::abort(404);
        }
        $items = $om->items((int) $order['id']);
        header('Content-Type: text/html; charset=utf-8');
        echo \App\Core\View::renderRaw('account/invoice', ['order' => $order, 'items' => $items, 'user' => $user]);
        exit;
    }
}
