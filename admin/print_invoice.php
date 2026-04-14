<?php
session_start();
require_once __DIR__ . '/../config.php';

// Quick authorization check
if(!isset($_SESSION['usr'])) {
    header("Location: login.php");
    exit();
}

$sales_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($sales_id === 0) {
    die("Invalid Invoice ID.");
}

try {
    $conn = getDbConnection();
    // Complex JOIN to fetch Customer, Item, and Sales records simultaneously
    $stmt = $conn->prepare("
        SELECT 
            s.*, 
            u.firstname, u.lastname, u.email, u.mobile, u.adr, u.city, u.state, u.country, 
            i.name as product_name, i.price as unit_price 
        FROM sales s 
        JOIN users u ON s.users_id = u.users_id 
        JOIN items i ON s.items_id = i.items_id 
        WHERE s.sales_id = ?
    ");
    $stmt->bind_param("i", $sales_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0) {
        die("Invoice Record Not Found.");
    }
    $invoice = $result->fetch_assoc();

} catch (Exception $e) {
    die("Database Error occurred while fetching Invoice.");
}

$invoiceNum = "EF-".str_pad($invoice['sales_id'], 5, '0', STR_PAD_LEFT);
$txHash = md5($invoice['sales_id'] . $invoice['date']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?php echo $invoiceNum; ?> - E-FARM</title>
    <!-- Premium Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10B981; /* Emerald 500 */
            --primary-light: #D1FAE5;
            --primary-dark: #047857;
            --secondary: #0F172A; /* Slate 900 */
            --text-main: #334155; /* Slate 700 */
            --text-muted: #64748B; /* Slate 500 */
            --border: #E2E8F0;
            --bg: #F1F5F9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            display: flex;
            justify-content: center;
            padding: 2rem 1rem;
        }

        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; color: var(--secondary); margin: 0; }

        .invoice-wrapper {
            width: 100%;
            max-width: 850px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15), 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .top-bar {
            height: 8px;
            width: 100%;
            background: linear-gradient(90deg, #10B981, #34D399, #059669);
        }

        .watermark {
            position: absolute;
            top: 55%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 18rem;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            color: rgba(16, 185, 129, 0.025);
            pointer-events: none;
            z-index: 1;
            white-space: nowrap;
        }

        .invoice-body {
            padding: 3.5rem 4.5rem;
            position: relative;
            z-index: 2;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 3.5rem;
        }

        .brand .logo-text {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
        }
        
        .brand .logo-text span {
            color: var(--primary);
        }

        .brand p {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-top: 0.4rem;
            line-height: 1.5;
        }

        .invoice-info {
            text-align: right;
        }

        .invoice-info h2 {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: 2px;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: auto auto;
            gap: 0.4rem 1.5rem;
            text-align: right;
            font-size: 0.9rem;
        }

        .info-grid .label { color: var(--text-muted); font-weight: 500; }
        .info-grid .value { color: var(--secondary); font-weight: 700; }

        /* BILLING SECTION */
        .billing-section {
            display: flex;
            background: #F8FAFC;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 3.5rem;
            border: 1px solid var(--border);
        }

        .billing-col { flex: 1; }
        .billing-col.right { 
            text-align: right; 
            padding-left: 2rem; 
            border-left: 1px dashed var(--border); 
        }

        .billing-col h4 {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .client-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 0.4rem;
        }

        .client-details, .order-details {
            font-size: 0.95rem;
            color: var(--text-main);
            line-height: 1.6;
        }

        .order-details strong {
            color: var(--secondary);
            font-weight: 600;
        }

        .hash-badge {
            display: inline-block;
            background: #E2E8F0;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
            font-family: monospace;
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 0.4rem;
        }

        .status-badge {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.8rem;
            margin-top: 0.5rem;
            text-transform: uppercase;
        }

        /* TABLE */
        .table-container { margin-bottom: 3rem; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            font-family: 'Outfit', sans-serif;
            text-align: left;
            padding: 1rem;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border);
        }

        th.center, td.center { text-align: center; }
        th.right, td.right { text-align: right; }

        td {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .item-row:last-child td { border-bottom: none; }

        .product-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 0.2rem;
        }

        .product-meta { font-size: 0.85rem; color: var(--text-muted); }

        .price, .qty, .total {
            font-size: 1.05rem;
            color: var(--secondary);
            font-weight: 500;
        }

        .total { font-weight: 800; }

        /* SUMMARY */
        .summary-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 3rem;
        }

        .summary-box {
            width: 380px;
            background: #F8FAFC;
            border-radius: 12px;
            padding: 1.5rem 2rem;
            border: 1px solid var(--border);
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            font-size: 1rem;
            color: var(--text-muted);
        }

        .summary-line .val { font-weight: 600; color: var(--secondary); }

        .summary-line.grand-total {
            margin-top: 0.5rem;
            padding-top: 1.2rem;
            border-top: 2px dashed var(--border);
            font-family: 'Outfit', sans-serif;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--secondary);
        }

        .summary-line.grand-total .val { color: var(--primary); }

        /* FOOTER */
        .footer {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .footer p { margin-bottom: 0.5rem; }
        .footer strong { color: var(--secondary); }

        /* PRINT STYLES */
        @media print {
            @page { margin: 0; size: auto; }
            body { 
                background: none; 
                padding: 0; 
                display: block; 
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .invoice-wrapper {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
                width: 100%;
            }
            .top-bar {
                -webkit-print-color-adjust: exact;
            }
            .invoice-body {
                padding: 15mm 20mm;
            }
        }
    </style>
</head>
<body onload="setTimeout(() => window.print(), 800);">

<div class="invoice-wrapper">
    <div class="top-bar"></div>
    <div class="watermark">E-FARM</div>
    
    <div class="invoice-body">
        
        <!-- HEADER -->
        <div class="header">
            <div class="brand">
                <div class="logo-text">E-FARM<span>.</span></div>
                <p>Advanced Agriculture Solutions<br>support@e-farm.com<br>+91 7857979054</p>
            </div>
            
            <div class="invoice-info">
                <h2>INVOICE</h2>
                <div class="info-grid">
                    <div class="label">Invoice No:</div>
                    <div class="value"><?php echo $invoiceNum; ?></div>
                    <div class="label">Date:</div>
                    <div class="value"><?php echo date('M d, Y', strtotime($invoice['date'])); ?></div>
                    <div class="label">Time:</div>
                    <div class="value"><?php echo date('h:i A', strtotime($invoice['date'])); ?></div>
                </div>
            </div>
        </div>

        <!-- BILLING SECTION -->
        <div class="billing-section">
            <div class="billing-col">
                <h4>Billed To</h4>
                <div class="client-name">Albert sebastian</div>
                <div class="client-details">
                    <?php echo htmlspecialchars($invoice['email']); ?><br>
                    <?php echo htmlspecialchars($invoice['mobile']); ?><br><br>
                    <?php echo htmlspecialchars($invoice['adr']); ?><br>
                    <?php echo htmlspecialchars($invoice['city']) . ', ' . htmlspecialchars($invoice['state']); ?><br>
                    <?php echo htmlspecialchars($invoice['country']); ?>
                </div>
            </div>
            <div class="billing-col right">
                <h4>Payment & Fulfilment</h4>
                <div class="order-details">
                    <div><strong>Payment Method:</strong> Secure Online</div>
                    <div><strong>Fulfilment:</strong> Direct Delivery</div>
                    <div style="margin-top: 1rem;">
                        <span class="status-badge">Paid & Completed</span>
                    </div>
                    <div style="margin-top: 0.8rem; font-size: 0.85rem; color: var(--text-muted);">Transaction Hash:</div>
                    <div class="hash-badge"><?php echo substr($txHash, 0, 16); ?>...</div>
                </div>
            </div>
        </div>

        <!-- LINE ITEMS -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Item Description</th>
                        <th class="center">Qty</th>
                        <th class="right">Unit Price</th>
                        <th class="right">Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="item-row">
                        <td>
                            <div class="product-name"><?php echo htmlspecialchars($invoice['product_name']); ?></div>
                            <div class="product-meta">Ref Code: #<?php echo str_pad($invoice['items_id'], 4, '0', STR_PAD_LEFT); ?></div>
                        </td>
                        <td class="center qty"><?php echo intval($invoice['qty']); ?></td>
                        <td class="right price">₹<?php echo number_format((float)$invoice['unit_price'], 2); ?></td>
                        <td class="right total">₹<?php echo number_format((float)$invoice['total'], 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- SUMMARY -->
        <div class="summary-container">
            <div class="summary-box">
                <div class="summary-line">
                    <span class="label">Subtotal</span>
                    <span class="val">₹<?php echo number_format((float)$invoice['total'], 2); ?></span>
                </div>
                <div class="summary-line">
                    <span class="label">Tax (0%)</span>
                    <span class="val">₹0.00</span>
                </div>
                <div class="summary-line">
                    <span class="label">Delivery Fee</span>
                    <span class="val">₹0.00</span>
                </div>
                <div class="summary-line grand-total">
                    <span class="label">Total Due</span>
                    <span class="val">₹<?php echo number_format((float)$invoice['total'], 2); ?></span>
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <p><strong>Thank you for choosing E-FARM!</strong></p>
            <p>We appreciate your business. If you have any questions regarding this invoice,<br> please contact our support team referencing your Invoice No.</p>
        </div>
        
    </div>
</div>

</body>
</html>y>
</html>
