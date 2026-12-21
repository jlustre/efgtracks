<?php

namespace Database\Seeders;

use App\Models\Finance\ExpenseCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FinanceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Licensing & Registration' => 'Licenses, renewals, appointments, exams and background checks',
            'Professional Insurance' => 'Errors and omissions and professional liability',
            'Education & Training' => 'Continuing education, certifications and seminars',
            'Marketing & Advertising' => 'Online advertising, print marketing and business cards',
            'Lead Generation' => 'Purchased leads and prospecting tools',
            'Recruiting' => 'Recruiting events and candidate materials',
            'Software & Subscriptions' => 'CRM, EFGTrack, AI tools and business software',
            'Office Expenses' => 'Stationery, printing, postage and supplies',
            'Communication' => 'Mobile phone, internet and business telephone',
            'Travel' => 'Airfare, accommodation and ground transportation',
            'Vehicle Expenses' => 'Fuel, maintenance, registration, parking and tolls',
            'Business Meals' => 'Client, prospect and team meetings',
            'Conferences & Events' => 'Registration, exhibitions and networking',
            'Professional Services' => 'Accounting, bookkeeping, legal and consulting',
            'Technology & Equipment' => 'Computers, monitors, printers and cameras',
            'Website & Hosting' => 'Domains, hosting and website maintenance',
            'Bank & Financial Fees' => 'Service charges and payment processing',
            'Memberships' => 'Professional associations and organizations',
            'Home Office' => 'Workspace allocation and office-related expenses',
            'Agency Expenses' => 'Staff, administration and contractors',
            'Client Appreciation' => 'Gifts and client appreciation events',
            'Mentoring & Coaching' => 'Coaching programs and professional development',
            'Other Expenses' => 'Miscellaneous business expenses',
        ];

        foreach (array_values($categories) as $index => $description) {
            $name = array_keys($categories)[$index];
            ExpenseCategory::query()->updateOrCreate(
                ['business_profile_id' => null, 'slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'default_business_use_percent' => 100,
                    'is_active' => true,
                    'sort_order' => $index,
                ],
            );
        }
    }
}
