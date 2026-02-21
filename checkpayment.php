<?php
/**
 * WHMCS Check Payment Gateway Module
 *
 * This is a dummy payment gateway for tracking check payments.
 * It doesn't process payments automatically - it's for manual tracking only.
 *
 * @copyright Copyright (c) WHMCS Limited 2005-2026
 * @license https://www.whmcs.com/license/ WHMCS Eula
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

/**
 * Define module metadata
 */
function checkpayment_MetaData()
{
    return array(
        'DisplayName' => 'Check Payment',
        'APIVersion' => '1.1',
        'DisableLocalCreditCardInput' => true,
        'TokenisedStorage' => false,
    );
}

/**
 * Define gateway configuration options
 */
function checkpayment_config()
{
    return array(
        'FriendlyName' => array(
            'Type' => 'System',
            'Value' => 'Cheque/Check Payment',
        ),
        'displayName' => array(
            'FriendlyName' => 'Display Name',
            'Type' => 'text',
            'Size' => '50',
            'Default' => 'Cheque/Check Payment',
            'Description' => 'The name displayed to customers for this payment method',
        ),
        'instructions' => array(
            'FriendlyName' => 'Payment Instructions',
            'Type' => 'textarea',
            'Rows' => '5',
            'Cols' => '50',
            'Default' => 'Please mail your check to:\n\nYour Company Name\n123 Main Street\nCity, State ZIP\n\nPlease include your invoice number on the check.',
            'Description' => 'Instructions displayed to customers when they select this payment method',
        ),
        'autoMarkPaid' => array(
            'FriendlyName' => 'Auto Mark as Paid',
            'Type' => 'yesno',
            'Description' => 'Automatically mark invoices as paid when this method is selected (not recommended - leave unchecked)',
            'Default' => 'no',
        ),
    );
}

/**
 * Payment link
 *
 * Displays payment instructions to the customer
 */
function checkpayment_link($params)
{
    $instructions = nl2br(htmlspecialchars($params['instructions']));
    $displayName = !empty($params['displayName']) ? htmlspecialchars($params['displayName']) : 'Cheque/Check Payment';
    $invoiceId = $params['invoiceid'];
    $amount = $params['amount'];
    $currencyCode = $params['currency'];

    $html = '<div class="alert alert-info" style="margin: 20px 0; padding: 15px; border: 1px solid #d1ecf1; border-radius: 4px; background-color: #d1ecf1;">';
    $html .= '<h4 style="margin-top: 0;">' . $displayName . ' - Payment Instructions</h4>';
    $html .= '<p><strong>Invoice #:</strong> ' . $invoiceId . '</p>';
    $html .= '<p><strong>Amount Due:</strong> ' . $amount . ' ' . $currencyCode . '</p>';
    $html .= '<hr style="border-top: 1px solid #bee5eb;">';
    $html .= '<div>' . $instructions . '</div>';
    $html .= '<hr style="border-top: 1px solid #bee5eb;">';
    $html .= '<p style="margin-bottom: 0;"><em>Your invoice will be marked as paid once we receive and process your check.</em></p>';
    $html .= '</div>';

    return $html;
}

/**
 * Refund transaction (not supported for manual payment method)
 */
function checkpayment_refund($params)
{
    return array(
        'status' => 'error',
        'rawdata' => 'Refunds must be processed manually for check payments.',
        'transid' => '',
    );
}
