<?php
require_once 'phpqrcode/qrlib.php';

// QR code content
$qrContent = $_GET['json'];

// QR code options
$qrOptions = [
  'version' => 5,
  // QR code version (1-40)
  'size' => 10, // QR code size (1-10)
];

// Generate QR code image
QRcode::png($qrContent, false, QR_ECLEVEL_Q, $qrOptions);
?>