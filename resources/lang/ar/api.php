<?php

return [
    // General API messages
    'success' => 'تمت العملية بنجاح',
    'error' => 'حدث خطأ',
    'created' => 'تم إنشاء المورد بنجاح',
    'updated' => 'تم تحديث المورد بنجاح',
    'deleted' => 'تم حذف المورد بنجاح',
    'not_found' => 'المورد غير موجود',
    'unauthorized' => 'غير مصرح بالوصول',
    'forbidden' => 'الوصول محظور',
    'validation_failed' => 'فشل في التحقق من صحة البيانات',
    'server_error' => 'خطأ في الخادم الداخلي',
    'conflict' => 'تعارض في المورد',
    'too_many_requests' => 'طلبات كثيرة جداً',

    // Authentication messages
    'auth' => [
        'login_success' => 'تم تسجيل الدخول بنجاح',
        'login_failed' => 'بيانات اعتماد غير صحيحة',
        'logout_success' => 'تم تسجيل الخروج بنجاح',
        'register_success' => 'تم التسجيل بنجاح',
        'token_invalid' => 'رمز غير صالح',
        'token_expired' => 'انتهت صلاحية الرمز',
        'token_required' => 'رمز المصادقة مطلوب',
    ],

    // Order messages
    'orders' => [
        'created' => 'تم إنشاء الطلب بنجاح',
        'updated' => 'تم تحديث الطلب بنجاح',
        'deleted' => 'تم حذف الطلب بنجاح',
        'not_found' => 'الطلب غير موجود',
        'cannot_delete_with_payments' => 'لا يمكن حذف الطلب مع المدفوعات المرتبطة',
        'status_updated' => 'تم تحديث حالة الطلب بنجاح',
        'confirmed' => 'تم تأكيد الطلب بنجاح',
        'cancelled' => 'تم إلغاء الطلب بنجاح',
    ],

    // Payment messages
    'payments' => [
        'processed' => 'تم معالجة الدفع بنجاح',
        'failed' => 'فشل في معالجة الدفع',
        'not_found' => 'الدفع غير موجود',
        'already_processed' => 'تم معالجة الدفع مسبقاً',
        'invalid_gateway' => 'بوابة دفع غير صحيحة',
        'gateway_unavailable' => 'بوابة الدفع غير متاحة',
        'insufficient_funds' => 'رصيد غير كافي',
        'card_declined' => 'تم رفض البطاقة',
        'expired_card' => 'انتهت صلاحية البطاقة',
        'invalid_card' => 'بيانات البطاقة غير صحيحة',
    ],

    // Payment Gateway messages
    'gateways' => [
        'not_found' => 'بوابة الدفع غير موجودة',
        'inactive' => 'بوابة الدفع غير نشطة',
        'configuration_error' => 'خطأ في إعدادات بوابة الدفع',
        'method_not_supported' => 'طريقة الدفع غير مدعومة من هذه البوابة',
    ],

    // Validation messages
    'validation' => [
        'required' => 'حقل :attribute مطلوب',
        'email' => 'يجب أن يكون :attribute عنوان بريد إلكتروني صحيح',
        'min' => 'يجب أن يكون :attribute على الأقل :min أحرف',
        'max' => 'لا يجب أن يتجاوز :attribute :max أحرف',
        'integer' => 'يجب أن يكون :attribute رقماً صحيحاً',
        'numeric' => 'يجب أن يكون :attribute رقماً',
        'in' => 'القيمة المحددة لـ :attribute غير صحيحة',
        'unique' => 'تم استخدام :attribute مسبقاً',
        'exists' => 'القيمة المحددة لـ :attribute غير صحيحة',
        'confirmed' => 'تأكيد :attribute غير متطابق',
        'password' => 'يجب أن تكون كلمة المرور على الأقل 8 أحرف',
    ],

    // Pagination messages
    'pagination' => [
        'data_retrieved' => 'تم استرجاع البيانات بنجاح',
        'no_more_pages' => 'لا توجد صفحات أخرى',
        'invalid_page' => 'رقم الصفحة غير صحيح',
    ],

    // File upload messages
    'files' => [
        'uploaded' => 'تم رفع الملف بنجاح',
        'upload_failed' => 'فشل في رفع الملف',
        'invalid_type' => 'نوع الملف غير صحيح',
        'too_large' => 'الملف كبير جداً',
        'not_found' => 'الملف غير موجود',
    ],
];
