<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index(): never
    {
        $this->adminView('admin/faqs/index', ['faqs' => (new Faq())->listOrdered()]);
    }

    public function store(): never
    {
        $q = trim((string) Request::post('question', ''));
        $a = trim((string) Request::post('answer', ''));
        if ($q === '' || $a === '') {
            Session::flash('danger', 'Both question and answer are required.');
            $this->redirect('/admin/faqs');
        }
        (new Faq())->insert(['question' => $q, 'answer' => $a, 'position' => (int) Request::post('position', 0)]);
        Session::flash('success', 'FAQ added.');
        $this->redirect('/admin/faqs');
    }

    public function update(string $id): never
    {
        (new Faq())->update((int) $id, [
            'question' => trim((string) Request::post('question', '')),
            'answer'   => trim((string) Request::post('answer', '')),
            'position' => (int) Request::post('position', 0),
        ]);
        Session::flash('success', 'FAQ updated.');
        $this->redirect('/admin/faqs');
    }

    public function destroy(string $id): never
    {
        (new Faq())->delete((int) $id);
        Session::flash('success', 'FAQ deleted.');
        $this->redirect('/admin/faqs');
    }
}
