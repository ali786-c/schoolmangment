<?php

use Illuminate\Support\Facades\Route;
use Modules\Finance\Http\Controllers\WEB\AbsentFineController;
use Modules\Finance\Http\Controllers\WEB\AmountConfigController;
use Modules\Finance\Http\Controllers\WEB\DateConfigController;
use Modules\Finance\Http\Controllers\WEB\FeeCollectionController;
use Modules\Finance\Http\Controllers\WEB\FeeDateConfigController;
use Modules\Finance\Http\Controllers\WEB\FeeHeadController;
use Modules\Finance\Http\Controllers\WEB\FeeInvoiceController;
use Modules\Finance\Http\Controllers\WEB\FeeManagementReportController;
use Modules\Finance\Http\Controllers\WEB\FeeReportController;
use Modules\Finance\Http\Controllers\WEB\FeesController;
use Modules\Finance\Http\Controllers\WEB\EasyFeeSetupController;
use Modules\Finance\Http\Controllers\WEB\FeeSetupController;
use Modules\Finance\Http\Controllers\WEB\FeesMappingController;
use Modules\Finance\Http\Controllers\WEB\FeeSubHeadController;
use Modules\Finance\Http\Controllers\WEB\QuickCollectionController;
use Modules\Finance\Http\Controllers\WEB\WaiverConfigController;
use Modules\Finance\Http\Controllers\WEB\WaiversController;

// Fees Management
Route::group(['middleware' => ['auth']], function () {
    /*
    |--------------------------------------------------------------------------
    | New fee system (fee redesign)
    |--------------------------------------------------------------------------
    |
    | Four screens: setup, invoices, collection, reports. The old routes below
    | are kept exactly as they were so nothing breaks and old receipts stay
    | reachable by URL; only the menu entries are hidden (see
    | docs/FEE_REDESIGN_HIDDEN.md).
    |
    */
    Route::get('fee-setup', [FeeSetupController::class, 'index'])->name('fee-setup.index');
    Route::post('fee-setup/item', [FeeSetupController::class, 'storeItem'])->name('fee-setup.item.store');
    Route::post('fee-setup/item/{id}', [FeeSetupController::class, 'updateItem'])->name('fee-setup.item.update');
    Route::delete('fee-setup/item/{id}', [FeeSetupController::class, 'destroyItem'])->name('fee-setup.item.destroy');
    Route::post('fee-setup/plan', [FeeSetupController::class, 'storePlan'])->name('fee-setup.plan.store');
    Route::delete('fee-setup/plan/{id}', [FeeSetupController::class, 'destroyPlan'])->name('fee-setup.plan.destroy');
    Route::get('fee-setup/plan/{id}/items', [FeeSetupController::class, 'planItems'])->name('fee-setup.plan-items');
    Route::post('fee-setup/plan/{id}/items', [FeeSetupController::class, 'savePlanItems'])->name('fee-setup.plan-items.save');
    Route::post('fee-setup/waiver', [FeeSetupController::class, 'storeWaiver'])->name('fee-setup.waiver.store');
    Route::delete('fee-setup/waiver/{id}', [FeeSetupController::class, 'destroyWaiver'])->name('fee-setup.waiver.destroy');

    Route::get('fee-invoices', [FeeInvoiceController::class, 'index'])->name('fee-invoices.index');
    Route::post('fee-invoices/generate', [FeeInvoiceController::class, 'generate'])->name('fee-invoices.generate');
    Route::get('fee-invoices/create', [FeeInvoiceController::class, 'create'])->name('fee-invoices.create');
    Route::post('fee-invoices', [FeeInvoiceController::class, 'store'])->name('fee-invoices.store');
    Route::get('fee-invoices/{id}', [FeeInvoiceController::class, 'show'])->name('fee-invoices.show');
    Route::get('fee-invoices/{id}/edit', [FeeInvoiceController::class, 'edit'])->name('fee-invoices.edit');
    Route::post('fee-invoices/{id}/update', [FeeInvoiceController::class, 'update'])->name('fee-invoices.update');
    Route::post('fee-invoices/{id}/mark-unpaid', [FeeInvoiceController::class, 'markUnpaid'])->name('fee-invoices.mark-unpaid');
    Route::post('fee-invoices/{id}/mark-paid', [FeeInvoiceController::class, 'markPaid'])->name('fee-invoices.mark-paid');
    Route::get('fee-invoices/{id}/print', [FeeInvoiceController::class, 'print'])->name('fee-invoices.print');
    Route::post('fee-invoices/{id}/cancel', [FeeInvoiceController::class, 'cancel'])->name('fee-invoices.cancel');

    Route::get('fee-collect', [FeeCollectionController::class, 'index'])->name('fee-collect.index');
    Route::get('fee-collect/student/{studentId}', [FeeCollectionController::class, 'student'])->name('fee-collect.student');
    Route::post('fee-collect', [FeeCollectionController::class, 'store'])->name('fee-collect.store');
    Route::get('fee-collect/receipt/{paymentId}', [FeeCollectionController::class, 'receipt'])->name('fee-collect.receipt');

    Route::get('fee-reports', [FeeReportController::class, 'index'])->name('fee-reports.index');

    /*
    |--------------------------------------------------------------------------
    | Legacy fee screens (hidden from the menu, routes unchanged)
    |--------------------------------------------------------------------------
    */
    Route::resource('fee-head', FeeHeadController::class);
    Route::post('fee-head-serial-update', [FeeHeadController::class, 'serialUpdate'])->name('fee-head-serial.update');
    Route::get('fee-head-delete/{id}', [FeeHeadController::class, 'feeHeadDelete'])->name('fee-head.delete');
    Route::resource('fee-sub-head', FeeSubHeadController::class);
    Route::post('fee-sub-head-serial-update', [FeeSubHeadController::class, 'serialFeeSubHeadUpdate'])->name('fee-sub-head-serial.update');
    Route::get('fee-sub-head-delete/{id}', [FeeSubHeadController::class, 'feeSubHeadDelete'])->name('fee-sub-head.delete');
    Route::resource('fees-mapping', FeesMappingController::class);
    Route::resource('amount-config', AmountConfigController::class);
    Route::resource('fees', FeesController::class);
    Route::resource('date-config', DateConfigController::class);
    Route::resource('fee-date-config', FeeDateConfigController::class);
    Route::resource('absent-fines', AbsentFineController::class);

    Route::resource('waiver-config', WaiverConfigController::class);
    Route::get('attendance-waiver', [WaiverConfigController::class, 'attendanceWaiver'])->name('attendance-waiver.index');
    Route::post('attendance-waiver', [WaiverConfigController::class, 'attendanceWaiverStore'])->name('attendance-waiver.store');
    Route::resource('quick-collection', QuickCollectionController::class);
    Route::get('quick-collection-student', [QuickCollectionController::class, 'search'])->name('quick-collection-student');
    Route::get('get-attendance-fine-amount/{student_id}', [QuickCollectionController::class, 'getAttendanceFineAmount'])->name('get-attendance-fine-amount');
    Route::get('get-quiz-fine-amount/{student_id}', [QuickCollectionController::class, 'getQuizFineAmount'])->name('get-quiz-fine-amount');
    Route::get('get-lab-fine-amount/{student_id}', [QuickCollectionController::class, 'getLabFineAmount'])->name('get-lab-fine-amount');
    Route::get('get-tc-amount', [QuickCollectionController::class, 'getTcAmount'])->name('get-tc-amount');
    Route::post('student-collection/sub-head-wise-calculation', [QuickCollectionController::class, 'getCollectionAmounts'])->name('student-collection.sub-head-wise-calculation');
    Route::get('student-collection/invoice/{id}', [QuickCollectionController::class, 'invoice'])->name('student-collection.invoice');
    Route::post('waiver-serial-update', [WaiversController::class, 'serialWaiverUpdate'])->name('waiver-serial.update');
    Route::get('waiver-delete/{id}', [WaiversController::class, 'waiverDelete'])->name('waivers.delete');
    Route::resource('waivers', WaiversController::class);
    Route::match(['get', 'post'], 'unpaid-info', [FeeManagementReportController::class, 'getUnpaidFeeInfo'])->name('unpaid-info');

    // Paid Info and Report
    Route::get('payment-fee-info', [FeeManagementReportController::class, 'getPaymentInfo'])->name('payment-fee-info');
    Route::get('payment-fee-info-print', [FeeManagementReportController::class, 'printPaymentInfo'])->name('payment-fee-info-print');
    Route::get('payment-fee-info-pdf', [FeeManagementReportController::class, 'downloadPaymentInfoPdf'])->name('payment-fee-info-pdf');
});
