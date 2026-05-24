<?php
require __DIR__ . '/../app/bootstrap.php';

use App\Core\DB;

$pdo = DB::pdo();
echo "Seeding...\n";

// Settings
$settings = [
    'site_name'     => 'ohhyess',
    'site_tagline'  => 'Premium digital products. Instant downloads.',
    'currency'      => 'USD',
    'tax_percent'   => '0',
    'footer_text'   => '© ' . date('Y') . ' ohhyess — Crafted for digital creators.',
    'support_email' => 'support@ohhyess.test',
    'payment_default' => 'stripe',
];
foreach ($settings as $k => $v) {
    $exists = DB::fetch('SELECT id FROM settings WHERE key_name = :k', ['k' => $k]);
    if ($exists) {
        DB::run('UPDATE settings SET value = :v WHERE key_name = :k', ['v' => $v, 'k' => $k]);
    } else {
        DB::run('INSERT INTO settings (key_name, value) VALUES (:k, :v)', ['k' => $k, 'v' => $v]);
    }
}

// Admin + demo user
$users = [
    ['name' => 'Admin', 'email' => 'admin@ohhyess.test', 'password' => 'admin123', 'role' => 'admin'],
    ['name' => 'Demo User', 'email' => 'demo@ohhyess.test', 'password' => 'demo1234', 'role' => 'user'],
];
foreach ($users as $u) {
    $exists = DB::fetch('SELECT id FROM users WHERE email = :e', ['e' => $u['email']]);
    if (!$exists) {
        DB::run(
            'INSERT INTO users (name, email, password_hash, role) VALUES (:n,:e,:p,:r)',
            ['n' => $u['name'], 'e' => $u['email'], 'p' => password_hash($u['password'], PASSWORD_BCRYPT), 'r' => $u['role']]
        );
        echo "  user: {$u['email']} / {$u['password']}\n";
    }
}

// Categories
$categories = [
    ['name' => 'Templates',     'slug' => 'templates'],
    ['name' => 'eBooks',        'slug' => 'ebooks'],
    ['name' => 'Plugins',       'slug' => 'plugins'],
    ['name' => 'Design Assets', 'slug' => 'design-assets'],
    ['name' => 'Courses',       'slug' => 'courses'],
];
foreach ($categories as $c) {
    if (!DB::fetch('SELECT id FROM categories WHERE slug = :s', ['s' => $c['slug']])) {
        DB::run('INSERT INTO categories (name, slug) VALUES (:n, :s)', ['n' => $c['name'], 's' => $c['slug']]);
    }
}

// Products
$products = [
    [
        'category' => 'templates',
        'title' => 'Aurora Landing Page Kit',
        'short_desc' => 'A pixel-perfect MDBootstrap landing page kit with 12 ready-made sections.',
        'description' => "Aurora is a beautiful, modern landing page kit built with MDBootstrap. Includes 12 reusable sections: hero, features, pricing, testimonials, FAQ, CTA, and more. Fully responsive, dark mode ready, and easy to customise.\n\nWhat's inside:\n- 12 landing sections\n- Sass source\n- Figma file\n- Documentation",
        'price' => 29,
        'compare_price' => 49,
        'cover_image' => 'aurora.svg',
    ],
    [
        'category' => 'ebooks',
        'title' => 'Mastering Indie SaaS',
        'short_desc' => 'A 200-page guide to launching, pricing, and scaling a one-person SaaS.',
        'description' => "Mastering Indie SaaS is the definitive guide for solo founders. Cover everything from idea validation, lean MVP development, pricing psychology, content marketing, to growing past $10k MRR — all distilled from real case studies.",
        'price' => 19,
        'compare_price' => 29,
        'cover_image' => 'ebook.svg',
    ],
    [
        'category' => 'plugins',
        'title' => 'AnalyticsKit PHP Plugin',
        'short_desc' => 'Drop-in analytics tracking plugin for any PHP application.',
        'description' => "AnalyticsKit is a drop-in privacy-friendly analytics tracker for PHP apps. No external services, no cookies, no GDPR headaches. Real-time dashboard included.",
        'price' => 39,
        'cover_image' => 'plugin.svg',
    ],
    [
        'category' => 'design-assets',
        'title' => 'Lumen Icon Pack — 500 icons',
        'short_desc' => '500 hand-crafted dual-tone icons in SVG, AI, and Figma.',
        'description' => "Lumen is a collection of 500 dual-tone icons in 8 categories: navigation, commerce, social, finance, productivity, media, devices, and brands. Delivered as SVG, Adobe Illustrator, and Figma libraries.",
        'price' => 24,
        'compare_price' => 39,
        'cover_image' => 'icons.svg',
    ],
    [
        'category' => 'courses',
        'title' => 'Full-Stack PHP in 30 Days',
        'short_desc' => 'A self-paced video course that takes you from zero to deploying a full-stack PHP app.',
        'description' => "30-day self-paced course with 60+ video lessons. Build a full e-commerce app from scratch using PHP 8, PDO, MySQL, and MDBootstrap. Includes quizzes, source code, and certificate.",
        'price' => 79,
        'compare_price' => 129,
        'cover_image' => 'course.svg',
    ],
    [
        'category' => 'templates',
        'title' => 'Stellar Admin Dashboard',
        'short_desc' => 'A production-ready admin dashboard template for SaaS products.',
        'description' => "Stellar is a feature-complete admin dashboard with 40+ components, 8 pre-built pages, dark/light mode, and full RTL support. Built on top of MDBootstrap Pro.",
        'price' => 49,
        'compare_price' => 89,
        'cover_image' => 'admin.svg',
    ],
    [
        'category' => 'plugins',
        'title' => 'PayBridge — Universal Payments',
        'short_desc' => 'One API to rule Stripe, Razorpay, and PayPal in your PHP project.',
        'description' => "PayBridge gives you a single unified API across the three biggest payment gateways. Stop writing per-gateway code — focus on selling. Includes webhook handling, refunds, and subscriptions.",
        'price' => 59,
        'cover_image' => 'paybridge.svg',
    ],
    [
        'category' => 'ebooks',
        'title' => 'The Side Project Playbook',
        'short_desc' => 'Frameworks, templates, and tactics to ship side projects in weekends.',
        'description' => "Stop starting and never finishing. The Side Project Playbook is your no-fluff guide to shipping high-quality side projects in tight timeboxes. Includes templates, checklists, and 20 case studies.",
        'price' => 14,
        'cover_image' => 'sideproject.svg',
    ],
];

foreach ($products as $p) {
    if (DB::fetch('SELECT id FROM products WHERE title = :t', ['t' => $p['title']])) {
        continue;
    }
    $cat = DB::fetch('SELECT id FROM categories WHERE slug = :s', ['s' => $p['category']]);
    DB::run(
        'INSERT INTO products (category_id, title, slug, description, short_desc, price, compare_price, cover_image, status, popularity)
         VALUES (:c, :t, :s, :d, :sd, :p, :cp, :cov, :st, :pop)',
        [
            'c' => $cat['id'] ?? null,
            't' => $p['title'],
            's' => slugify($p['title']),
            'd' => $p['description'],
            'sd' => $p['short_desc'],
            'p' => $p['price'],
            'cp' => $p['compare_price'] ?? null,
            'cov' => $p['cover_image'] ?? null,
            'st' => 'active',
            'pop' => random_int(50, 1000),
        ]
    );
}

// FAQs
$faqs = [
    ['How do I receive my digital product?',  'Right after a successful payment, your product appears in My Orders → Downloads. Each download link is securely signed and tied to your account.'],
    ['Do you offer refunds?',                  'We offer a 14-day money-back guarantee for any product that does not match its description. Contact support to start a refund.'],
    ['Can I use the products commercially?',   'Most products include a commercial license. Check the product description for the exact license terms.'],
    ['Which payment methods do you accept?',   'We accept all major cards via Stripe, plus Razorpay and PayPal where enabled.'],
    ['Are downloads unlimited?',                'Yes — you can re-download any purchased product anytime from your account.'],
];
foreach ($faqs as $i => $f) {
    if (!DB::fetch('SELECT id FROM faqs WHERE question = :q', ['q' => $f[0]])) {
        DB::run('INSERT INTO faqs (question, answer, position) VALUES (:q,:a,:p)', ['q' => $f[0], 'a' => $f[1], 'p' => $i]);
    }
}

// Testimonials
$testimonials = [
    ['Sarah Chen',       'Indie Maker',          'ohhyess is now my go-to for premium templates. The download experience is buttery smooth.'],
    ['Marcus Reed',      'Freelance Developer',  'I bought three plugins in one weekend. The quality is consistently great.'],
    ['Priya Nair',       'Design Lead, Studio',  'The icon pack saved us hours. The dual-tone style is unique and gorgeous.'],
];
foreach ($testimonials as $i => $t) {
    if (!DB::fetch('SELECT id FROM testimonials WHERE name = :n', ['n' => $t[0]])) {
        DB::run('INSERT INTO testimonials (name, role, quote, position) VALUES (:n,:r,:q,:p)', ['n' => $t[0], 'r' => $t[1], 'q' => $t[2], 'p' => $i]);
    }
}

// Coupons
foreach ([
    ['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'usage_limit' => null],
    ['code' => 'LAUNCH25',  'type' => 'percent', 'value' => 25, 'usage_limit' => 100],
] as $c) {
    if (!DB::fetch('SELECT id FROM coupons WHERE code = :c', ['c' => $c['code']])) {
        DB::run(
            'INSERT INTO coupons (code, type, value, usage_limit, active) VALUES (:c,:t,:v,:u,1)',
            ['c' => $c['code'], 't' => $c['type'], 'v' => $c['value'], 'u' => $c['usage_limit']]
        );
    }
}

echo "Seeded.\n";
echo "  Admin: admin@ohhyess.test / admin123\n";
echo "  User:  demo@ohhyess.test  / demo1234\n";
