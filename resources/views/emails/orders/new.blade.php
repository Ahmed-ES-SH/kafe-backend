@component('mail::message')
# 👋 مرحباً {{ $details['seller_name'] }}

يسعدنا إخبارك أنك استلمت **طلب خدمة جديد** 🎉

---

## تفاصيل الطلب:
- 🆔 **رقم الخدمة / الطلب:** {{ $details['service_id'] ?? $details['order_id'] ?? "غير متوفر" }}
- 💵 **المبلغ:** {{ $details['amount'] }} $
- 🙍‍♂️ **المشتري (ID):** {{ $details['buyer_id'] }}

---

@component('mail::panel')
📌 الرجاء الدخول إلى لوحة التحكم الخاصة بك لمراجعة تفاصيل الطلب والتواصل مع المشتري.
@endcomponent

@php
$url = env('FRONTEND_URL') . '/ar/accountdashboard/currentrequests?userId=' . $details['seller_id'];
@endphp

@component('mail::button', ['url' => $url, 'color' => 'success'])
📂 عرض تفاصيل الطلب
@endcomponent

---

شكراً لك على استخدامك {{ config('app.name') }} 💙
فريق الدعم – {{ config('app.name') }}
@endcomponent