<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Coupon;
use App\Models\Product;

class CartController extends Controller
{
    public function index(): never
    {
        [$items, $totals] = $this->buildCart();
        $this->view('site/cart', ['items' => $items, 'totals' => $totals]);
    }

    public function add(): never
    {
        $id = (int) Request::post('product_id', 0);
        $qty = max(1, (int) Request::post('quantity', 1));
        if ($id <= 0) {
            $this->back('/products');
        }
        $product = (new Product())->find($id);
        if (!$product || $product['status'] !== 'active') {
            Session::flash('danger', 'Product not available.');
            $this->redirect('/products');
        }
        $cart = $_SESSION['cart'] ?? [];
        $cart[$id] = ($cart[$id] ?? 0) + $qty;
        $_SESSION['cart'] = $cart;
        Session::flash('success', $product['title'] . ' added to cart.');
        if (Request::post('redirect') === 'cart') {
            $this->redirect('/cart');
        }
        $this->back('/products');
    }

    public function update(): never
    {
        $items = (array) Request::post('items', []);
        $cart = [];
        foreach ($items as $pid => $qty) {
            $pid = (int) $pid;
            $qty = (int) $qty;
            if ($pid > 0 && $qty > 0) {
                $cart[$pid] = $qty;
            }
        }
        $_SESSION['cart'] = $cart;
        Session::flash('success', 'Cart updated.');
        $this->redirect('/cart');
    }

    public function remove(): never
    {
        $id = (int) Request::post('product_id', 0);
        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        $this->redirect('/cart');
    }

    public function applyCoupon(): never
    {
        $code = strtoupper(trim((string) Request::post('code', '')));
        $coupon = (new Coupon())->findValid($code);
        if (!$coupon) {
            Session::flash('danger', 'Invalid or expired coupon.');
        } else {
            $_SESSION['coupon'] = $coupon;
            Session::flash('success', 'Coupon ' . $code . ' applied!');
        }
        $this->back('/cart');
    }

    public function clearCoupon(): never
    {
        unset($_SESSION['coupon']);
        $this->back('/cart');
    }

    public static function buildCart(): array
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            return [[], ['subtotal' => 0, 'discount' => 0, 'tax' => 0, 'total' => 0, 'coupon' => null]];
        }
        $products = (new Product())->findMany(array_keys($cart));
        $items = [];
        $subtotal = 0;
        foreach ($products as $p) {
            $qty = (int) ($cart[$p['id']] ?? 0);
            if ($qty <= 0) {
                continue;
            }
            $line = (float) $p['price'] * $qty;
            $subtotal += $line;
            $items[] = ['product' => $p, 'quantity' => $qty, 'line_total' => $line];
        }

        $discount = 0;
        $coupon   = $_SESSION['coupon'] ?? null;
        if ($coupon) {
            $fresh = (new Coupon())->findValid($coupon['code']);
            if (!$fresh) {
                unset($_SESSION['coupon']);
                $coupon = null;
            } else {
                $coupon = $fresh;
                $discount = (new Coupon())->calcDiscount($fresh, $subtotal);
            }
        }

        $taxPercent = (float) setting('tax_percent', 0);
        $tax = round(($subtotal - $discount) * $taxPercent / 100, 2);
        $total = max(0, $subtotal - $discount + $tax);

        return [$items, [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax'      => $tax,
            'total'    => $total,
            'coupon'   => $coupon,
        ]];
    }
}
