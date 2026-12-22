<?php

namespace App\Console\Commands;

use App\Models\AutomationRule;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadStatus;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class ProcessCrmAutomations extends Command
{
    protected $signature = 'crm:process-automations';
    protected $description = 'Process upcoming follow-up reminders, overdue tasks, uncontacted leads, and inactive lead flags.';

    public function handle(): int
    {
        $this->processUpcomingReminders();
        $this->processOverdueTasks();
        $this->processUncontactedLeads();
        $this->processInactiveLeads();

        $this->info('CRM automations processed.');
        return self::SUCCESS;
    }

    private function processUpcomingReminders(): void
    {
        if (!AutomationRule::isEnabled('upcoming_followup_push')) {
            return;
        }

        $tasks = FollowUp::with('user')
            ->where('status', 'pending')
            ->whereNull('reminder_sent_at')
            ->where('scheduled_at', '>', now())
            ->get();

        foreach ($tasks as $task) {
            $triggerAt = $task->scheduled_at->copy()->subMinutes($task->reminder_minutes_before);
            if (now()->gte($triggerAt) && $task->user) {
                NotificationService::notify(
                    $task->user,
                    'followup_reminder',
                    "Upcoming {$task->type}: {$task->title}",
                    "Scheduled for " . $task->scheduled_at->format('M d, H:i'),
                    ['follow_up_id' => $task->id]
                );
                $task->update(['reminder_sent_at' => now()]);
            }
        }
    }

    private function processOverdueTasks(): void
    {
        if (!AutomationRule::isEnabled('overdue_task_alert')) {
            return;
        }

        $tasks = FollowUp::with('user')
            ->where('status', 'pending')
            ->whereNull('overdue_notified_at')
            ->where('scheduled_at', '<', now())
            ->get();

        foreach ($tasks as $task) {
            if ($task->user) {
                NotificationService::notify(
                    $task->user,
                    'overdue_task',
                    "Overdue {$task->type}: {$task->title}",
                    "Was due at " . $task->scheduled_at->format('M d, H:i'),
                    ['follow_up_id' => $task->id]
                );
                $task->update(['overdue_notified_at' => now()]);
            }
        }
    }

    private function processUncontactedLeads(): void
    {
        if (!AutomationRule::isEnabled('uncontacted_lead_alert')) {
            return;
        }

        $hours = (int) AutomationRule::getConfig('uncontacted_lead_alert', 'hours', 24);
        $newStatusId = LeadStatus::where('slug', 'new')->value('id');

        $leads = Lead::with('assignee')
            ->where('lead_status_id', $newStatusId)
            ->whereNull('uncontacted_alert_sent_at')
            ->where('created_at', '<=', now()->subHours($hours))
            ->get();

        foreach ($leads as $lead) {
            if ($lead->assignee) {
                NotificationService::notify(
                    $lead->assignee,
                    'uncontacted_lead',
                    "Uncontacted Lead: {$lead->name}",
                    "Lead {$lead->name} has not been contacted within {$hours} hours.",
                    ['lead_id' => $lead->id]
                );
                $lead->update(['uncontacted_alert_sent_at' => now()]);
            }
        }
    }

    private function processInactiveLeads(): void
    {
        if (!AutomationRule::isEnabled('inactive_lead_flag')) {
            return;
        }

        $days = (int) AutomationRule::getConfig('inactive_lead_flag', 'days', 14);
        Lead::where('is_inactive', false)
            ->where('last_activity_at', '<=', now()->subDays($days))
            ->update(['is_inactive' => true]);
    }
}
