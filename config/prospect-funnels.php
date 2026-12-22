<?php

/**
 * Sales and recruiting prospect funnels.
 * These catalogs are separate from the independent CRM pipelines in crm-funnels.php.
 */
return [
    'funnels' => [
        'insurance' => [
            'name' => 'Sales Funnel',
            'description' => 'Insurance sales pipeline from lead generation through issued policy, client care, and referrals.',
            'sort_order' => 10,
            'is_default' => true,
            'stages' => [
                ['name' => 'New Lead', 'slug' => 'new-lead', 'weight' => 5],
                ['name' => 'Contact Attempted', 'slug' => 'contact-attempted', 'weight' => 10],
                ['name' => 'Connected', 'slug' => 'connected', 'pipeline_slug' => 'contacted', 'weight' => 15],
                ['name' => 'Qualified', 'slug' => 'qualified', 'weight' => 20],
                ['name' => 'Needs Analysis', 'slug' => 'needs-analysis', 'pipeline_slug' => 'financial-review', 'weight' => 30],
                ['name' => 'Appointment Scheduled', 'slug' => 'appointment-scheduled', 'weight' => 35],
                ['name' => 'Appointment Confirmed', 'slug' => 'appointment-confirmed', 'weight' => 40],
                ['name' => 'Presentation Scheduled', 'slug' => 'presentation-scheduled', 'weight' => 45],
                ['name' => 'Presentation Completed', 'slug' => 'presentation-completed', 'weight' => 50, 'auto_task_template' => [
                    'follow_up' => [
                        'followup_type' => 'post_presentation',
                        'priority' => 'high',
                        'offset_days' => 2,
                        'create_task' => true,
                        'task_title' => 'Schedule post-presentation follow-up',
                        'notes' => 'Schedule follow-up after presentation.',
                    ],
                ]],
                ['name' => 'Solution Presented', 'slug' => 'solution-presented', 'weight' => 58],
                ['name' => 'Quote Prepared', 'slug' => 'quote-prepared', 'weight' => 63],
                ['name' => 'Quote Presented', 'slug' => 'quote-presented', 'weight' => 68],
                ['name' => 'Decision Pending', 'slug' => 'decision-pending', 'pipeline_slug' => 'pending-approval', 'weight' => 72],
                ['name' => 'Ready to Purchase', 'slug' => 'ready-to-purchase', 'weight' => 78],
                ['name' => 'Application Started', 'slug' => 'application-started', 'weight' => 82],
                ['name' => 'Application Submitted', 'slug' => 'application-submitted', 'weight' => 86, 'auto_task_template' => [
                    'follow_up' => [
                        'followup_type' => 'underwriting_check',
                        'priority' => 'high',
                        'offset_days' => 3,
                        'create_task' => true,
                        'task_title' => 'Confirm underwriting documents',
                        'notes' => 'Confirm underwriting documents received.',
                    ],
                ]],
                ['name' => 'Underwriting', 'slug' => 'underwriting', 'weight' => 90],
                ['name' => 'Approved', 'slug' => 'approved', 'weight' => 93],
                ['name' => 'Payment Received', 'slug' => 'payment-received', 'weight' => 95],
                ['name' => 'Policy Issued', 'slug' => 'policy-issued', 'weight' => 97],
                ['name' => 'Customer Orientation', 'slug' => 'customer-orientation', 'weight' => 99],
                ['name' => 'Referral Requested', 'slug' => 'referral-requested', 'weight' => 100],
                ['name' => 'Closed Won', 'slug' => 'closed-won', 'pipeline_slug' => 'became-client', 'weight' => 100, 'is_terminal' => true],
                ['name' => 'Closed Lost', 'slug' => 'closed-lost', 'pipeline_slug' => 'not-interested', 'weight' => 0, 'is_terminal' => true],
            ],
        ],

        'recruiting' => [
            'name' => 'Recruiting Funnel',
            'description' => 'Associate recruiting pipeline from lead generation through licensing, launch, and leadership.',
            'sort_order' => 20,
            'is_default' => false,
            'stages' => [
                ['name' => 'Lead Generated', 'slug' => 'lead-generated', 'pipeline_slug' => 'new-lead', 'weight' => 5],
                ['name' => 'Contacted', 'slug' => 'contacted', 'weight' => 10],
                ['name' => 'Relationship Building', 'slug' => 'relationship-building', 'weight' => 16],
                ['name' => 'Invitation Sent', 'slug' => 'invitation-sent', 'weight' => 22],
                ['name' => 'Presentation Scheduled', 'slug' => 'presentation-scheduled', 'pipeline_slug' => 'appointment-scheduled', 'weight' => 30],
                ['name' => 'Presentation Confirmed', 'slug' => 'presentation-confirmed', 'pipeline_slug' => 'appointment-confirmed', 'weight' => 36],
                ['name' => 'Business Presentation', 'slug' => 'business-presentation', 'pipeline_slug' => 'presentation-completed', 'weight' => 44, 'auto_task_template' => [
                    'follow_up' => [
                        'followup_type' => 'post_presentation',
                        'priority' => 'high',
                        'offset_days' => 2,
                        'create_task' => true,
                        'task_title' => 'Schedule post-presentation follow-up',
                        'notes' => 'Schedule follow-up after business presentation.',
                    ],
                ]],
                ['name' => 'Opportunity Explained', 'slug' => 'opportunity-explained', 'pipeline_slug' => 'opportunity-review', 'weight' => 52],
                ['name' => 'Questions Answered', 'slug' => 'questions-answered', 'weight' => 58],
                ['name' => 'Interest Confirmed', 'slug' => 'interest-confirmed', 'weight' => 64],
                ['name' => 'Follow-Up', 'slug' => 'follow-up', 'pipeline_slug' => 'follow-up-needed', 'weight' => 68],
                ['name' => 'Second Meeting', 'slug' => 'second-meeting', 'weight' => 72],
                ['name' => 'Training Invitation', 'slug' => 'training-invitation', 'weight' => 76],
                ['name' => 'Orientation Scheduled', 'slug' => 'orientation-scheduled', 'weight' => 80],
                ['name' => 'Application Started', 'slug' => 'application-started', 'weight' => 84],
                ['name' => 'License Training', 'slug' => 'license-training', 'weight' => 88],
                ['name' => 'Contract Submitted', 'slug' => 'contract-submitted', 'pipeline_slug' => 'application-submitted', 'weight' => 92, 'auto_task_template' => [
                    'follow_up' => [
                        'followup_type' => 'contracting_check',
                        'priority' => 'high',
                        'offset_days' => 3,
                        'create_task' => true,
                        'task_title' => 'Check contracting and licensing progress',
                        'notes' => 'Check contracting and licensing progress.',
                    ],
                ]],
                ['name' => 'Approved', 'slug' => 'approved', 'weight' => 95],
                ['name' => 'Welcome Session', 'slug' => 'welcome-session', 'weight' => 97],
                ['name' => 'Fast Start Program', 'slug' => 'fast-start-program', 'weight' => 98],
                ['name' => 'Active Partner', 'slug' => 'active-partner', 'pipeline_slug' => 'became-associate', 'weight' => 100, 'is_terminal' => true],
                ['name' => 'Leader', 'slug' => 'leader', 'weight' => 100, 'is_terminal' => true],
                ['name' => 'Closed Lost', 'slug' => 'closed-lost', 'pipeline_slug' => 'not-interested', 'weight' => 0, 'is_terminal' => true],
            ],
        ],
    ],

    'pipeline_summary_groups' => [
        'insurance' => [
            [
                'key' => 'lead_outreach',
                'label' => 'Lead Generation & Outreach',
                'color' => 'sky',
                'slugs' => ['new-lead', 'contact-attempted', 'connected', 'qualified'],
            ],
            [
                'key' => 'discovery',
                'label' => 'Discovery & Appointments',
                'color' => 'indigo',
                'slugs' => ['needs-analysis', 'appointment-scheduled', 'appointment-confirmed'],
            ],
            [
                'key' => 'presentation',
                'label' => 'Presentation & Proposal',
                'color' => 'violet',
                'slugs' => ['presentation-scheduled', 'presentation-completed', 'solution-presented', 'quote-prepared', 'quote-presented'],
            ],
            [
                'key' => 'decision',
                'label' => 'Decision & Application',
                'color' => 'amber',
                'slugs' => ['decision-pending', 'ready-to-purchase', 'application-started', 'application-submitted'],
            ],
            [
                'key' => 'underwriting',
                'label' => 'Underwriting & Issuance',
                'color' => 'emerald',
                'slugs' => ['underwriting', 'approved', 'payment-received', 'policy-issued'],
            ],
            [
                'key' => 'client_success',
                'label' => 'Client Success & Referrals',
                'color' => 'teal',
                'slugs' => ['customer-orientation', 'referral-requested', 'closed-won'],
            ],
            [
                'key' => 'closed_lost',
                'label' => 'Closed Lost',
                'color' => 'rose',
                'slugs' => ['closed-lost'],
            ],
        ],
        'recruiting' => [
            [
                'key' => 'lead_contact',
                'label' => 'Lead Generation & Contact',
                'color' => 'sky',
                'slugs' => ['lead-generated', 'contacted', 'relationship-building'],
            ],
            [
                'key' => 'invitation_presentation',
                'label' => 'Invitation & Presentation',
                'color' => 'indigo',
                'slugs' => ['invitation-sent', 'presentation-scheduled', 'presentation-confirmed', 'business-presentation'],
            ],
            [
                'key' => 'opportunity',
                'label' => 'Opportunity Development',
                'color' => 'violet',
                'slugs' => ['opportunity-explained', 'questions-answered', 'interest-confirmed', 'follow-up', 'second-meeting'],
            ],
            [
                'key' => 'onboarding',
                'label' => 'Onboarding & Training',
                'color' => 'amber',
                'slugs' => ['training-invitation', 'orientation-scheduled', 'application-started', 'license-training'],
            ],
            [
                'key' => 'contracting',
                'label' => 'Contracting & Launch',
                'color' => 'emerald',
                'slugs' => ['contract-submitted', 'approved', 'welcome-session', 'fast-start-program', 'active-partner', 'leader'],
            ],
            [
                'key' => 'closed_lost',
                'label' => 'Closed Lost',
                'color' => 'rose',
                'slugs' => ['closed-lost'],
            ],
        ],
    ],
];
