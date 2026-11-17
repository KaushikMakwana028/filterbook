<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$defaultAvatar = base_url('assets/images/avatars/default-avatar.svg');
$profileImage = $defaultAvatar;
if (!empty($user->profile_image) && strpos($user->profile_image, 'user.png') === false) {
    $userImgPath = FCPATH . ltrim($user->profile_image, '/\\');
    if (file_exists($userImgPath)) {
        $profileImage = base_url($user->profile_image) . '?v=' . filemtime($userImgPath);
    } else {
        $profileImage = base_url($user->profile_image);
    }
}
$displayMobile = preg_replace('/\D+/', '', (string) ($user->mobile ?? ''));
if (strlen($displayMobile) > 10) {
    $displayMobile = substr($displayMobile, -10);
}
?>

<div class="profile-page">
    <div class="sv-head" style="margin-bottom: 24px;">
        <div class="sv-head-left">
            <div>
                <h1 style="font-size: clamp(22px, 3.5vw, 26px); font-weight: 700; letter-spacing: -0.5px; color: var(--ink); margin: 0 0 4px 0;">Store Profile & Settings</h1>
                <p style="color: var(--mut); font-size: 13.5px; margin: 0;">Manage your store profile, personal details, contact info, and social links</p>
            </div>
        </div>
    </div>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div><?= htmlspecialchars($this->session->flashdata('success')) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div><?= htmlspecialchars($this->session->flashdata('error')) ?></div>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('admin/profile/update') ?>" enctype="multipart/form-data" id="profileForm">
        <div class="row g-4">
            <!-- ================= LEFT: PROFILE SUMMARY CARD ================= -->
            <div class="col-12 col-lg-4 col-xl-4">
                <div class="profile-card">
                    <div class="profile-cover"></div>

                    <div class="profile-avatar-wrap">
                        <img src="<?= $profileImage ?>" alt="<?= htmlspecialchars($user->name ?? 'Admin') ?>" id="profilePreviewImg">
                        <label for="fileInput" class="avatar-camera-btn" title="Change photo">
                            <i class="bi bi-camera-fill"></i>
                        </label>
                        <input type="file" name="profile_image" id="fileInput" accept="image/*" style="display:none;">
                    </div>

                    <div class="profile-card-body">
                        <h2><?= htmlspecialchars($user->store_name ?? 'Filter Book') ?></h2>
                        <p class="profile-role"><?= htmlspecialchars($user->name ?? 'Admin') ?></p>

                        <div class="d-inline-flex">
                            <span class="tg g"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Active</span>
                        </div>

                        <hr class="my-3" style="border-color: var(--line);">

                        <ul class="profile-info-list">
                            <li class="profile-info-item">
                                <div class="profile-info-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="profile-info-text">
                                    <div class="profile-info-label">Email</div>
                                    <div class="profile-info-val" title="<?= htmlspecialchars($user->email ?? '') ?>"><?= htmlspecialchars($user->email ?? '') ?></div>
                                </div>
                            </li>

                            <li class="profile-info-item">
                                <div class="profile-info-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div class="profile-info-text">
                                    <div class="profile-info-label">Mobile</div>
                                    <div class="profile-info-val"><?= htmlspecialchars($displayMobile) ?></div>
                                </div>
                            </li>

                            <li class="profile-info-item">
                                <div class="profile-info-icon">
                                    <i class="bi bi-shop"></i>
                                </div>
                                <div class="profile-info-text">
                                    <div class="profile-info-label">Store</div>
                                    <div class="profile-info-val"><?= htmlspecialchars($user->store_name ?? '') ?></div>
                                </div>
                            </li>

                            <?php if (!empty($user->address)): ?>
                                <li class="profile-info-item">
                                    <div class="profile-info-icon">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                    <div class="profile-info-text">
                                        <div class="profile-info-label">Address</div>
                                        <div class="profile-info-val"><?= htmlspecialchars($user->address) ?></div>
                                    </div>
                                </li>
                            <?php endif; ?>

                            <?php if (!empty($user->instagram)): ?>
                                <li class="profile-info-item">
                                    <div class="profile-info-icon" style="background: rgba(225, 29, 72, .12); color: #e11d48;">
                                        <i class="bi bi-instagram"></i>
                                    </div>
                                    <div class="profile-info-text">
                                        <div class="profile-info-label">Instagram</div>
                                        <div class="profile-info-val">
                                            <a href="<?= htmlspecialchars($user->instagram) ?>" target="_blank" rel="noopener">
                                                <?= htmlspecialchars($user->instagram) ?>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            <?php endif; ?>

                            <?php if (!empty($user->facebook)): ?>
                                <li class="profile-info-item">
                                    <div class="profile-info-icon" style="background: rgba(37, 99, 235, .12); color: #2563eb;">
                                        <i class="bi bi-facebook"></i>
                                    </div>
                                    <div class="profile-info-text">
                                        <div class="profile-info-label">Facebook</div>
                                        <div class="profile-info-val">
                                            <a href="<?= htmlspecialchars($user->facebook) ?>" target="_blank" rel="noopener">
                                                <?= htmlspecialchars($user->facebook) ?>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- ================= RIGHT: EDIT PROFILE FORM ================= -->
            <div class="col-12 col-lg-8 col-xl-8">
                <div class="card2">
                    <div class="h mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="ic"><i class="bi bi-person-gear"></i></span>
                            <div>
                                <b>Edit Profile</b>
                                <small class="d-block mut">Update your personal information & social links</small>
                            </div>
                        </div>
                    </div>

                    <div class="profile-form-grid">
                        <!-- SECTION: Basic Info -->
                        <div class="form-sec-title">Basic Information</div>

                        <div class="form-group">
                            <label class="form-label">
                                Store Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-shop input-icon"></i>
                                <input type="text" name="store_name" class="form-control"
                                    value="<?= htmlspecialchars($user->store_name ?? '') ?>"
                                    placeholder="Enter store name" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" name="name" class="form-control"
                                    value="<?= htmlspecialchars($user->name ?? '') ?>"
                                    placeholder="Enter full name" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-envelope input-icon"></i>
                                <input type="email" name="email" class="form-control"
                                    value="<?= htmlspecialchars($user->email ?? '') ?>"
                                    placeholder="Enter email address" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label d-flex justify-content-between">
                                <span>Mobile Number</span>
                                <small class="mut">10 digits only</small>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-telephone input-icon"></i>
                                <input type="text" name="mobile" class="form-control"
                                    value="<?= htmlspecialchars($displayMobile) ?>"
                                    placeholder="Enter 10 digit mobile number" maxlength="10"
                                    inputmode="numeric" pattern="[0-9]{10}">
                            </div>
                        </div>

                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label class="form-label d-flex justify-content-between">
                                <span>Store Address</span>
                                <small class="mut">Optional</small>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-geo-alt input-icon"></i>
                                <textarea name="address" class="form-control"
                                    placeholder="Enter your store address"
                                    rows="2"><?= htmlspecialchars($user->address ?? '') ?></textarea>
                            </div>
                        </div>

                        <!-- SECTION: Social Links -->
                        <div class="form-sec-title">Social Links</div>

                        <div class="form-group">
                            <label class="form-label d-flex justify-content-between">
                                <span>Instagram</span>
                                <small class="mut">Optional</small>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-instagram input-icon" style="color: #e11d48;"></i>
                                <input type="url" name="instagram" class="form-control"
                                    value="<?= htmlspecialchars($user->instagram ?? '') ?>"
                                    placeholder="https://instagram.com/yourpage">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label d-flex justify-content-between">
                                <span>Facebook</span>
                                <small class="mut">Optional</small>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-facebook input-icon" style="color: #2563eb;"></i>
                                <input type="url" name="facebook" class="form-control"
                                    value="<?= htmlspecialchars($user->facebook ?? '') ?>"
                                    placeholder="https://facebook.com/yourpage">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center gap-2 mt-4 pt-3" style="border-top: 1px solid var(--line);">
                        <button type="reset" class="btn-s" id="resetBtn">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </button>
                        <button type="submit" class="btn-p">
                            <i class="bi bi-check-lg"></i> Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const fileInput = document.getElementById('fileInput');
    const profileImg = document.getElementById('profilePreviewImg');

    if (fileInput && profileImg) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('File size must be less than 2MB');
                this.value = '';
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file.');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                profileImg.src = e.target.result;
                profileImg.style.transition = 'transform 0.3s ease';
                profileImg.style.transform = 'scale(1.06)';
                setTimeout(() => {
                    profileImg.style.transform = 'scale(1)';
                }, 300);
            };
            reader.readAsDataURL(file);
        });
    }

    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn && profileImg) {
        resetBtn.addEventListener('click', function() {
            setTimeout(() => {
                if (fileInput) fileInput.value = '';
                profileImg.src = '<?= $profileImage ?>';
            }, 10);
        });
    }

    const mobileInput = document.querySelector('input[name="mobile"]');
    if (mobileInput) {
        mobileInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    }
</script>
