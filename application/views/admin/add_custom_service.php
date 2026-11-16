<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="card2">
    <div class="h mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="ic"><i class="bi bi-calendar-plus"></i></span>
            <div>
                <b>Custom Service Form</b>
                <small class="d-block mut">Create scheduled services for customers</small>
            </div>
        </div>
        <a href="<?= site_url('admin/service') ?>" class="btn-s">
            <i class="bi bi-arrow-left"></i> Back to Schedule
        </a>
    </div>

    <form action="<?= site_url('admin/service/save') ?>" method="post" id="customServiceForm">
        <input type="hidden" name="customer_id" id="customer_id" value="">

        <div class="row g-3">
            <!-- Customer Name -->
            <div class="col-12 col-md-6 position-relative">
                <label class="form-label" for="customer_name">Customer Name <span class="text-danger">*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" name="customer_name" id="customer_name" class="form-control" required
                        placeholder="Enter customer name" autocomplete="off">
                </div>
            </div>

            <!-- Mobile -->
            <div class="col-12 col-md-6 position-relative">
                <label class="form-label" for="mobile">Mobile Number <span class="text-danger">*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-telephone input-icon"></i>
                    <input type="text" name="mobile" id="mobile" class="form-control" required
                        placeholder="Enter mobile number" autocomplete="off">
                </div>
            </div>

            <!-- Address -->
            <div class="col-12 col-md-6">
                <label class="form-label" for="address">Address <span class="text-danger">*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-geo-alt input-icon"></i>
                    <input type="text" name="address" id="address" class="form-control" required
                        placeholder="Enter customer address">
                </div>
            </div>

            <!-- Product Name -->
            <div class="col-12 col-md-6">
                <label class="form-label" for="product_name">Product Name <span class="text-danger">*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-box-seam input-icon"></i>
                    <input type="text" name="product_name" id="product_name" class="form-control" required
                        placeholder="Enter product name (e.g. RO Filter Model)">
                </div>
            </div>

            <!-- Total Services -->
            <div class="col-12 col-md-4">
                <label class="form-label" for="total_services">Total Services <span class="text-danger">*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-list-ol input-icon"></i>
                    <input type="number" name="total_services" id="total_services" class="form-control" min="1" required
                        placeholder="e.g. 3">
                </div>
            </div>

            <!-- Service Interval -->
            <div class="col-12 col-md-4">
                <label class="form-label" for="service_interval">Service Interval (Months) <span class="text-danger">*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-clock-history input-icon"></i>
                    <input type="number" name="service_interval" id="service_interval" class="form-control" min="1" required
                        placeholder="e.g. 3">
                </div>
            </div>

            <!-- Start Service Date -->
            <div class="col-12 col-md-4">
                <label class="form-label" for="start_service_date">Start Service Date <span class="text-danger">*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-calendar-event input-icon"></i>
                    <input type="date" name="start_service_date" id="start_service_date" class="form-control" required
                        value="<?= date('Y-m-d') ?>">
                </div>
            </div>

            <div class="col-12">
                <div class="sm mut">
                    <i class="bi bi-info-circle me-1"></i>
                    Service schedule dates will be generated automatically starting from the initial date using the interval in months.
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end align-items-center gap-2 mt-4 pt-3" style="border-top: 1px solid var(--line);">
            <a href="<?= site_url('admin/service') ?>" class="btn-s">Cancel</a>
            <button type="submit" class="btn-p">
                <i class="bi bi-check-lg"></i> Save Custom Service
            </button>
        </div>
    </form>
</div>

<style>
.customer-suggestions-list {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    max-height: 240px;
    overflow-y: auto;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(11, 80, 150, .15);
    z-index: 1050;
    margin-top: 4px;
    padding: 6px 0;
    display: none;
}
.customer-suggestion-item {
    padding: 8px 14px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    gap: 2px;
    transition: background .2s;
    border-bottom: 1px solid var(--line);
}
.customer-suggestion-item:last-child {
    border-bottom: none;
}
.customer-suggestion-item:hover {
    background: var(--soft);
}
.customer-suggestion-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
}
.customer-suggestion-details {
    font-size: 11.5px;
    color: var(--mut);
    display: flex;
    gap: 12px;
}
</style>

<script>
$(document).ready(function() {
    var nameInput = $('#customer_name');
    var mobileInput = $('#mobile');
    var addressInput = $('#address');

    var nameSuggestions = $('<div class="customer-suggestions-list"></div>');
    var mobileSuggestions = $('<div class="customer-suggestions-list"></div>');

    nameInput.closest('.input-wrapper').after(nameSuggestions);
    mobileInput.closest('.input-wrapper').after(mobileSuggestions);

    var searchUrl = "<?= site_url('admin/service/search_customers') ?>";
    var timer = null;

    function handleSearch(input, dropdown) {
        var query = input.val().trim();
        if (query.length < 2) {
            dropdown.hide().empty();
            return;
        }

        clearTimeout(timer);
        timer = setTimeout(function() {
            $.ajax({
                url: searchUrl,
                type: 'GET',
                data: { q: query },
                dataType: 'json',
                success: function(data) {
                    dropdown.empty();
                    if (data && data.length > 0) {
                        data.forEach(function(cust) {
                            var item = $('<div class="customer-suggestion-item"></div>');
                            item.append('<div class="customer-suggestion-name">' + cust.name + '</div>');
                            item.append('<div class="customer-suggestion-details"><span><i class="bi bi-telephone"></i> ' + cust.mobile + '</span><span><i class="bi bi-geo-alt"></i> ' + (cust.address || 'N/A') + '</span></div>');

                            item.on('click', function(e) {
                                e.preventDefault();
                                e.stopPropagation();

                                $('#customer_id').val(cust.id);
                                nameInput.val(cust.name);
                                mobileInput.val(cust.mobile);
                                addressInput.val(cust.address || '');

                                $('.customer-suggestions-list').hide().empty();
                            });
                            dropdown.append(item);
                        });
                        dropdown.show();
                    } else {
                        dropdown.hide();
                    }
                }
            });
        }, 250);
    }

    nameInput.on('input', function() {
        $('#customer_id').val('');
        handleSearch(nameInput, nameSuggestions);
    });

    mobileInput.on('input', function() {
        $('#customer_id').val('');
        handleSearch(mobileInput, mobileSuggestions);
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.col-12').length) {
            $('.customer-suggestions-list').hide();
        }
    });
});
</script>
