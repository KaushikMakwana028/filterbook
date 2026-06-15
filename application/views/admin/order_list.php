<div class="page-wrapper">
    <div class="page-content">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

            :root {
                --primary: #4F46E5;
                --primary-hover: #4338CA;
                --primary-light: #EEF2FF;
                --text: #1F2937;
                --text-secondary: #6B7280;
                --text-muted: #9CA3AF;
                --border: #E5E7EB;
                --border-light: #F3F4F6;
                --bg: #F9FAFB;
                --white: #FFFFFF;
                --success: #059669;
                --success-bg: #ECFDF5;
                --warning: #D97706;
                --warning-bg: #FFFBEB;
                --danger: #DC2626;
                --danger-bg: #FEF2F2;
                --info: #2563EB;
                --info-bg: #EFF6FF;
                --radius: 8px;
                --radius-lg: 12px;
                --shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
                --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
                --transition: all 0.2s ease;
            }

            [data-theme="dark"] .ol-page {
                --text: var(--text-primary);
                --text-secondary: #94a3b8;
                --text-muted: #64748b;
                --border: var(--border-color);
                --border-light: rgba(255, 255, 255, 0.05);
                --bg: var(--bg-tertiary);
                --white: var(--bg-secondary);
            }

            [data-theme="dark"] .ol-table-card {
                background: var(--bg-secondary) !important;
                border-color: var(--border-color) !important;
            }

            [data-theme="dark"] .ol-table thead {
                background: var(--bg-tertiary) !important;
            }

            [data-theme="dark"] .ol-table thead th {
                color: #94a3b8 !important;
            }

            [data-theme="dark"] .ol-table tbody tr {
                border-color: rgba(255, 255, 255, 0.05) !important;
            }

            [data-theme="dark"] .ol-table tbody tr:hover {
                background: var(--bg-tertiary) !important;
            }

            [data-theme="dark"] .ol-table tbody td {
                color: #cbd5e1 !important;
            }

            [data-theme="dark"] .ol-customer-name {
                color: #f1f5f9 !important;
            }

            [data-theme="dark"] .ol-order-id {
                color: #6366f1 !important;
            }

            [data-theme="dark"] .ol-mobile {
                color: #94a3b8 !important;
            }

            [data-theme="dark"] .ol-table-footer {
                background: var(--bg-secondary) !important;
                border-color: var(--border-color) !important;
            }

            [data-theme="dark"] .ol-table-info,
            [data-theme="dark"] .ol-table-info strong {
                color: #94a3b8 !important;
            }

            [data-theme="dark"] .ol-table-info strong {
                color: #e2e8f0 !important;
            }

            [data-theme="dark"] .ol-btn-secondary {
                background: var(--bg-tertiary) !important;
                border-color: var(--border-color) !important;
                color: #e2e8f0 !important;
            }

            .ol-page {
                font-family: 'Inter', sans-serif;
                color: var(--text);
                padding: 1.5rem 0;
            }

            .ol-page-content {
                max-width: 1200px;
                margin: 0 auto;
            }

            /* ── Page Header ── */
            .ol-page-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 2rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .ol-page-header-left h1 {
                font-size: 1.75rem;
                font-weight: 700;
                margin: 0 0 0.25rem 0;
                color: #111827;
                background: linear-gradient(135deg, #4f46e5, #7c3aed);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .ol-page-header-left p {
                font-size: 0.875rem;
                color: var(--text-secondary);
                margin: 0;
            }

            /* Buttons */
            .ol-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.625rem 1.25rem;
                border-radius: var(--radius);
                font-weight: 600;
                font-size: 0.875rem;
                cursor: pointer;
                transition: var(--transition);
                text-decoration: none !important;
            }

            .ol-btn-primary {
                background: linear-gradient(135deg, #4F46E5, #6366F1);
                color: var(--white) !important;
                border: none;
                box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
            }

            .ol-btn-primary:hover {
                background: linear-gradient(135deg, #4338CA, #4F46E5);
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            }

            .ol-btn-secondary {
                background: var(--white);
                color: var(--text-secondary) !important;
                border: 1px solid var(--border);
            }

            .ol-btn-secondary:hover {
                background: var(--bg);
                color: var(--text) !important;
            }

            .ol-btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
            }

            /* ── Toolbar ── */
            .ol-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .ol-toolbar-right {
                margin-left: auto;
            }

            /* ── Table Card ── */
            .ol-table-card {
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow);
                overflow: hidden;
                margin-bottom: 2rem;
            }

            .ol-table-wrapper {
                overflow-x: auto;
            }

            .ol-table {
                width: 100%;
                border-collapse: collapse;
                text-align: left;
            }

            .ol-table thead {
                background: #F9FAFB;
                border-bottom: 1px solid var(--border);
            }

            .ol-table thead th {
                padding: 0.875rem 1.5rem;
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: var(--text-secondary);
            }

            .ol-table tbody tr {
                border-bottom: 1px solid var(--border-light);
                transition: var(--transition);
            }

            .ol-table tbody tr:hover {
                background: #F9FAFB;
            }

            .ol-table tbody td {
                padding: 1rem 1.5rem;
                font-size: 0.875rem;
                color: var(--text);
                vertical-align: middle;
            }

            .ol-order-id {
                font-family: monospace;
                font-weight: 700;
                color: var(--primary);
            }

            .ol-customer-name {
                font-weight: 600;
                color: #111827;
                text-decoration: none !important;
            }

            .ol-customer-name:hover {
                color: var(--primary);
                text-decoration: underline !important;
            }

            .ol-mobile {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                color: #374151;
            }

            .ol-mobile i {
                color: #6366f1;
            }

            /* Badge */
            .ol-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                font-weight: 600;
                padding: 0.25rem 0.6rem;
                border-radius: 9999px;
                font-size: 0.75rem;
            }

            .ol-badge-cash {
                background-color: #ECFDF5;
                color: #047857;
                border: 1px solid #A7F3D0;
            }

            .ol-badge-emi {
                background-color: #EFF6FF;
                color: #1D4ED8;
                border: 1px solid #BFDBFE;
            }

            /* Action Buttons */
            .ol-actions {
                display: flex;
                gap: 0.5rem;
            }

            .ol-action-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border-radius: var(--radius);
                background: transparent;
                border: 1px solid transparent;
                color: var(--text-secondary);
                transition: var(--transition);
                text-decoration: none !important;
            }

            .ol-action-btn:hover {
                color: var(--text);
            }

            .ol-action-btn.view:hover {
                background: #eff6ff;
                border-color: #bfdbfe;
                color: var(--info);
            }

            .ol-action-btn.edit:hover {
                background: #eef2ff;
                border-color: #c7d2fe;
                color: var(--primary);
            }

            .ol-action-btn.delete:hover {
                background: #fef2f2;
                border-color: #fecaca;
                color: var(--danger);
            }

            /* Empty State */
            .ol-empty {
                padding: 4rem 2rem;
                text-align: center;
                color: var(--text-muted);
            }

            .ol-empty i {
                font-size: 3rem;
                margin-bottom: 1rem;
                color: var(--text-muted);
            }

            .ol-empty h3 {
                font-size: 1.25rem;
                font-weight: 600;
                color: var(--text-secondary);
                margin: 0 0 0.5rem 0;
            }

            .ol-empty p {
                font-size: 0.875rem;
                margin: 0;
            }

            /* Dark overrides */
            [data-theme="dark"] .ol-page-header-left h1 {
                background: linear-gradient(135deg, #818cf8, #a78bfa) !important;
                -webkit-background-clip: text !important;
                -webkit-text-fill-color: transparent !important;
                background-clip: text !important;
            }

            [data-theme="dark"] .ol-table-card {
                box-shadow: 0 4px 24px rgba(0, 0, 0, 0.3) !important;
                border-color: rgba(99, 102, 241, 0.2) !important;
            }

            [data-theme="dark"] .ol-table thead {
                background: linear-gradient(90deg, rgba(79, 70, 229, 0.15), rgba(124, 58, 237, 0.1)) !important;
                border-bottom: 2px solid rgba(99, 102, 241, 0.25) !important;
            }

            [data-theme="dark"] .ol-table thead th {
                color: #818cf8 !important;
            }

            [data-theme="dark"] .ol-table tbody tr:hover {
                background: rgba(99, 102, 241, 0.08) !important;
            }

            [data-theme="dark"] .ol-order-id {
                color: #6366f1 !important;
            }

            [data-theme="dark"] .ol-mobile i {
                color: #818cf8 !important;
            }

            [data-theme="dark"] .ol-table-footer {
                background: linear-gradient(90deg, rgba(79, 70, 229, 0.05), rgba(124, 58, 237, 0.05)) !important;
                border-top-color: rgba(99, 102, 241, 0.2) !important;
            }

            [data-theme="dark"] .ol-table-info strong {
                color: #818cf8 !important;
            }

            [data-theme="dark"] .ol-btn-secondary {
                background: rgba(99, 102, 241, 0.15) !important;
                border-color: rgba(99, 102, 241, 0.3) !important;
                color: #a5b4fc !important;
            }
        </style>

        <?php $totalOrders = !empty($orders) ? count($orders) : 0; ?>

        <div class="ol-page">
            <div class="ol-page-content">

                <!-- Page Header -->
                <div class="ol-page-header">
                    <div class="ol-page-header-left">
                        <h1>Orders</h1>
                        <p>Manage and view all customer orders</p>
                    </div>
                    <div class="ol-page-header-right">
                        <a href="<?= site_url('admin/orders/new_order') ?>" class="ol-btn ol-btn-primary">
                            <i class="fas fa-plus"></i> New Order
                        </a>
                    </div>
                </div>

                <!-- Toolbar -->
                <div class="ol-toolbar">
                    <div class="ol-toolbar-right">
                        <span class="ol-btn ol-btn-secondary ol-btn-sm" style="cursor:default; font-weight:600;">
                            <i class="fas fa-shopping-bag" style="color:var(--primary);"></i>
                            <span><?= $totalOrders ?></span> records
                        </span>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success" style="padding: 15px; margin-bottom: 20px; background: #D1FAE5; border: 1px solid #34D399; border-radius: 8px; color: #065F46;">
                        <i class="fas fa-check-circle"></i>
                        <?= $this->session->flashdata('success') ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger" style="padding: 15px; margin-bottom: 20px; background: #FEE2E2; border: 1px solid #F87171; border-radius: 8px; color: #991B1B;">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <!-- Table Card -->
                <div class="ol-table-card">
                    <div class="ol-table-wrapper">
                        <?php if ($totalOrders > 0): ?>
                            <table class="ol-table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Mobile</th>
                                        <th>Product Name</th>
                                        <th>Purchase Date</th>
                                        <th>Price</th>
                                        <th>Payment Type</th>
                                        <th style="width: 120px; text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $o): ?>
                                        <tr>
                                            <td>
                                                <span class="ol-order-id">ORD-<?= str_pad($o->id, 5, '0', STR_PAD_LEFT) ?></span>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('admin/orders/customer/' . $o->customer_id) ?>" class="ol-customer-name">
                                                    <?= htmlspecialchars($o->name) ?>
                                                </a>
                                            </td>
                                            <td>
                                                <span class="ol-mobile">
                                                    <i class="fas fa-phone-alt"></i>
                                                    <?= htmlspecialchars($o->mobile) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span style="font-weight: 500;"><?= htmlspecialchars($o->product_name) ?></span>
                                            </td>
                                            <td>
                                                <span><?= date('d M Y', strtotime($o->date_of_purchase)) ?></span>
                                            </td>
                                            <td>
                                                <span style="font-weight: 600;">₹<?= number_format((float) $o->price, 2) ?></span>
                                            </td>
                                            <td>
                                                <?php if ((int)$o->payment_type === 1): ?>
                                                    <span class="ol-badge ol-badge-emi">
                                                        <i class="fas fa-clock"></i> EMI
                                                    </span>
                                                <?php else: ?>
                                                    <span class="ol-badge ol-badge-cash">
                                                        <i class="fas fa-wallet"></i> Cash
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="ol-actions">
                                                    <a href="<?= site_url('admin/orders/view/' . $o->id) ?>" class="ol-action-btn view" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/orders/edit/' . $o->id) ?>" class="ol-action-btn edit" title="Edit Order">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/orders/delete/' . $o->id) ?>" class="ol-action-btn delete" title="Delete Order" onclick="return confirm('Are you sure you want to delete this order? This will also delete any related services and EMI logs.')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="ol-empty">
                                <i class="fas fa-box-open"></i>
                                <h3>No orders found</h3>
                                <p>Get started by creating a new order using the button above.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
