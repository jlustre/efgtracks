<?php

namespace Tests\Feature\Finance;

use App\Livewire\Finance\Accounts;
use App\Livewire\Finance\Bills;
use App\Livewire\Finance\Budgets;
use App\Livewire\Finance\Categories;
use App\Livewire\Finance\Income;
use App\Livewire\Finance\Mileage;
use App\Livewire\Finance\Receipts;
use App\Livewire\Finance\RecurringExpenses;
use App\Livewire\Finance\Reimbursements;
use App\Livewire\Finance\Reports;
use App\Livewire\Finance\Setup;
use App\Livewire\Finance\TaxCenter;
use App\Livewire\Finance\Transactions;
use App\Livewire\Finance\Vendors;
use App\Models\Finance\Bill;
use App\Models\Finance\BusinessProfile;
use App\Models\Finance\ExpenseCategory;
use App\Models\Finance\ReceiptInbox;
use App\Models\Finance\Vehicle;
use App\Models\User;
use App\Services\Finance\ExpenseService;
use App\Services\Finance\MileageService;
use Database\Seeders\FinanceCategorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Livewire;
use Tests\TestCase;

class BusinessFinancePhaseOneTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_complete_business_finance_setup_and_open_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('finance.setup'))
            ->assertOk()
            ->assertSee('Set up your business finances');

        Livewire::actingAs($user)
            ->test(Setup::class)
            ->set('business_name', 'Example Insurance Agency')
            ->set('business_owner', $user->name)
            ->set('country', 'US')
            ->set('default_currency', 'USD')
            ->set('accounting_method', 'cash')
            ->set('step', 4)
            ->call('complete')
            ->assertRedirect(route('finance.dashboard'));

        $this->assertDatabaseHas('business_profiles', [
            'user_id' => $user->id,
            'business_name' => 'Example Insurance Agency',
            'onboarding_completed' => 1,
        ]);

        $this->actingAs($user)
            ->get(route('finance.dashboard'))
            ->assertOk()
            ->assertSee('Business Expenses');
    }

    public function test_expense_service_calculates_business_and_personal_allocations(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $profile = BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'onboarding_completed' => true,
        ]);

        $expense = app(ExpenseService::class)->create($profile, $user, [
            'expense_date' => now()->toDateString(),
            'description' => 'Office and personal purchase',
            'amount' => '200.00',
            'business_use_percent' => '75',
            'currency' => 'USD',
        ]);

        $this->assertSame('150.0000', $expense->business_amount);
        $this->assertSame('50.0000', $expense->personal_amount);
        $this->assertDatabaseHas('financial_audit_logs', [
            'business_profile_id' => $profile->id,
            'affected_id' => $expense->id,
            'action' => 'created',
        ]);
    }

    public function test_member_cannot_view_another_members_expense(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $profile = BusinessProfile::query()->create([
            'user_id' => $owner->id,
            'business_name' => 'Owner Agency',
            'onboarding_completed' => true,
        ]);
        $expense = app(ExpenseService::class)->create($profile, $owner, [
            'expense_date' => now()->toDateString(),
            'description' => 'Private expense',
            'amount' => '100.00',
            'currency' => 'USD',
        ]);

        $this->assertFalse($other->can('view', $expense));
        $this->assertFalse($other->can('update', $expense));
    }

    public function test_expense_can_be_voided_once_and_audit_is_preserved(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $profile = BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'onboarding_completed' => true,
        ]);
        $expense = app(ExpenseService::class)->create($profile, $user, [
            'expense_date' => now()->toDateString(),
            'description' => 'Voided expense',
            'amount' => '75.00',
            'currency' => 'USD',
        ]);

        app(ExpenseService::class)->void($expense, $user, 'Duplicate transaction');

        $this->assertSame('void', $expense->refresh()->status);
        $this->assertNotNull($expense->voided_at);
        $this->assertDatabaseHas('financial_audit_logs', [
            'affected_id' => $expense->id,
            'action' => 'voided',
        ]);
    }

    public function test_member_can_create_a_payment_account_and_vendor(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'default_currency' => 'USD',
            'onboarding_completed' => true,
        ]);

        Livewire::actingAs($user)
            ->test(Accounts::class)
            ->set('name', 'Business Checking')
            ->set('accountType', 'checking')
            ->set('classification', 'business')
            ->set('currency', 'USD')
            ->call('save');

        Livewire::actingAs($user)
            ->test(Vendors::class)
            ->set('name', 'Zoom')
            ->set('website', 'https://zoom.us')
            ->call('save');

        $this->assertDatabaseHas('financial_accounts', [
            'name' => 'Business Checking',
            'account_type' => 'checking',
        ]);
        $this->assertDatabaseHas('vendors', [
            'name' => 'Zoom',
            'website' => 'https://zoom.us',
        ]);
    }

    public function test_receipt_upload_is_private_to_the_business_profile(): void
    {
        Storage::fake('local');
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $profile = BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'onboarding_completed' => true,
        ]);

        Livewire::actingAs($user)
            ->test(Receipts::class)
            ->set('files', [
                TemporaryUploadedFile::fake()->image('receipt.jpg'),
            ])
            ->call('upload');

        $this->assertDatabaseHas('receipt_inbox', [
            'business_profile_id' => $profile->id,
            'uploaded_by' => $user->id,
            'original_name' => 'receipt.jpg',
            'processing_status' => 'pending',
        ]);

        $receipt = ReceiptInbox::query()->firstOrFail();
        Storage::disk('local')->assertExists($receipt->path);
    }

    public function test_member_can_create_budget_and_track_utilization(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $profile = BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'default_currency' => 'USD',
            'onboarding_completed' => true,
        ]);

        Livewire::actingAs($user)
            ->test(Budgets::class)
            ->set('name', 'Marketing Budget')
            ->set('amount', '1000.00')
            ->set('periodStart', now()->startOfMonth()->toDateString())
            ->set('periodEnd', now()->endOfMonth()->toDateString())
            ->call('save');

        $this->assertDatabaseHas('budgets', [
            'business_profile_id' => $profile->id,
            'name' => 'Marketing Budget',
            'amount' => 1000,
        ]);
    }

    public function test_mileage_calculation_and_odometer_distance_are_deterministic(): void
    {
        $service = app(MileageService::class);
        $calculation = $service->calculate(45, 0.6500, 5, 10);

        $this->assertSame(29.25, $calculation['mileage_amount']);
        $this->assertSame(44.25, $calculation['estimated_total']);
        $this->assertSame(45.0, $service->distanceFromOdometer([
            'starting_odometer' => '1000',
            'ending_odometer' => '1045',
        ]));
    }

    public function test_member_can_record_mileage_trip_for_owned_vehicle(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $profile = BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'mileage_unit' => 'miles',
            'onboarding_completed' => true,
        ]);
        $vehicle = Vehicle::query()->create([
            'business_profile_id' => $profile->id,
            'name' => 'Agency Car',
            'default_mileage_unit' => 'miles',
        ]);

        Livewire::actingAs($user)
            ->test(Mileage::class)
            ->set('vehicleId', $vehicle->id)
            ->set('distance', '45')
            ->set('roundTrip', false)
            ->set('rate', '0.6500')
            ->set('parkingFees', '5')
            ->set('tollFees', '10')
            ->set('tripClassification', 'client_appointment')
            ->call('saveTrip');

        $this->assertDatabaseHas('mileage_logs', [
            'business_profile_id' => $profile->id,
            'vehicle_id' => $vehicle->id,
            'distance' => 45,
            'mileage_amount' => 29.25,
        ]);
    }

    public function test_member_can_create_recurring_expense_and_bill_payment(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $profile = BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'default_currency' => 'USD',
            'onboarding_completed' => true,
        ]);

        Livewire::actingAs($user)
            ->test(RecurringExpenses::class)
            ->set('name', 'Zoom Subscription')
            ->set('amount', '15.99')
            ->set('frequency', 'monthly')
            ->call('save');

        Livewire::actingAs($user)
            ->test(Bills::class)
            ->set('invoiceNumber', 'INV-100')
            ->set('amount', '200')
            ->set('invoiceDate', now()->toDateString())
            ->set('dueDate', now()->addDays(30)->toDateString())
            ->call('save');

        $bill = Bill::query()->where('business_profile_id', $profile->id)->firstOrFail();

        Livewire::actingAs($user)
            ->test(Bills::class)
            ->set('billId', $bill->id)
            ->set('paymentAmount', '75')
            ->call('recordPayment');

        $this->assertDatabaseHas('recurring_expenses', [
            'business_profile_id' => $profile->id,
            'name' => 'Zoom Subscription',
        ]);
        $this->assertDatabaseHas('bills', [
            'id' => $bill->id,
            'amount_paid' => 75,
            'status' => 'partially_paid',
        ]);
        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_income_profitability_and_remaining_pages_render(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'default_currency' => 'USD',
            'onboarding_completed' => true,
        ]);

        Livewire::actingAs($user)
            ->test(Income::class)
            ->set('description', 'Commission received')
            ->set('amount', '1000')
            ->set('status', 'received')
            ->call('save');

        $this->assertDatabaseHas('business_income', [
            'description' => 'Commission received',
            'amount' => 1000,
        ]);

        $this->actingAs($user)->get(route('finance.income.index'))->assertOk();
        $this->actingAs($user)->get(route('finance.reimbursements.index'))->assertOk();
        $this->actingAs($user)->get(route('finance.tax.index'))->assertOk();
        $this->actingAs($user)->get(route('finance.reports.index'))->assertOk();

        Livewire::actingAs($user)->test(TaxCenter::class)->assertOk();
        Livewire::actingAs($user)->test(Reports::class)->assertOk();
        Livewire::actingAs($user)->test(Reimbursements::class)->assertOk();
    }

    public function test_transactions_page_and_settings_route_render(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'default_currency' => 'USD',
            'onboarding_completed' => true,
        ]);

        Livewire::actingAs($user)
            ->test(Transactions::class)
            ->set('description', 'Card purchase')
            ->set('amount', '125.50')
            ->set('transactionType', 'debit')
            ->call('save');

        $this->assertDatabaseHas('financial_transactions', [
            'description' => 'Card purchase',
            'amount' => 125.50,
            'status' => 'unmatched',
        ]);

        $this->actingAs($user)->get(route('finance.transactions.index'))->assertOk();
        $this->actingAs($user)->get(route('finance.settings'))->assertOk();
        Livewire::actingAs($user)->test(Transactions::class)->assertOk();
    }

    public function test_every_business_finance_sidebar_route_has_a_page(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'business_owner' => $user->name,
            'default_currency' => 'USD',
            'accounting_method' => 'cash',
            'onboarding_completed' => true,
        ]);

        $routes = [
            'finance.dashboard' => 'Business Expenses',
            'finance.expenses.index' => 'All Expenses',
            'finance.transactions.index' => 'Transactions &amp; Reconciliation',
            'finance.receipts.index' => 'Receipts &amp; Documents',
            'finance.vendors.index' => 'Vendors',
            'finance.accounts.index' => 'Payment Accounts',
            'finance.categories.index' => 'Expense Categories',
            'finance.mileage.index' => 'Mileage Tracker',
            'finance.recurring.index' => 'Recurring Expenses',
            'finance.bills.index' => 'Bills &amp; Payments',
            'finance.reimbursements.index' => 'Reimbursements',
            'finance.income.index' => 'Income &amp; Profitability',
            'finance.tax.index' => 'Tax Center',
            'finance.reports.index' => 'Reports &amp; Analytics',
            'finance.budgets.index' => 'Budgets',
            'finance.settings' => 'Settings',
        ];

        $dashboard = $this->actingAs($user)
            ->get(route('finance.dashboard'))
            ->assertOk();

        foreach ($routes as $routeName => $heading) {
            $href = route($routeName);
            $this->assertMatchesRegularExpression(
                '/<a\s[^>]*href="'.preg_quote($href, '/').'"[^>]*wire:navigate/s',
                $dashboard->getContent(),
                $routeName.' should use Livewire navigation.',
            );

            $response = $this->actingAs($user)
                ->get($href)
                ->assertOk()
                ->assertSee($heading, false);

            if ($routeName === 'finance.settings') {
                $response
                    ->assertSee('data-page-header-group', false)
                    ->assertSee('Business Finance', false)
                    ->assertSee('>Settings</h1>', false);
            }
        }
    }

    public function test_business_finance_sidebar_links_keep_their_own_destinations_before_setup(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('member');

        $html = $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->getContent();

        foreach ([
            'finance.dashboard',
            'finance.expenses.index',
            'finance.transactions.index',
            'finance.receipts.index',
            'finance.vendors.index',
            'finance.accounts.index',
            'finance.categories.index',
            'finance.mileage.index',
            'finance.recurring.index',
            'finance.bills.index',
            'finance.reimbursements.index',
            'finance.income.index',
            'finance.tax.index',
            'finance.reports.index',
            'finance.budgets.index',
            'finance.settings',
        ] as $routeName) {
            $href = route($routeName);
            $this->assertMatchesRegularExpression(
                '/<a\s[^>]*href="'.preg_quote($href, '/').'"[^>]*wire:navigate/s',
                $html,
                $routeName.' should keep its own Livewire destination before setup.',
            );
            $this->assertStringNotContainsString('href="'.route('finance.setup').'"', $html);
        }
    }

    public function test_sidebar_finance_page_without_profile_redirects_to_setup_not_not_found(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();

        foreach ([
            'finance.expenses.index',
            'finance.transactions.index',
            'finance.receipts.index',
            'finance.budgets.index',
            'finance.reports.index',
        ] as $routeName) {
            $this->actingAs($user)
                ->get(route($routeName))
                ->assertRedirect(route('finance.setup'));
        }

        $this->actingAs($user)
            ->get(route('finance.setup'))
            ->assertOk();
    }

    public function test_recommended_category_configuration_updates_one_override(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(FinanceCategorySeeder::class);
        $user = User::factory()->create();
        $profile = BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'onboarding_completed' => true,
        ]);
        $recommended = ExpenseCategory::query()->whereNull('business_profile_id')->firstOrFail();

        Livewire::actingAs($user)
            ->test(Categories::class)
            ->call('edit', $recommended->id)
            ->set('businessUsePercent', '80')
            ->call('save')
            ->call('edit', $recommended->id)
            ->set('businessUsePercent', '60')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(1, ExpenseCategory::query()
            ->where('business_profile_id', $profile->id)
            ->where('parent_id', $recommended->id)
            ->count());
        $this->assertSame('60.00', ExpenseCategory::query()
            ->where('business_profile_id', $profile->id)
            ->where('parent_id', $recommended->id)
            ->value('default_business_use_percent'));
    }

    public function test_settings_page_saves_the_business_profile_in_place(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        BusinessProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Agency',
            'business_owner' => $user->name,
            'default_currency' => 'USD',
            'accounting_method' => 'cash',
            'onboarding_completed' => true,
        ]);

        $this->actingAs($user)
            ->get(route('finance.settings'))
            ->assertOk()
            ->assertSee('data-page-header', false)
            ->assertSee('Business Finance', false)
            ->assertSee('Settings', false)
            ->assertDontSee('Business Finance Settings', false)
            ->assertSee('Save settings')
            ->assertSee('wire:navigate', false)
            ->assertSee('Test Agency', false)
            ->assertSee('<div wire:snapshot=', false);

        Livewire::actingAs($user)
            ->test(Setup::class)
            ->set('settingsMode', true)
            ->set('business_name', 'Updated Agency')
            ->set('mileage_unit', 'kilometers')
            ->call('saveSettings')
            ->assertHasNoErrors()
            ->assertNoRedirect()
            ->assertSet('settingsSaved', true)
            ->assertSee('Business finance settings saved.');

        $this->assertDatabaseHas('business_profiles', [
            'user_id' => $user->id,
            'business_name' => 'Updated Agency',
            'mileage_unit' => 'kilometers',
        ]);
    }
}
