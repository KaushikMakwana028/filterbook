<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Subscription_guard
{
    protected $CI;

    public function __construct()
    {
        $this->CI = &get_instance();
    }

    public function enforce($userId = 0)
    {
        $admin = $this->CI->session->userdata('admin');
        $userId = (int) $userId;

        if ($userId <= 0 && is_array($admin) && !empty($admin['id'])) {
            $userId = (int) $admin['id'];
        }

        if ($userId <= 0) {
            return true;
        }

        $this->CI->load->model('Plan_model');
        $planSummary = $this->CI->Plan_model->get_plan_summary($userId);
        $isExpired   = !empty($planSummary['is_expired']);
        $hasPaidPlan = !empty($planSummary['has_active_paid_plan']);

        if (is_array($admin)) {
            $admin['plan_expired']    = $isExpired;
            $admin['has_active_plan'] = $hasPaidPlan;
            $this->CI->session->set_userdata('admin', $admin);
        }

        if ($isExpired) {
            $message = !empty($planSummary['message'])
                ? (string) $planSummary['message']
                : 'Your plan has expired. Please buy a plan to continue.';

            $acceptHeader = strtolower((string) $this->CI->input->get_request_header('Accept', true));
            $wantsJson = $this->CI->input->is_ajax_request() || strpos($acceptHeader, 'application/json') !== false;

            if ($wantsJson) {
                $this->CI->output
                    ->set_status_header(403)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode([
                        'status'       => false,
                        'code'         => 403,
                        'plan_expired' => true,
                        'action'       => 'buy_plan',
                        'message'      => $message,
                        'redirect_url' => site_url('admin/plan'),
                    ]))
                    ->_display();
                exit;
            }

            $this->CI->session->set_flashdata('plan_expired', true);
            $this->CI->session->set_flashdata('plan_expired_message', $message);
            $this->CI->session->set_flashdata('error', $message);
            redirect(site_url('admin/plan'));
            return false;
        }

        return true;
    }
}
