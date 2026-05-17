<?php
require __DIR__ . '/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;


if (isset($_GET['download'])) {
    // Initialize Dompdf
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);

    // HTML for the receipt
    $html = '
    <html>
    <head>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <style>
        body { 
		  font-family: Arial, sans-serif; font-size: 14px; 
		  background-color: #f8f9fa;
		}
        .receipt {
          max-width: 600px;
          padding: 30px;
          margin: 40px auto;
          border: 1px solid #ccc;
          border-radius: 8px;
		  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .receipt-header {
          border-bottom: 2px solid #333;
          margin-bottom: 15px;
          padding-bottom: 10px;
        }

		.text-right { text-align: right; }
		.table th { background: #f8f9fa; }
		.borded{
		  border: 1px solid silver;
		}
		.leftcol{
			float: left;
		}
		.rightcol{
			float: right;
		}
      </style>
    </head>
    <body>
      <div class="receipt">
        <div class="row receipt-header">
          <div class="leftcol col-5">
            <h4>Elf Cafe</h4>
            <p>2135 Sunset Blvd<br>Los Angeles, CA 90026<br>P: (213) 484-6829</p>
          </div>
          <div class="col-5 text-end pe-3 rightcol">
            <p><strong>Date:</strong> 1st November, 2013<br>
              <strong>Receipt #:</strong> 34522677W
            </p>
          </div>
		  <div style="clear-float:both">&nbsp;</div>

        </div>

        <div class="text-center mb-3">
          <h5 class="fw-bold">Receipt</h5>
        </div>

        <table class="table table-bordered">
          <thead class="text-center">
            <tr>
              <th class="text-start">Product</th>
              <th>#</th>
              <th>Price</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Baked Rodopa Sheep Feta</td>
              <td class="text-center">2</td>
              <td class="text-center">$13</td>
              <td class="text-center">$26</td>
            </tr>
            <tr>
              <td>Lebanese Cabbage Salad</td>
              <td class="text-center">1</td>
              <td class="text-center">$8</td>
              <td class="text-center">$8</td>
            </tr>
            <tr>
              <td>Baked Tart with Thyme and Garlic</td>
              <td class="text-center">3</td>
              <td class="text-center">$16</td>
              <td class="text-center">$48</td>
            </tr>
          </tbody>
        </table>

        <div class="text-end">
          <p><strong>Subtotal:</strong> $6.94</p>
          <p><strong>Tax:</strong> $6.94</p>
        </div>
      </div>
    </body>
    </html>
	
	
    ';

    // Generate PDF
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Download file
    $dompdf->stream("receipt.pdf", ["Attachment" => true]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
		
        .receipt {
            max-width: 600px;
            background: #fff;
            padding: 30px;
            margin: 40px auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
			position: relative;
        }

		.download-btn {
			position: absolute;
			bottom: 20px;        /* distance from bottom of receipt */
			right: 20px;         /* distance from right edge */
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 10px 25px;
			border-radius: 25px;
			background-color: #0d6efd;
			color: #fff;
			font-size: 15px;
			font-weight: 500;
			text-decoration: none;
			border: none;
			cursor: pointer;
			margin-right: 350px;
			transition: background-color 0.3s, transform 0.2s;
		}

		.download-btn:hover {
			background-color: #084298;
			transform: translateY(-2px);
		}

    </style>
</head>

<body>

		<div class="receipt">
			<div class="row receipt-header">
				<div class="col-7">
					<h4>Elf Cafe</h4>
					<p>2135 Sunset Blvd<br>Los Angeles, CA 90026<br>P: (213) 484-6829</p>
				</div>
				<div class="col-5 text-end pe-3">
					<p><strong>Date:</strong> 1st November, 2013<br>
						<strong>Receipt #:</strong> 34522677W
					</p>
				</div>
			</div>

			<div class="text-center mb-3">
				<h5 class="fw-bold">Receipt</h5>
			</div>

			<table class="table table-bordered">
				<thead class="text-center">
					<tr>
						<th>Product</th>
						<th>#</th>
						<th>Price</th>
						<th>Total</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>Baked Rodopa Sheep Feta</td>
						<td class="text-center">2</td>
						<td class="text-center">$13</td>
						<td class="text-center">$26</td>
					</tr>
					<tr>
						<td>Lebanese Cabbage Salad</td>
						<td class="text-center">1</td>
						<td class="text-center">$8</td>
						<td class="text-center">$8</td>
					</tr>
					<tr>
						<td>Baked Tart with Thyme and Garlic</td>
						<td class="text-center">3</td>
						<td class="text-center">$16</td>
						<td class="text-center">$48</td>
					</tr>
				</tbody>
			</table>

			<div class="text-end">
				<p><strong>Subtotal:</strong> $6.94</p>
				<p><strong>Tax:</strong> $6.94</p>
			</div>
		</div>
		<a href="?download=1" class="download-btn" title="Download PDF">
        <i class="bi bi-download"></i> Download PDF
		</a>

</body>

</html>