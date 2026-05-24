<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index(): never
    {
        $this->adminView('admin/settings/index', ['settings' => (new Setting())->all()]);
    }

    public function update(): never
    {
        $sm = new Setting();
        $keys = [
            'site_name', 'site_tagline', 'currency', 'tax_percent', 'footer_text',
            'support_email', 'payment_default',
            'stripe_public_key', 'stripe_secret_key',
            'razorpay_key_id', 'razorpay_key_secret',
            'paypal_client_id', 'paypal_secret',
            'email_order_confirmation', 'email_failed_payment',
        ];
        foreach ($keys as $k) {
            $sm->set($k, Request::post($k) !== null ? (string) Request::post($k) : null);
        }
        Session::flash('success', 'Settings saved.');
        $this->redirect('/admin/settings');
    }
}
