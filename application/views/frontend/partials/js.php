<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> -->
<!-- JS here -->
<script src="<?= base_url('assets/frontend/') ?>js/vendor/modernizr-3.5.0.min.js"></script>
<!-- Jquery, Popper, Bootstrap -->
<!-- <script src="<?= base_url('assets/frontend/') ?>js/vendor/jquery-1.12.4.min.js"></script> -->
<script src="<?= base_url('assets/frontend/') ?>js/popper.min.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/bootstrap.min.js"></script>
<!-- Jquery Mobile Menu -->
<script src="<?= base_url('assets/frontend/') ?>js/jquery.slicknav.min.js"></script>

<!-- Jquery Slick , Owl-Carousel Plugins -->
<script src="<?= base_url('assets/frontend/') ?>js/owl.carousel.min.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/slick.min.js"></script>
<!-- One Page, Animated-HeadLin -->
<script src="<?= base_url('assets/frontend/') ?>js/wow.min.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/animated.headline.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/jquery.magnific-popup.js"></script>

<!-- Date Picker -->
<script src="<?= base_url('assets/frontend/') ?>js/gijgo.min.js"></script>
<!-- Nice-select, sticky -->
<script src="<?= base_url('assets/frontend/') ?>js/jquery.nice-select.min.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/jquery.sticky.js"></script>
<!-- Progress -->
<script src="<?= base_url('assets/frontend/') ?>js/jquery.barfiller.js"></script>

<!-- counter , waypoint,Hover Direction -->
<script src="<?= base_url('assets/frontend/') ?>js/jquery.counterup.min.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/waypoints.min.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/jquery.countdown.min.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/hover-direction-snake.min.js"></script>

<!-- contact js -->
<script src="<?= base_url('assets/frontend/') ?>js/contact.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/jquery.form.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/jquery.validate.min.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/mail-script.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/jquery.ajaxchimp.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/elevatezoom/2.2.3/jquery.elevatezoom.min.js"></script>

<!-- Jquery Plugins, main Jquery -->
<script src="<?= base_url('assets/frontend/') ?>js/plugins.js"></script>
<script src="<?= base_url('assets/frontend/') ?>js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'id', // bahasa default web kamu
            autoDisplay: false
        }, 'google_translate_element');
    }

    // Fungsi mirip "klik kanan -> Translate this page"
    function doGTranslate(langPair) {
        if (langPair.value) langPair = langPair.value;
        if (langPair == '') return;

        var lang = langPair.split('|')[1];
        var select = document.querySelector('select.goog-te-combo');
        if (select && select.options.length > 0) {
            select.value = lang;
            select.dispatchEvent(new Event('change'));
        } else {
            setTimeout(function() { doGTranslate(langPair); }, 500);
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
         // Hapus efek nice-select untuk dropdown bahasa
        if (typeof $.fn.niceSelect !== 'undefined') {
            $('#langSwitcher').niceSelect('destroy');
        }

        let el = document.getElementById("langSwitcher");

        el.addEventListener("change", function () {
            console.log("CHANGE TRIGGERED", this.value);
            setTimeout(() => {
                doGTranslate(this.value);
            }, 800);
        });
    });
</script>

<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>