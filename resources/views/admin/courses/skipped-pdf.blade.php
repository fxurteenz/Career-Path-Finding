<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: garuda, sans-serif; font-size: 11pt; color: #1f2937; }
        h1 { font-size: 15pt; margin-bottom: 4px; color: #991b1b; }
        .meta { font-size: 9.5pt; color: #6b7280; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #fef2f2; color: #991b1b; font-weight: bold; font-size: 10pt; }
        td { font-size: 9.5pt; }
        .note { color: #b91c1c; font-weight: bold; }
    </style>
</head>
<body>
    <h1>รายงานรายการรายวิชาที่ถูกข้ามจากการนำเข้า CSV</h1>
    <div class="meta">
        ไฟล์ต้นฉบับ: {{ $fileName }} | วันที่ส่งออก: {{ $generatedAt }} | จำนวนที่ถูกข้าม: {{ count($skippedRows) }} รายการ
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">แถว</th>
                <th style="width: 12%;">รหัสวิชา</th>
                <th style="width: 22%;">ชื่อวิชา (ไทย)</th>
                <th style="width: 22%;">ชื่อวิชา (อังกฤษ)</th>
                <th style="width: 8%;">หน่วยกิต</th>
                <th style="width: 9%;">หลักสูตร</th>
                <th style="width: 21%;">หมายเหตุ (สาเหตุที่ถูกข้าม)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($skippedRows as $row)
                <tr>
                    <td>{{ $row['row_number'] }}</td>
                    <td>{{ $row['course_code'] !== '' ? $row['course_code'] : '-' }}</td>
                    <td>{{ $row['name_th'] !== '' ? $row['name_th'] : '-' }}</td>
                    <td>{{ $row['name_en'] !== '' ? $row['name_en'] : '-' }}</td>
                    <td>{{ $row['credit'] !== '' ? $row['credit'] : '-' }}</td>
                    <td>{{ $row['curriculum_year'] !== '' ? $row['curriculum_year'] : '-' }}</td>
                    <td class="note">{{ $row['note'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
