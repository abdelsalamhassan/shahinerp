
<!-- jQuery -->
<script src="{{asset('vendors/bower_components/jquery/dist/jquery.min.js')}}"></script>

<!-- Bootstrap Core JavaScript -->
<script src="{{asset('vendors/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>


<!-- BlockUI JavaScript -->
<script src="{{asset('vendors/bower_components/blockUI/blockUI.min.js')}}"></script>
<!-- Sweet-Alert  -->
<script src="{{asset('vendors/bower_components/sweetalert/dist/sweetalert.min.js')}}"></script>
<!-- Select2 JavaScript -->
<script src="{{asset('vendors/bower_components/select2/dist/js/select2.full.min.js')}}"></script>
<!-- Bootstrap Select JavaScript -->
<script src="{{asset('vendors/bower_components/bootstrap-select/dist/js/bootstrap-select.min.js')}}"></script>
<!-- Multiselect JavaScript -->
<script src="{{asset('/vendors/bower_components/multiselect/js/jquery.multi-select.js')}}"></script>

<!-- Data table JavaScript -->
<script src="{{asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js')}}"></script>
{{-- <script src="{{asset('dist/js/dataTables-data.js')}}"></script> --}}

<!-- Data table JavaScript -->
<script src="{{asset('vendors/bower_components/datatables.net-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('vendors/bower_components/datatables.net-buttons/js/buttons.flash.min.js')}}"></script>
<script src="{{asset('vendors/bower_components/jszip/dist/jszip.min.js')}}"></script>
<script src="{{asset('vendors/bower_components/pdfmake/build/pdfmake.min.js')}}"></script>
<script src="{{asset('vendors/bower_components/pdfmake/build/vfs_fonts.js')}}"></script>

{{-- <script src="{{asset('vendors/bower_components/pdfmake/build/CustomVfsFonts.js')}}"></script> --}}
<script src="{{asset('vendors/bower_components/datatables.net-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('vendors/bower_components/datatables.net-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{asset('vendors/bower_components/datatables.net-buttons/js/buttons.colVis.min.js')}}"></script>
<script src="{{asset('dist/js/export-table-data.js')}}"></script>



<!-- Slimscroll JavaScript -->
<script src="{{asset('dist/js/jquery.slimscroll.js')}}"></script>

<!-- Owl JavaScript -->
<script src="{{asset('vendors/bower_components/owl.carousel/dist/owl.carousel.min.js')}}"></script>

<!-- Switchery JavaScript -->
<script src="{{asset('vendors/bower_components/switchery/dist/switchery.min.js')}}"></script>

<!-- Fancy Dropdown JS -->
<script src="{{asset('dist/js/dropdown-bootstrap-extended.js')}}"></script>

<!-- Moment JavaScript -->
<script type="text/javascript" src="{{asset('vendors/bower_components/moment/min/moment-with-locales.min.js')}}"></script>

<!-- Bootstrap Datetimepicker JavaScript -->
<script type="text/javascript" src="{{asset('vendors/bower_components/eonasdan-bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js')}}"></script>

<!-- Bootstrap Daterangepicker JavaScript -->
<script src="{{asset('vendors/bower_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>

<script src="{{asset('vendors/bower_components/jasny-bootstrap/dist/js/jasny-bootstrap.min.js')}}"></script>

<!-- Toast JavaScript -->
<script src="{{asset('vendors/bower_components/jquery-toast-plugin/dist/jquery.toast.min.js')}}"></script>




<!-- add additional JS files -->
@yield('addScripts')

<!-- Init JavaScript -->
<script src="{{asset('dist/js/init.js')}}"></script>

<script>
    function blockElement($element){
        $element.block({
            message: '<i class="fa fa-spin fa-refresh fa-2x"></i>',
            overlayCSS: {
                backgroundColor: '#fff',
                opacity: 0.8,
                cursor: 'wait'
            },
            css: {
                border: 0,
                padding: 0,
                backgroundColor: 'transparent'
            }
        });
    }

    function confirm($submitButton, $title, $text){
        swal({
            title: $title.toString(),
            text: $text.toString(),
            type: "warning",
            showCancelButton: true,
            dangerMode: true,
            confirmButtonText: "Confirm",
            confirmButtonColor: "red",
            cancelButtonText: "Cancel",
            closeOnConfirm: false
        }, function(isConfirmed){
            if(isConfirmed){
                $formElement = $submitButton.parent('form');
                $linkElement = $submitButton.parent('a');
                if($formElement.length){
                    $formElement.submit();
                }else if($linkElement.length){
                    window.location.href = $linkElement.attr('href');
                }else{
                    showError('Error','Invalid Operation.');
                }
            }else{
                return false;
            }
        });

    }

    function showError($title, $text) {
        swal($title.toString(),$text.toString(),'error')
    }

    function showSuccess($title, $text) {
        swal($title.toString(),$text.toString(),'success')
    }

    function showWarning($title, $text) {
        swal($title.toString(),$text.toString(),'warning')
    }

    function previewImage(input_file,imageID){
        if (input_file.files) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('img#'+imageID).attr('src', e.target.result);
            }

            reader.readAsDataURL(input_file.files[0]);
        }
    }

    $(document).ready(function(){
        $(".select2").select2();

        $('body').on('click','button.btn-delete-item',function (e) {
            e.preventDefault();
            confirm($(this), 'Are you sure you want to delete the record ?', 'The record will be permanently deleted from system.')
        });


        $('.example, table.dataTable, table.datatables, #datable_1').dataTable( {

                dom: 'Blfrtip',
                buttons: [
                            //Copy Table
                            {
                                extend:    'copyHtml5',
                                text:      '<i class="fa fa-copy"></i>',
                                titleAttr: 'Copy'
                            },
                            //EXCEl Sheet
                            {
                                extend:    'excelHtml5',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            //CSV Sheet
                        //     {
                        //         extend:    'csvHtml5',
                        //         text:      '<i class="fa fa-file-o"></i>',
                        //         titleAttr: 'CSV'
                        //     },
                            //PDF FILE
                            // {
                            //     extend:    'pdfHtml5',
                            //     text:      '<i class="fa fa-file-pdf-o"></i>',
                            //     titleAttr: 'PDF',
                            //     orientation: 'landscape',
                            //     pageSize: 'LEGAL',
                            //     image: 'http://al-shahin.lo/img/logo.png',
                            //     width: 150,
                            //     opacity: 0.5,
                            //     messageTop: 'PDF created by Buttons for DataTables.',
                            //     filename: 'Data export',
                            //     defaultStyle: {
                            //        font: 'ArefRuqaa'
                            //     }
                            // },
                            //PRINT Table
                            {
                               extend: 'print',
                               text: '<i class="fa fa-print"></i>',
                                exportOptions: {
                                    columns: ':visible'
                                },
                                customize: function ( win ) {
                                    $(win.document.body)
                                        .css( 'font-size', '10pt' )
                                }
                            },
                            //JSON Collection
                            {
                                text: '<i class="fa fa-file-code-o"></i>',
                                titleAttr: 'JSON Collection',
                                action: function ( e, dt, button, config ) {
                                    var data = dt.buttons.exportData();

                                    $.fn.dataTable.fileSave(
                                        new Blob( [ JSON.stringify( data ) ] ),
                                        'Export.json'
                                    );
                                }
                            },
                            //HIDE Colmuns
                            {
                                extend:    'colvis',
                                colvis: 'Change columns',
                                columnText: function ( dt, idx, title ) {
                                return (idx+1)+': '+title;
                                },
                                text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                                titleAttr: 'Column visibility'
                            },

                ],
            stateSave: true,
            lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]]
        });
        $('div#sys_user_notifications div.sl-item a').click(function (e) {
            e.preventDefault();
            var lnk     = $(this);
            var lnkUrl  = $(this).attr('href');
            var title   = $(this).find('span:first').text();
            var body    = $(this).find('p:first').text();
            var csrf    = $('meta[name="csrf-token"]').attr('content');
            var count   = parseInt($('span#sys_user_notifications_count').text());

            $.ajax({
                url : lnkUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    _token      : csrf
                },
                success: function(result){
                    if(result.isRead){
                        showWarning(title,body);
                        $(lnk).parent().remove();
                        if(!isNaN(count)){
                            if(count > 1){
                                $('span#sys_user_notifications_count').text(--count);
                            }else{
                                $('span#sys_user_notifications_count').hide();
                            }
                        }
                    }
                },
                error:function(reqObject,errStatus,errThrown){
                    showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                }
            });
        });
        $('body').on('click','a.lnk_read_all_sys_notifications',function (e) {
            e.preventDefault();
            var lnk     = $(this);
            var lnkUrl  = $(this).attr('href');
            var csrf    = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url : lnkUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    _token      : csrf
                },
                success: function(result){
                    if(result.isRead){
                        $('div.sl-item').remove();
                        $('span#sys_user_notifications_count').text(0);
                        $('span#sys_user_notifications_count').hide();
                        if($('div.div_read_all_notifications').length){
                            location.reload(true);
                        }
                    }
                },
                error:function(reqObject,errStatus,errThrown){
                    showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                }
            });
        });
        $('select.optional').select2({
            placeholder: "",
            allowClear: true
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        $(document).ajaxError(function myErrorHandler(event, xhr, ajaxOptions, thrownError) {
            let msg = null;
            if (typeof xhr.responseJSON !== "undefined") {
                if (typeof xhr.responseJSON.message !== "undefined")
                    msg =  xhr.responseJSON.message;
                else if (typeof xhr.responseJSON.errors)
                    msg =  xhr.responseJSON.errors[0];
            }
            handleAjaxErrors(xhr.status,msg);
        });

        $.fn.dataTable.ext.errMode = function (settings, tn, msg) {
            if (settings && settings.jqXHR) {
                handleAjaxErrors(settings.jqXHR.status,msg);
            }
        };
    });

    function handleAjaxErrors(code, msg=null){
        switch (code){
            case 401:
                swal({
                    title: "OOPS",
                    text: 'it looks like you already signed out, please login again',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "Login",
                    confirmButtonColor: "green",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        window.location.reload();
                    }else{
                        return false;
                    }
                });
                break;
            case 403:
                showError('Unauthorized action', 'Sorry, you do not have permission to view this data');
                break;
            case 503:
                showError('Service Unavailable', 'System is under maintenance, kindly try again later');
                break;
            case 419:
                swal({
                    title: "OOPS",
                    text: 'it looks like your page already expired, kindly reload the page?',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "reload page",
                    confirmButtonColor: "green",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        window.location.reload();
                    }else{
                        return false;
                    }
                });
                break;
            default:
                if(msg)
                    showError('Error', msg);
                else
                    showError('Unexpected error', 'Unexpected error occurred, kindly contact system admin');
                console.log(msg)
        }
    }
</script>

<!-- add additional Custom JS Code -->
@yield('addCustomScripts')
