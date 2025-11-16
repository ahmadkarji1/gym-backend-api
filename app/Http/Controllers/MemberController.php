<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MemberController extends Controller
{
    /**
     * جلب جميع الأعضاء. (GET /api/members)
     */
    public function index()
    {
        // جلب جميع الأعضاء من قاعدة البيانات
        $members = Member::all();
        return response()->json($members, 200);
    }

    /**
     * تخزين (إنشاء) عضو جديد. (POST /api/members)
     */
    public function store(Request $request)
    {
        try {
            // التحقق من صحة البيانات المرسلة
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|unique:members|max:20',
                'email' => 'nullable|email|unique:members|max:255',
                'join_date' => 'required|date',
                'expiry_date' => 'required|date|after:join_date',
                'membership_type' => 'required|string|max:50',
            ]);

            // إنشاء العضو في قاعدة البيانات
            $member = Member::create($validatedData);

            return response()->json($member, 201); // 201 Created
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 422); // 422 Unprocessable Entity
        } catch (\Exception $e) {
             // لمعالجة الأخطاء الأخرى مثل خطأ في قاعدة البيانات
            return response()->json(['message' => 'Failed to create member', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * عرض تفاصيل عضو محدد. (GET /api/members/{member})
     */
    public function show(Member $member)
    {
        // تمكن Laravel من البحث عن العضو مباشرة باستخدام معرف الـ ID (Route Model Binding)
        return response()->json($member, 200);
    }

    /**
     * تحديث بيانات عضو موجود. (PUT/PATCH /api/members/{member})
     */
    public function update(Request $request, Member $member)
    {
        try {
            // التحقق من صحة البيانات (باستثناء رقم الهاتف والبريد الإلكتروني لنفس العضو)
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20|unique:members,phone,' . $member->id,
                'email' => 'nullable|email|max:255|unique:members,email,' . $member->id,
                'join_date' => 'required|date',
                'expiry_date' => 'required|date|after:join_date',
                'membership_type' => 'required|string|max:50',
            ]);

            $member->update($validatedData);

            return response()->json($member, 200); // 200 OK
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * حذف عضو. (DELETE /api/members/{member})
     */
    public function destroy(Member $member)
    {
        $member->delete();
        return response()->json(null, 204); // 204 No Content
    }
}