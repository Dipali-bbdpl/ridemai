<?php

namespace Modules\Plan\Console;

use Illuminate\Console\Command;
use Modules\Plan\Entities\UserSubscription;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use PDF;
use App\Models\User;

class SendActiveSubscriptionReceipt extends Command
{
    protected $signature = 'plan:send-receipt';
    protected $description = 'Send payment receipts to users with active subscriptions only once.';

    public function handle()
    {
        $activeSubscriptions = UserSubscription::with(['user', 'plan'])
            ->where('status', 'active')
            ->get();

        foreach ($activeSubscriptions as $subscription) {
            $id = $subscription->id;

            // Only send if not already sent
            if (Cache::has("subscription_sent_$id")) {
                continue; // ✅ Already sent
            }

            $user = $subscription->user;

            if (!$user || !$user->email) {
                $this->warn("Skipped: No valid user or email for subscription ID {$id}");
                continue;
            }

            // Calculate financials
            $price = (float) ($subscription->amount ?? 0);
            $discount = (float) ($subscription->discount ?? 0);
            $taxPercent = (float) ($subscription->tax_percent ?? 0);
            $tax = ($price * $taxPercent) / 100;
            $total = $price + $tax - $discount;

            // Generate PDF
            $pdf = PDF::loadView('plan::subscription_invoice', compact(
                'subscription', 'price', 'discount', 'tax', 'total', 'user'
            ));

            // Send mail with message + PDF
            Mail::send([], [], function ($mail) use ($user, $subscription, $pdf) {
                $htmlBody = "
                    Hello {$user->first_name},<br><br>
                    Thank you for subscribing to our <strong>{$subscription->plan->name}</strong> plan.<br>
                    Please find your subscription receipt attached.<br><br>
                    If you have any questions, feel free to contact us.<br><br>
                    Regards,<br><strong>RideMai Team</strong>
                ";

                $mail->to($user->email)
                    ->subject('Your Subscription Receipt')
                    ->html($htmlBody)
                    ->attachData($pdf->output(), 'subscription_receipt.pdf');
            });

            $this->info("✅ Receipt sent to: {$user->email}");

            // Mark as sent (store forever, or change to addDays(30) if you want expiry)
            Cache::put("subscription_sent_$id", true, now()->addYears(10));
        }

        $this->info('✅ Completed mailing receipts to new active subscriptions.');
    }
}
