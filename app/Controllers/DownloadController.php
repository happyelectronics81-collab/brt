<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Core\Signer;
use App\Models\Download;
use App\Models\Product;

class DownloadController extends Controller
{
    public function serve(string $token): never
    {
        $payload = Signer::verify($token);
        if (!$payload) {
            Response::abort(403, 'This download link is invalid or has expired.');
        }
        $userId    = (int) ($payload['u'] ?? 0);
        $productId = (int) ($payload['p'] ?? 0);

        if (!Auth::check() || (int) (Auth::user()['id'] ?? 0) !== $userId) {
            Response::abort(403, 'Please sign in with the account that purchased this product.');
        }

        $product = (new Product())->find($productId);
        if (!$product) {
            Response::abort(404);
        }

        $dl = (new Download())->findForUserAndProduct($userId, $productId);
        if (!$dl) {
            Response::abort(403, 'You have not purchased this product.');
        }
        (new Download())->increment((int) $dl['id']);

        $filename = $product['file_path'] ?? null;
        $path = $filename ? BASE_PATH . '/storage/files/' . $filename : null;
        if (!$filename || !is_file((string) $path)) {
            $stub = "Thank you for purchasing \"{$product['title']}\".\n\n"
                  . "This is a demo digital product. In production, the actual file you uploaded in admin\n"
                  . "(stored under storage/files/, outside the web root) would be streamed here via this\n"
                  . "signed one-shot URL.\n\n"
                  . "Order context: user_id={$userId}, product_id={$productId}, downloads={$dl['download_count']}\n";
            header('Content-Type: text/plain; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . slugify($product['title']) . '.txt"');
            echo $stub;
            exit;
        }

        $mime = mime_content_type((string) $path) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize((string) $path));
        header('Content-Disposition: attachment; filename="' . basename((string) $filename) . '"');
        header('X-Robots-Tag: noindex');
        readfile((string) $path);
        exit;
    }
}
