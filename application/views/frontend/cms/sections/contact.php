<?php 
    // var_dump($page->slug);die;
    $comp = $section->components[0] ?? null;
    $content = json_decode($comp ? $comp->content : '{}', true);

    $title       = $setting->title ?? 'Hubungi Kami';
    $subtitle    = $setting->subtitle ?? 'Punya pertanyaan, saran, atau masukan? Kami senang mendengar dari Anda. Silakan isi formulir di bawah ini.';
    $address     = $setting->address ?? '-';
    $phone       = $setting->phone ?? '-';
    $email       = $setting->email ?? '-';
?>

<style>
    .contact-modern-wrapper {
        padding: 160px 0 90px 0;
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        position: relative;
        overflow: hidden;
    }

    .contact-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 94, 0, 0.1);
        color: #ff5e00;
        font-weight: 600;
        font-size: 13px;
        padding: 6px 16px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 12px;
    }

    .contact-badge-pill i {
        font-size: 10px;
    }

    .contact-title {
        font-size: 34px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .contact-subtitle {
        font-size: 16px;
        color: #64748b;
        max-width: 620px;
        margin: 0 auto 50px auto;
        line-height: 1.6;
    }

    /* Contact Info Card */
    .contact-info-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 35px 30px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        border: 1px solid #e2e8f0;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .contact-info-title {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
        position: relative;
    }

    .contact-info-title::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 50px;
        height: 2px;
        background: #ff5e00;
        border-radius: 2px;
    }

    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 24px;
    }

    .contact-info-item:last-child {
        margin-bottom: 0;
    }

    .contact-icon-box {
        width: 50px;
        height: 50px;
        min-width: 50px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(255, 94, 0, 0.12) 0%, rgba(255, 140, 0, 0.18) 100%);
        color: #ff5e00;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .contact-info-item:hover .contact-icon-box {
        background: #ff5e00;
        color: #ffffff;
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 18px rgba(255, 94, 0, 0.3);
    }

    .contact-info-content h6 {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }

    .contact-info-content p {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
        line-height: 1.5;
    }

    /* Contact Form Card */
    .contact-form-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.07);
        border: 1px solid #e2e8f0;
        position: relative;
        overflow: hidden;
    }

    .contact-form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #ff5e00 0%, #ff8c00 100%);
    }

    .contact-form-heading {
        margin-bottom: 30px;
    }

    .contact-form-heading h4 {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .contact-form-heading p {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }

    .contact-field-group {
        margin-bottom: 22px;
        position: relative;
    }

    .contact-field-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .contact-field-label span {
        color: #ef4444;
    }

    .contact-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .contact-input-icon {
        position: absolute;
        left: 18px;
        color: #94a3b8;
        font-size: 16px;
        pointer-events: none;
        transition: color 0.3s ease;
        z-index: 2;
    }

    .contact-input-wrapper textarea + .contact-input-icon,
    .contact-input-wrapper.textarea-wrapper .contact-input-icon {
        top: 18px;
    }

    /* Modern Rounded Input Fields - Standardized Ideal Sizing */
    .contact-form-control {
        width: 100%;
        height: 54px;
        padding: 12px 20px 12px 48px;
        font-size: 15px;
        font-weight: 500;
        color: #0f172a;
        background-color: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        outline: none;
        transition: all 0.25s ease-in-out;
        box-sizing: border-box;
    }

    textarea.contact-form-control {
        height: auto;
        min-height: 140px;
        padding-top: 16px;
        padding-bottom: 16px;
        resize: vertical;
        border-radius: 16px;
    }

    .contact-form-control::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .contact-form-control:hover {
        border-color: #cbd5e1;
        background-color: #ffffff;
    }

    .contact-form-control:focus {
        background-color: #ffffff;
        border-color: #ff5e00;
        box-shadow: 0 0 0 4px rgba(255, 94, 0, 0.15);
    }

    .contact-form-control:focus + .contact-input-icon,
    .contact-input-wrapper:focus-within .contact-input-icon {
        color: #ff5e00;
    }

    /* Submit Button Styling */
    .contact-submit-btn {
        width: 100%;
        height: 54px;
        background: linear-gradient(135deg, #ff5e00 0%, #e65100 100%);
        color: #ffffff;
        font-size: 16px;
        font-weight: 700;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 10px 25px rgba(255, 94, 0, 0.28);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        margin-top: 10px;
    }

    .contact-submit-btn:hover {
        background: linear-gradient(135deg, #ff6b1a 0%, #d84300 100%);
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(255, 94, 0, 0.38);
        color: #ffffff;
    }

    .contact-submit-btn:active {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(255, 94, 0, 0.25);
    }

    .contact-submit-btn i {
        font-size: 16px;
        transition: transform 0.3s ease;
    }

    .contact-submit-btn:hover i {
        transform: translateX(4px) translateY(-2px);
    }

    @media (max-width: 991.98px) {
        .contact-modern-wrapper {
            padding: 50px 0;
        }
        .contact-title {
            font-size: 28px;
        }
        .contact-form-card {
            padding: 30px 22px;
            margin-top: 30px;
        }
        .contact-info-card {
            padding: 28px 22px;
        }
    }
</style>

<section class="contact-modern-wrapper">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-4">
            <div class="contact-badge-pill">
                <i class="fas fa-circle"></i> Hubungi Kami
            </div>
            <h2 class="contact-title"><?= htmlspecialchars($title) ?></h2>
            <p class="contact-subtitle"><?= htmlspecialchars($subtitle) ?></p>
        </div>

        <div class="row align-items-stretch">
            <!-- Left Side: Contact Information Cards -->
            <div class="col-lg-5 col-md-12 mb-4 mb-lg-0">
                <div class="contact-info-card">
                    <div>
                        <h3 class="contact-info-title">Informasi Kontak</h3>

                        <!-- Phone Item -->
                        <div class="contact-info-item">
                            <div class="contact-icon-box">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-info-content">
                                <h6>Telepon</h6>
                                <p><?= htmlspecialchars($phone) ?></p>
                            </div>
                        </div>

                        <!-- Email Item -->
                        <div class="contact-info-item">
                            <div class="contact-icon-box">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-info-content">
                                <h6>Email</h6>
                                <p><?= htmlspecialchars($email) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-center text-lg-left">
                        <small class="text-muted"><i class="fas fa-shield-alt text-success mr-1"></i> Respon cepat dalam 1x24 jam kerja</small>
                    </div>
                </div>
            </div>

            <!-- Right Side: Contact Form -->
            <div class="col-lg-7 col-md-12">
                <div class="contact-form-card">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="contact-form-heading">
                        <h4>Kirim Pesan atau Saran</h4>
                        <p>Isi formulir di bawah ini dan tim kami akan segera membalas pesan Anda.</p>
                    </div>

                    <form id="formContact" action="<?= site_url('home/submit_contact') ?>" method="POST">
                        <input type="hidden" name="page" value="<?= $page->slug ?>">
                        <div class="row">
                            <!-- Input Nama -->
                            <div class="col-md-6">
                                <div class="contact-field-group">
                                    <label class="contact-field-label" for="contact_nama">Nama Lengkap <span>*</span></label>
                                    <div class="contact-input-wrapper">
                                        <input type="text" id="contact_nama" name="name" class="contact-form-control" placeholder="Masukkan nama Anda" required autocomplete="name">
                                        <i class="fas fa-user contact-input-icon"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Input Telepon -->
                            <div class="col-md-6">
                                <div class="contact-field-group">
                                    <label class="contact-field-label" for="contact_telepon">Nomor Telepon <span>*</span></label>
                                    <div class="contact-input-wrapper">
                                        <input type="tel" id="contact_telepon" name="phone" class="contact-form-control" placeholder="Contoh: 081234567890" required autocomplete="tel">
                                        <i class="fas fa-phone-alt contact-input-icon"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Input Email -->
                            <div class="col-12">
                                <div class="contact-field-group">
                                    <label class="contact-field-label" for="contact_email">Alamat Email <span>*</span></label>
                                    <div class="contact-input-wrapper">
                                        <input type="email" id="contact_email" name="email" class="contact-form-control" placeholder="nama@email.com" required autocomplete="email">
                                        <i class="fas fa-envelope contact-input-icon"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Input Pesan -->
                            <div class="col-12">
                                <div class="contact-field-group">
                                    <label class="contact-field-label" for="contact_pesan">Pesan / Saran & Masukan <span>*</span></label>
                                    <div class="contact-input-wrapper textarea-wrapper">
                                        <textarea id="contact_pesan" name="content" class="contact-form-control" placeholder="Tuliskan saran, masukan, atau pertanyaan Anda di sini..." required></textarea>
                                        <i class="fas fa-comment-dots contact-input-icon"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12">
                                <button type="submit" id="btnSubmitContact" class="contact-submit-btn">
                                    <span>Kirim Pesan Sekarang</span>
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function handleContactSubmit(e) {
    // If sweetalert is loaded, display interactive alert
    if (typeof swal !== 'undefined' || typeof Swal !== 'undefined') {
        const swalFunc = typeof Swal !== 'undefined' ? Swal : swal;
        // Check form validity
        const form = document.getElementById('contactForm');
        if (form.checkValidity()) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmitContact');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Mengirim...</span>';
            
            setTimeout(function() {
                swalFunc({
                    title: 'Pesan Terkirim!',
                    text: 'Terima kasih atas saran dan pesan Anda. Tim kami akan segera menghubungi Anda.',
                    type: 'success',
                    icon: 'success',
                    confirmButtonColor: '#ff5e00',
                    confirmButtonText: 'Selesai'
                }).then(function() {
                    form.reset();
                    btn.disabled = false;
                    btn.innerHTML = '<span>Kirim Pesan Sekarang</span> <i class="fas fa-paper-plane"></i>';
                });
            }, 50);
        }
    }
}
</script>

