<?php

return [
    'plugin' => [
        'name'        => 'تنبيهات الأوردرات — واتس360',
        'description' => 'بيبعت رسالة واتساب لما الأوردر يتعمل أو حالته تتغير. الرسائل بتخرج من رقم واتساب بتربطه بحساب Whats360، مش من WhatsApp Business Platform الرسمي بتاع ميتا، وواتساب ممكن يحظر أو يقيّد الرقم اللي بيبعت بالطريقة دي.',
    ],

    'permission' => [
        'manage' => 'إدارة إعدادات تنبيهات واتس360 والمستلمين وسجل الرسائل',
    ],

    'notice' => [
        'unofficial_title' => 'ده مش WhatsApp Business Platform الرسمي',
        'unofficial' => 'Whats360 بيبعت من رقم واتساب بتربطه بحسابك في Whats360. الربط ده غير رسمي: مش WhatsApp Business Platform بتاع ميتا، وواتساب مش بيسمح بيه. واتساب ممكن يقيّد أو يحظر الرقم اللي بتستخدمه، في أي وقت ومن غير إنذار. استخدم رقم تقدر تخسره، وابعت بس لناس مستنية رسايلك.',
    ],

    'settings' => [
        'about'                      => 'قبل ما تبدأ',
        'connection'                 => 'الاتصال',
        'api_token'                  => 'توكن الـAPI',
        'api_token_comment'          => 'توكن الحساب من لوحة تحكم واتس360. مش بيتكتب في السجل.',
        'device_id'                  => 'الجهاز',
        'device_id_comment'          => 'رقم الجهاز اللي بيبعت الرسالة زي ما هو ظاهر في لوحة التحكم.',
        'base_url'                   => 'عنوان الخدمة',
        'country_code'               => 'كود الدولة',
        'country_code_comment'       => 'بيتضاف قبل أي رقم بيبدأ بصفر. سيبه فاضي لو عايز الرقم زي ما المتجر حفظه.',
        'allow_local_endpoint'       => 'السماح بعنوان خدمة محلي',
        'allow_local_endpoint_comment' => 'للاختبار بس. بيسمح بـhttp:// وبعنوان داخلي، والمسار بيرفضهم غير كده.',
        'timeout'                    => 'مهلة الانتظار (ثانية)',
        'delivery'                   => 'الإرسال',
        'send_immediately'           => 'إرسال فوري',
        'send_immediately_comment'   => 'مقفول افتراضيًا. وانت مقفول، التنبيه بيستنى في الطابور والجدولة هي اللي بتبعت، فحفظ الأوردر مش بيستنى الخدمة. لو شغّلته، المحاولة بتحصل في ٥ ثواني كحد أقصى.',
        'max_attempts'               => 'عدد المحاولات للرسالة',
        'retry_delay'                => 'الدقايق بين المحاولات',
        'retry_delay_comment'        => 'المدة بتزيد مع كل محاولة: ٥ دقايق يعني المحاولة التانية بعد ١٠ دقايق.',
        'retention_days'             => 'الاحتفاظ بالسجل (أيام)',
        'retention_days_comment'     => 'السجل بيحتفظ بأرقام المستلمين ونصوص الرسائل. الصفوف الأقدم من كده بتتمسح مرة كل يوم. ٠ معناها احتفظ بيهم للأبد.',
        'events'                     => 'الأحداث',
        'templates'                  => 'الرسائل',
        'templates_comment'          => 'المتغيرات: {order_number}, {order_total}, {order_currency}, {customer_name}, {site_name}, {order_status}, {order_url}. الصندوق الفاضي بيستخدم النص الافتراضي.',
        'mapping'                    => 'ربط حالات الأوردر',
        'status_map'                 => 'حالة المتجر مقابل الحدث',
        'status_map_comment'         => 'سطر لكل حالة بالشكل code=event_key، مثال: complete=order_delivered. أي حالة من غير سطر مش هتبعت حاجة.',
    ],

    'events' => [
        'order_created'   => 'أوردر جديد',
        'order_confirmed' => 'تأكيد الأوردر',
        'order_shipped'   => 'شحن الأوردر',
        'order_delivered' => 'تسليم الأوردر',
        'order_cancelled' => 'إلغاء الأوردر',
        'order_refunded'  => 'استرجاع مبلغ الأوردر',
    ],

    'defaults' => [
        'order_created'   => 'أوردر جديد {order_number} على {site_name}: {order_total} {order_currency}. العميل: {customer_name}.',
        'order_confirmed' => 'الأوردر {order_number} اتأكد. الإجمالي {order_total} {order_currency}.',
        'order_shipped'   => 'الأوردر {order_number} اتشحن. العميل: {customer_name}.',
        'order_delivered' => 'الأوردر {order_number} اتسلّم. الإجمالي {order_total} {order_currency}.',
        'order_cancelled' => 'الأوردر {order_number} اتلغى. العميل: {customer_name}.',
        'order_refunded'  => 'الأوردر {order_number} اترجّع مبلغه: {order_total} {order_currency}.',
    ],

    'log' => [
        'menu'         => 'سجل الرسائل',
        'title'        => 'سجل رسائل واتس360',
        'description'  => 'كل تنبيه دخل الطابور، مع رد الخدمة عليه.',
        'empty'        => 'مفيش أي رسالة دخلت الطابور لسه.',
        'id'           => 'م',
        'created_at'   => 'وقت الطابور',
        'event'        => 'الحدث',
        'order_number' => 'الأوردر',
        'recipient'    => 'المستلم',
        'status'       => 'الحالة',
        'attempts'     => 'المحاولات',
        'http_code'    => 'HTTP',
        'message'      => 'الرسالة',
        'error'        => 'السبب',
    ],

    'recipients' => [
        'menu'         => 'المستلمون',
        'title'        => 'مستلمو واتس360',
        'description'  => 'رقم الواتساب اللي بيتبعت له لحساب متجر معيّن، والبلجن بيحتفظ بيه في جدوله.',
        'empty'        => 'مفيش مستلم محفوظ لسه.',
        'user_id'      => 'رقم المستخدم في المتجر',
        'user_id_comment' => 'حساب المتجر اللي الرقم بتاعه، بالترقيم اللي المتجر بيستخدمه. اختياري لأوردرات الزوار.',
        'phone'        => 'رقم الواتساب',
        'phone_comment'   => 'أرقام بس مع كود الدولة. الرقم لازم يكون لشخص وافق يستقبل الرسائل دي.',
        'create'       => 'إضافة مستلم',
        'update'       => 'تعديل المستلم',
    ],

    'guide' => [
        'menu'  => 'دليل الاستخدام',
        'title' => 'دليل Whats360 Order Alerts',
    ],
];
