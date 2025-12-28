<?php
// app/Http/Controllers/Auth/RegisterController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Auth\RegisterRequest;

class RegisterController extends Controller
{
    public function store(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // パスワード強度の検証と履歴管理
        $this->validatePasswordStrength($request->password);
        $this->storePasswordHistory($user->id, $request->password);

        return response()->json([
            'message' => 'ユーザー登録が完了しました'
        ], 201);
    }

    private function validatePasswordStrength($password)
    {
        $requirements = [
            'length' => strlen($password) >= 8,
            'uppercase' => preg_match('/[A-Z]/', $password),
            'lowercase' => preg_match('/[a-z]/', $password),
            'numbers' => preg_match('/[0-9]/', $password),
            'special' => preg_match('/[^A-Za-z0-9]/', $password),
        ];

        if (in_array(false, $requirements)) {
            throw ValidationException::withMessages([
                'password' => 'パスワードは8文字以上で、大文字、小文字、数字、特殊文字を含む必要があります。'
            ]);
        }
    }
}