<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { font-weight: bold; font-size: 16px; }
        .section-title { background: #f4a460; font-weight: bold; text-align: center; }
        .info-table td { padding: 2px 8px; }
        .invoice-table, .invoice-table th, .invoice-table td { border: 1px solid #000; border-collapse: collapse; }
        .invoice-table th, .invoice-table td { padding: 4px 8px; }
        .invoice-table th { background: #f4a460; }
        .summary-table { width: 100%; margin-top: 10px; }
        .summary-table td { padding: 2px 8px; }
        .summary-table .label { background: #f4a460; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 11px; }
    </style>
</head>
<body>
    <div style="text-align: right;">
        <img src="<?php echo e(public_path('images/DSH logo.jpg')); ?>" alt="Logo" style="height: 60px;">
    </div>
    <div class="header">HATINIE FOOD EMPIRE</div>
    <div style="font-size: 11px;">
        LEVEL 7, BANGUNAN KUMPULAN MUARA, SEKSYEN 14, PERSIARAN PERBANDARAN, SHAH ALAM<br>
        TEL: 010-9849676<br>
        email: hatiniedesa@gmail.com
    </div>
    <br>
    <table class="info-table" width="100%">
        <tr>
            <td style="background: #f4a460;">CUSTOMER NAME</td>
            <td><?php echo e(strtoupper($customer->customer_name ?? '-')); ?></td>
            <td style="background: #f4a460;">DATE</td>
            <td><?php echo e($invoice->created_at ? \Carbon\Carbon::parse($invoice->created_at)->format('d F Y') : '-'); ?></td>
        </tr>
        <tr>
            <td style="background: #f4a460;">PHONE NO</td>
            <td><?php echo e($customer->phone_number ?? '-'); ?></td>
            <td style="background: #f4a460;">TIME</td>
            <td>
                <?php if($invoice->reservation && $invoice->reservation->event_start_time && $invoice->reservation->event_end_time): ?>
                    <?php echo e(\Carbon\Carbon::parse($invoice->reservation->event_start_time)->format('g:i A')); ?> - <?php echo e(\Carbon\Carbon::parse($invoice->reservation->event_end_time)->format('g:i A')); ?>

                <?php else: ?>
                    <?php echo e($invoice->reservation->slot ?? '-'); ?>

                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td style="background: #f4a460;">LOCATION</td>
            <td colspan="3">DEWAN SERI HATINIE GLASSVIEW, BANGUNAN KUMPULAN MUARA</td>
        </tr>
    </table>
    <br>
    <div class="section-title">INVOICE</div>
    <table class="invoice-table" width="100%">
        <tr>
            <th style="width: 30px;">NO</th>
            <th>PRODUCT DESCRIPTION</th>
            <th style="width: 80px;">QUANTITY<br>(NO OF PAX)</th>
            <th style="width: 80px;">PACKAGE PRICE<br>(RM)</th>
            <th style="width: 80px;">TOTAL (RM)</th>
        </tr>
        <?php if(is_array($package->product_description_json)): ?>
            <?php $__currentLoopData = $package->product_description_json; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $desc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e($desc); ?></td>
                    <?php if($loop->first): ?>
                        <td style="text-align: center;" rowspan="<?php echo e(count($package->product_description_json)); ?>"><?php echo e($invoice->pax); ?></td>
                        <td style="text-align: right;" rowspan="<?php echo e(count($package->product_description_json)); ?>"><?php echo e(number_format($invoice->total_price, 2)); ?></td>
                        <td style="text-align: right;" rowspan="<?php echo e(count($package->product_description_json)); ?>"><?php echo e(number_format($invoice->total_price, 2)); ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <tr>
                <td>1</td>
                <td>-</td>
                <td style="text-align: center;"><?php echo e($invoice->pax); ?></td>
                <td style="text-align: right;"><?php echo e(number_format($invoice->total_price, 2)); ?></td>
                <td style="text-align: right;"><?php echo e(number_format($invoice->total_price, 2)); ?></td>
            </tr>
        <?php endif; ?>
    </table>
    <table class="summary-table">
        <tr><td class="label">TOTAL</td><td style="text-align: right;"><?php echo e(number_format($invoice->total_price, 2)); ?></td></tr>
        <tr><td class="label">PROMO DISCOUNT</td><td style="text-align: right;">-</td></tr>
        <tr><td class="label">TOTAL AFTER DISCOUNT</td><td style="text-align: right;">-</td></tr>
        <tr>
            <td class="label">
                [NO RESIT: <?php echo e(str_pad($invoice->id, 4, '0', STR_PAD_LEFT)); ?>] <?php echo e($invoice->date ? \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') : \Carbon\Carbon::parse($invoice->created_at)->format('d/m/Y')); ?> DEPOSIT
            </td>
            <td style="text-align: right;"><?php echo e(number_format($invoice->deposit, 2)); ?></td>
        </tr>
        
        <?php
            $paymentNumber = 1;
            $totalPaid = $invoice->deposit;
        ?>
        
        <?php $__currentLoopData = $progressionPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $progPayment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="label">
                    [NO RESIT: <?php echo e(str_pad($progPayment->id, 4, '0', STR_PAD_LEFT)); ?>] <?php echo e($progPayment->date ? \Carbon\Carbon::parse($progPayment->date)->format('d/m/Y') : \Carbon\Carbon::parse($progPayment->created_at)->format('d/m/Y')); ?> <?php echo e($paymentNumber); ?># BAYARAN
                </td>
                <td style="text-align: right;"><?php echo e(number_format($progPayment->progression_payment, 2)); ?></td>
            </tr>
            <?php
                $totalPaid += $progPayment->progression_payment;
                $paymentNumber++;
            ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <tr><td class="label">BALANCE</td><td style="text-align: right;"><?php echo e(number_format($invoice->total_price - $totalPaid, 2)); ?></td></tr>
    </table>
    <div class="footer">
        <br>
        <b>All payments can be made to:</b><br>
        HATINIE FOOD EMPIRE (MAYBANK - 56273121535)<br><br>
        Yours sincerely,<br>
        <b><?php echo e(strtoupper($invoice->creator->role ?? 'ADMIN')); ?></b><br>
        <?php echo e(strtoupper($invoice->creator->name ?? 'SHARIDATUL ASIKIN')); ?>

    </div>
    <div style="font-size: 10px; margin-top: 10px;">
        This invoice is computer generated and does not require a signature.
    </div>
</body>
</html> <?php /**PATH C:\laragon\www\FYP\resources\views/invoice-pdf.blade.php ENDPATH**/ ?>