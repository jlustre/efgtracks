<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class SidebarNavigation
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function groups(): array
    {
        return array (
  0 => 
  array (
    'label' => 'My Workspace',
    'active' => 
    array (
      0 => 'dashboard',
      1 => 'profile.*',
      2 => 'tasks.*',
      3 => 'invites.*',
      4 => 'daily-activities.*',
      5 => 'messages.*',
      6 => 'calendar.*',
      7 => 'bookings.my',
      8 => 'bookings.calendar',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'My Dashboard',
        'route' => 'dashboard',
      ),
      1 => 
      array (
        'label' => 'My Profile',
        'route' => 'profile.edit',
        'active' => 
        array (
          0 => 'profile.*',
        ),
      ),
      2 => 
      array (
        'label' => 'My Tasks',
        'route' => 'tasks.index',
        'active' => 
        array (
          0 => 'tasks.*',
        ),
      ),
      3 => 
      array (
        'label' => 'My Invites',
        'route' => 'invites.index',
        'roles' => 
        array (
          0 => 'member',
          1 => 'agency-owner',
          2 => 'team-leader',
          3 => 'certified-field-mentor',
        ),
        'active' => 
        array (
          0 => 'invites.*',
        ),
      ),
      4 => 
      array (
        'label' => 'My Daily Activities',
        'route' => 'daily-activities.index',
        'active' => 
        array (
          0 => 'daily-activities.*',
        ),
      ),
      5 => 
      array (
        'label' => 'My Messages',
        'route' => 'messages.index',
        'permissions' => 
        array (
          0 => 'view conversations',
        ),
        'active' => 
        array (
          0 => 'messages.*',
        ),
      ),
      6 => 
      array (
        'label' => 'My Calendar',
        'route' => 'calendar.index',
        'active' => 
        array (
          0 => 'calendar.*',
        ),
      ),
      7 => 
      array (
        'label' => 'My Appointments',
        'route' => 'bookings.my',
        'permissions' => 
        array (
          0 => 'view own bookings',
        ),
        'active' => 
        array (
          0 => 'bookings.my',
          1 => 'bookings.calendar',
          2 => 'bookings.dashboard',
          3 => 'bookings.availability',
          4 => 'bookings.event-types',
          5 => 'bookings.links',
          6 => 'bookings.requests',
          7 => 'bookings.settings',
        ),
      ),
    ),
  ),
  1 => 
  array (
    'label' => 'Business Finance',
    'active' => 
    array (
      0 => 'finance.*',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'Overview',
        'route' => 'finance.dashboard',
        'permissions' => 
        array (
          0 => 'finance.dashboard.view',
        ),
        'active' => 
        array (
          0 => 'finance.dashboard',
        ),
        'full_reload' => true,
      ),
      1 => 
      array (
        'label' => 'All Expenses',
        'route' => 'finance.expenses.index',
        'permissions' => 
        array (
          0 => 'finance.expenses.view',
        ),
        'active' => 
        array (
          0 => 'finance.expenses.*',
        ),
        'full_reload' => true,
      ),
      2 => 
      array (
        'label' => 'Transactions & Reconciliation',
        'route' => 'finance.transactions.index',
        'permissions' => 
        array (
          0 => 'finance.transactions.import',
        ),
        'active' => 
        array (
          0 => 'finance.transactions.*',
        ),
        'full_reload' => true,
      ),
      3 => 
      array (
        'label' => 'Receipts & Documents',
        'route' => 'finance.receipts.index',
        'permissions' => 
        array (
          0 => 'finance.receipts.manage',
        ),
        'active' => 
        array (
          0 => 'finance.receipts.*',
        ),
        'full_reload' => true,
      ),
      4 => 
      array (
        'label' => 'Vendors',
        'route' => 'finance.vendors.index',
        'permissions' => 
        array (
          0 => 'finance.expenses.view',
        ),
        'active' => 
        array (
          0 => 'finance.vendors.*',
        ),
        'full_reload' => true,
      ),
      5 => 
      array (
        'label' => 'Payment Accounts',
        'route' => 'finance.accounts.index',
        'permissions' => 
        array (
          0 => 'finance.accounts.manage',
        ),
        'active' => 
        array (
          0 => 'finance.accounts.*',
        ),
        'full_reload' => true,
      ),
      6 => 
      array (
        'label' => 'Expense Categories',
        'route' => 'finance.categories.index',
        'permissions' => 
        array (
          0 => 'finance.settings.manage',
        ),
        'active' => 
        array (
          0 => 'finance.categories.*',
        ),
        'full_reload' => true,
      ),
      7 => 
      array (
        'label' => 'Mileage Tracker',
        'route' => 'finance.mileage.index',
        'permissions' => 
        array (
          0 => 'finance.expenses.create',
        ),
        'active' => 
        array (
          0 => 'finance.mileage.*',
        ),
        'full_reload' => true,
      ),
      8 => 
      array (
        'label' => 'Recurring Expenses',
        'route' => 'finance.recurring.index',
        'permissions' => 
        array (
          0 => 'finance.expenses.create',
        ),
        'active' => 
        array (
          0 => 'finance.recurring.*',
        ),
        'full_reload' => true,
      ),
      9 => 
      array (
        'label' => 'Bills & Payments',
        'route' => 'finance.bills.index',
        'permissions' => 
        array (
          0 => 'finance.expenses.create',
        ),
        'active' => 
        array (
          0 => 'finance.bills.*',
        ),
        'full_reload' => true,
      ),
      10 => 
      array (
        'label' => 'Reimbursements',
        'route' => 'finance.reimbursements.index',
        'permissions' => 
        array (
          0 => 'finance.expenses.view',
        ),
        'active' => 
        array (
          0 => 'finance.reimbursements.*',
        ),
        'full_reload' => true,
      ),
      11 => 
      array (
        'label' => 'Income & Profitability',
        'route' => 'finance.income.index',
        'permissions' => 
        array (
          0 => 'finance.income.manage',
        ),
        'active' => 
        array (
          0 => 'finance.income.*',
        ),
        'full_reload' => true,
      ),
      12 => 
      array (
        'label' => 'Tax Center',
        'route' => 'finance.tax.index',
        'permissions' => 
        array (
          0 => 'finance.tax.review',
        ),
        'active' => 
        array (
          0 => 'finance.tax.*',
        ),
        'full_reload' => true,
      ),
      13 => 
      array (
        'label' => 'Reports & Analytics',
        'route' => 'finance.reports.index',
        'permissions' => 
        array (
          0 => 'finance.reports.view',
        ),
        'active' => 
        array (
          0 => 'finance.reports.*',
        ),
        'full_reload' => true,
      ),
      14 => 
      array (
        'label' => 'Budgets',
        'route' => 'finance.budgets.index',
        'permissions' => 
        array (
          0 => 'finance.budgets.manage',
        ),
        'active' => 
        array (
          0 => 'finance.budgets.*',
        ),
        'full_reload' => true,
      ),
      15 => 
      array (
        'label' => 'Settings',
        'route' => 'finance.settings',
        'permissions' => 
        array (
          0 => 'finance.settings.manage',
        ),
        'active' => 
        array (
          0 => 'finance.settings',
        ),
        'full_reload' => true,
      ),
    ),
  ),
  2 => 
  array (
    'label' => 'My Progress',
    'active' => 
    array (
      0 => 'onboarding.*',
      1 => 'apprenticeship.*',
      2 => 'licensing.*',
      3 => 'compliance.*',
      4 => 'assessments.*',
      5 => 'rank-advancement.*',
      6 => 'cfm-training.*',
      7 => 'goals.*',
      8 => 'team.production',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'My Onboarding',
        'route' => 'onboarding.index',
        'active' => 
        array (
          0 => 'onboarding.*',
        ),
      ),
      1 => 
      array (
        'label' => 'Field Apprenticeship',
        'route' => 'apprenticeship.index',
        'active' => 
        array (
          0 => 'apprenticeship.*',
        ),
      ),
      2 => 
      array (
        'label' => 'Licensing Tracker',
        'route' => 'licensing.index',
        'active' => 
        array (
          0 => 'licensing.*',
        ),
      ),
      3 => 
      array (
        'label' => 'Compliance & Renewals',
        'route' => 'compliance.index',
        'active' => 
        array (
          0 => 'compliance.*',
        ),
      ),
      4 => 
      array (
        'label' => 'Assessments',
        'route' => 'assessments.index',
        'active' => 
        array (
          0 => 'assessments.*',
        ),
      ),
      5 => 
      array (
        'label' => 'Rank Advancement',
        'route' => 'rank-advancement.index',
        'active' => 
        array (
          0 => 'rank-advancement.*',
        ),
      ),
      6 => 
      array (
        'label' => 'CFM Training',
        'route' => 'cfm-training.index',
        'active' => 
        array (
          0 => 'cfm-training.*',
        ),
      ),
      7 => 
      array (
        'label' => 'Goals & Performance',
        'route' => 'goals.index',
        'permissions' => 
        array (
          0 => 'manage goals',
        ),
        'active' => 
        array (
          0 => 'goals.*',
        ),
      ),
      8 => 
      array (
        'label' => 'Production Dashboard',
        'route' => 'team.production',
        'active' => 
        array (
          0 => 'team.production',
        ),
      ),
    ),
  ),
  3 => 
  array (
    'label' => 'Learning & Resources',
    'active' => 
    array (
      0 => 'training.*',
      1 => 'resources.*',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'Training Center',
        'route' => 'training.index',
        'active' => 
        array (
          0 => 'training.*',
        ),
      ),
      1 => 
      array (
        'label' => 'Library Home',
        'route' => 'resources.index',
        'active' => 
        array (
          0 => 'resources.index',
        ),
      ),
      2 => 
      array (
        'label' => 'Documents',
        'route' => 'resources.documents',
        'active' => 
        array (
          0 => 'resources.documents',
        ),
      ),
      3 => 
      array (
        'label' => 'Videos',
        'route' => 'resources.videos',
        'active' => 
        array (
          0 => 'resources.videos',
        ),
      ),
      4 => 
      array (
        'label' => 'Recorded Webinars',
        'route' => 'resources.recorded-webinars',
        'active' => 
        array (
          0 => 'resources.recorded-webinars',
        ),
      ),
      5 => 
      array (
        'label' => 'Links',
        'route' => 'resources.links',
        'active' => 
        array (
          0 => 'resources.links',
          1 => 'resources.zoom-links',
        ),
      ),
    ),
  ),
  4 => 
  array (
    'label' => 'CRM Funnel System',
    'active' => 
    array (
      0 => 'crm.*',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'CRM Dashboard',
        'route' => 'crm.index',
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.index',
        ),
      ),
      1 => 
      array (
        'label' => 'Consultant Tracker',
        'route' => 'crm.consultants',
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.consultants',
        ),
      ),
      2 => 
      array (
        'label' => 'Leads & Prospects',
        'route' => 'crm.funnels.show',
        'params' => 
        array (
          0 => 'lead-prospect',
        ),
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.funnels.show',
        ),
        'active_params' => 
        array (
          'pipeline' => 'lead-prospect',
        ),
      ),
      3 => 
      array (
        'label' => 'Sales Funnel',
        'route' => 'crm.funnels.show',
        'params' => 
        array (
          0 => 'sales',
        ),
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.funnels.show',
        ),
        'active_params' => 
        array (
          'pipeline' => 'sales',
        ),
      ),
      4 => 
      array (
        'label' => 'Recruiting Funnel',
        'route' => 'crm.funnels.show',
        'params' => 
        array (
          0 => 'recruiting',
        ),
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.funnels.show',
        ),
        'active_params' => 
        array (
          'pipeline' => 'recruiting',
        ),
      ),
      5 => 
      array (
        'label' => 'Onboarding Funnel',
        'route' => 'crm.funnels.show',
        'params' => 
        array (
          0 => 'onboarding',
        ),
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.funnels.show',
        ),
        'active_params' => 
        array (
          'pipeline' => 'onboarding',
        ),
      ),
      6 => 
      array (
        'label' => 'FAP Funnel',
        'route' => 'crm.funnels.show',
        'params' => 
        array (
          0 => 'fap',
        ),
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.funnels.show',
        ),
        'active_params' => 
        array (
          'pipeline' => 'fap',
        ),
      ),
      7 => 
      array (
        'label' => 'Licensing Funnel',
        'route' => 'crm.funnels.show',
        'params' => 
        array (
          0 => 'licensing',
        ),
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.funnels.show',
        ),
        'active_params' => 
        array (
          'pipeline' => 'licensing',
        ),
      ),
      8 => 
      array (
        'label' => 'Compliance Pipeline',
        'route' => 'crm.funnels.show',
        'params' => 
        array (
          0 => 'compliance',
        ),
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.funnels.show',
        ),
        'active_params' => 
        array (
          'pipeline' => 'compliance',
        ),
      ),
      9 => 
      array (
        'label' => 'Contracting Pipeline',
        'route' => 'crm.funnels.show',
        'params' => 
        array (
          0 => 'contracting',
        ),
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.funnels.show',
        ),
        'active_params' => 
        array (
          'pipeline' => 'contracting',
        ),
      ),
      10 => 
      array (
        'label' => 'Pipelines & Stages',
        'route' => 'crm.pipelines.compare',
        'permissions' => 
        array (
          0 => 'view crm funnels',
        ),
        'active' => 
        array (
          0 => 'crm.pipelines.compare',
        ),
      ),
    ),
  ),
  5 => 
  array (
    'label' => 'Prospect Management',
    'active' => 
    array (
      0 => 'team.prospects*',
      1 => 'team.recruiting.*',
      2 => 'team.fna.*',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'Summary',
        'route' => 'team.prospects',
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects',
        ),
      ),
      1 => 
      array (
        'label' => 'Prospects',
        'route' => 'team.prospects.screen',
        'params' => 
        array (
          0 => 'prospects',
        ),
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.screen',
        ),
        'active_params' => 
        array (
          'screen' => 'prospects',
        ),
      ),
      2 => 
      array (
        'label' => 'Follow-Up Center',
        'route' => 'team.prospects.follow-ups',
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.follow-ups',
        ),
      ),
      3 => 
      array (
        'label' => 'Activity Logs',
        'route' => 'team.prospects.screen',
        'params' => 
        array (
          0 => 'activity-logs',
        ),
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.screen',
        ),
        'active_params' => 
        array (
          'screen' => 'activity-logs',
        ),
      ),
      4 => 
      array (
        'label' => 'Recruiting Pipeline',
        'route' => 'team.recruiting.index',
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.recruiting.*',
        ),
      ),
      5 => 
      array (
        'label' => 'Sales Pipeline',
        'route' => 'team.prospects.pipeline',
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.pipeline',
        ),
      ),
      6 => 
      array (
        'label' => 'Appointments',
        'route' => 'team.prospects.appointments',
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.appointments',
        ),
      ),
      7 => 
      array (
        'label' => 'FNA Management',
        'route' => 'team.fna.dashboard',
        'permissions' => 
        array (
          0 => 'manage fna records',
        ),
        'active' => 
        array (
          0 => 'team.fna.*',
        ),
      ),
      8 => 
      array (
        'label' => 'Access Manager',
        'route' => 'team.prospects.access-manager',
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.access-manager',
        ),
      ),
      9 => 
      array (
        'label' => 'Analytics & Goals',
        'route' => 'team.prospects.analytics',
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.analytics',
        ),
      ),
      10 => 
      array (
        'label' => 'AI Coach',
        'route' => 'team.prospects.ai-coach',
        'permissions' => 
        array (
          0 => 'manage prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.ai-coach',
        ),
      ),
      11 => 
      array (
        'label' => 'Import Prospects',
        'route' => 'team.prospects.import',
        'permissions' => 
        array (
          0 => 'import prospects',
        ),
        'active' => 
        array (
          0 => 'team.prospects.import',
        ),
      ),
    ),
  ),
  6 => 
  array (
    'label' => 'My Team',
    'active' => 
    array (
      0 => 'team.index',
      1 => 'team.tree',
      2 => 'team.hierarchy',
      3 => 'team.directs',
      4 => 'team.downlines',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'Downline Dashboard',
        'route' => 'team.index',
        'permissions' => 
        array (
          0 => 'view own team',
        ),
        'active' => 
        array (
          0 => 'team.index',
        ),
      ),
      1 => 
      array (
        'label' => 'My Directs',
        'route' => 'team.directs',
        'permissions' => 
        array (
          0 => 'view own team',
        ),
        'active' => 
        array (
          0 => 'team.directs',
        ),
      ),
      2 => 
      array (
        'label' => 'All Downlines',
        'route' => 'team.downlines',
        'permissions' => 
        array (
          0 => 'view team table',
        ),
        'active' => 
        array (
          0 => 'team.downlines',
        ),
      ),
      3 => 
      array (
        'label' => 'Genealogy Tree',
        'route' => 'team.tree',
        'permissions' => 
        array (
          0 => 'view team tree',
        ),
        'active' => 
        array (
          0 => 'team.tree',
        ),
      ),
      4 => 
      array (
        'label' => 'Hierarchy Table',
        'route' => 'team.hierarchy',
        'permissions' => 
        array (
          0 => 'view team tree',
        ),
        'active' => 
        array (
          0 => 'team.hierarchy',
        ),
      ),
    ),
  ),
  7 => 
  array (
    'label' => 'Mentoring & CFM',
    'active' => 
    array (
      0 => 'team.cfms*',
      1 => 'cfm.portal*',
      2 => 'cfm.effectiveness.*',
      3 => 'team.trainees',
      4 => 'bookings.dashboard',
      5 => 'bookings.availability',
      6 => 'bookings.event-types',
      7 => 'bookings.links',
      8 => 'bookings.requests',
      9 => 'bookings.settings',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'CFM Portal',
        'route' => 'cfm.portal',
        'access' => 'canAccessCfmPortal',
        'active' => 
        array (
          0 => 'cfm.portal*',
        ),
      ),
      1 => 
      array (
        'label' => 'CFM Management',
        'route' => 'team.cfms',
        'access' => 'canAccessCfmManagement',
        'active' => 
        array (
          0 => 'team.cfms*',
        ),
      ),
      2 => 
      array (
        'label' => 'CFM Effectiveness',
        'route' => 'cfm.effectiveness.index',
        'permissions' => 
        array (
          0 => 'view CFM effectiveness',
        ),
        'active' => 
        array (
          0 => 'cfm.effectiveness.*',
        ),
      ),
      3 => 
      array (
        'label' => 'My Trainees',
        'route' => 'team.trainees',
        'permissions' => 
        array (
          0 => 'view team',
        ),
        'active' => 
        array (
          0 => 'team.trainees',
        ),
      ),
      4 => 
      array (
        'label' => 'Mentor Scheduling',
        'route' => 'bookings.dashboard',
        'permissions' => 
        array (
          0 => 'view booking dashboard',
        ),
        'active' => 
        array (
          0 => 'bookings.dashboard',
          1 => 'bookings.availability',
          2 => 'bookings.event-types',
          3 => 'bookings.links',
          4 => 'bookings.requests',
          5 => 'bookings.settings',
        ),
      ),
    ),
  ),
  8 => 
  array (
    'label' => 'Communications',
    'active' => 
    array (
      0 => 'support.*',
      1 => 'communications.*',
      2 => 'notifications.*',
      3 => 'events.*',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'Notifications',
        'route' => 'notifications.index',
        'active' => 
        array (
          0 => 'notifications.*',
        ),
      ),
      1 => 
      array (
        'label' => 'Help & Support',
        'route' => 'support.index',
        'permissions' => 
        array (
          0 => 'submit support ticket',
        ),
        'active' => 
        array (
          0 => 'support.*',
        ),
      ),
      2 => 
      array (
        'label' => 'Communication Hub',
        'route' => 'communications.index',
        'active' => 
        array (
          0 => 'communications.index',
        ),
      ),
      3 => 
      array (
        'label' => 'Leadership Desk',
        'route' => 'communications.leadership',
        'active' => 
        array (
          0 => 'communications.leadership',
        ),
      ),
      4 => 
      array (
        'label' => 'Campaigns',
        'route' => 'communications.campaigns.index',
        'active' => 
        array (
          0 => 'communications.campaigns.*',
        ),
      ),
      5 => 
      array (
        'label' => 'Recognition',
        'route' => 'communications.recognition',
        'active' => 
        array (
          0 => 'communications.recognition',
        ),
      ),
      6 => 
      array (
        'label' => 'Events',
        'route' => 'events.index',
        'active' => 
        array (
          0 => 'events.*',
        ),
      ),
    ),
  ),
  9 => 
  array (
    'label' => 'Admin Management',
    'active' => 
    array (
      0 => 'admin.*',
    ),
    'items' => 
    array (
      0 => 
      array (
        'label' => 'Admin Dashboard',
        'route' => 'admin.index',
        'active' => 
        array (
          0 => 'admin.index',
        ),
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
          3 => 'team-leader',
          4 => 'certified-field-mentor',
          5 => 'trainer',
        ),
      ),
      1 => 
      array (
        'label' => 'CRM Pipelines & Stages',
        'route' => 'admin.crm.pipelines',
        'permissions' => 
        array (
          0 => 'manage crm funnels',
        ),
        'active' => 
        array (
          0 => 'admin.crm.*',
        ),
      ),
      2 => 
      array (
        'label' => 'Support Queue',
        'route' => 'admin.support.index',
        'permissions' => 
        array (
          0 => 'view all support tickets',
        ),
        'active' => 
        array (
          0 => 'admin.support.*',
        ),
      ),
      3 => 
      array (
        'label' => 'User Management',
        'route' => 'admin.users.index',
        'active' => 
        array (
          0 => 'admin.users.*',
        ),
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
        ),
      ),
      4 => 
      array (
        'label' => 'Roles & Permissions',
        'route' => 'admin.roles.index',
        'permissions' => 
        array (
          0 => 'manage roles',
        ),
      ),
      5 => 
      array (
        'label' => 'Teams',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'teams',
        ),
        'active_resource' => 'teams',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      6 => 
      array (
        'label' => 'Ranks',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'ranks',
        ),
        'active_resource' => 'ranks',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      7 => 
      array (
        'label' => 'Profile Completion Fields',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'profile-completion-fields',
        ),
        'active_resource' => 'profile-completion-fields',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      8 => 
      array (
        'label' => 'Task Categories',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'task-categories',
        ),
        'active_resource' => 'task-categories',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      9 => 
      array (
        'label' => 'Tasks',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'tasks',
        ),
        'active_resource' => 'tasks',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      10 => 
      array (
        'label' => 'Task Assignments',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'task-users',
        ),
        'active_resource' => 'task-users',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      11 => 
      array (
        'label' => 'Checklists',
        'route' => 'admin.checklists.index',
        'active' => 
        array (
          0 => 'admin.checklists.*',
        ),
        'active_resources' => 
        array (
          0 => 'checklist-types',
          1 => 'checklist-instructions',
          2 => 'checklists',
        ),
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
          3 => 'team-leader',
          4 => 'certified-field-mentor',
          5 => 'trainer',
        ),
      ),
      12 => 
      array (
        'label' => 'Calendar Categories',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'calendar-categories',
        ),
        'active_resource' => 'calendar-categories',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
        ),
      ),
      13 => 
      array (
        'label' => 'Calendar Event Types',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'calendar-event-types',
        ),
        'active_resource' => 'calendar-event-types',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
        ),
      ),
      14 => 
      array (
        'label' => 'Calendar Events',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'calendar-events',
        ),
        'active_resource' => 'calendar-events',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
        ),
      ),
      15 => 
      array (
        'label' => 'Booking Event Types',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'booking-event-types',
        ),
        'active_resource' => 'booking-event-types',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
        ),
      ),
      16 => 
      array (
        'label' => 'Booking Links',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'booking-links',
        ),
        'active_resource' => 'booking-links',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
        ),
      ),
      17 => 
      array (
        'label' => 'Bookings',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'bookings',
        ),
        'active_resource' => 'bookings',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
        ),
      ),
      18 => 
      array (
        'label' => 'Email Templates',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'email-templates',
        ),
        'active_resource' => 'email-templates',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      19 => 
      array (
        'label' => 'Email Template Tokens',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'email-template-tokens',
        ),
        'active_resource' => 'email-template-tokens',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      20 => 
      array (
        'label' => 'Daily Quote Management',
        'route' => 'admin.management.resource.index',
        'params' => 
        array (
          0 => 'daily-quotes',
        ),
        'active_resource' => 'daily-quotes',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      21 => 
      array (
        'label' => 'Training Setup',
        'route' => 'admin.training.index',
        'active' => 
        array (
          0 => 'admin.training.*',
        ),
        'permissions' => 
        array (
          0 => 'manage training',
        ),
      ),
      22 => 
      array (
        'label' => 'CFM Certification',
        'route' => 'admin.cfm.index',
        'permissions' => 
        array (
          0 => 'manage CFM certification',
        ),
      ),
      23 => 
      array (
        'label' => 'All Setup Tables',
        'route' => 'admin.management.index',
        'active' => 
        array (
          0 => 'admin.management.index',
        ),
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
        ),
      ),
      24 => 
      array (
        'label' => 'Backup Operations',
        'route' => 'admin.backups.index',
        'active' => 
        array (
          0 => 'admin.backups.*',
        ),
        'roles' => 
        array (
          0 => 'super-admin',
        ),
        'permissions' => 
        array (
          0 => 'view backups',
        ),
      ),
      25 => 
      array (
        'label' => 'Admin Settings',
        'route' => 'admin.settings',
        'roles' => 
        array (
          0 => 'super-admin',
          1 => 'admin',
          2 => 'agency-owner',
        ),
      ),
    ),
  ),
);
    }

    /**
     * @return array{group: string, item: string, landing: bool}|null
     */
    public static function current(?Request $request = null): ?array
    {
        $request ??= request();
        $matches = [];

        foreach (self::groups() as $group) {
            foreach ($group['items'] as $item) {
                if (! self::itemIsActive($item, $request)) {
                    continue;
                }

                $matches[] = [
                    'group' => $group['label'],
                    'item' => $item['label'],
                    'landing' => self::itemIsLanding($item, $request),
                ];
            }
        }

        if ($matches === []) {
            return null;
        }

        foreach ($matches as $match) {
            if ($match['landing']) {
                return $match;
            }
        }

        return $matches[0];
    }

    /**
     * @param  array<string, mixed>  $item
     */
    public static function itemIsActive(array $item, ?Request $request = null): bool
    {
        $request ??= request();

        if (isset($item['active_resources'])) {
            return $request->routeIs('admin.management.*')
                && in_array($request->route('resource'), $item['active_resources'], true);
        }

        if (isset($item['active_resource'])) {
            return $request->routeIs('admin.management.*')
                && $request->route('resource') === $item['active_resource'];
        }

        $patterns = $item['active'] ?? [$item['route']];

        foreach ((array) $patterns as $pattern) {
            if (! $request->routeIs($pattern)) {
                continue;
            }

            foreach (($item['active_params'] ?? []) as $key => $value) {
                $actual = $request->route($key);

                if ($actual === null) {
                    $actual = $request->query($key);
                }

                if ((string) $actual !== (string) $value) {
                    continue 2;
                }
            }

            foreach (($item['active_query'] ?? []) as $key => $value) {
                if ((string) $request->query($key, '') !== (string) $value) {
                    continue 2;
                }
            }

            foreach (($item['missing_query'] ?? []) as $key) {
                if (filled($request->query($key))) {
                    continue 2;
                }
            }

            return true;
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    public static function itemIsLanding(array $item, ?Request $request = null): bool
    {
        $request ??= request();

        if (! Route::has($item['route']) || ! $request->routeIs($item['route'])) {
            return false;
        }

        if (isset($item['active_resource'])) {
            return $request->route('resource') === $item['active_resource'];
        }

        foreach (($item['active_params'] ?? []) as $key => $value) {
            $actual = $request->route($key);

            if ($actual === null) {
                $actual = $request->query($key);
            }

            if ((string) $actual !== (string) $value) {
                return false;
            }
        }

        $params = array_values($item['params'] ?? []);
        $route = $request->route();
        $parameterNames = $route?->parameterNames() ?? [];

        foreach ($params as $index => $value) {
            $name = $parameterNames[$index] ?? null;
            $actual = $name ? $request->route($name) : null;

            if ((string) $actual !== (string) $value) {
                return false;
            }
        }

        return true;
    }
}
