# VIZORA Business — قالب ووردبريس عربي لموقع شركة خدمات

**الحالة:** قيد البناء — لم يُختبر بعد على ووردبريس حقيقي.
**السعر المخطط:** 750 ج.م (Standard) · 1600 ج.م (Full code).
**الترخيص:** VIZORA Commercial License v1.0 — انظر `LICENSE.md`.

## داخل المستودع
```
wp-content/themes/vizora-business/   القالب (style.css, functions.php, templates)
dist/vizora-business.zip             حزمة التركيب
blueprint.json                       وصف تشغيل تجربة ووردبريس بلا استضافة (WordPress Playground)
```

## كيف يُختبر القالب بلا استضافة وبلا تكلفة
WordPress Playground يشغّل ووردبريس حقيقيًا داخل المتصفح (PHP مترجم إلى WebAssembly)، بلا حساب وبلا خادم:
`https://playground.wordpress.net/?blueprint-url=https://volex960.github.io/wp-business/blueprint.json`

الخطوات في `blueprint.json`: تسجيل دخول المدير، تركيب `dist/vizora-business.zip` من هذا المستودع وتنشيطه، ثم ضبط اسم الموقع والروابط الدائمة. هذا تشغيل حقيقي لووردبريس، لا معاينة ثابتة.

## ما لم يُنجز بعد
- لم يُختبر القالب على ووردبريس فعليًا بعد (لا استيراد ولا فحص صفحات).
- لا محتوى تجريبي (WXR) بعد، ولا صور متجر، ولا نص صفحة المنتج.
- صفحة التواصل غير مبنية.
