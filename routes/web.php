<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Testing gpush
Route::get('/', function () {
    return view('index');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/contact', function () {
    return view('contact');
});
Route::get("/docters", function () {
    return view('docter');
});
Route::get('/app', function () {
    return view('layouts.app');
});
Route::view('/services', 'services');

//Check Authentication 
Route::middleware(['auth', 'checksuperadmin'])->group(function () {

    // Admin Routes
    Route::prefix('/admin')->middleware('can:isadmin')->group(function () {
        Route::get('/dashboard', App\Http\Livewire\Admins\Dashboard::class)->name('admin_dashboard');
        Route::get('settings', App\Http\Livewire\Admins\Settings::class)->name('admin_settings');
        Route::get('nurses', App\Http\Livewire\Admins\Nurses::class)->name('nurses');
        // Route::get('/docters', App\Http\Livewire\Admins\Docter::class)->name('admin_docters');
        Route::get('/operationsreport', App\Http\Livewire\Admins\Operationreport::class)->name('admin_operations_report');
        Route::get('/patients', App\Http\Livewire\Admins\Patients::class)->name('admin_patients');
        Route::get('/birthsreport', App\Http\Livewire\Admins\Birthreport::class)->name('admin_birth_report');
        Route::get('/patientBills', App\Http\Livewire\Admins\Bills::class)->name('patient_bills');
        Route::get('/rooms', App\Http\Livewire\Admins\Rooms::class)->name('Rooms');
        Route::get('/beds', App\Http\Livewire\Admins\Beds::class)->name('patients_beds');
        Route::get('/medicinesStore', App\Http\Livewire\Admins\Medicinestore::class)->name('medicinesStore');
        Route::get('/departments', App\Http\Livewire\Admins\Departments::class)->name('departments');
        Route::get('/employees', App\Http\Livewire\Admins\Employees::class)->name('employees');
        Route::get('/appointment', App\Http\Livewire\Admins\Appiontment::class)->name('appointment');
        Route::get('/blocks', App\Http\Livewire\Admins\Blocks::class)->name('blocks');
        Route::get('/hods', App\Http\Livewire\Admins\Hods::class)->name('hods');
        Route::get('/requestedappointments', App\Http\Livewire\Admins\RequestedAppointments::class)->name('requestedAppointment');
        Route::get('/subscribers', App\Http\Livewire\Admins\Subscibers::class)->name('subscibers');
        Route::get('/contactedus', App\Http\Livewire\Admins\Contactedus::class)->name('contactedus');
        Route::get('/app', App\Http\Livewire\Admins\Doctorappointment::class)->name('app');
        Route::get('/employeinfo', App\Http\Livewire\Admins\Employesmanager::class)->name('employeinfo');
        Route::get('/changepassword', App\Http\Livewire\Changepassword::class)->name('changepassword');
        Route::get('/attendence', App\Http\Livewire\Employeattendence::class)->name('attendence');
        Route::get('/staffattendance', App\Http\Livewire\Staffattendance::class)->name('staffattendance');
        Route::get('/doctoravailable', App\Http\Livewire\Admins\Doctoravailable::class)->name('doctoravailable');
        Route::get('/appointmentreport', App\Http\Livewire\Admins\Appointmentreport::class)->name('appointmentreport');
        Route::get('/incomes', App\Http\Livewire\Admins\Incomes::class)->name('incomes');
        Route::get('/expenses', App\Http\Livewire\Admins\Expenses::class)->name('expenses');
        Route::get('/incomereport', App\Http\Livewire\Admins\Incomereport::class)->name('incomereport');
        Route::get('/expensereport', App\Http\Livewire\Admins\Expensereport::class)->name('expensereport');
        Route::get('/incometypes', App\Http\Livewire\Admins\Incometypes::class)->name('incometypes');
        Route::get('/expensestype', App\Http\Livewire\Admins\Expensestype::class)->name('expensestype');
        Route::get('/possystem', App\Http\Livewire\Admins\Possystem::class)->name('possystem');
        Route::get('/pathologist', App\Http\Livewire\Admins\Pathologist::class)->name('pathologist');
        Route::get('/radiologist', App\Http\Livewire\Admins\Radiologist::class)->name('radiologist');
        Route::get('/radiologistreport', App\Http\Livewire\Admins\Radiologistreport::class)->name('radiologistreport');
        Route::get('/pathologistreport', App\Http\Livewire\Admins\Pathologistreport::class)->name('pathologistreport');
        Route::get('/Addpatient', App\Http\Livewire\Admins\Addpatient::class)->name('Addpatient');
        Route::get('/userreport', App\Http\Livewire\Admins\Userreport::class)->name('userreport');
        Route::get('/campbanners', App\Http\Livewire\Admins\Campbanners::class)->name('campbanners');
        Route::get('/charges', App\Http\Livewire\Admins\Charges::class)->name('charges');
        Route::get('/payment', App\Http\Livewire\Admins\Payment::class)->name('payment');
        Route::get('/reporttest', App\Http\Livewire\Reporttest::class)->name('reporttest');
        Route::get('/banners', App\Http\Livewire\Banners::class)->name('banners');
        Route::get('/createusercromemployee', App\Http\Livewire\CreateUserFromEmployee::class)->name('reporcreateusercromemployeettest');
    });


    // Accountant Routes
    Route::prefix('/accountant')->middleware('can:isaccountant')->group(function () {
        Route::get('/dashboard', App\Http\Livewire\Admins\Dashboard::class)->name('accountant_dashboard');
        Route::get('/patientBills', App\Http\Livewire\Admins\Bills::class)->name('accountant_bills');
        Route::get('/changepassword', App\Http\Livewire\Changepassword::class)->name('changepassword_accountant');
    });

    
    //Receptionist Routes
    Route::prefix('/receptionist')->middleware('can:isreceptionist')->group(function () {
        Route::get('/dashboard', App\Http\Livewire\Admins\Dashboard::class)->name('receptionist_dashboard');
        Route::get('/requestedappointments', App\Http\Livewire\Admins\RequestedAppointments::class)->name('receptionist_requestedAppointment');
        Route::get('/employees', App\Http\Livewire\Admins\Employees::class)->name('receptionist_employees');
        Route::get('/changepassword', App\Http\Livewire\Changepassword::class)->name('changepassword_receptionist');
    });


    //Doctor Routes
    Route::prefix('/doctor')->middleware('can:isdoctor')->group(function () {
        Route::get('/dashboard', App\Http\Livewire\Admins\Dashboard::class)->name('doctor_dashboard');
        Route::get('/contactedus', App\Http\Livewire\Admins\Contactedus::class)->name('doctor_contactedus');
        Route::get('/patients', App\Http\Livewire\Admins\Patients::class)->name('doctor_patients');
        Route::get('/changepassword', App\Http\Livewire\Changepassword::class)->name('changepassword_doctor');
    });


    //Pharmacist Routes
    Route::prefix('/pharmacist')->middleware('can:ispharmacist')->group(function () {
        Route::get('/dashboard', App\Http\Livewire\Admins\Dashboard::class)->name('pharmacist_dashboard');
        Route::get('/medicinesStore', App\Http\Livewire\Admins\Medicinestore::class)->name('pharmacist_medicinesStore');
        Route::get('/changepassword', App\Http\Livewire\Changepassword::class)->name('changepassword_pharmacist');
    });


    //Pathologist routes
    Route::prefix('/pathologist')->middleware('can:ispathologist')->group(function () {
        Route::get('/dashboard', App\Http\Livewire\Admins\Dashboard::class)->name('pathologist_dashboard');
        Route::get('/birthsreport', App\Http\Livewire\Admins\Birthreport::class)->name('pathologist_birth_report');
        Route::get('/operationsreport', App\Http\Livewire\Admins\Operationreport::class)->name('pathologist_operations_report');
        Route::get('/changepassword', App\Http\Livewire\Changepassword::class)->name('changepassword_pathologist');
    });


    //Radiologist Routes
    Route::prefix('/radiologist')->middleware('can:isradiologist')->group(function () {
        Route::get('/dashboard', App\Http\Livewire\Admins\Dashboard::class)->name('radiologist_dashboard');
        Route::get('/birthsreport', App\Http\Livewire\Admins\Birthreport::class)->name('radiologist_birth_report');
        Route::get('/operationsreport', App\Http\Livewire\Admins\Operationreport::class)->name('radiologist_operations_report');
        Route::get('/changepassword', App\Http\Livewire\Changepassword::class)->name('changepassword_radiologist');
    });


    //Patient Routes
    Route::prefix('/patient')->middleware('can:ispatient')->group(function () {
        Route::get('/dashboard', App\Http\Livewire\Admins\Dashboard::class)->name('patient_dashboard');
        Route::get('/requestedappointments', App\Http\Livewire\Admins\RequestedAppointments::class)->name('patient_requestedAppointment');
        Route::get('/changepassword', App\Http\Livewire\Changepassword::class)->name('changepassword_patient');
    });

});






Auth::routes();
// Route::get('/admin',[AdminController::class,'index'])->name("admins");
// Route::post('/admin/login',[AdminController::class,'authenticate_admin'])->name("admin_login");
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
