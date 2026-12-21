<?php

namespace App\Providers;

use App\Events\Fna\FnaApproved;
use App\Events\Fna\FnaMeetingScheduled;
use App\Events\Fna\FnaRevisionRequested;
use App\Events\Fna\FnaSubmittedForReview;
use App\Events\Prospects\ProspectConverted;
use App\Events\Prospects\ProspectStageChanged;
use App\Events\Support\SupportTicketAgentReplied;
use App\Events\Support\SupportTicketCreated;
use App\Events\Support\SupportTicketStatusChanged;
use App\Listeners\Fna\CreateFnaWorkflowTasks;
use App\Listeners\Fna\NotifyAssociateOfFnaApproval;
use App\Listeners\Fna\NotifyAssociateOfFnaRevision;
use App\Listeners\Fna\NotifyCfmOfFnaSubmission;
use App\Listeners\Fna\SyncFnaGoalsBridge;
use App\Listeners\Fna\SyncFnaProspectIntegration;
use App\Listeners\HandleNewMemberEmailVerified;
use App\Listeners\Prospects\SendProspectConversionNotification;
use App\Listeners\Prospects\SendProspectStageChangedNotification;
use App\Listeners\Prospects\SyncProspectMemberGoalsBridge;
use App\Listeners\Support\SendSupportTicketAgentReplyNotification;
use App\Listeners\Support\SendSupportTicketCreatedNotifications;
use App\Listeners\Support\SendSupportTicketStatusChangedNotification;
use App\Models\Backup;
use App\Models\Finance\Expense;
use App\Models\MessageCenterAnnouncement;
use App\Models\RestoreLog;
use App\Policies\AnnouncementPolicy;
use App\Policies\BackupPolicy;
use App\Policies\Finance\ExpensePolicy;
use App\Policies\RestoreLogPolicy;
use App\Services\Communication\AnnouncementAcknowledgementService;
use App\Services\Communication\AnnouncementAnalyticsService;
use App\Services\Communication\AnnouncementAudienceResolver;
use App\Services\Communication\AnnouncementEngagementService;
use App\Services\Communication\AnnouncementEventService;
use App\Services\Communication\BroadcastService;
use App\Services\Communication\CampaignService;
use App\Services\Communication\CommunicationAiAssistantService;
use App\Services\Communication\CommunicationHubService;
use App\Services\Communication\CommunicationSectionService;
use App\Services\Communication\LeadershipDeskService;
use App\Services\Communication\NewsletterGeneratorService;
use App\Services\Communication\RecognitionService;
use App\Services\Notifications\CalendarReminderDispatcher;
use App\Services\Notifications\ChecklistNotificationDispatcher;
use App\Services\Notifications\NotificationDigestService;
use App\Services\Notifications\NotificationEscalationService;
use App\Services\Notifications\NotificationInboxService;
use App\Services\Notifications\NotificationOrchestrator;
use App\Services\Notifications\NotificationPreferenceService;
use App\Services\Notifications\NotificationRecipientResolver;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(NotificationOrchestrator::class);
        $this->app->singleton(NotificationInboxService::class);
        $this->app->singleton(NotificationPreferenceService::class);
        $this->app->singleton(NotificationRecipientResolver::class);
        $this->app->singleton(ChecklistNotificationDispatcher::class);
        $this->app->singleton(NotificationEscalationService::class);
        $this->app->singleton(NotificationDigestService::class);
        $this->app->singleton(CalendarReminderDispatcher::class);
        $this->app->singleton(CommunicationHubService::class);
        $this->app->singleton(AnnouncementAudienceResolver::class);
        $this->app->singleton(AnnouncementEngagementService::class);
        $this->app->singleton(AnnouncementAcknowledgementService::class);
        $this->app->singleton(CommunicationSectionService::class);
        $this->app->singleton(RecognitionService::class);
        $this->app->singleton(LeadershipDeskService::class);
        $this->app->singleton(CampaignService::class);
        $this->app->singleton(AnnouncementEventService::class);
        $this->app->singleton(BroadcastService::class);
        $this->app->singleton(AnnouncementAnalyticsService::class);
        $this->app->singleton(NewsletterGeneratorService::class);
        $this->app->singleton(CommunicationAiAssistantService::class);
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Gate::policy(
            MessageCenterAnnouncement::class,
            AnnouncementPolicy::class,
        );
        Gate::policy(
            Backup::class,
            BackupPolicy::class,
        );
        Gate::policy(
            RestoreLog::class,
            RestoreLogPolicy::class,
        );
        Gate::policy(
            Expense::class,
            ExpensePolicy::class,
        );

        Event::listen(
            FnaSubmittedForReview::class,
            [NotifyCfmOfFnaSubmission::class, 'handle'],
        );
        Event::listen(
            FnaSubmittedForReview::class,
            [CreateFnaWorkflowTasks::class, 'handleSubmitted'],
        );
        Event::listen(
            FnaApproved::class,
            [NotifyAssociateOfFnaApproval::class, 'handle'],
        );
        Event::listen(
            FnaApproved::class,
            [CreateFnaWorkflowTasks::class, 'handleApproved'],
        );
        Event::listen(
            FnaRevisionRequested::class,
            [NotifyAssociateOfFnaRevision::class, 'handle'],
        );
        Event::listen(
            FnaRevisionRequested::class,
            [CreateFnaWorkflowTasks::class, 'handleRevision'],
        );
        Event::listen(
            FnaSubmittedForReview::class,
            [SyncFnaProspectIntegration::class, 'handleSubmitted'],
        );
        Event::listen(
            FnaApproved::class,
            [SyncFnaProspectIntegration::class, 'handleApproved'],
        );
        Event::listen(
            FnaRevisionRequested::class,
            [SyncFnaProspectIntegration::class, 'handleRevision'],
        );
        Event::listen(
            FnaMeetingScheduled::class,
            [SyncFnaProspectIntegration::class, 'handleMeetingScheduled'],
        );
        Event::listen(
            FnaSubmittedForReview::class,
            [SyncFnaGoalsBridge::class, 'handleSubmitted'],
        );
        Event::listen(
            FnaApproved::class,
            [SyncFnaGoalsBridge::class, 'handleApproved'],
        );
        Event::listen(
            ProspectConverted::class,
            [SendProspectConversionNotification::class, 'handle'],
        );
        Event::listen(
            ProspectConverted::class,
            [SyncProspectMemberGoalsBridge::class, 'handle'],
        );
        Event::listen(
            SupportTicketCreated::class,
            [SendSupportTicketCreatedNotifications::class, 'handle'],
        );
        Event::listen(
            SupportTicketStatusChanged::class,
            [SendSupportTicketStatusChangedNotification::class, 'handle'],
        );
        Event::listen(
            SupportTicketAgentReplied::class,
            [SendSupportTicketAgentReplyNotification::class, 'handle'],
        );
        Event::listen(
            ProspectStageChanged::class,
            [SendProspectStageChangedNotification::class, 'handle'],
        );
        Event::listen(
            Verified::class,
            [HandleNewMemberEmailVerified::class, 'handle'],
        );
    }
}
