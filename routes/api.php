<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache; // <--- Fachada para la memoria del chat
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

/* |--------------------------------------------------------------------------
| API Routes - J/N DEV Food (Versión con Fluidez Local)
|--------------------------------------------------------------------------
*/

/* --- RUTAS PÚBLICAS --- */

// REGISTRO
Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return response()->json([
        'message' => 'Usuario registrado exitosamente',
        'user' => $user,
        'token' => $user->createToken('auth_token')->plainTextToken
    ], 201);
});

// LOGIN
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'El correo o la contraseña son incorrectos.'], 401);
    }

    return response()->json([
        'message' => 'Login exitoso',
        'user' => $user,
        'token' => $user->createToken('auth_token')->plainTextToken
    ]);
});

// RECUPERAR CONTRASEÑA (Lógica Real)
Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json(['message' => 'No encontramos un usuario con ese correo electrónico.'], 404);
    }

    // Generar Token Único
    $token = Str::random(60);

    // Guardar o Actualizar en la tabla de tokens
    DB::table('password_reset_tokens')->updateOrInsert(
        ['email' => $request->email],
        [
            'token' => $token,
            'created_at' => Carbon::now()
        ]
    );

    // Enviar "Email" a los Logs (Driver Log configurado en .env)
    $mensaje = "Hola {$user->name}, has solicitado recuperar tu contraseña.\n\n";
    $mensaje .= "Usa el siguiente token para restablecerla: {$token}\n\n";
    $mensaje .= "Si no solicitaste este cambio, ignora este correo.";

    Mail::raw($mensaje, function ($message) use ($user) {
        $message->to($user->email)
                ->subject('Recuperación de Contraseña - Bochinche');
    });

    return response()->json([
        'message' => '¡Enlace de recuperación enviado! Revisa tu bandeja de entrada (o los logs del servidor).'
    ]);
});

// MENÚ DE PRODUCTOS (Ahora dinámico desde la Base de Datos)
Route::get('/products', [App\Http\Controllers\Api\ProductController::class, 'index']);

/* --- RUTAS PROTEGIDAS (SANCTUM) --- */

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // ACTUALIZAR PERFIL
    Route::post('/user/update', function (Request $request) {
        $user = $request->user();
        if ($request->has('address')) $user->address = $request->address;
        if ($request->has('phone')) $user->phone = $request->phone;
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = asset('storage/' . $path);
        }
        $user->save();
        return response()->json(['message' => 'Perfil actualizado', 'user' => $user]);
    });

    // --- CHAT INTELIGENTE LOCAL CON MEMORIA ---
    Route::post('/chat', function (Request $request) {
        $mensaje = strtolower($request->mensaje);
        $user = $request->user();
        $userId = $user->id;

        // Recuperamos el último tema guardado para este usuario específico
        $ultimoTema = Cache::get("chat_topic_{$userId}", 'ninguno');

        // 1. DETECCIÓN DE COMBOS FAMILIARES
        if (str_contains($mensaje, 'combo') || str_contains($mensaje, '8 personas') || str_contains($mensaje, 'recomiendas')) {
            Cache::put("chat_topic_{$userId}", 'combo_8', 600); // Guarda el tema por 10 minutos
            return response()->json([
                'respuesta' => "¡Excelente elección, Sr. {$user->name}! Para 8 personas, lo ideal es nuestro 'Mega Combo J/N': 8 Hamburguesas Clásicas + 4 raciones de Papas + 2 Refrescos de 2L. ¿Desea saber el precio total?"
            ]);
        }

        // 2. DETECCIÓN DE PRECIOS CON FLUIDEZ (MEMORIA)
        if (str_contains($mensaje, 'cuánto') || str_contains($mensaje, 'precio') || str_contains($mensaje, 'vale') || str_contains($mensaje, 'costo')) {
            // Si el usuario pregunta el precio justo después de hablar del combo de 8
            if ($ultimoTema == 'combo_8') {
                return response()->json([
                    'respuesta' => "El 'Mega Combo J/N' para 8 personas tiene un precio especial de **45$**. ¡Se ahorra casi 10$ pidiéndolo así! ¿Se lo preparamos de una vez?"
                ]);
            }
            
            return response()->json([
                'respuesta' => "Sr. {$user->name}, los precios individuales son: Clásica 5.99$, Doble 8.99$, Papas 2.99$ y Refresco 1.99$. ¿Qué desea ordenar?"
            ]);
        }

        // 3. DATOS DE LOS DUEÑOS
        if (str_contains($mensaje, 'dueño') || str_contains($mensaje, 'jose') || str_contains($mensaje, 'nelson') || str_contains($mensaje, 'manda')) {
            return response()->json([
                'respuesta' => "Los dueños y socios fundadores de J/N DEV Food son Jose Urrea y Nelson Rivas. ¡Estamos a su disposición!"
            ]);
        }

        // 4. MÉTODOS DE PAGO
        if (str_contains($mensaje, 'pago') || str_contains($mensaje, 'pagar') || str_contains($mensaje, 'banco')) {
            return response()->json([
                'respuesta' => "Aceptamos Pago Móvil, Zelle y Efectivo. Pago Móvil: Banco Central, RIF J-12345678, Teléfono 0412-0000000. Por favor envíe el capture por aquí."
            ]);
        }

        // 5. DELIVERY EN SANTA TERESA
        if (str_contains($mensaje, 'delivery') || str_contains($mensaje, 'entrega') || str_contains($mensaje, 'envi')) {
            return response()->json([
                'respuesta' => "Sr. {$user->name}, el delivery en Santa Teresa del Tuy cuesta 2$. Para zonas más alejadas el costo es entre 3$ y 5$."
            ]);
        }

        // 6. RESPUESTA POR DEFECTO
        return response()->json([
            'respuesta' => "Hola Sr. {$user->name}, recibí su mensaje. ¿Desea información sobre nuestros combos, precios de menú o métodos de pago?"
        ]);
    });
});