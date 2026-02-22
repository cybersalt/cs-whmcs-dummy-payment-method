# Development Notes

## Where We Left Off
- Code is written and pushed to GitHub
- The gateway is **NOT YET SHOWING** in the WHMCS Payment Gateways list
- We created a simplified test version to isolate the problem

## Next Steps
1. Upload `checkpayment_simple.php` to WHMCS server at `/modules/gateways/checkpayment_simple.php`
2. Refresh the Payment Gateways page in WHMCS admin
3. If it shows up → the issue is with the full `checkpayment.php` (likely the MetaData function) - incrementally add features back
4. If it doesn't show up → check PHP error logs in cPanel (Metrics → Errors) for clues
5. Once a working version is confirmed, clean up and finalize

## Troubleshooting So Far

### What's Been Confirmed
- File is in correct location: visiting `https://hosting.cybersalt.com/modules/gateways/checkpayment.php` returns "This file cannot be accessed directly" (expected)
- File name is lowercase, no spaces
- WHMCS cache was cleared (System Cleanup)
- No entry exists in `tblpaymentgateways` database table for "checkpayment"
- Existing gateways in the table: stripe, paypal_ppcpv, and others (55 rows total)

### What Has NOT Been Tested Yet
- `checkpayment_simple.php` (minimal version) has NOT been uploaded/tested yet
- PHP error logs have NOT been checked for loading errors
- PHP version on server not confirmed (WHMCS 9 requires PHP 8.2+)

### Theories
1. The `checkpayment_MetaData()` function might be causing WHMCS to reject the module
2. There could be a silent PHP parse error preventing the module from loading
3. WHMCS 9 may have additional requirements not in older documentation

## Key WHMCS Gateway Facts
- Gateway files go in `/modules/gateways/`
- Function prefix must match filename (e.g., `checkpayment_config` for `checkpayment.php`)
- Only `_config()` function is truly required
- `FriendlyName` in config MUST use `'Type' => 'System'` (changing to 'text' breaks recognition)
- Working community example: https://whmcs.community/topic/102717-offline-payment-gateway-module/
- Official sample: https://github.com/WHMCS/sample-gateway-module

## WHMCS Admin Navigation
- Payment Gateways: Configuration (left sidebar) → Payments → Payment Gateways
- There is NO "All Payment Gateways" tab in WHMCS 9
