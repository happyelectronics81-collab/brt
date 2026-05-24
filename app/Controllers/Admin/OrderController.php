<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(): never
    {
        $this->adminView('admin/orders/index', [
            'orders' => (new Order())->listAdmin(),
        ]);
    }

    public function show(string $id): never
    {
        $om = new Order();
        $order = $om->find((int) $id);
        if (!$order) {
            Response::abort(404);
        }
        $items = $om->items((int) $order['id']);
        $this->adminView('admin/orders/show', ['order' => $order, 'items' => $items]);
    }

    public function refund(string $id): never
    {
        $om = new Order();
        $order = $om->find((int) $id);
        if (!$order) {
            Response::abort(404);
        }
        $om->update((int) $order['id'], ['status' => 'refunded']);
        Session::flash('success', 'Order marked as refunded.');
        $this->redirect('/admin/orders/' . $id);
    }
}
