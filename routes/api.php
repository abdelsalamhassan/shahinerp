<?php

use Illuminate\Http\Request;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// DecryptPluralSightVideos /F "C:\Users\alisamy\AppData\Local\Pluralsight\courses" /DB "C:\Users\alisamy\AppData\Local\Pluralsight\pluralsight.db" /TRANS  /OUT "C:\Course"
// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });
use Modules\KitchenInventory\Entities\KitchenEntry;
use Modules\KitchenInventory\Entities\KitchenInvoice;
use Modules\KitchenInventory\Entities\KitchenSupplier;

Route::get('test', function () {
    //============================================================+
    // File name   : example_001.php
    // Begin       : 2008-03-04
    // Last Update : 2013-05-14
    //
    // Description : Example 001 for TCPDF class
    //               Default Header and Footer
    //
    // Author: Nicola Asuni
    //
    // (c) Copyright:
    //               Nicola Asuni
    //               Tecnick.com LTD
    //               www.tecnick.com
    //               info@tecnick.com
    //============================================================+

    /*
     * Creates an example PDF TEST document using TCPDF.
     *
     * @abstract TCPDF - Example: Default Header and Footer
     *
     * @author Nicola Asuni
     *
     * @since 2008-03-04
     */

    // Include the main TCPDF library (search for installation path).

    // create new PDF document
    // $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // $pdf->SetPrintHeader(false);
    // $pdf->SetPrintFooter(false);
    // $pdf->SetMargins(0, 0);
    // $pdf->AddPage();

    // $supplier = KitchenSupplier::findOrFail(1);

    // $salesMenInvoices = KitchenInvoice::where('supplier_id', 1)
    //                 ->pluck('id');

    // $supplier_items = KitchenEntry::wherein('invoice_id', $salesMenInvoices)
    //             ->with(['kitchenItem', 'kitchenRequest', 'kitchenInvoice.supplier', 'kitchenItem.itemPrimaryUnit', 'kitchenItem.itemSecondaryUnit'])
    //             ->get();

    // $html = \Illuminate\Support\Facades\View::make('kitcheninventory::reports.supplier', compact(['supplier', 'salesMenInvoices', 'supplier_items']));
    // $pdf->writeHTMLCell(0, 50, 0, 5, $html, 1, 0, false, true, '', true); // return view();
    // //    $pdf->writeHTML($html);// return view();
    // //    die();
    // $filename = storage_path().'/forms_pdf/10006/26/4718326/ali.pdf';
    // // ---------------------------------------------------------

    // // Close and output PDF document
    // // This method has several options, check the source code documentation for more information.
    // $pdf->Output($filename, 'I');

    //============================================================+
    // END OF FILE
    //============================================================+

}
);
