<?php
$menu = [
    'burger' => ['name' => 'The Classic', 'description' => 'Juicy beef, cheddar, crisp lettuce, tomato & our signature sauce.', 'price' => 899, 'category' => 'Burgers', 'emoji' => '🍔', 'tag' => 'BEST SELLER'],
    'chicken' => ['name' => 'Crispy Chicken', 'description' => 'Golden crunchy chicken, cool slaw, pickles & creamy mayo.', 'price' => 799, 'category' => 'Burgers', 'emoji' => '🍗', 'tag' => 'CRISPY'],
    'fries' => ['name' => 'Loaded Fries', 'description' => 'Hot golden fries with a sprinkle of sea salt.', 'price' => 399, 'category' => 'Sides', 'emoji' => '🍟', 'tag' => 'FAN FAVORITE'],
    'nuggets' => ['name' => 'Chicken Bites', 'description' => 'Six bite-sized crispy chicken pieces, perfect for sharing.', 'price' => 549, 'category' => 'Sides', 'emoji' => '🍗', 'tag' => '6 PIECES'],
    'drink' => ['name' => 'Iced Cola', 'description' => 'Ice-cold, fizzy refreshment to go with your meal.', 'price' => 249, 'category' => 'Drinks', 'emoji' => '🥤', 'tag' => '16 OZ'],
    'shake' => ['name' => 'Vanilla Shake', 'description' => 'Thick, creamy vanilla shake made for the sweet tooth.', 'price' => 449, 'category' => 'Drinks', 'emoji' => '🍦', 'tag' => 'SWEET TREAT'],
];

$quantities = array_fill_keys(array_keys($menu), 0);
$name = '';
$address = '';
$errors = [];
$orderPlaced = false;
$total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawName = $_POST['name'] ?? '';
    $rawAddress = $_POST['address'] ?? '';
    $name = is_string($rawName) ? trim($rawName) : '';
    $address = is_string($rawAddress) ? trim($rawAddress) : '';
    $submittedQuantities = $_POST['qty'] ?? [];

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }
    if ($address === '') {
        $errors[] = 'Please enter a delivery address.';
    }

    foreach ($menu as $key => $item) {
        $value = is_array($submittedQuantities) ? ($submittedQuantities[$key] ?? '0') : '0';
        $quantity = is_string($value) ? filter_var($value, FILTER_VALIDATE_INT) : false;
        if ($quantity === false || $quantity < 0 || $quantity > 99) {
            $errors[] = 'Each quantity must be a whole number from 0 to 99.';
            $quantity = 0;
        }
        $quantities[$key] = $quantity;
        $total += $quantity * $item['price'];
    }

    if ($total === 0) {
        $errors[] = 'Please add at least one tasty item to your order.';
    }

    $orderPlaced = count($errors) === 0;
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($cents)
{
    return '$' . number_format($cents / 100, 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#191817">
    <title>Crave - Good food, good mood</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #24211f;
            --muted: #827a73;
            --paper: #fffdf9;
            --canvas: #f7f4ef;
            --line: #eee9e2;
            --red: #e7442e;
            --red-dark: #c93422;
            --green: #41845b;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink);
            background: var(--canvas);
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-width: 320px; }
        button, input { font: inherit; }
        button { cursor: pointer; }
        .topbar { background: #191817; color: white; }
        .nav {
            width: min(1180px, calc(100% - 40px));
            min-height: 76px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .brand { display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; font-size: 1.35rem; font-weight: 900; letter-spacing: -.06em; }
        .brand-mark { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 12px; background: var(--red); font-size: 1.1rem; }
        .nav-note { color: #d3cdc7; font-size: .88rem; }
        .hero {
            position: relative;
            overflow: hidden;
            color: white;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(255, 190, 92, .35), transparent 28%),
                radial-gradient(ellipse at 12% 100%, rgba(117, 30, 20, .5), transparent 42%),
                linear-gradient(115deg, #a9281d, #e7442e 62%, #ef7040);
        }
        .hero-inner {
            width: min(1180px, calc(100% - 40px));
            min-height: 270px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .hero-copy { max-width: 590px; padding: 38px 0; }
        .eyebrow { margin: 0 0 12px; font-size: .75rem; font-weight: 800; letter-spacing: .16em; text-transform: uppercase; }
        .hero h1 { margin: 0; font-size: clamp(2.4rem, 6vw, 4.5rem); line-height: .98; letter-spacing: -.065em; }
        .hero p { max-width: 430px; margin: 16px 0 0; color: #ffe6dc; font-size: 1.05rem; line-height: 1.55; }
        .hero-art { position: relative; display: grid; width: 220px; height: 220px; flex: 0 0 220px; place-items: center; border: 1px solid rgba(255,255,255,.25); border-radius: 50%; background: rgba(255,255,255,.12); box-shadow: 0 24px 70px rgba(87, 22, 14, .2); }
        .hero-burger { display: block; font-size: 7rem; filter: drop-shadow(0 13px 10px rgba(75, 20, 12, .25)); animation: burger-float 2.2s ease-in-out infinite; }
        .sale-tag { position: absolute; top: 20px; right: -13px; z-index: 1; padding: 10px 15px; border: 3px solid rgba(255,255,255,.9); border-radius: 10px 10px 10px 2px; color: #612015; background: #ffe16b; box-shadow: 0 8px 18px rgba(75,20,12,.2); font-size: .82rem; font-weight: 950; letter-spacing: .08em; transform: rotate(9deg); animation: sale-wiggle 2.2s ease-in-out infinite; }
        @keyframes burger-float {
            0%, 100% { transform: translateY(0) rotate(7deg); }
            50% { transform: translateY(-24px) rotate(-9deg); }
        }
        @keyframes sale-wiggle {
            0%, 100% { transform: rotate(9deg) scale(1); }
            50% { transform: rotate(13deg) scale(1.06); }
        }
        .perks { display: flex; flex-wrap: wrap; gap: 10px 24px; margin-top: 21px; color: #fff4ed; font-size: .86rem; font-weight: 650; }
        .perks span::before { content: "✓"; margin-right: 7px; color: #ffe09a; }
        main { width: min(1180px, calc(100% - 40px)); margin: 32px auto 60px; }
        .section-heading { display: flex; align-items: end; justify-content: space-between; gap: 18px; margin-bottom: 20px; }
        .section-heading h2 { margin: 0; font-size: clamp(1.55rem, 3vw, 2rem); letter-spacing: -.045em; }
        .section-heading p { margin: 7px 0 0; color: var(--muted); font-size: .94rem; }
        .menu-layout { display: grid; grid-template-columns: minmax(0, 1fr) 340px; align-items: start; gap: 28px; }
        .toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
        .filters { display: flex; flex-wrap: wrap; gap: 8px; }
        .filter {
            min-height: 38px;
            padding: 0 15px;
            border: 1px solid #e6dfd6;
            border-radius: 999px;
            color: #655d56;
            background: white;
            font-size: .86rem;
            font-weight: 700;
            transition: .18s ease;
        }
        .filter:hover, .filter.active { border-color: var(--red); color: white; background: var(--red); }
        .search-wrap { position: relative; width: min(100%, 240px); }
        .search-icon { position: absolute; top: 50%; left: 13px; transform: translateY(-50%); }
        .search {
            width: 100%;
            min-height: 40px;
            padding: 8px 12px 8px 38px;
            border: 1px solid #e6dfd6;
            border-radius: 999px;
            outline: 0;
            background: white;
        }
        .search:focus, input:focus { border-color: var(--red); box-shadow: 0 0 0 3px rgba(231,68,46,.12); outline: none; }
        .menu { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .item {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 18px rgba(53, 38, 22, .035);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .item:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(53,38,22,.09); }
        .item[hidden] { display: none; }
        .food-art { position: relative; display: grid; min-height: 145px; place-items: center; overflow: hidden; background: var(--food-bg, #fff0df); }
        .food-art::before, .food-art::after { position: absolute; content: ""; width: 150px; height: 150px; border-radius: 50%; background: rgba(255,255,255,.35); }
        .food-art::before { top: -84px; right: -24px; }
        .food-art::after { bottom: -108px; left: -40px; }
        .food-emoji { z-index: 1; font-size: 5rem; filter: drop-shadow(0 10px 7px rgba(63, 36, 16, .15)); transition: transform .2s ease; }
        .item:hover .food-emoji { transform: scale(1.08) rotate(-5deg); }
        .food-tag { position: absolute; z-index: 2; top: 12px; left: 12px; padding: 6px 9px; border-radius: 999px; color: #74351f; background: rgba(255,255,255,.86); font-size: .62rem; font-weight: 850; letter-spacing: .06em; }
        .item-content { padding: 15px; }
        .item h3 { margin: 0; font-size: 1.02rem; letter-spacing: -.02em; }
        .item-description { min-height: 42px; margin: 7px 0 13px; color: var(--muted); font-size: .82rem; line-height: 1.5; }
        .item-bottom { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .price { color: var(--ink); font-size: 1rem; font-weight: 850; }
        .stepper { display: flex; align-items: center; gap: 8px; }
        .stepper button { width: 32px; height: 32px; padding: 0; border: 1px solid #e6dfd6; border-radius: 50%; color: var(--ink); background: white; font-size: 1.1rem; line-height: 1; }
        .stepper button:hover { border-color: var(--red); color: var(--red); }
        .stepper button:disabled { cursor: not-allowed; opacity: .4; }
        .stepper input { width: 24px; padding: 0; border: 0; background: transparent; text-align: center; font-size: .9rem; font-weight: 800; }
        .stepper input:focus { box-shadow: none; }
        .cart {
            position: sticky;
            top: 18px;
            padding: 21px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: white;
            box-shadow: 0 8px 30px rgba(53, 38, 22, .055);
        }
        .cart-title { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 16px; border-bottom: 1px solid var(--line); }
        .cart-title h2 { margin: 0; font-size: 1.2rem; }
        .cart-count { display: grid; min-width: 27px; height: 27px; padding: 0 7px; place-items: center; border-radius: 50%; color: white; background: var(--red); font-size: .78rem; font-weight: 800; }
        .cart-empty { padding: 23px 4px; color: var(--muted); text-align: center; }
        .cart-empty span { display: block; margin-bottom: 7px; font-size: 2rem; }
        .cart-lines { display: grid; gap: 12px; max-height: 220px; overflow-y: auto; padding: 15px 0; }
        .cart-line { display: flex; justify-content: space-between; gap: 12px; font-size: .88rem; }
        .cart-line-name { font-weight: 700; }
        .cart-line-detail { display: block; margin-top: 3px; color: var(--muted); font-size: .78rem; }
        .cart-totals { padding-top: 13px; border-top: 1px solid var(--line); }
        .summary-row { display: flex; justify-content: space-between; gap: 12px; padding: 5px 0; color: #655d56; font-size: .9rem; }
        .summary-row.total { margin-top: 7px; padding-top: 12px; border-top: 1px dashed #e6dfd6; color: var(--ink); font-size: 1.05rem; font-weight: 850; }
        .cart-form { display: grid; gap: 13px; margin-top: 17px; }
        .field label { display: block; margin-bottom: 6px; font-size: .8rem; font-weight: 750; }
        .field input { width: 100%; min-height: 43px; padding: 9px 11px; border: 1px solid #e6dfd6; border-radius: 9px; background: #fffefa; }
        .place-order {
            display: flex;
            width: 100%;
            min-height: 49px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 10px;
            color: white;
            background: var(--red);
            font-weight: 850;
            box-shadow: 0 6px 14px rgba(231,68,46,.2);
            transition: .18s ease;
        }
        .place-order:hover:not(:disabled) { background: var(--red-dark); transform: translateY(-1px); }
        .place-order:disabled { cursor: not-allowed; opacity: .52; box-shadow: none; }
        .delivery-note { margin: 0; color: var(--muted); font-size: .76rem; line-height: 1.5; text-align: center; }
        .notice { margin-bottom: 22px; padding: 18px 20px; border: 1px solid; border-radius: 12px; }
        .notice h2 { margin: 0 0 8px; font-size: 1.15rem; }
        .notice p { margin: 6px 0; }
        .notice ul { margin: 8px 0 0; }
        .success { border-color: #b7d8bd; background: #f0fff2; }
        .error { border-color: #e6a39b; background: #fff2f0; }
        .notice .summary-row { color: var(--ink); }
        .fine-print { margin: 24px 0 0; color: var(--muted); font-size: .8rem; text-align: center; }
        .empty-results { display: none; grid-column: 1 / -1; padding: 36px 16px; color: var(--muted); text-align: center; }
        .empty-results.visible { display: block; }
        @media (max-width: 900px) {
            .menu-layout { grid-template-columns: minmax(0, 1fr) 300px; gap: 18px; }
            .menu { grid-template-columns: 1fr; }
            .food-art { min-height: 130px; }
        }
        @media (max-width: 700px) {
            .nav, .hero-inner, main { width: min(100% - 28px, 560px); }
            .nav { min-height: 64px; }
            .nav-note { font-size: .75rem; }
            .hero-inner { min-height: 245px; }
            .hero-art { width: 130px; height: 130px; flex-basis: 130px; font-size: 4rem; }
            .hero-copy { padding: 30px 0; }
            .hero p { font-size: .92rem; }
            .perks { gap: 8px 14px; font-size: .78rem; }
            .menu-layout { grid-template-columns: 1fr; }
            .menu { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cart { position: static; grid-row: 1; }
            .section-heading { align-items: start; flex-direction: column; }
            .cart-form { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cart-form .field:nth-child(2), .cart-form .place-order, .cart-form .delivery-note { grid-column: 1 / -1; }
        }
        @media (max-width: 460px) {
            .hero-art { width: 86px; height: 86px; flex-basis: 86px; font-size: 2.8rem; }
            .hero h1 { font-size: 2.5rem; }
            .hero-copy { padding: 28px 0; }
            .menu { grid-template-columns: 1fr; }
            .food-art { min-height: 150px; }
            .toolbar { align-items: stretch; }
            .search-wrap { width: 100%; }
            .cart-form { grid-template-columns: 1fr; }
            .cart-form .field:nth-child(2), .cart-form .place-order, .cart-form .delivery-note { grid-column: auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <nav class="nav" aria-label="Main navigation">
            <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">C</span> crave.</a>
            <span class="nav-note">Freshly made. Happily delivered.</span>
        </nav>
    </header>
    <section class="hero">
        <div class="hero-inner">
            <div class="hero-copy">
                <p class="eyebrow">Good food, good mood</p>
                <h1>Big cravings.<br>Zero waiting.</h1>
                <p>Your favorites, made fresh and packed with flavor. Pick your meal and let the good times roll.</p>
                <div class="perks"><span>Made fresh</span><span>Easy ordering</span><span>Free delivery</span></div>
            </div>
            <div class="hero-art" aria-label="Floating burger with sale tag">
                <span class="hero-burger" aria-hidden="true">🍔</span>
                <span class="sale-tag">SALE</span>
            </div>
        </div>
    </section>

    <main>
        <?php if ($orderPlaced): ?>
            <section class="notice success" role="status">
                <h2>You're all set, <?= h($name) ?>! 🎉</h2>
                <p>We're preparing your order for delivery to <?= h($address) ?>.</p>
                <?php foreach ($menu as $key => $item): ?>
                    <?php if ($quantities[$key] > 0): ?>
                        <div class="summary-row">
                            <span><?= h($item['name']) ?> × <?= $quantities[$key] ?></span>
                            <span><?= money($item['price'] * $quantities[$key]) ?></span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <div class="summary-row total"><span>Total</span><span><?= money($total) ?></span></div>
            </section>
        <?php elseif ($errors): ?>
            <section class="notice error" role="alert">
                <h2>Almost there — check your order</h2>
                <ul>
                    <?php foreach (array_unique($errors) as $error): ?>
                        <li><?= h($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <div class="section-heading">
            <div>
                <h2>Made for your cravings</h2>
                <p>Fresh picks from the Crave kitchen.</p>
            </div>
        </div>

        <form action="index.php" method="post" id="order-form">
            <div class="menu-layout">
                <section aria-label="Menu">
                    <div class="toolbar">
                        <div class="filters" role="group" aria-label="Filter menu by category">
                            <button class="filter active" type="button" data-filter="All">All items</button>
                            <button class="filter" type="button" data-filter="Burgers">Burgers</button>
                            <button class="filter" type="button" data-filter="Sides">Sides</button>
                            <button class="filter" type="button" data-filter="Drinks">Drinks</button>
                        </div>
                        <label class="search-wrap">
                            <span class="search-icon" aria-hidden="true">⌕</span>
                            <input class="search" id="menu-search" type="search" placeholder="Find your favorite..." aria-label="Search menu">
                        </label>
                    </div>
                    <div class="menu" id="menu-list">
                        <?php foreach ($menu as $key => $item): ?>
                            <article class="item" data-name="<?= h(strtolower($item['name'] . ' ' . $item['description'])) ?>" data-category="<?= h($item['category']) ?>" data-price="<?= (int) $item['price'] ?>">
                                <div class="food-art" style="--food-bg: <?= $key === 'drink' ? '#e5f4ed' : ($key === 'shake' ? '#f4e8f4' : ($key === 'fries' ? '#fff1c9' : '#ffeadb')) ?>">
                                    <span class="food-tag"><?= h($item['tag']) ?></span>
                                    <span class="food-emoji" aria-hidden="true"><?= $item['emoji'] ?></span>
                                </div>
                                <div class="item-content">
                                    <h3><?= h($item['name']) ?></h3>
                                    <p class="item-description"><?= h($item['description']) ?></p>
                                    <div class="item-bottom">
                                        <span class="price"><?= money($item['price']) ?></span>
                                        <div class="stepper" aria-label="Quantity for <?= h($item['name']) ?>">
                                            <button type="button" class="quantity-change" data-change="-1" aria-label="Remove one <?= h($item['name']) ?>">−</button>
                                            <input type="number" name="qty[<?= h($key) ?>]" min="0" max="99" value="<?= h($quantities[$key]) ?>" aria-label="Quantity of <?= h($item['name']) ?>">
                                            <button type="button" class="quantity-change" data-change="1" aria-label="Add one <?= h($item['name']) ?>">+</button>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                        <p class="empty-results" id="empty-results">No matches yet. Try another search.</p>
                    </div>
                </section>

                <aside class="cart" aria-label="Your order">
                    <div class="cart-title">
                        <h2>Your order</h2>
                        <span class="cart-count" id="cart-count" aria-live="polite">0</span>
                    </div>
                    <div id="cart-empty" class="cart-empty"><span aria-hidden="true">🛍️</span>Your bag is waiting for something tasty.</div>
                    <div id="cart-lines" class="cart-lines" aria-live="polite" hidden></div>
                    <div class="cart-totals">
                        <div class="summary-row"><span>Subtotal</span><span id="subtotal">$0.00</span></div>
                        <div class="summary-row"><span>Delivery</span><span class="delivery-free">FREE</span></div>
                        <div class="summary-row total"><span>Total</span><span id="total">$0.00</span></div>
                    </div>
                    <div class="cart-form">
                        <div class="field">
                            <label for="name">Your name</label>
                            <input id="name" name="name" type="text" autocomplete="name" maxlength="100" value="<?= h($name) ?>" required>
                        </div>
                        <div class="field">
                            <label for="address">Delivery address</label>
                            <input id="address" name="address" type="text" autocomplete="street-address" maxlength="200" value="<?= h($address) ?>" required>
                        </div>
                        <button class="place-order" id="place-order" type="submit" disabled>Place my order <span aria-hidden="true">→</span></button>
                        <p class="delivery-note">🚲 Free delivery · Usually there in 25–35 min</p>
                    </div>
                </aside>
            </div>
        </form>
        <p class="fine-print">Demo checkout only — no payment is processed and orders are not saved.</p>
    </main>

    <script>
        (() => {
            const form = document.getElementById('order-form');
            const menuItems = Array.from(document.querySelectorAll('.item'));
            const quantityInputs = Array.from(form.querySelectorAll('.stepper input'));
            const filters = Array.from(document.querySelectorAll('.filter'));
            const search = document.getElementById('menu-search');
            const cartLines = document.getElementById('cart-lines');
            const cartEmpty = document.getElementById('cart-empty');
            const cartCount = document.getElementById('cart-count');
            const subtotalNode = document.getElementById('subtotal');
            const totalNode = document.getElementById('total');
            const placeOrder = document.getElementById('place-order');
            let activeCategory = 'All';

            const formatMoney = (cents) => '$' + (cents / 100).toFixed(2);

            const updateCart = () => {
                let count = 0;
                let subtotal = 0;
                const lines = [];

                menuItems.forEach((card) => {
                    const input = card.querySelector('.stepper input');
                    const quantity = Math.min(99, Math.max(0, Number.parseInt(input.value, 10) || 0));
                    input.value = quantity;
                    card.querySelector('[data-change="-1"]').disabled = quantity === 0;
                    const price = Number(card.dataset.price);

                    if (quantity > 0) {
                        count += quantity;
                        subtotal += price * quantity;
                        lines.push(
                            `<div class="cart-line"><span><span class="cart-line-name">${card.querySelector('h3').textContent}</span><span class="cart-line-detail">${quantity} × ${formatMoney(price)}</span></span><strong>${formatMoney(price * quantity)}</strong></div>`
                        );
                    }
                });

                cartCount.textContent = count;
                subtotalNode.textContent = formatMoney(subtotal);
                totalNode.textContent = formatMoney(subtotal);
                cartLines.innerHTML = lines.join('');
                cartLines.hidden = count === 0;
                cartEmpty.hidden = count !== 0;
                placeOrder.disabled = count === 0;
            };

            const filterMenu = () => {
                const query = search.value.trim().toLowerCase();
                let visible = 0;
                menuItems.forEach((card) => {
                    const matchesCategory = activeCategory === 'All' || card.dataset.category === activeCategory;
                    const matchesSearch = card.dataset.name.includes(query);
                    card.hidden = !(matchesCategory && matchesSearch);
                    if (!card.hidden) visible += 1;
                });
                document.getElementById('empty-results').classList.toggle('visible', visible === 0);
            };

            menuItems.forEach((card) => {
                card.querySelectorAll('.quantity-change').forEach((button) => {
                    button.addEventListener('click', () => {
                        const input = card.querySelector('.stepper input');
                        input.value = Math.min(99, Math.max(0, Number(input.value || 0) + Number(button.dataset.change)));
                        updateCart();
                    });
                });
                card.querySelector('.stepper input').addEventListener('input', updateCart);
            });

            filters.forEach((button) => {
                button.addEventListener('click', () => {
                    activeCategory = button.dataset.filter;
                    filters.forEach((filter) => filter.classList.toggle('active', filter === button));
                    filterMenu();
                });
            });
            search.addEventListener('input', filterMenu);
            form.addEventListener('submit', (event) => {
                if (quantityInputs.every((input) => Number(input.value) === 0)) {
                    event.preventDefault();
                    cartEmpty.hidden = false;
                    cartEmpty.textContent = 'Add at least one item before placing your order.';
                }
            });

            updateCart();
        })();
    </script>
</body>
</html>
