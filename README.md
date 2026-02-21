# WHMCS Check Payment Gateway Module

A simple dummy payment gateway module for WHMCS that allows you to track check payments without any automated processing.

## Features

- ✅ Manual/offline payment method for check payments
- ✅ Displays customizable instructions to customers
- ✅ Allows filtering transactions by payment method
- ✅ No bank integration or API calls required
- ✅ Compatible with WHMCS 9.x

## Installation

1. **Upload the module file:**
   - Copy `checkpayment.php` to your WHMCS installation directory: `/modules/gateways/`

2. **Activate the gateway:**
   - Log in to your WHMCS admin panel
   - Go to **Setup → Payments → Payment Gateways**
   - Click on **All Payment Gateways** tab
   - Find "Check Payment" in the list
   - Click to activate it

3. **Configure the gateway:**
   - Once activated, configure the payment instructions
   - Customize the message customers will see when they select this payment method
   - Save your changes

## Configuration Options

### Payment Instructions
Customize the text that appears to customers when they choose to pay by check. Default includes:
- Your mailing address
- Instructions to include invoice number

You can edit this in the gateway settings to match your business needs.

### Auto Mark as Paid
Leave this **disabled** (recommended). This ensures you manually mark invoices as paid only after receiving and verifying the check.

## Usage

### For Customers:
1. When viewing an invoice, customers can select "Check Payment" as their payment method
2. They'll see your payment instructions with their invoice number and amount due
3. They mail the check according to your instructions

### For Administrators:
1. When a check arrives, locate the invoice in WHMCS
2. Manually mark the invoice as paid
3. Add a payment transaction with the payment method set to "Check Payment"
4. You can now filter transactions by payment method to see all check payments

## Filtering Transactions

To view all check payments:
1. Go to **Billing → Transactions**
2. Use the filter options to select "Check Payment" as the gateway
3. This shows all transactions processed via this payment method

## Notes

- This is a **manual payment gateway** - it does not automatically process payments
- You must manually mark invoices as paid when checks are received
- The gateway does not support automatic refunds (refunds must be processed manually)
- No sensitive payment data is collected or stored

## Customization

You can edit `checkpayment.php` to:
- Change the module display name (edit `checkpayment_MetaData()`)
- Modify the payment instructions layout (edit `checkpayment_link()`)
- Add additional configuration fields (edit `checkpayment_config()`)

## Support

For WHMCS-specific questions, refer to the [WHMCS Documentation](https://docs.whmcs.com/Payment_Gateways).

## License

This module is provided as-is for use with WHMCS installations.
