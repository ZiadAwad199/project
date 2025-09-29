<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة وظيفة جديدة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">إضافة وظيفة جديدة</h1>

        <form method="POST" action="{{ route('jobs.store') }}" enctype="multipart/form-data" class="card p-4 shadow-sm">
            @csrf
            <div class="mb-3">
                <label class="form-label">العنوان</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">الوصف</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">المتطلبات</label>
                <textarea name="requirements" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">الراتب</label>
                <input type="text" name="salary" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">الموقع</label>
                <input type="text" name="location" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">نوع الوظيفة</label>
                <select name="type" class="form-select">
                    <option value="full-time">دوام كامل</option>
                    <option value="part-time">دوام جزئي</option>
                    <option value="remote">عن بُعد</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">اسم الشركة</label>
                <input type="text" name="company_name" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">شعار الشركة</label>
                <input type="file" name="company_logo" class="form-control">
            </div>

            <button class="btn btn-primary">حفظ الوظيفة</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>