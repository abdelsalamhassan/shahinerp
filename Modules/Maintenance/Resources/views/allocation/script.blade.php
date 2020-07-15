<script>
    $(document).ready(function () {

            $('body').on('click','button.btn_deallocate',function () {
                var allocation_id = parseInt($(this).parent().find('input.allocation_id').val());
                var qty = parseFloat($(this).parent().find('input.deallocate_qty').val());
                if (isNaN(allocation_id) || isNaN(qty) || allocation_id < 1 || qty < 1) {
                    showError('خطا', 'خطا فى بيانات أو كمية الصنف ')
                } else {
                    $('#deallocation').empty();
                    $('#deallocation').append(
                        '<form action="{{url('/maintenance')}}/deallocate/'+allocation_id+'" method="post" enctype="multipart/form-data">'+
                            '@csrf'+
                            '<div class="row">'+
                                '<div class="form-group col-md-6">'+
                                    '<label class="control-label mb-10 text-left">الكمية المطلوبة</label>'+
                                    '<input name="quantity" id="quantity" type="number" min="0.01" step="0.01" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif">'+
                                '</div>'+
                            '</div>'+
                            '<div class="form-group pt-30 col-md-2">'+
                                '<button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>'+
                            '</div>'+
                        '</form>'
                        );
                    $('input#quantity').attr('max', qty).val(qty);
                    $('div#modal_issue_free_qty').modal();
                }
            });
       
            $('body').on('click','button.IssueDeleteBtn',function () {
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                },  
                function(isConfirmed){
                     if(isConfirmed){
                        clickedButton.closest('form').submit();
                     }else{
                        return false;
                     }
                });
            }); 
        });

</script>
