<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\MedicineController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;    
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\Auth\SocialController;



Route::get('/', function () {
    return view('welcome');
});

// Esta es la ruta GET que carga el formulario que pegaste
Route::get('/register', function () {
    return view('auth.register'); // Asegúrate que tu archivo esté en resources/views/auth/register.blade.php
})->name('register');

// Esta es la ruta POST que procesa los datos al presionar el botón
Route::post('/register', function (Request $request) {
    // 1. Validar los datos
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    // 2. Crear el usuario
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // 3. Redirigir al menú (dashboard)
    return redirect('/home'); 
})->name('register');
Route::get('/home', function () {
    return view('home'); // Esto busca el archivo resources/views/home.blade.php
})->name('home');




    // Cambia o asegúrate de que esta línea tenga ->name('home')
    /*Route::get('/home', function () {
        return view('home'); */
    
    Route::resource('appointments', AppointmentController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('patients', PatientController::class);
    Route::resource('diagnoses', DiagnosisController::class);
    Route::resource('treatments', TreatmentController::class);
    Route::resource('medicines', MedicineController::class);

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/'); // Te envía de vuelta a la página de bienvenida
    })->name('logout');

    /*Route::get('/login', function () {
        return view('auth.login'); // Asegúrate de crear este archivo o ajustarlo a tu vista de login
    })->name('login');*/
    Route::get('/login', function () {
        return view('auth.login'); 
    })->name('login');
    
    // 2. Ruta para procesar el login (POST)
    Route::post('/login', function (Request $request) {
        // Validar los datos
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    
        // Intentar iniciar sesión
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }
    
        // Si falla, volver al login con error
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no son correctas.',
        ]);
    })->name('login.post');

    Route::get('/dashboard', function () {
        return view('home'); // Asegúrate de que este archivo exista en resources/views/home.blade.php
    })->name('dashboard');


    Route::get('/auth/{provider}/redirect', [SocialController::class, 'redirect'])->name('socialite.redirect');
    Route::get('/auth/{provider}/callback', [SocialController::class, 'callback']);

    // Esto permite que el mismo controlador maneje tanto google como github
/*Route::get('/auth/{provider}/redirect', [SocialController::class, 'redirect'])->name('socialite.redirect');
Route::get('/auth/{provider}/callback', [SocialController::class, 'callback']);*/



Route::get('/auth/{provider}/redirect', [SocialController::class, 'redirect'])
    ->name('socialite.redirect');

Route::get('/auth/{provider}/callback', [SocialController::class, 'callback'])
    ->name('socialite.callback');

   /* Route::get("/auth/google", function(){
        return Socialite::driver("google")->redirect();
    })->name("google.login");

    Route::get("/auth/google/callback", function(){
        try{
            $googleUser = Socialite::driver("google")->user();

            $user = User::where("email".$googleUser->getEmail())->first();

            if (!$user) {
            $user = User::create([
                "name"=>$googleUser->getName(),
                "email"=>$googleUser->getEmail(),
                "password"=> bcrypt(uniqid()),
                ]);

            }
            Auth::login($user);

        return redirect("/");
        }catch(Exception $e) {
            return redirect("/login");
        }
        
    });*/

    