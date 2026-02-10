<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice <?= $invoice->invoice_number ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .invoice-box {
            width: 100%;
            margin: auto;
            padding: 10px;
            font-size: 10px;
            line-height: 14px;
        }
        .logo {
            text-align: right;
            max-height: 60px;
        }
        .header-section {
            margin-bottom: 15px;
        }
        .header-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .address-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .company-info {
            width: 50%;
        }
        .client-info {
            width: 45%;
        }
        .invoice-summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            background-color: #f3f3f3;
        }
        .invoice-summary th {
            background-color: #666;
            color: white;
            padding: 5px;
            text-align: left;
        }
        .invoice-summary td {
            padding: 5px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .items-table th {
            text-align: left;
            padding: 5px;
            border-bottom: 1px solid #ddd;
        }
        .items-table td {
            padding: 5px;
            border-bottom: 1px solid #ddd;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            font-size: 9px;
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #ddd;
            padding-top: 5px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <!-- Title and Logo -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
            <div style="width: 50%;">
                <div class="header-title">Invoice</div>
            </div>
            <!-- <div style="width: 50%; text-align: right;">
                <img src="<?= base_url('assets/images/logo.png') ?>" alt="Logo" style="max-height: 50px;">
            </div> -->
        </div>
        
        <!-- Address Section -->
        <div class="address-section">
            <div class="company-info">
                <strong><?= isset($company->name) ? $company->name : 'Krish Photography' ?></strong><br>
                <?= isset($company->address) ? nl2br($company->address) : 'Navsari, Gujarat, India' ?><br>
                <?= isset($company->city) ? $company->city : 'Navsari' ?> <?= isset($company->postal_code) ? $company->postal_code : '12345' ?><br>
                <?= isset($company->country) ? $company->country : 'India' ?>
            </div>
            
            <div class="client-info">
                <strong>BILL TO</strong><br>
                <?= $client->name ?><br>
                <?= !empty($client->address) ? nl2br($client->address) : 'Client Address' ?><br>
                <?= !empty($client->city) ? $client->city : 'City' ?> <?= !empty($client->postal_code) ? $client->postal_code : 'Postal Code' ?><br>
                <?= !empty($client->country) ? $client->country : 'Country' ?>
            </div>
        </div>
        
        <!-- Invoice Summary -->
        <table class="invoice-summary">
            <tr>
                <th>Invoice No.</th>
                <th>Issue date</th>
                <th>Due date</th>
                <th class="text-right">Total due</th>
            </tr>
            <tr>
                <td><?= $invoice->invoice_number ?></td>
                <td><?= date('d.m.Y', strtotime($invoice->issue_date)) ?></td>
                <td><?= date('d.m.Y', strtotime($invoice->due_date)) ?></td>
                <td class="text-right"><?= number_format($invoice->total_amount, 2) ?> </td>
            </tr>
        </table>
        
        <!-- Items Table -->
        <table class="items-table">
            <tr>
                <th width="45%">Description</th>
                <th width="15%">Quantity</th>
                <th width="20%" class="text-right">Unit price (Rupees)</th>
                <th width="20%" class="text-right">Amount (Rupees)</th>
            </tr>
            
            <?php foreach ($invoice_items as $item): ?>
            <tr>
                <td><?= $item->description ?></td>
                <td><?= $item->quantity ?> <?= isset($item->unit) ? $item->unit : (is_numeric($item->quantity) && $item->quantity > 1 ? 'pcs' : 'hour') ?></td>
                <td class="text-right"><?= number_format($item->unit_price, 2) ?></td>
                <td class="text-right"><?= number_format($item->quantity * $item->unit_price, 2) ?></td>
            </tr>
            <?php endforeach; ?>
            
            <!-- Total Row -->
            <tr>
                <td colspan="3" class="text-right"><strong>Total:</strong></td>
                <td class="text-right"><strong><?= number_format($invoice->total_amount, 2) ?> </strong></td>
            </tr>
        </table>
        
        <!-- Footer -->
        <div class="footer">
            <div>
                <strong><?= isset($company->name) ? $company->name : 'Krish Photography Studio' ?></strong>
            </div>
            <div class="text-right">
                <?= isset($company->email) ? $company->email : 'contact@photography.com' ?>
            </div>
        </div>
    </div>
</body>
</html> 