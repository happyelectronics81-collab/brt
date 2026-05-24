<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\DB;
use App\Core\Request;
use App\Core\Session;
use App\Models\Coupon;
use App\Models\Download;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function index(): never
    {
        [$items, $totals] = CartController::buildCart();
        if (empty($items)) {
            Session::flash('warning', 'Your cart is empty.');
            $this->redirect('/products');
        }
        $gateway = (string) (setting('payment_default', config('payments.default', 'stripe')));
        $this->view('site/checkout', [
            'items'      => $items,
            'totals'     => $totals,
            'gateway'    => $gateway,
            'gateways'   => array_keys((array) config('payments.gateways', [])),
        ]);
    }

    public function place(): never
    {
        [$items, $totals] = CartController::buildCart();
        if (empty($items)) {
            Session::flash('warning', 'Your cart is empty.');
            $this->redirect('/products');
        }

        $gateway = (string) Request::post('gateway', setting('payment_default', 'stripe'));
        $user    = Auth::user();
        $om      = new Order();
        $oim     = new OrderItem();
        $dm      = new Download();

        DB::pdo()->beginTransaction();
        try {
            $orderNumber = $om->generateOrderNumber();
            $orderId = (int) $om->insert([
                'user_id'        => (int) $user['id'],
                'order_number'   => $orderNumber,
                'subtotal'       => $totals['subtotal'],
                'discount'       => $totals['discount'],
                'tax'            => $totals['tax'],
                'total'          => $totals['total'],
                'currency'       => (string) setting('currency', config('app.currency', 'USD')),
                'coupon_code'    => $totals['coupon']['code'] ?? null,
                'status'         => 'paid', // demo mode — gateway integration stubbed
                'payment_gateway'=> $gateway,
                'transaction_id' => 'demo_' . strtolower(bin2hex(random_bytes(8))),
            ]);

            $productIds = [];
            foreach ($items as $row) {
                $oim->insert([
                    'order_id'   => $orderId,
                    'product_id' => (int) $row['product']['id'],
                    'title'      => $row['product']['title'],
                    'price'      => (float) $row['product']['price'],
                    'quantity'   => (int) $row['quantity'],
                ]);
                DB::run('UPDATE products SET popularity = popularity + :q WHERE id = :id', [
                    'q' => (int) $row['quantity'], 'id' => (int) $row['product']['id'],
                ]);
                $productIds[] = (int) $row['product']['id'];
            }

            $dm->recordForOrder($orderId, (int) $user['id'], $productIds);
            if (!empty($totals['coupon'])) {
                (new Coupon())->incrementUse((int) $totals['coupon']['id']);
            }

            DB::pdo()->commit();
        } catch (\Throwable $e) {
            DB::pdo()->rollBack();
            Session::flash('danger', 'Payment failed: ' . $e->getMessage());
            $this->redirect('/checkout');
        }

        unset($_SESSION['cart'], $_SESSION['coupon']);
        Session::flash('success', 'Payment successful — your downloads are ready!');
        $this->redirect('/checkout/success/' . $orderId);
    }

    public function success(string $orderId): never
    {
        $user  = Auth::user();
        $order = (new Order())->findForUser((int) $orderId, (int) $user['id']);
        if (!$order) {
            $this->redirect('/account/orders');
        }
        $items = (new Order())->items((int) $order['id']);
        $this->view('site/checkout_success', ['order' => $order, 'items' => $items]);
    }
}
