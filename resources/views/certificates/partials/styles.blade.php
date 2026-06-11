  <style>

/* إعدادات ورقة A4 والطباعة */
@page { 
    size: A4; 
    margin: 20mm; 
}

body {
    font-family: 'Amiri', 'Tajawal', serif;
    direction: rtl;
    color: #0d1b2a;
    background-color: #f7f7f7;
    margin: 0;
    padding: 0;
}

/* حاوية الورقة A4 */
.a4-container {
    width: 210mm;
    min-height: 297mm;
    padding: 20mm;
    margin: 20px auto;
    background: #fff;
    box-sizing: border-box;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    position: relative;
}

/* ترويسة ثلاثية الأعمدة (Grid) */
.doc-header {
    display: grid;
    grid-template-columns: 35% 30% 35%;
    gap: 10px;
    align-items: start;
    margin-bottom: 20px;
}

.header-right { 
    text-align: right; 
    font-size: 14px;
    line-height: 1.6;
}

.header-center { 
    text-align: center; 
}

.header-left { 
    direction: ltr; 
    text-align: left; 
    font-size: 14px;
    line-height: 1.6;
}

/* التحكم التام في حجم الشعار وتمركزه */
.logo-wrapper { 
    width: 90px; 
    height: 90px; 
    margin: 0 auto 5px auto;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 50%;
    border: 1px solid #000;
    background: #fff;
}
.logo-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.date {
    font-size: 13px;
    font-weight: bold;
    margin-top: 5px;
}

hr { 
    border: none; 
    border-top: 1px solid #000; 
    margin: 15px 0; 
    grid-column: 1 / -1; /* يمتد على السطر كاملاً داخل الـ Grid */
}

/* معلومات الوثيقة: رقم وعنوان وتاريخ */
.doc-info { 
    display: grid; 
    grid-template-columns: 30% 40% 30%; 
    align-items: center; 
    margin-bottom: 30px; 
    margin-top: 20px;
}

.info-right { text-align: right; font-size: 15px; }
.info-left { text-align: left; font-size: 15px; }
.info-center { text-align: center; }
.info-center h2 { font-size: 24px; font-weight: 800; text-decoration: underline; margin: 0; }

/* محتوى الشهادة */
.doc-body { 
    text-align: justify; 
    line-height: 2; 
    font-size: 18px; 
    margin-top: 40px; 
    min-height: 120mm; /* مساحة افتراضية للمحتوى */
}

/* تذييل الوثيقة والتوقيع والختم */
.certificate-footer { 
    display: grid; 
    grid-template-columns: 45% 10% 45%; 
    align-items: start; 
    gap: 10px; 
    margin-top: 50px; 
}

.signature-box { 
    text-align: right; 
    font-size: 16px;
}

.signature-label { 
    font-weight: 700; 
    display: block;
    margin-bottom: 60px; /* مساحة فارغة للتوقيع اليدوي */
}

.signature-line {
    font-weight: 700;
}

.stamp-box { 
    border: 2px dashed #ccc; 
    min-height: 100px; 
    border-radius: 8px; 
    display: flex; 
    align-items: center; 
    justify-content: center;
    color: #777;
    font-size: 14px;
}

.certificate-note {
    text-align: center;
    font-size: 12px;
    color: #555;
    margin-top: 40px;
    border-top: 1px solid #eee;
    padding-top: 10px;
}

@media print {
    body, .a4-container { background: #fff; box-shadow: none; margin: 0; }
    .no-print { display: none; }
}
</style>