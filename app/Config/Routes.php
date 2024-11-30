<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');

$routes->get('/', 'LoginController::index');
$routes->post('/signIn', 'LoginController::signIn');
$routes->get('/logout', 'LoginController::logout');
$routes->get('/dashboard', 'DashboardController::index');

/**********For Master Menus ************/
//---------Client
$routes->get('/client', 'ClientController::index'); 
$routes->get('client/fetch', 'ClientController::fetchAll');
$routes->post('client/add', 'ClientController::add');
$routes->get('client/edit/(:num)', 'ClientController::edit/$1');
$routes->get('client/delete/(:num)', 'ClientController::delete/$1');

//---------Client Group
$routes->get('/clientGroup', 'ClientGroupController::index'); 
$routes->get('clientGroup/fetch', 'ClientGroupController::fetchAll');
$routes->post('clientGroup/add', 'ClientGroupController::add');
$routes->get('clientGroup/edit/(:num)', 'ClientGroupController::edit/$1');
$routes->get('clientGroup/delete/(:num)', 'ClientGroupController::delete/$1');


//---------Department
$routes->get('/Department', 'DepartmentController::index'); 
$routes->get('Department/fetch', 'DepartmentController::fetchAll');

$routes->post('Department/add', 'DepartmentController::add');
$routes->get('Department/edit/(:num)', 'DepartmentController::edit/$1');
$routes->get('Department/delete/(:num)', 'DepartmentController::delete/$1');

//---------- qualification
$routes->get('/Qualification', 'QualificationController::index'); 
$routes->get('Qualification/fetch', 'QualificationController::fetchAll');
$routes->post('Qualification/add', 'QualificationController::add');
$routes->get('Qualification/edit/(:num)', 'QualificationController::edit/$1');
$routes->get('Qualification/delete/(:num)', 'QualificationController::delete/$1');

//----------- Designation
$routes->get('/Designation', 'DesignationController::index'); 
$routes->get('Designation/fetch', 'DesignationController::fetchAll');
$routes->post('Designation/add', 'DesignationController::add');
$routes->get('Designation/edit/(:num)', 'DesignationController::edit/$1');
$routes->get('Designation/delete/(:num)', 'DesignationController::delete/$1');
//----------- Category
$routes->get('/Category', 'CategoryController::index'); 
$routes->get('Category/fetch', 'CategoryController::fetchAll');
$routes->post('Category/add', 'CategoryController::add');
$routes->get('Category/edit/(:num)', 'CategoryController::edit/$1');
$routes->get('Category/delete/(:num)', 'CategoryController::delete/$1');

//----------- Bank
$routes->get('/Bank', 'BankController::index'); 
$routes->get('Bank/fetch', 'BankController::fetchAll');
$routes->post('Bank/add', 'BankController::add');
$routes->get('Bank/edit/(:num)', 'BankController::edit/$1');
$routes->get('Bank/delete/(:num)', 'BankController::delete/$1');




//----------Employee Operations
$routes->get('/edit-all-employees', 'EmpOperController::editAllEmployees');
$routes->post('/display-all-tabs', 'EmpOperController::displayAllTabs');
//---------view employee tab
$routes->post('/display-all-employee', 'EmpOperController::displayAllEmp');
$routes->post('/update-all-emps','EmpOperController::updateAllEmp');
//---------Income tab
$routes->post('/display-emp-income-data', 'EmpOperController::displayIncomeData');
$routes->post('/update-emp-income','EmpOperController::updateEmpIncome');
//---------Deduct tab
$routes->post('/display-emp-deduct-data', 'EmpOperController::displayDeductData');
$routes->post('/update-emp-deduct','EmpOperController::updateEmpDeduct');
//--------Advance tab
$routes->post('/display-emp-advance-data', 'EmpOperController::displayAdvanceData');
$routes->post('/update-emp-advance','EmpOperController::updateEmpAdvance');
//--------Other Fields tab
$routes->post('/display-emp-other-data', 'EmpOperController::displayOtherData');
$routes->post('/update-other-fields-data','EmpOperController::updateEmpOtherFields');


//----------Import Employee
$routes->get('/uploadEmployeeExcel','EmpOperController::uploadEmployeeExcel');
$routes->post('/saveExcelData','EmpOperController::saveExcelData');

//----------Income Import
$routes->get('/getExcelTemplate/(:num)','EmpOperController::getExcelTemplate/$1');
$routes->get('/uploadIncomeExcel','EmpOperController::uploadIncomeExcel');
$routes->post('/uploadIncomeExcel/saveExcelIncomeData','EmpOperController::saveExcelIncomeData');

$routes->get('/uploadDeductExcel','EmpOperController::uploadDeductExcel');
$routes->post('/uploadIncomeExcel/saveExcelDeductData','EmpOperController::saveExcelDeductData');

//---------- Letters
$routes->get('/Letters', 'LettersController::Letters');
$routes->post('/Letters/displayAppointEmployee','LettersController::displayAppointEmployee');
$routes->post('/Letters/displayEmployee','LettersController::displayEmployee');
$routes->post('/Letters/ReportLettersAppoinmentPage','LettersController::ReportLettersAppoinmentPage');
$routes->post('/Letters/AppoinmentLetter','LettersController::ReportLettersAppoinmentPage');
$routes->post('/Letters/displayResignationEmployee','LettersController::displayResignationEmployee');
$routes->post('/Letters/ReportResignationPage','LettersController::ReportResignationPage');





/************Activities Menus************/
//----------Input Days
$routes->get('/tran-days', 'ActivitiesController::tranDays');
$routes->post('/displayTranDaysData', 'ActivitiesController::displayTranDaysData');
$routes->post('/saveTranDaysData', 'ActivitiesController::saveTranDaysData');

//---------Datewise Details
$routes->get('/datewiseDetails', 'ActivitiesController::datewiseDetails');
$routes->get('/downloadExcelFormats/(:num)','ActivitiesController::downloadExcelFormats/$1');
$routes->post('/setClientSession','ActivitiesController::setClientSession');

//---------Import transactions
$routes->get('/import-transactions','ActivitiesController::importTransactions');

// ------LeaveEncashment
$routes->get('/LeaveEncashment','LeaveEncashmentController::LeaveEncashment');
$routes->get('/LeaveEncashmentDetails','LeaveEncashmentController::LeaveEncashmentDetails');
// --- report salary
//---------- Letters
$routes->get('/Salary', 'SalaryController::Salary');
$routes->post('/display-salary-tabs', 'SalaryController::displaySalaryTabs');
$routes->post('displayemp', 'SalaryController::displayemp');