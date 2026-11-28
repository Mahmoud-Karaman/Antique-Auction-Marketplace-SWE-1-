<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antique Auction Marketplace - تجربة Tailwind + CSS</title>

  <link rel="stylesheet" href="assets/css/tailwind.css">
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <!-- هيدر بكلاسات Tailwind -->
    <header class="bg-amber-900 text-white shadow-md">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold tracking-wide">سوق التحف والمزادات</h1>
            <span class="text-xs bg-amber-700 px-3 py-1 rounded-full">Tailwind v4 + Custom CSS</span>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-10 space-y-8">
        <section class="bg-white rounded-xl shadow p-6 border border-slate-200">
            <h2 class="text-2xl font-semibold text-amber-950 mb-2">اختبار التصميم</h2>
            <p class="text-slate-600 mb-6">
                لو الخلفية رمادي فاتح والبطاقة بيضاء والحواف مستديرة، يبقى <code class="px-1.5 py-0.5 bg-slate-100 rounded text-sm">tailwind.css</code> شغال تمام.
            </p>

            <!-- بطاقة تستخدم كلاس .team-card من ملف style.css العادي -->
            <div class="team-card">
                <h3>عنصر بـ Custom CSS</h3>
                <p>ده بيقرأ من ملف <code>style.css</code> العادي جنب كلاسات Tailwind من غير مشاكل.</p>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <button type="button" class="px-5 py-2.5 rounded-lg bg-amber-700 hover:bg-amber-800 text-white font-medium transition cursor-pointer">
                    زر Tailwind
                </button>
                <a href="#" class="px-5 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium transition">
                    رابط تجريبي
                </a>
            </div>
        </section>
    </main>

</body>
</html>