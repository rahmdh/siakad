<footer class="footer">
    <div class="container-fluid">
        <nav class="pull-left">
            Copyright STAIN Sultan Abdurrahman || Page rendered in <strong>{elapsed_time}</strong> seconds.
        </nav>
        <div class="copyright ml-auto">
            <a href="http://www.stainkepri.ac.id">Visit Our Website</a>
        </div>
    </div>
</footer>
</div>


<!-- End Custom template -->
</div>
<!--   Core JS Files   -->
<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/core/popper.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/core/bootstrap.min.js"></script>

<!-- jQuery UI -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

<!-- jQuery Scrollbar -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

<!-- Moment JS -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/moment/moment.min.js"></script>

<!-- Chart JS -->
<!-- <script src="<?= base_url('assets/admin/'); ?>js/plugin/chart.js/chart.min.js"></script> -->

<!-- jQuery Sparkline -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

<!-- Chart Circle -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/chart-circle/circles.min.js"></script>

<!-- Datatables -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/datatables/datatables.min.js"></script>

<!-- Bootstrap Notify -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

<!-- Bootstrap Toggle -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/bootstrap-toggle/bootstrap-toggle.min.js"></script>

<!-- jQuery Vector Maps -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/jqvmap/jquery.vmap.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/plugin/jqvmap/maps/jquery.vmap.world.js"></script>

<!-- Google Maps Plugin -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/gmaps/gmaps.js"></script>

<!-- Dropzone -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/dropzone/dropzone.min.js"></script>

<!-- Fullcalendar -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/fullcalendar/fullcalendar.min.js"></script>

<!-- DateTimePicker -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/datepicker/bootstrap-datetimepicker.min.js"></script>

<!-- Bootstrap Tagsinput -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/bootstrap-tagsinput/bootstrap-tagsinput.min.js"></script>

<!-- Bootstrap Wizard -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/bootstrap-wizard/bootstrapwizard.js"></script>

<!-- jQuery Validation -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/jquery.validate/jquery.validate.min.js"></script>

<!-- Summernote -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/summernote/summernote-bs4.min.js"></script>

<!-- Select2 -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/select2/select2.full.min.js"></script>

<!-- Sweet Alert -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/sweetalert/sweetalert.min.js"></script>

<!-- Owl Carousel -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/owl-carousel/owl.carousel.min.js"></script>

<!-- Magnific Popup -->
<script src="<?= base_url('assets/admin/'); ?>js/plugin/jquery.magnific-popup/jquery.magnific-popup.min.js"></script>

<!-- Atlantis JS -->
<script src="<?= base_url('assets/admin/'); ?>js/atlantis.min.js"></script>

<!-- Select2 -->
<!-- <script src="<?= base_url('assets/admin') ?>/js/plugin/select2/select2.full.min.js"></script> -->

<script>
    $(document).ready(function() {
        $('#basic-datatables').DataTable({});
        $('#basic-datatables1').DataTable({});
    });

    $(document).ready(function() {
        $('#without-thead-datatables').DataTable({
            header: false // Menyembunyikan elemen <thead>
        });
    });
</script>



<!-- date-range-picker -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>


<script>
    $('#datepicker').datetimepicker({
        format: 'MM/DD/YYYY',
    });

    $('.basic').select2({
        theme: "bootstrap"
    });

    $('#reservationtime').daterangepicker({
        timePicker: true,
        timePickerIncrement: 30,
        timePicker24Hour: true,
        locale: {
            format: 'DD/MM/YYYY HH:mm'
        }
    })
</script>


<!-- <script>
    $(document).ready(function() {
        $('.single-checkbox').on('change', function() {
            $('.single-checkbox').not(this).prop('checked', false);
        });
    });
</script> -->


</body>

</html>