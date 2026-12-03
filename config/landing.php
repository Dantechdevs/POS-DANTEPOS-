<?php

return [
    'phone'    => '+254 712 328 150',
    'whatsapp' => '254712328150',
    'email'    => 'dantechdevs@gmail.com',

    // Fill these in .env (see LANDING_* keys). Empty = feature stays off.
    'ga_id'     => env('LANDING_GA_ID'),
    'pixel_id'  => env('LANDING_PIXEL_ID'),
    'demo_url'  => env('LANDING_DEMO_URL'),
    'demo_user' => env('LANDING_DEMO_USER'),
    'demo_pass' => env('LANDING_DEMO_PASS'),

    'industries' => [
        'supermarkets' => [
            'name' => 'Supermarkets', 'type' => 'Supermarket', 'image' => 'supermarket',
            'title' => 'POS System for Supermarkets in Kenya | DantePOS',
            'desc'  => 'DantePOS is a fast POS for Kenyan supermarkets: barcode checkout, stock control, cashier reports and multi-branch management.',
            'h1'    => 'POS Software for Your Supermarket',
            'sub'   => 'Shorter queues, shelves that match your records, and your daily profit at your fingertips.',
            'pains' => [
                ['Long queues at the till', 'Barcode scanning and quick checkout keep customers moving.'],
                ['Stock that never matches the shelf', 'Every sale updates stock, so you know what to reorder before shelves go empty.'],
                ['No clear view of real profit', 'See sales, expenses and profit by day, product and cashier.'],
            ],
            'features' => ['Barcode scanning at checkout', 'Categories, brands and price lists', 'Low stock alerts and reorder levels', 'Cashier roles and shift reports', 'Customer accounts and credit tracking', 'Supplier purchases and returns', 'Printed receipts', 'Multi-branch stock and sales'],
        ],
        'pharmacies' => [
            'name' => 'Pharmacies', 'type' => 'Pharmacy', 'image' => 'pharmacy',
            'title' => 'POS System for Pharmacies in Kenya | DantePOS',
            'desc'  => 'POS for pharmacies in Kenya with batch and expiry tracking, low stock alerts, fast checkout and clear daily reports.',
            'h1'    => 'POS Software for Your Pharmacy',
            'sub'   => 'Track batches and expiry dates, avoid stock-outs and serve customers faster.',
            'pains' => [
                ['Expired stock eating your profit', 'Track batches and expiry dates so older stock sells first and nothing is forgotten.'],
                ['Slow, error-prone dispensing', 'Search by name or scan the pack, with clear pricing on every receipt.'],
                ['Fast movers running out', 'Low stock alerts tell you what to reorder before customers walk away.'],
            ],
            'features' => ['Batch and expiry tracking', 'Low stock alerts', 'Barcode scanning', 'Supplier purchases and returns', 'Sales reports by user and by day', 'Customer records and credit', 'Product categories and units', 'Printed receipts'],
        ],
        'hardware-shops' => [
            'name' => 'Hardware Shops', 'type' => 'Hardware Shop', 'image' => 'hardware',
            'title' => 'POS System for Hardware Shops in Kenya | DantePOS',
            'desc'  => 'POS for hardware shops in Kenya: large product catalogues, quotations, customer credit and profit per item.',
            'h1'    => 'POS Software for Your Hardware Shop',
            'sub'   => 'Thousands of items, contractors on credit and quotes to send: all in one system.',
            'pains' => [
                ['Thousands of items to keep track of', 'Categories, variants and fast search make every item easy to find and count.'],
                ['Contractors buying on credit', 'Keep a clear record of what each customer owes and what they have paid.'],
                ['Quotes done on paper', 'Create quotations and turn them into sales when the customer says yes.'],
            ],
            'features' => ['Large product catalogue with categories', 'Quotations and invoices', 'Customer credit and debtors', 'Multiple units (pieces, boxes, bags)', 'Purchases and supplier tracking', 'Profit per item reports', 'Barcode labels', 'Low stock alerts'],
        ],
        'beauty-salons' => [
            'name' => 'Beauty Salons', 'type' => 'Beauty Salon', 'image' => 'beauty-salon',
            'title' => 'POS System for Beauty Salons in Kenya | DantePOS',
            'desc'  => 'POS for beauty salons in Kenya: sell services and products, track staff commissions and see daily takings.',
            'h1'    => 'POS Software for Your Beauty Salon',
            'sub'   => 'Sell services and products together and know what every stylist earns.',
            'pains' => [
                ['Services and products tracked separately', 'Ring up hair, nails and products on one receipt and see what sells best.'],
                ['Staff commission arguments', 'Track commissions per staff member so payday is clear and fair.'],
                ['Product stock that disappears', 'Know what retail stock you have and when to reorder.'],
            ],
            'features' => ['Sell services and products together', 'Staff commission tracking', 'Customer records', 'Retail product stock', 'Daily takings report', 'Expense tracking', 'Printed receipts', 'Multiple staff logins'],
        ],
        'retail-shops' => [
            'name' => 'Retail Shops', 'type' => 'Retail Shop', 'image' => 'retail',
            'title' => 'POS System for Retail Shops in Kenya | DantePOS',
            'desc'  => 'POS for retail shops in Kenya: sizes and colours, discounts, receipts, stock by location and daily reports.',
            'h1'    => 'POS Software for Your Retail Shop',
            'sub'   => 'Handle sizes, colours and discounts at the till and close the day with confidence.',
            'pains' => [
                ['Sizes and colours are a headache', 'Product variants keep every size and colour counted separately.'],
                ['Sale prices and discounts', 'Apply discounts at checkout and see their effect on profit.'],
                ['End-of-day cash that does not add up', 'Open and close the register and compare cash with recorded sales.'],
            ],
            'features' => ['Product variants (size, colour)', 'Discounts at checkout', 'Printed receipts', 'Stock by location', 'Cash register open and close', 'Sales and profit reports', 'Customer records', 'Low stock alerts'],
        ],
        'wholesale' => [
            'name' => 'Wholesale & Warehouse', 'type' => 'Wholesale / Warehouse', 'image' => 'wholesale',
            'title' => 'POS System for Wholesalers and Warehouses in Kenya | DantePOS',
            'desc'  => 'POS for wholesalers and warehouses in Kenya: bulk pricing, customer credit, stock transfers and multi-location control.',
            'h1'    => 'POS Software for Your Wholesale',
            'sub'   => 'Bulk pricing, retailer credit and stock across more than one store.',
            'pains' => [
                ['Different prices for different buyers', 'Use separate price lists for retail and wholesale customers.'],
                ['Retailers buying on credit', 'Track what each customer owes and what they have paid.'],
                ['Stock spread across stores', 'See stock per location and move it between locations with a record.'],
            ],
            'features' => ['Separate price lists per customer type', 'Stock transfers between locations', 'Customer credit and debtors', 'Purchases and supplier tracking', 'Barcode labels', 'Invoices and receipts', 'Sales and profit reports', 'Multi-branch dashboard'],
        ],
    ],
];
