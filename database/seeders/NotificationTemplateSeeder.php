<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $deposit = [
            'trx'             => 'Transaction number',
            'amount'          => 'Payment amount',
            'charge'          => 'Gateway charge',
            'rate'            => 'Conversion rate',
            'method_name'     => 'Payment method name',
            'method_currency' => 'Payment method currency',
            'method_amount'   => 'Amount in the payment method currency',
        ];

        $device = [
            'ip'               => 'IP address of the request',
            'browser'          => 'Browser of the request',
            'operating_system' => 'Operating system of the request',
            'time'             => 'Time of the request',
        ];

        $order = ['order_id' => 'Order number'];

        $templates = [
            [
                'act'        => 'DEFAULT',
                'name'       => 'Default Template',
                'subject'    => '{{subject}}',
                'body'       => '{{message}}',
                'shortcodes' => ['subject' => 'Subject', 'message' => 'Message'],
                'push'       => true,
            ],
            [
                'act'        => 'PASS_RESET_CODE',
                'name'       => 'Password - Reset - Code',
                'subject'    => 'Password Reset',
                'body'       => 'We received a request to reset the password for your account on {{time}}. Your account recovery code is: {{code}}. If you did not ask for this, you can ignore this message.',
                'shortcodes' => ['code' => 'Verification code for password reset'] + $device,
            ],
            [
                'act'        => 'PASS_RESET_DONE',
                'name'       => 'Password - Reset - Confirmation',
                'subject'    => 'Your password has been changed',
                'body'       => 'Your account password was changed on {{time}} from IP {{ip}} using {{browser}} on {{operating_system}}. If you did not do this, please contact us right away.',
                'shortcodes' => $device,
            ],
            [
                'act'        => 'EVER_CODE',
                'name'       => 'Verification - Email',
                'subject'    => 'Please verify your email address',
                'body'       => 'Thanks for joining us. Your email verification code is: {{code}}',
                'shortcodes' => ['code' => 'Email verification code'],
            ],
            [
                'act'        => 'SVER_CODE',
                'name'       => 'Verification - SMS',
                'subject'    => 'Verify your mobile number',
                'body'       => 'Your mobile verification code is: {{code}}',
                'shortcodes' => ['code' => 'SMS verification code'],
            ],
            [
                'act'        => 'DEPOSIT_COMPLETE',
                'name'       => 'Payment - Automated - Successful',
                'subject'    => 'Payment Completed Successfully',
                'body'       => 'Your payment of {{amount}} {{site_currency}} via {{method_name}} has been completed. Charge: {{charge}} {{site_currency}}. Paid: {{method_amount}} {{method_currency}}. Transaction: #{{trx}}.',
                'shortcodes' => $deposit,
                'push'       => true,
            ],
            [
                'act'        => 'DEPOSIT_APPROVE',
                'name'       => 'Payment - Manual - Approved',
                'subject'    => 'Your Payment is Approved',
                'body'       => 'Your payment request of {{amount}} {{site_currency}} via {{method_name}} has been approved. Paid: {{method_amount}} {{method_currency}}. Transaction: #{{trx}}.',
                'shortcodes' => $deposit,
                'push'       => true,
            ],
            [
                'act'        => 'DEPOSIT_REJECT',
                'name'       => 'Payment - Manual - Rejected',
                'subject'    => 'Your Payment Request is Rejected',
                'body'       => 'Your payment request of {{amount}} {{site_currency}} via {{method_name}} has been rejected. Reason: {{rejection_message}}. Transaction: #{{trx}}.',
                'shortcodes' => $deposit + ['rejection_message' => 'Rejection message from the admin'],
                'push'       => true,
            ],
            [
                'act'        => 'DEPOSIT_REQUEST',
                'name'       => 'Payment - Manual - Requested',
                'subject'    => 'Payment Request Submitted',
                'body'       => 'Your payment request of {{amount}} {{site_currency}} via {{method_name}} has been submitted and is waiting for review. Transaction: #{{trx}}.',
                'shortcodes' => $deposit,
                'push'       => true,
            ],
            [
                'act'        => 'ADMIN_SUPPORT_REPLY',
                'name'       => 'Support - Reply',
                'subject'    => 'Reply to Support Ticket',
                'body'       => 'We have replied to your support ticket [Ticket#{{ticket_id}}] {{ticket_subject}}: {{reply}}. View it here: {{link}}',
                'shortcodes' => [
                    'ticket_id'      => 'Support ticket number',
                    'ticket_subject' => 'Subject of the support ticket',
                    'reply'          => 'Reply from the admin',
                    'link'           => 'Link to the ticket',
                ],
                'push'       => true,
            ],
            [
                'act'        => 'REVIEW_APPROVE',
                'name'       => 'Review - Approved',
                'subject'    => 'Your Review is Approved',
                'body'       => 'Thank you. Your review of {{product_name}} has been approved and is now visible on the store.',
                'shortcodes' => ['product_name' => 'Name of the reviewed product'],
                'push'       => true,
            ],
            [
                'act'        => 'REVIEW_REJECT',
                'name'       => 'Review - Rejected',
                'subject'    => 'Your Review is Rejected',
                'body'       => 'Your review of {{product_name}} was not approved. Reason: {{rejected_reason}}',
                'shortcodes' => ['product_name' => 'Name of the reviewed product', 'rejected_reason' => 'Reason for rejection'],
                'push'       => true,
            ],
            [
                'act'        => 'ORDER_ON_PROCESSING_CONFIRMATION',
                'name'       => 'Order - Processing',
                'subject'    => 'Your Order is Being Processed',
                'body'       => 'Your order #{{order_id}} is now being processed. We will let you know when it ships.',
                'shortcodes' => $order,
                'push'       => true,
            ],
            [
                'act'        => 'ORDER_DISPATCHED_CONFIRMATION',
                'name'       => 'Order - Dispatched',
                'subject'    => 'Your Order Has Been Dispatched',
                'body'       => 'Good news. Your order #{{order_id}} has been dispatched and is on its way.',
                'shortcodes' => $order,
                'push'       => true,
            ],
            [
                'act'        => 'ORDER_DELIVERY_CONFIRMATION',
                'name'       => 'Order - Delivered',
                'subject'    => 'Your Order Has Been Delivered',
                'body'       => 'Your order #{{order_id}} has been delivered. Thank you for shopping with {{site_name}}.',
                'shortcodes' => $order,
                'push'       => true,
            ],
            [
                'act'        => 'ORDER_CANCELLATION_CONFIRMATION',
                'name'       => 'Order - Cancelled',
                'subject'    => 'Your Order Has Been Cancelled',
                'body'       => 'Your order #{{order_id}} has been cancelled. Please contact us if you have any questions.',
                'shortcodes' => $order,
                'push'       => true,
            ],
            [
                'act'        => 'ORDER_RETURNED_CONFIRMATION',
                'name'       => 'Order - Returned',
                'subject'    => 'Your Order Has Been Returned',
                'body'       => 'Your order #{{order_id}} has been marked as returned.',
                'shortcodes' => $order,
                'push'       => true,
            ],
        ];

        foreach ($templates as $data) {
            if (NotificationTemplate::where('act', $data['act'])->exists()) {
                continue;
            }

            $template             = new NotificationTemplate();
            $template->act        = $data['act'];
            $template->name       = $data['name'];
            $template->subject    = $data['subject'];
            $template->push_title = $data['subject'];
            $template->email_body = '<div>' . $data['body'] . '</div>';
            $template->sms_body   = $data['body'];
            $template->push_body  = $data['body'];
            $template->shortcodes = $data['shortcodes'];
            $template->email_status = 1;
            $template->sms_status   = 1;
            $template->push_status  = !empty($data['push']) ? 1 : 0;
            $template->save();
        }
    }
}
