<?php
/**
 * WHMCS Check Payment Gateway Module - Simple Version
 *
 * @copyright Copyright (c) 2026 Cybersalt
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL-3.0
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function checkpayment_simple_config()
{
    $configarray = array(
        "FriendlyName" => array(
            "Type" => "System",
            "Value" => "Cheque/Check Payment"
        ),
        "instructions" => array(
            "FriendlyName" => "Payment Instructions",
            "Type" => "textarea",
            "Rows" => "5",
            "Cols" => "50",
            "Default" => "Please mail your check to:\n\nYour Company Name\n123 Main Street\nCity, State ZIP\n\nPlease include your invoice number on the check.",
            "Description" => "Instructions displayed to customers",
        ),
    );
    return $configarray;
}

function checkpayment_simple_link($params)
{
    $code = '<div style="padding: 15px; background-color: #d1ecf1; border: 1px solid #bee5eb; border-radius: 4px;">';
    $code .= '<h4>Payment Instructions</h4>';
    $code .= '<p><strong>Invoice #:</strong> ' . $params['invoiceid'] . '</p>';
    $code .= '<p><strong>Amount Due:</strong> ' . $params['amount'] . ' ' . $params['currency'] . '</p>';
    $code .= '<hr>';
    $code .= '<p>' . nl2br($params['instructions']) . '</p>';
    $code .= '</div>';
    return $code;
}
