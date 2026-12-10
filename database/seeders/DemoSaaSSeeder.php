<?php

namespace Database\Seeders;

use App\Domains\Admin\Services\SystemConfigService;
use App\Domains\Funnel\Services\FunnelService;
use App\Domains\Wallet\Services\WalletService;
use App\Models\DailyAdSpend;
use App\Models\FunnelTemplate;
use App\Models\IncompleteLead;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use App\Models\WalletTopupRequest;
use App\Models\WalletTransaction;
use Illuminate\Database\Seeder;

class DemoSaaSSeeder extends Seeder
{
    public function run(
        WalletService $walletService,
        FunnelService $funnelService,
        SystemConfigService $configService
    ): void {
        // 1. Seed Default Platform System Settings
        $configService->updateSettings($configService->defaults());

        // 2. Super Admin Account
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@funnel-saas.test'],
            [
                'name' => 'Platform Super Admin',
                'phone' => '01700000000',
                'password' => 'password',
            ]
        );
        $admin->is_super_admin = true;
        $admin->save();

        // 3. Demo Merchant 1 (demo1)
        $merchant1User = User::query()->updateOrCreate(
            ['email' => 'demo1@funnel-saas.test'],
            [
                'name' => 'Demo Merchant One',
                'phone' => '01711000001',
                'password' => 'password',
            ]
        );

        $tenant1 = Tenant::query()->where('subdomain', 'demo1')->first() ?? new Tenant();
        $tenant1->forceFill([
            'subdomain' => 'demo1',
            'user_id' => $merchant1User->id,
            'store_name' => 'Royal Fashion BD',
            'wallet_balance' => 0.00,
            'per_order_fee' => 1.00,
            'courier_config' => [
                'sandbox_mode' => true,
                'default_courier' => 'steadfast',
            ],
            'sms_config' => [
                'provider' => 'sandbox',
                'auto_confirm_sms' => true,
                'auto_confirm_whatsapp' => false,
            ],
            'is_active' => true,
        ])->save();

        if (WalletTransaction::withoutGlobalScope('tenant')->where('tenant_id', $tenant1->id)->count() === 0) {
            $walletService->creditBalance($tenant1, 50.00, 'Welcome signup bonus (৳50.00)', WalletTransaction::TYPE_BONUS);
            $walletService->creditBalance($tenant1, 450.00, 'bKash Wallet Recharge', WalletTransaction::TYPE_TOPUP);
        }

        $product1 = Product::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant1->id)
            ->where('sku', 'PNJ-DEMO-01')
            ->first();

        if (! $product1) {
            $product1 = Product::withoutGlobalScope('tenant')->forceCreate([
                'tenant_id' => $tenant1->id,
                'sku' => 'PNJ-DEMO-01',
                'name' => 'রয়্যাল সিল্ক পাঞ্জাবি গোল্ড এডিশন',
                'purchase_price' => 820.00,
                'selling_price' => 1490.00,
                'stock_quantity' => 85,
                'weight_grams' => 350,
                'variants' => ['sizes' => ['M', 'L', 'XL', 'XXL'], 'colors' => ['Maroon', 'Black', 'Navy']],
            ]);
        }

        $panjabiTemplate = FunnelTemplate::query()->where('slug', 'panjabi-royal')->first();
        if ($panjabiTemplate && $tenant1->funnelPages()->withoutGlobalScope('tenant')->count() === 0) {
            $funnel1 = $funnelService->cloneFromTemplate($tenant1, $panjabiTemplate, $product1);
            $funnel1->update(['is_published' => true]);
        }

        if ($tenant1->orders()->withoutGlobalScope('tenant')->count() === 0) {
            $demoOrders1 = [
                ['INV-D1001', 'তানভীর আহমেদ', '01712345601', 'ধানমন্ডি ৩২, ঢাকা', 'inside_dhaka', 1490, 60, 1550, Order::STATUS_PENDING, null, null, 0.00],
                ['INV-D1002', 'মাহমুদুল হাসান', '01812345602', 'আগ্রাবাদ, চট্টগ্রাম', 'outside_dhaka', 2790, 0, 2790, Order::STATUS_CONFIRMED, null, null, 12.00],
                ['INV-D1003', 'সাইফুল ইসলাম', '01912345603', 'জিন্দাবাজার, সিলেট', 'outside_dhaka', 1490, 120, 1610, Order::STATUS_SHIPPED, 'steadfast', 'SF-MOCK-DEMO03', 8.00],
                ['INV-D1004', 'রাশেদ করিম', '01612345604', 'উত্তরা সেক্টর ৭, ঢাকা', 'inside_dhaka', 2790, 0, 2790, Order::STATUS_DELIVERED, 'steadfast', 'SF-MOCK-DEL04', 0.00],
                ['INV-D1005', 'অজ্ঞাত ক্রেতা', '01512345605', 'মিরপুর ২, ঢাকা', 'inside_dhaka', 1490, 60, 1550, Order::STATUS_RETURNED, 'pathao', 'PT-MOCK-RET05', 75.00],
            ];

            foreach ($demoOrders1 as $row) {
                Order::withoutGlobalScope('tenant')->forceCreate([
                    'tenant_id' => $tenant1->id,
                    'funnel_page_id' => $tenant1->funnelPages()->withoutGlobalScope('tenant')->first()?->id,
                    'invoice_no' => $row[0],
                    'customer_name' => $row[1],
                    'customer_phone' => $row[2],
                    'customer_address' => $row[3],
                    'delivery_zone' => $row[4],
                    'items' => [['product_id' => $product1->id, 'name' => $product1->name, 'qty' => 1, 'purchase_price' => 820, 'selling_price' => $row[5]]],
                    'subtotal' => $row[5],
                    'delivery_charge' => $row[6],
                    'total_amount' => $row[7],
                    'payment_method' => 'cod',
                    'payment_status' => $row[8] === Order::STATUS_DELIVERED ? Order::PAYMENT_PAID : Order::PAYMENT_UNPAID,
                    'order_status' => $row[8],
                    'courier_name' => $row[9],
                    'consignment_id' => $row[10],
                    'fraud_risk_score' => $row[11],
                ]);
            }
        }

        if (IncompleteLead::withoutGlobalScope('tenant')->where('tenant_id', $tenant1->id)->count() === 0) {
            IncompleteLead::withoutGlobalScope('tenant')->forceCreate([
                'tenant_id' => $tenant1->id,
                'funnel_page_id' => $tenant1->funnelPages()->withoutGlobalScope('tenant')->first()?->id,
                'session_id' => 'demo-lead-1',
                'customer_name' => 'সাকিব আল হাসান',
                'customer_phone' => '01788112233',
                'customer_address' => 'বনানী, ঢাকা',
                'cart_snapshot' => ['bundle' => ['label' => '২ পিস কম্বো প্যাক'], 'total' => 2790, 'delivery_zone' => 'inside_dhaka'],
                'status' => IncompleteLead::STATUS_ABANDONED,
            ]);
            IncompleteLead::withoutGlobalScope('tenant')->forceCreate([
                'tenant_id' => $tenant1->id,
                'funnel_page_id' => $tenant1->funnelPages()->withoutGlobalScope('tenant')->first()?->id,
                'session_id' => 'demo-lead-2',
                'customer_name' => 'জাহিদুল ইসলাম',
                'customer_phone' => '01888112244',
                'customer_address' => 'কুমিল্লা সদর',
                'cart_snapshot' => ['bundle' => ['label' => '১ পিস রয়্যাল পাঞ্জাবি'], 'total' => 1550, 'delivery_zone' => 'outside_dhaka'],
                'status' => IncompleteLead::STATUS_CALLED,
            ]);
        }

        if (DailyAdSpend::withoutGlobalScope('tenant')->where('tenant_id', $tenant1->id)->count() === 0) {
            DailyAdSpend::withoutGlobalScope('tenant')->forceCreate([
                'tenant_id' => $tenant1->id,
                'spend_date' => now()->toDateString(),
                'platform' => DailyAdSpend::PLATFORM_META,
                'usd_amount' => 12.50,
                'exchange_rate' => 120.00,
                'bdt_amount' => 1500.00,
                'notes' => 'Panjabi Eid Lookbook CBO',
            ]);
        }

        // Pending Manual Top-up Request for Admin Billing Queue testing
        if (WalletTopupRequest::withoutGlobalScope('tenant')->where('tenant_id', $tenant1->id)->count() === 0) {
            WalletTopupRequest::withoutGlobalScope('tenant')->forceCreate([
                'tenant_id' => $tenant1->id,
                'gateway' => WalletTopupRequest::GATEWAY_BKASH_MANUAL,
                'amount' => 1000.00,
                'trx_id' => 'BKDEMO9876',
                'sender_number' => '01711000001',
                'status' => WalletTopupRequest::STATUS_PENDING,
            ]);
        }

        // Staff member on Demo1
        $staffUser = User::query()->updateOrCreate(
            ['email' => 'staff1@funnel-saas.test'],
            [
                'name' => 'Demo1 Moderator',
                'phone' => '01711000099',
                'password' => 'password',
            ]
        );
        $staffRecord = TenantStaff::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant1->id)
            ->where('user_id', $staffUser->id)
            ->first() ?? new TenantStaff();
        $staffRecord->forceFill([
            'tenant_id' => $tenant1->id,
            'user_id' => $staffUser->id,
            'role' => TenantStaff::ROLE_MODERATOR,
            'permissions' => ['manage_orders', 'manage_leads'],
        ])->save();

        // 4. Demo Merchant 2 (demo2)
        $merchant2User = User::query()->updateOrCreate(
            ['email' => 'demo2@funnel-saas.test'],
            [
                'name' => 'Demo Merchant Two',
                'phone' => '01822000002',
                'password' => 'password',
            ]
        );

        $tenant2 = Tenant::query()->where('subdomain', 'demo2')->first() ?? new Tenant();
        $tenant2->forceFill([
            'subdomain' => 'demo2',
            'user_id' => $merchant2User->id,
            'store_name' => 'Pure Organic BD',
            'wallet_balance' => 0.00,
            'per_order_fee' => 1.00,
            'courier_config' => ['sandbox_mode' => true, 'default_courier' => 'pathao'],
            'is_active' => true,
        ])->save();

        if (WalletTransaction::withoutGlobalScope('tenant')->where('tenant_id', $tenant2->id)->count() === 0) {
            $walletService->creditBalance($tenant2, 50.00, 'Welcome signup bonus (৳50.00)', WalletTransaction::TYPE_BONUS);
            $walletService->creditBalance($tenant2, 200.00, 'Nagad Wallet Top-up', WalletTransaction::TYPE_TOPUP);
        }

        $product2 = Product::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant2->id)
            ->where('sku', 'HON-DEMO-02')
            ->first();

        if (! $product2) {
            $product2 = Product::withoutGlobalScope('tenant')->forceCreate([
                'tenant_id' => $tenant2->id,
                'sku' => 'HON-DEMO-02',
                'name' => 'সুন্দরবনের খাঁটি মধু ও কালোজিরা কম্বো',
                'purchase_price' => 480.00,
                'selling_price' => 890.00,
                'stock_quantity' => 120,
                'weight_grams' => 750,
            ]);
        }

        $honeyTemplate = FunnelTemplate::query()->where('slug', 'organic-honey-combo')->first();
        if ($honeyTemplate && $tenant2->funnelPages()->withoutGlobalScope('tenant')->count() === 0) {
            $funnel2 = $funnelService->cloneFromTemplate($tenant2, $honeyTemplate, $product2);
            $funnel2->update(['is_published' => true]);
        }

        if ($tenant2->orders()->withoutGlobalScope('tenant')->count() === 0) {
            Order::withoutGlobalScope('tenant')->forceCreate([
                'tenant_id' => $tenant2->id,
                'funnel_page_id' => $tenant2->funnelPages()->withoutGlobalScope('tenant')->first()?->id,
                'invoice_no' => 'INV-D2001',
                'customer_name' => 'নাফিসা তাবাসসুম',
                'customer_phone' => '01955443322',
                'customer_address' => 'মোহাম্মদপুর, ঢাকা',
                'delivery_zone' => 'inside_dhaka',
                'items' => [['product_id' => $product2->id, 'name' => $product2->name, 'qty' => 2, 'purchase_price' => 480, 'selling_price' => 1650]],
                'subtotal' => 1650.00,
                'delivery_charge' => 0.00,
                'total_amount' => 1650.00,
                'payment_method' => 'cod',
                'payment_status' => Order::PAYMENT_UNPAID,
                'order_status' => Order::STATUS_CONFIRMED,
                'fraud_risk_score' => 0.00,
            ]);
        }
    }
}
