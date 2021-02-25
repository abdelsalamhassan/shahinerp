<script>

    // This Script Used to Caculate Item Vat & Discount

            if($('#s_taxed').is(':checked'))
            {
                $('.s_tax').removeClass('hide');
                sCalculateVat();
            }

            if($('#s_discounted').is(':checked'))
            {
                $('.s_discount').removeClass('hide');
                // $('#s_discount').val(0);
            }


            $('#s_discounted').change(function(){
                if($('#s_discounted').is(':checked'))
                {
                    $('.s_discount').removeClass('hide');
                    var sTotalPrice = $('#s_total_price').val();
                    $('#s_total_with_discount').val(sTotalPrice);

                }
                else{
                    $('.s_discount').addClass('hide');
                    $('#s_discount').val(0);
                }
            });

            $('#s_taxed').change(function(){
                if($('#s_taxed').is(':checked'))
                {
                    $('.s_tax').removeClass('hide');
                }
                else{
                    $('.s_tax').addClass('hide');
                    $('#s_tax').val('');
                    $(".select2-selection__choice").remove();

                }
            });

            // End Of Initialize Section


            // Start Caculate Discount
            function sCalculate(){
                 //BEGIN Operation Calculation on Item
                 if($('#s_discounted').is(':checked'))
                    {
                        sCalculateDiscount();
                    }
                    if($('#s_taxed').is(':checked'))
                    {
                        sCalculateVat();
                    }
                    //END Operation Calculation on Item
            }

            // End Caculate Discount

            // Start Caculate Vat
            function sCalculateVat(){

                //Calculation DOM Variables
                var s_taxes  = $('#s_tax option:selected');
                var sQuantity      = Number($('#s_unit_quantity').val());

                //SUM OF Total s_taxes Fixed && Percentage MultiSelect
                var s_vatFixed = 0 ;
                var s_vatPercentage = 0 ;
                $.each(s_taxes,function(key,value){

                    if($(this).attr('type') == "Percentage"){
                        s_vatPercentage += Number($(this).attr('tax'));
                    }else if ($(this).attr('type') == "Fixed"){
                        s_vatFixed += Number($(this).attr('tax'));
                    }
                });




                    if ($('#s_discounted').is(':checked')) {
                        //Caculate Vat To Item After Discount
                        var s_totalWithDiscount = Number($('#s_total_with_discount').val());
                    }
                    else {
                        // discount in this case on all items on Total price of invoice
                        var s_totalWithDiscount = Number($('#s_total_price').val());
                    }


                //Calculate Amount Of Percentage Vat
                var s_vatPercentageAmount =    s_totalWithDiscount*s_vatPercentage/100 ;

                //Caculate Cost Of All Vat
                var s_vatTotalAmount = s_vatPercentageAmount + s_vatFixed ;
                $('#s_vat_price').val(s_vatTotalAmount);
                //Caculate Percentage Of All Vat
                var s_vatTotalPercentage = s_vatTotalAmount/s_totalWithDiscount*100 ;

                //Caculate Total Price With Vat
                var s_totalWithVat = s_vatTotalAmount + s_totalWithDiscount ;

                $('#s_vat_total_price').val(s_totalWithVat);

                //Primary Unit Price After s_taxes Calculation.
                var s_UnitWithVat = s_totalWithVat / sQuantity ;
                $('#s_price_with_vat').val(s_UnitWithVat);


            }
            // End Caculate Vat

            // Start Caculate Discount
            function sCalculateDiscount(){
                var sTotalPrice =Number($('#s_total_price').val());
                var s_discount = Number($('#s_discount').val());
                var s_priceWithDiscount = sTotalPrice - s_discount;
                if(sTotalPrice < s_discount){
                    $('#s_total_with_discount').val(0);

                }else{
                    $('#s_total_with_discount').val(s_priceWithDiscount);
                }
            }

            // End Caculate Discount


            // Start Changing of Vat
            $('#s_tax').change(function(){
                sCalculateVat();

            });
            // End Changing of Vat

                // Start Changing of Discount
                $('#s_discount').change(function(){
                    sCalculateDiscount();
                    if($('#s_taxed').is(':checked'))
                    {
                        sCalculateVat();
                    }

                });
                // End Changing of Discount

    $('#s_discounted').change(function () {
        sCalculateDiscount();
        if ($('#s_taxed').is(':checked')) {
            sCalculateVat();
        }
    });

           // --------------------------------         Services           -------------------------------//

            $('#s_unit_quantity,#s_unit_quantity_price').change(function(){
                var s_quantity   = parseFloat($('#s_unit_quantity').val());
                var s_price      = parseFloat($('#s_unit_quantity_price').val());

                if(isNaN(s_quantity)|| isNaN(s_price)|| s_quantity <= 0 || s_price <= 0){
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                }
                else{
                    var sQuantity   = parseFloat($('#s_unit_quantity').val());
                    var sPrice      = parseFloat($('#s_unit_quantity_price').val());
                    var sTotalPrice      = sPrice * sQuantity;
                    $('#s_total_price').val(sTotalPrice);
                    $('#s_total_with_discount').val(sTotalPrice);

                    sCalculate();

                }
            });



</script>
