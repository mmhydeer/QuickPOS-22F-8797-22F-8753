<?php
declare(strict_types=1);

/**
 * Structured content and configuration for the QuickPOS landing page.
 */

function getQuickPosFeatures(): array
{
    return [
        [
            'id' => 'inventory',
            'title' => 'Smart Inventory Control',
            'description' => 'Track stock levels across branches in real time, get automated low-stock alerts, and manage supplier reorders in seconds.',
            'badge' => 'Real-time Sync',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
        ],
        [
            'id' => 'analytics',
            'title' => 'Live Sales Analytics',
            'description' => 'Monitor hourly revenue, top-selling SKUs, cashier shifts, and profit margins from an executive dashboard anywhere.',
            'badge' => 'Instant Reports',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><path d="M2 20h20"/></svg>',
        ],
        [
            'id' => 'customers',
            'title' => 'Customer Loyalty & CRM',
            'description' => 'Build repeat business with instant phone-number lookup, points rewards, digital receipts, and purchase history.',
            'badge' => 'Built-in CRM',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        ],
        [
            'id' => 'integrations',
            'title' => 'Hardware & Cloud Integrations',
            'description' => 'Plug-and-play support for barcode scanners, thermal receipt printers, accounting tools, and offline-first checkout sync.',
            'badge' => 'Offline Ready',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
        ],
    ];
}

function getQuickPosPricingPlans(): array
{
    return [
        [
            'id' => 'basic',
            'name' => 'Basic',
            'tagline' => 'Essential POS for single-counter shops and pop-ups.',
            'monthly_price' => 29,
            'annual_price' => 24,
            'featured' => false,
            'cta' => 'Start with Basic',
            'features' => [
                '1 Register & 2 Staff Accounts',
                'Up to 1,000 Inventory SKUs',
                'Barcode & Thermal Receipt Support',
                'Daily End-of-Shift Summaries',
                'Email Support',
            ],
        ],
        [
            'id' => 'pro',
            'name' => 'Pro',
            'tagline' => 'Full-stack retail & cafe control for growing teams.',
            'monthly_price' => 79,
            'annual_price' => 64,
            'featured' => true,
            'badge' => 'Most Popular',
            'cta' => 'Choose Pro Plan',
            'features' => [
                'Up to 5 Registers & Unlimited Staff',
                'Unlimited SKUs & Multi-Supplier Orders',
                'Built-in Customer Loyalty & Gift Cards',
                'Real-Time Margin & Tax Analytics',
                'Priority Chat & Phone Support',
            ],
        ],
        [
            'id' => 'enterprise',
            'name' => 'Enterprise',
            'tagline' => 'Custom multi-branch architecture with dedicated SLA.',
            'monthly_price' => 199,
            'annual_price' => 165,
            'featured' => false,
            'cta' => 'Contact Enterprise',
            'features' => [
                'Unlimited Branches & Registers',
                'Centralized Warehouse Transfers',
                'Custom ERP & Accounting API Webhooks',
                'Role-Based Permissions & Audit Logs',
                'Dedicated Account Engineer (24/7)',
            ],
        ],
    ];
}

