<?php
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
Route::redirect('/', '/students');
$resources = [
 'students' => [Student::class, ['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:students,email','phone'=>'required|string|max:20','address'=>'nullable|string|max:500','date_of_birth'=>'nullable|date']],
 'courses' => [Course::class, ['name'=>'required|string|max:255','code'=>'required|string|max:50|unique:courses,code','description'=>'nullable|string|max:2000','duration_weeks'=>'nullable|integer|min:1','fee'=>'required|numeric|min:0']],
];
foreach ($resources as $path => [$model, $rules]) {
 Route::get('/'.$path, function() use($model,$path) { $records=$model::latest()->paginate(10); return view('records.index',compact('records','path')); });
 Route::get('/'.$path.'/create', fn()=>view('records.form',['record'=>new $model,'path'=>$path]));
 Route::post('/'.$path,function(Request $request) use($model,$path,$rules) { $model::create($request->validate($rules)); return redirect('/'.$path)->with('success','Record created.'); });
 Route::get('/'.$path.'/{id}',function($id) use($model,$path) { $record=$model::findOrFail($id); return view('records.show',compact('record','path')); });
 Route::get('/'.$path.'/{id}/edit',function($id) use($model,$path) { $record=$model::findOrFail($id); return view('records.form',compact('record','path')); });
 Route::put('/'.$path.'/{id}',function(Request $request,$id) use($model,$path,$rules) { $record=$model::findOrFail($id); if($record instanceof Student) $rules['email']='required|email|max:255|unique:students,email,'.$id; else $rules['code']='required|string|max:50|unique:courses,code,'.$id; $record->update($request->validate($rules)); return redirect('/'.$path.'/'.$id)->with('success','Record updated.'); });
 Route::delete('/'.$path.'/{id}',function($id) use($model,$path) { $model::findOrFail($id)->delete(); return redirect('/'.$path)->with('success','Record deleted.'); });
}
