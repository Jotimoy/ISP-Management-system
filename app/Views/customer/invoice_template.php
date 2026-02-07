<?php
/**
 * Variables available: $bill, $customer
 */
$companyName = 'Smart ISP';
$date = date('Y-m-d');
?>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .header { text-align: center; }
    .details { margin-top: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ddd; padding: 8px; }
  </style>
  <title>Invoice</title>
</head>
<body>
  <div class="header">
    <h2><?php echo $companyName; ?></h2>
    <div>Invoice #: <?php echo $bill['id']; ?></div>
    <div>Date: <?php echo $date; ?></div>
  </div>

  <div class="details">
    <strong>Bill To:</strong>
    <div><?php echo htmlspecialchars($customer['customer_name'] ?? $customer['name'] ?? ''); ?></div>
    <div><?php echo htmlspecialchars($customer['customer_email'] ?? $customer['email'] ?? ''); ?></div>
    <div><?php echo htmlspecialchars($customer['address'] ?? ''); ?></div>
  </div>

  <h4 style="margin-top:20px;">Charge Details</h4>
  <table>
    <thead><tr><th>Month</th><th>Year</th><th>Amount</th><th>Status</th></tr></thead>
    <tbody>
      <tr>
        <td><?php echo htmlspecialchars($bill['month']); ?></td>
        <td><?php echo htmlspecialchars($bill['year']); ?></td>
        <td><?php echo number_format($bill['amount'],2); ?></td>
        <td><?php echo htmlspecialchars($bill['status']); ?></td>
      </tr>
    </tbody>
  </table>

  <div style="margin-top:20px;">Thank you for your business.</div>
</body>
</html>
