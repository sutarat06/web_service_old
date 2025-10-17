<?php
use Illuminate\Support\Facades\Route;    
use App\Models\Student;
use App\Models\Subjects;
use App\Models\Teacher; 
use App\Models\Subjectsteacher;
use App\Models\Group;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController; 


Route::resource('students', StudentController::class);
Route::resource('subjects', SubjectController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sutarat', function () {
    dd('Phirasak');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/index', function () {
    return view('index');
});

Route::get('/query', function () {
    // $model = Student::where('Group_id','<=',2)
    // ->Where('first_name','like','a%')
    // ->get();

    // dd($model);

    // $model = Student::query()
    // ->where('first_name', 'like', 'b%')
    // ->orWhere('last_name', 'like', 'b%')
    // ->orderBy('id', 'desc')
    // ->orderBy('first_name', 'asc')
    // ->get();
    $model = Student::query()
    ->whereBetween('id', [20, 40])
    ->limit(20)
    ->orderBy('id', 'asc')
    ->get();
    return view('student', compact('model'));
});

Route::get('/pp', function () {
    $model = Subjects::all();

    //dd($model);
    return view('subjects', compact('model'));
});
Route::get('/Teacher', function () {
    $model = Teacher::query()
    ->where('first_name', 'like', 's%')
    ->Where('last_name', 'like', 'r%')
    ->whereBetween('id', [50, 100])
    ->limit(20)
    ->orderBy('id', 'desc')
    ->get();
    return view('Teacher', compact('model'));
});
Route::get('/studentgroup', function () {

    // $model = Groups::query()
    // ->with('students')
    // ->get();
    // dd($model[2]->students[2]->first_name);

    $model = Student::query()
    ->with('group')
    ->get();
    // dd($model[2]->group->name);
    return view('student', compact('model'));
});
Route::get('/subjectsteacher', function () {

    $model = Subjectsteacher::query()
    ->with('teacher','subject','group')
    ->get();
    return view('Subjectsteacher', compact('model'));
});
    