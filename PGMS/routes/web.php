<?php


use Illuminate\Support\Facades\Route;
//Controllers
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;  
use App\Http\Controllers\AdminRoomController;
use App\Http\Controllers\AdminMemberController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminRoomAllocationController;
use App\Http\Controllers\AdminStaffController;
use App\Http\Controllers\AdminWorkAllocationController;
use App\Http\Controllers\AdminComplainController;
use App\Http\Controllers\AdminNoticeController;
use App\Http\Controllers\AdminAmenityController;
use App\Http\Controllers\AdminReportController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/admin/login', function () {
    return view('admin.login');
})->middleware('adminguest');
// if post then execute the login function
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('adminguest');


Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
     ->middleware('adminauth');

//room data with filter logic
Route::get('/admin/rooms', [AdminRoomController::class, 'index'])
     ->middleware('adminauth');

// show add room form
Route::get('/admin/rooms/create', [AdminRoomController::class, 'create'])
     ->middleware('adminauth');

// save room
Route::post('/admin/rooms', [AdminRoomController::class, 'store'])
     ->middleware('adminauth');
   
//edit room
Route::get('/admin/rooms/{id}/edit', [AdminRoomController::class, 'edit'])
    ->middleware('adminauth');

//update room
Route::match(['POST','PUT'],'/admin/rooms/{id}/update',[AdminRoomController::class, 'update'])
    ->middleware('adminauth');

//Member page
Route::get('/admin/members', [AdminMemberController::class, 'index'])
    ->middleware('adminauth');

//create member
Route::get('/admin/members/create', [AdminMemberController::class, 'create'])
    ->middleware('adminauth');

//add member
Route::post('/admin/members', [AdminMemberController::class, 'store'])
    ->middleware('adminauth');

//edit room
Route::get('/admin/members/{id}/edit', [AdminMemberController::class, 'edit'])
    ->middleware('adminauth');

//update
Route::match(['POST','PUT'],'/admin/members/{id}/update',[AdminMemberController::class, 'update'])
    ->middleware('adminauth');

//see Member details
Route::get('/admin/members/{id}', [AdminMemberController::class, 'show'])
    ->middleware('adminauth');

// if get then execute the logout function
Route::get('/admin/logout', [AdminAuthController::class, 'logout']);

//Allocations
Route::get('/admin/allocations', [AdminRoomAllocationController::class, 'index'])
    ->middleware('adminauth');

//make allocation
Route::get('/admin/allocations/create', [AdminRoomAllocationController::class, 'create'])
    ->middleware('adminauth');

//save allocation
Route::post('/admin/allocations', [AdminRoomAllocationController::class, 'store'])
    ->middleware('adminauth');

//release allocation
Route::post('/admin/allocations/{id}/release', [AdminRoomAllocationController::class, 'release'])
    ->middleware('adminauth');

//member allocation history
Route::get('/admin/members/{id}/history', [AdminMemberController::class, 'history'])
    ->middleware('adminauth');

//payment Index
Route::prefix('admin')->middleware('adminauth')->group(function () {
    Route::resource('payments', AdminPaymentController::class);
});

//create Payment page
Route::get('admin/payments/create', [AdminPaymentController::class,'create'])
    ->middleware('adminauth');

//Save create payment record
Route::post('admin/paymets',[AdminPaymentController::class,'store'])
    ->middleware('adminauth');

//view a spacific Payment
Route::get('admin/payments/{id}', [AdminPaymentController::class,'show'])
    ->middleware('adminauth');

// edit payment
Route::get('admin/payments/{id}/edit', [AdminPaymentController::class,'edit'])
    ->middleware('adminauth');

Route::match(['PUT', 'POST'], 'admin/payments/{id}/update', [AdminPaymentController::class, 'update'])
    ->middleware('adminauth');

Route::get('/admin/members/{id}/payments', [AdminPaymentController::class, 'memberHistory'])
    ->middleware('adminauth');

    //staff
Route::get('/admin/staff', [AdminStaffController::class, 'index'])
    ->middleware('adminauth');

Route::get('/admin/staff/create', [AdminStaffController::class, 'create'])
    ->middleware('adminauth');

Route::post('/admin/staff', [AdminStaffController::class, 'store'])
    ->middleware('adminauth');

Route::get('/admin/staff/{id}', [AdminStaffController::class, 'show'])
->middleware('adminauth');


Route::get('/admin/staff/{id}/edit', [AdminStaffController::class, 'edit'])
    ->middleware('adminauth');

Route::put('/admin/staff/{id}/update', [AdminStaffController::class, 'update'])
    ->middleware('adminauth');

Route::get('/admin/staff/{id}/delete', [AdminStaffController::class, 'destroy'])
    ->middleware('adminauth');


//work allocation
Route::get('/admin/work', [AdminWorkAllocationController::class, 'index'])
->middleware('adminauth');


Route::get('/admin/work/create', [AdminWorkAllocationController::class, 'create'])
->middleware('adminauth');


Route::post('/admin/work', [AdminWorkAllocationController::class, 'store'])
->middleware('adminauth');


Route::get('/admin/work/{id}/edit', [AdminWorkAllocationController::class, 'edit'])
->middleware('adminauth');


Route::put('/admin/work/{id}/update', [AdminWorkAllocationController::class, 'update'])
->middleware('adminauth');

Route::post('/admin/work/{id}/complete', [AdminWorkAllocationController::class, 'markComplete'])
->middleware('adminauth');

Route::delete('/admin/work/{id}/delete', [AdminWorkAllocationController::class, 'destroy'])
->middleware('adminauth');


//Complains
Route::get('/admin/complaints', [AdminComplainController::class, 'index'])
->middleware('adminauth');

Route::post('/admin/complaints/{id}/assign', [AdminComplainController::class, 'assign'])
->middleware('adminauth');

Route::post('/admin/complaints/{id}/resolve', [AdminComplainController::class, 'resolve'])
->middleware('adminauth');

Route::get('/admin/complaints/{id}', [AdminComplainController::class, 'show'])
->middleware('adminauth');


//notice
Route::get('/admin/notices', [AdminNoticeController::class, 'index'])
->middleware('adminauth');

Route::get('/admin/notices/create', [AdminNoticeController::class, 'create'])
->middleware('adminauth');

Route::post('/admin/notices', [AdminNoticeController::class, 'store'])
->middleware('adminauth');

Route::get('/admin/notices/{id}/edit', [AdminNoticeController::class, 'edit'])
->middleware('adminauth');

Route::put('/admin/notices/{id}', [AdminNoticeController::class, 'update'])
->middleware('adminauth');

Route::delete('/admin/notices/{id}', [AdminNoticeController::class, 'destroy'])
->middleware('adminauth');

//amenities
Route::get('/admin/amenities', [AdminAmenityController::class, 'index'])
->middleware('adminauth');

Route::get('/admin/amenities/create', [AdminAmenityController::class, 'create'])
->middleware('adminauth');

Route::post('/admin/amenities', [AdminAmenityController::class, 'store'])
->middleware('adminauth');

Route::get('/admin/amenities/{id}/edit', [AdminAmenityController::class, 'edit'])
->middleware('adminauth');

Route::put('/admin/amenities/{id}', [AdminAmenityController::class, 'update'])
->middleware('adminauth');

Route::delete('/admin/amenities/{id}', [AdminAmenityController::class, 'destroy'])
->middleware('adminauth');

//report
Route::get('/admin/reports', [AdminReportController::class, 'index'])
->middleware('adminauth');






