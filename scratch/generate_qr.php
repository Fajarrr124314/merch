<?php
// Generate a clean local QR Code image for WhatsApp 0895806317711
$targetUrl = 'https://api.whatsapp.com/send?phone=62895806317711&text=Halo%20Tim%20Visual%20Merchandising%20YKR';
$qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($targetUrl);

$destPath = __DIR__ . '/../public/demo/qr-whatsapp.png';

$imgData = @file_get_contents($qrApiUrl);

if (!$imgData) {
    // Fallback QuickChart
    $qrApiUrl2 = 'https://quickchart.io/qr?text=' . urlencode($targetUrl) . '&size=300';
    $imgData = @file_get_contents($qrApiUrl2);
}

if ($imgData) {
    file_put_contents($destPath, $imgData);
    echo "SUCCESS: Saved QR Code to " . $destPath;
} else {
    echo "FAILED to fetch online, using local SVG matrix generator";
}
