<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index(): never
    {
        $this->adminView('admin/coupons/index', ['coupons' => (new Coupon())->all('created_at DESC')]);
    }

    public function create(): never
    {
        $this->adminView('admin/coupons/form');
    }

    public function store(): never
    {
        $code  = strtoupper(trim((string) Request::post('code', '')));
        $type  = Request::post('type', 'percent') === 'flat' ? 'flat' : 'percent';
        $value = (float) Request::post('value', 0);
        $usageLimit = Request::post('usage_limit', '');
        $expiresAt  = Request::post('expires_at', '');

        if ($code === '' || $value <= 0) {
            Session::flash('danger', 'Please enter a code and a positive value.');
            $this->redirect('/admin/coupons/new');
        }

        (new Coupon())->insert([
            'code'        => $code,
            'type'        => $type,
            'value'       => $value,
            'usage_limit' => $usageLimit === '' ? null : (int) $usageLimit,
            'expires_at'  => $expiresAt === '' ? null : (string) $expiresAt,
            'active'      => 1,
        ]);
        Session::flash('success', 'Coupon created.');
        $this->redirect('/admin/coupons');
    }

    public function destroy(string $id): never
    {
        (new Coupon())->delete((int) $id);
        Session::flash('success', 'Coupon deleted.');
        $this->redirect('/admin/coupons');
    }
}
