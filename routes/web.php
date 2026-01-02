<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/login', function () {
    return view('auth/login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->only('username', 'password');
    
    if (Auth::attempt(['email' => $credentials['username'], 'password' => $credentials['password']])) {
        return response()->json([
            'success' => true,
            'message' => 'Login successful!'
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Invalid credentials'
    ], 401);
});

// Add Student routes
Route::get('/add-student', function () {
    return view('students/add');
});
Route::get('/student-list', [\App\Http\Controllers\StudentController::class, 'index'])->name('students.list');
Route::get('/students/{id}/edit', [\App\Http\Controllers\StudentController::class, 'edit'])->name('students.edit');
Route::get('/students/{id}/profile', [\App\Http\Controllers\StudentController::class, 'profile'])->name('students.profile');
Route::post('/students/{id}/update', [\App\Http\Controllers\StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{id}', [\App\Http\Controllers\StudentController::class, 'destroy'])->name('students.destroy');
Route::post('/students/{id}/status', [\App\Http\Controllers\StudentController::class, 'updateStatus'])->name('students.updateStatus');
Route::post('/add-student', [\App\Http\Controllers\StudentController::class, 'store'])->name('students.store');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('frontend/index');
    });
    
    Route::get('/create-role', function (\Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Access denied');
        }
        
        $filter = $request->get('role', 'all');
        
        $query = \App\Models\Role::orderBy('created_at', 'desc');
        
        if ($filter !== 'all') {
            $query->where('role_name', $filter);
        }
        
        $roles = $query->paginate(15);
        $allRoleNames = \App\Models\Role::distinct()->pluck('role_name');
        
        return view('roles/create', compact('roles', 'allRoleNames', 'filter'));
    });
    
    Route::post('/roles', function (\Illuminate\Http\Request $request) {
        \App\Models\Role::create($request->all());
        return response()->json(['success' => true, 'message' => 'Role created successfully!']);
    });
    
    Route::put('/roles/{id}', function (\Illuminate\Http\Request $request, $id) {
        \App\Models\Role::find($id)->update($request->all());
        return response()->json(['success' => true, 'message' => 'Role updated successfully!']);
    });
    
    Route::get('/roles/{id}/edit', function ($id) {
        $role = \App\Models\Role::find($id);
        return response()->json($role);
    });
    
    Route::get('/create-user', function (\Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Access denied');
        }
        
        $filter = $request->get('role', 'all');
        
        $query = \App\Models\User::orderBy('created_at', 'desc');
        
        if ($filter !== 'all') {
            $query->where('role', $filter);
        }
        
        $users = $query->paginate(15);
        $roles = collect(['Admin'])->merge(\App\Models\Role::distinct()->pluck('role_name'));
        
        return view('users/create', compact('users', 'roles', 'filter'));
    });
    
    Route::post('/users', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);
        
        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role
        ]);
        
        return response()->json(['success' => true, 'message' => 'User created successfully!']);
    });
    
    Route::put('/users/{id}', function (\Illuminate\Http\Request $request, $id) {
        $data = $request->only(['name', 'email', 'role']);
        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }
        \App\Models\User::find($id)->update($data);
        return response()->json(['success' => true, 'message' => 'User updated successfully!']);
    });
    
    Route::get('/users/{id}/edit', function ($id) {
        $user = \App\Models\User::find($id);
        return response()->json($user);
    });
    
    Route::delete('/users/{id}', function ($id) {
        \App\Models\User::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'User deleted successfully!']);
    });
    
    Route::delete('/roles/{id}', function ($id) {
        \App\Models\Role::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Role deleted successfully!']);
    });

});