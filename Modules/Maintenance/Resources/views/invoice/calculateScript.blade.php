<script>
// This Script Used to Caculate Item Vat & Discount 

            if($('#taxed').is(':checked'))
            {
                $('.tax').removeClass('hide');
                calculateVat();
            }

            

            if($('#discounted').is(':checked'))
            {
                $('.discount').removeClass('hide');
            }

            $('#discounted').change(function(){    
                if($('#discounted').is(':checked'))
                {
                    $('.discount').removeClass('hide');
                    var totalPrice = $('#total_price').val();
                    $('#total_with_discount').val(totalPrice);
                
                }
                else{
                    $('.discount').addClass('hide');
                    $('#discount').val(0);
                }
            });
            

           

            $('#taxed').change(function(){
                if($('#taxed').is(':checked'))
                {
                    $('.tax').removeClass('hide');
                }
                else{
                    $('.tax').addClass('hide');
                    $('#tax').val('');
                    $(".select2-selection__choice").remove();
                    
                }
            });

            // End Of Initialize Section


            // Start Caculate Discount
            function calculate(){
                 //BEGIN Operation Calculation on Item
                 if($('#discounted').is(':checked'))
                    {
                        calculateDiscount();
                    }
                    if($('#taxed').is(':checked'))
                    {
                        calculateVat();
                    }
                    //END Operation Calculation on Item
            }

            // End Caculate Discount

            // Start Caculate Vat
            function calculateVat(){
                
                //Calculation DOM Variables
                var taxes  = $('#tax option:selected');
                var primaryQuantity      = Number($('#primary_unit_quantity').val());
                var secondaryQuantity   = Number($('#secondary_unit_quantity').val());

                //SUM OF Total Taxes Fixed && Percentage MultiSelect
                var vatFixed = 0 ; 
                var vatPercentage = 0 ;
                $.each(taxes,function(key,value){
                 
                    if($(this).attr('type') == "Percentage"){
                        vatPercentage += Number($(this).attr('tax'));
                    }else if ($(this).attr('type') == "Fixed"){
                        vatFixed += Number($(this).attr('tax'));
                    }
                });
               

                if($('#discounted').is(':checked'))
                {
                    //Caculate Vat To Item After Discount 
                    var totalWithDiscount =  Number($('#total_with_discount').val());
                }
                else
                {
                     // discount in this case on all items on Total price of invoice
                     var totalWithDiscount =  Number($('#total_price').val());
                }
                    

                //Caculate Amont Of Percentage Vat
                var vatPercentageAmount =    totalWithDiscount*vatPercentage/100 ; 
                
                //Caculate Cost Of All Vat
                var vatTotalAmount = vatPercentageAmount + vatFixed ; 
                $('#vat_price').val(vatTotalAmount);
                //Caculate Percentage Of All Vat
                var vatTotalPercentage = vatTotalAmount/totalWithDiscount*100 ; 
               
                //Caculate Total Price With Vat 
                var totalWithVat = vatTotalAmount + totalWithDiscount ; 

                $('#vat_total_price').val(totalWithVat);

                //Primary Unit Price After Taxes Calculation.
                var PrimayUnitWithVat = totalWithVat / primaryQuantity ; 
                $('#primary_price_with_vat').val(PrimayUnitWithVat);

                //Secondary Unit Price After Taxes Calculation. 
                var secondaryUnitWithVat = totalWithVat / secondaryQuantity ; 
                $('#secondary_price_with_vat').val(secondaryUnitWithVat);


            }
            // End Caculate Vat

            // Start Caculate Discount
            function calculateDiscount(){
                var totalPrice =Number($('#total_price').val());
                var discount = Number($('#discount').val());
                var priceWithDiscount = totalPrice-discount;
                if(totalPrice < discount){
                    $('#total_with_discount').val(0);

                }else{
                    $('#total_with_discount').val(priceWithDiscount);
                }
            }

            // End Caculate Discount


            // Start Changing of Vat
            $('#tax').change(function(){    
                
                calculateVat();

            });
            // End Changing of Vat

                // Start Changing of Discount
                $('#discount').change(function(){    
                
                    calculateDiscount();
                    if($('#taxed').is(':checked'))
                    {
                        calculateVat();
                    }

                });
                // End Changing of Discount


           // --------------------------------         Items           -------------------------------//
            $('#primary_unit_quantity,#primary_unit_price,#unit_quantity_coefficient').change(function(){
                var pquantity   = parseFloat($('#primary_unit_quantity').val());
                var coefficient = parseFloat($('#unit_quantity_coefficient').val());
                var pprice      = parseFloat($('#primary_unit_price').val());
                if(isNaN(pquantity)|| isNaN(coefficient)|| isNaN(pprice)|| pquantity <= 0 || coefficient <= 0  || pprice <= 0){
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                }else{
                    var squantity   = parseFloat(pquantity * coefficient);
                    var sprice      = parseFloat(pquantity * pprice / squantity);
                    var tprice      = pprice * pquantity;
                    $('#secondary_unit_quantity').val(squantity);
                    $('#secondary_unit_price').val(sprice);
                    $('#total_price').val(tprice);
                    $('#total_with_discount').val(tprice);

                    calculate()

                  
                }
            });

            $('#secondary_unit_quantity,#secondary_unit_price').change(function(){
               
                var coefficient = parseFloat($('#unit_quantity_coefficient').val());
                var squantity   = parseFloat($('#secondary_unit_quantity').val());
                var sprice      = parseFloat($('#secondary_unit_price').val());
                if(isNaN(squantity)||isNaN(coefficient)||isNaN(sprice) || squantity <= 0 || coefficient <= 0 || sprice <= 0){
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                }else{
                    var pquantity   = parseFloat(squantity / coefficient);
                    var pprice      = parseFloat(sprice * coefficient);
                    var tprice      = squantity * sprice;
                    $('#primary_unit_quantity').val(pquantity);
                    $('#primary_unit_price').val(pprice);
                    $('#total_price').val(tprice);
                    $('#total_with_discount').val(tprice);

                    calculate()
                }
            });


           // --------------------------------         Services          -------------------------------//
            $('#primary_unit_quantity2,#primary_unit_price2,#unit_quantity_coefficient2').change(function(){
                var pquantity   = parseFloat($('#primary_unit_quantity2').val());
                var coefficient = parseFloat($('#unit_quantity_coefficient2').val());
                var pprice      = parseFloat($('#primary_unit_price2').val());
                if(isNaN(pquantity)|| isNaN(coefficient)|| isNaN(pprice)|| pquantity <= 0 || coefficient <= 0  || pprice <= 0){
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                }else{
                    var squantity   = parseFloat(pquantity * coefficient);
                    var sprice      = parseFloat(pquantity * pprice / squantity);
                    var tprice      = pprice * pquantity;
                    $('#secondary_unit_quantity2').val(squantity);
                    $('#secondary_unit_price2').val(sprice);
                    $('#total_price2').val(tprice);
                    $('#total_with_discount2').val(tprice);

                    calculate()


                }
            });

            $('#secondary_unit_quantity2,#secondary_unit_price2').change(function(){

                var coefficient = parseFloat($('#unit_quantity_coefficient2').val());
                var squantity   = parseFloat($('#secondary_unit_quantity2').val());
                var sprice      = parseFloat($('#secondary_unit_price2').val());
                if(isNaN(squantity)||isNaN(coefficient)||isNaN(sprice) || squantity <= 0 || coefficient <= 0 || sprice <= 0){
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                }else{
                    var pquantity   = parseFloat(squantity / coefficient);
                    var pprice      = parseFloat(sprice * coefficient);
                    var tprice      = squantity * sprice;
                    $('#primary_unit_quantity2').val(pquantity);
                    $('#primary_unit_price2').val(pprice);
                    $('#total_price2').val(tprice);
                    $('#total_with_discount2').val(tprice);

                    calculate()
                }
            });
         

</script>
