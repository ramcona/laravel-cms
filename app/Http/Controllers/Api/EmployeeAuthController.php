<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController; // Extend BaseApiController
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\Employee;
use App\Http\Requests\Api\EmployeeLoginRequest;
use Illuminate\Support\Facades\Storage;
use OpenApi\Annotations as OA; // Import OpenApi annotations

/**
 * @OA\Tag(
 *     name="Employee Authentication",
 *     description="API Endpoints for Employee Authentication and Profile Management"
 * )
 */
class EmployeeAuthController extends BaseApiController // Extend BaseApiController
{
    /**
     * @OA\Post(
     *     path="/api/employee/login",
     *     tags={"Employee Authentication"},
     *     summary="Employee Login",
     *     description="Authenticates an employee and returns an access token.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"employee_id", "password"},
     *             @OA\Property(property="employee_id", type="string", example="EMP001"),
     *             @OA\Property(property="password", type="string", format="password", example="password"),
     *             @OA\Property(property="fcm_token", type="string", nullable=true, example="some_fcm_token")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Login successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Login successful"),
     *             @OA\Property(property="employee", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="employee_id", type="string", example="EMP001"),
     *                 @OA\Property(property="phone_number", type="string", example="1234567890"),
     *                 @OA\Property(property="bidang_id", type="integer", example=1),
     *                 @OA\Property(property="type", type="string", example="STAFF"),
     *                 @OA\Property(property="ultg_id", type="integer", example=1),
     *                 @OA\Property(property="fcm_token", type="string", nullable=true, example="some_fcm_token"),
     *             ),
     *             @OA\Property(property="token", type="string", example="1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The provided credentials do not match our records.")
     *         )
     *     )
     * )
     */
    public function login(EmployeeLoginRequest $request)
    {
        $request->authenticate();

        $employee = $request->user();
        $token = $employee->createToken('employee-token')->plainTextToken;

        // Update FCM token if provided
        if ($request->has('fcm_token')) {
            $employee->fcm_token = $request->fcm_token;
            $employee->save();
        }

        return response()->json([
            'message' => 'Login successful',
            'employee' => $employee,
            'token' => $token,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/employee/profile",
     *     tags={"Employee Authentication"},
     *     summary="Get Employee Profile",
     *     description="Retrieves the authenticated employee's profile.",
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Profile retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="employee", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="employee_id", type="string", example="EMP001"),
     *                 @OA\Property(property="phone_number", type="string", example="1234567890"),
     *                 @OA\Property(property="bidang_id", type="integer", example=1),
     *                 @OA\Property(property="type", type="string", example="STAFF"),
     *                 @OA\Property(property="ultg_id", type="integer", example=1),
     *                 @OA\Property(property="fcm_token", type="string", nullable=true, example="some_fcm_token"),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated.")
     *         )
     *     )
     * )
     */
    public function profile(Request $request)
    {
        return response()->json([
            'employee' => $request->user(),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/employee/profile",
     *     tags={"Employee Authentication"},
     *     summary="Update Employee Profile",
     *     description="Updates the authenticated employee's profile (name, phone_number, image_profile).",
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="name", type="string", nullable=true, example="Jane Doe"),
     *                 @OA\Property(property="phone_number", type="string", nullable=true, example="0987654321"),
     *                 @OA\Property(property="image_profile", type="string", format="binary", nullable=true, description="Profile image file")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Profile updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Profile updated successfully"),
     *             @OA\Property(property="employee", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Jane Doe"),
     *                 @OA\Property(property="employee_id", type="string", example="EMP001"),
     *                 @OA\Property(property="phone_number", type="string", example="0987654321"),
     *                 @OA\Property(property="bidang_id", type="integer", example=1),
     *                 @OA\Property(property="type", type="string", example="STAFF"),
     *                 @OA\Property(property="ultg_id", type="integer", example=1),
     *                 @OA\Property(property="fcm_token", type="string", nullable=true, example="some_fcm_token"),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function updateProfile(Request $request)
    {
        $employee = $request->user();

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone_number' => 'sometimes|nullable|string|max:20',
            'image_profile' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $employee->name = $request->input('name', $employee->name);
        $employee->phone_number = $request->input('phone_number', $employee->phone_number);

        if ($request->hasFile('image_profile')) {
            if ($employee->image_profile) {
                Storage::disk('public')->delete($employee->image_profile);
            }
            $employee->image_profile = $request->file('image_profile')->store('employee_profiles', 'public');
        }

        $employee->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'employee' => $employee,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/employee/change-password",
     *     tags={"Employee Authentication"},
     *     summary="Change Employee Password",
     *     description="Changes the authenticated employee's password.",
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"current_password", "new_password", "new_password_confirmation"},
     *             @OA\Property(property="current_password", type="string", format="password", example="password"),
     *             @OA\Property(property="new_password", type="string", format="password", example="new_password"),
     *             @OA\Property(property="new_password_confirmation", type="string", format="password", example="new_password")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Password changed successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Password changed successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $employee = $request->user();

        if (!Hash::check($request->current_password, $employee->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The provided password does not match your current password.'],
            ]);
        }

        $employee->password = Hash::make($request->new_password);
        $employee->save();

        return response()->json([
            'message' => 'Password changed successfully',
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/employee/logout",
     *     tags={"Employee Authentication"},
     *     summary="Employee Logout",
     *     description="Logs out the authenticated employee by revoking their access token.",
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Logged out successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Logged out successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated.")
     *         )
     *     )
     * )
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        // Clear FCM token on logout
        $employee = $request->user();
        $employee->fcm_token = null;
        $employee->save();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
