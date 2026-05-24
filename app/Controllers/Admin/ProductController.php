<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(): never
    {
        $this->adminView('admin/products/index', [
            'products' => (new Product())->listAdmin(),
        ]);
    }

    public function create(): never
    {
        $this->adminView('admin/products/form', [
            'product'    => null,
            'categories' => (new Category())->all('name ASC'),
        ]);
    }

    public function store(): never
    {
        $data = $this->validate();
        $coverImage = $this->handleImageUpload('cover_image');
        $filePath   = $this->handleFileUpload('digital_file');

        $insert = [
            'category_id'   => $data['category_id'] ?: null,
            'title'         => $data['title'],
            'slug'          => slugify($data['title']) . '-' . substr(bin2hex(random_bytes(2)), 0, 4),
            'description'   => $data['description'],
            'short_desc'    => $data['short_desc'],
            'price'         => $data['price'],
            'compare_price' => $data['compare_price'],
            'status'        => $data['status'],
        ];
        if ($coverImage) {
            $insert['cover_image'] = $coverImage;
        }
        if ($filePath) {
            $insert['file_path'] = $filePath;
        }
        (new Product())->insert($insert);
        Session::flash('success', 'Product created.');
        $this->redirect('/admin/products');
    }

    public function edit(string $id): never
    {
        $product = (new Product())->find((int) $id);
        if (!$product) {
            Response::abort(404);
        }
        $this->adminView('admin/products/form', [
            'product'    => $product,
            'categories' => (new Category())->all('name ASC'),
        ]);
    }

    public function update(string $id): never
    {
        $pm = new Product();
        $product = $pm->find((int) $id);
        if (!$product) {
            Response::abort(404);
        }
        $data = $this->validate();
        $update = [
            'category_id'   => $data['category_id'] ?: null,
            'title'         => $data['title'],
            'description'   => $data['description'],
            'short_desc'    => $data['short_desc'],
            'price'         => $data['price'],
            'compare_price' => $data['compare_price'],
            'status'        => $data['status'],
        ];
        $coverImage = $this->handleImageUpload('cover_image');
        if ($coverImage) {
            $update['cover_image'] = $coverImage;
        }
        $filePath = $this->handleFileUpload('digital_file');
        if ($filePath) {
            $update['file_path'] = $filePath;
        }
        $pm->update((int) $id, $update);
        Session::flash('success', 'Product updated.');
        $this->redirect('/admin/products');
    }

    public function destroy(string $id): never
    {
        (new Product())->delete((int) $id);
        Session::flash('success', 'Product deleted.');
        $this->redirect('/admin/products');
    }

    private function validate(): array
    {
        $title       = trim((string) Request::post('title', ''));
        $description = trim((string) Request::post('description', ''));
        $shortDesc   = trim((string) Request::post('short_desc', ''));
        $price       = (float) Request::post('price', 0);
        $comparePriceRaw = Request::post('compare_price', '');
        $comparePrice = $comparePriceRaw === '' || $comparePriceRaw === null ? null : (float) $comparePriceRaw;
        $categoryId  = (int) Request::post('category_id', 0);
        $status      = Request::post('status', 'active') === 'inactive' ? 'inactive' : 'active';

        if ($title === '' || $shortDesc === '' || $description === '' || $price < 0) {
            Session::flash('danger', 'Please fill in title, short description, description and a non-negative price.');
            $this->back('/admin/products');
        }
        return compact('title', 'description', 'shortDesc', 'price', 'comparePrice', 'categoryId', 'status') + [
            'category_id'   => $categoryId,
            'short_desc'    => $shortDesc,
            'compare_price' => $comparePrice,
        ];
    }

    private function handleImageUpload(string $field): ?string
    {
        $file = $_FILES[$field] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            Session::flash('warning', 'Image upload error.');
            return null;
        }
        $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp', 'image/svg+xml' => 'svg', 'image/gif' => 'gif'];
        $mime = mime_content_type($file['tmp_name']) ?: '';
        if (!isset($allowed[$mime])) {
            Session::flash('warning', 'Unsupported image type.');
            return null;
        }
        $name = 'product-' . time() . '-' . bin2hex(random_bytes(3)) . '.' . $allowed[$mime];
        $dir = BASE_PATH . '/public/uploads';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        move_uploaded_file($file['tmp_name'], $dir . '/' . $name);
        return 'uploads/' . $name;
    }

    private function handleFileUpload(string $field): ?string
    {
        $file = $_FILES[$field] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            Session::flash('warning', 'Digital file upload error.');
            return null;
        }
        $name = 'product-' . time() . '-' . bin2hex(random_bytes(4)) . '-' . preg_replace('~[^A-Za-z0-9._-]+~', '_', $file['name']);
        $dir = BASE_PATH . '/storage/files';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        move_uploaded_file($file['tmp_name'], $dir . '/' . $name);
        return $name;
    }
}
