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
    <h1>รายงานผลการเรียนที่ถูกข้ามจากการนำเข้า CSV</h1>
    <div class="meta">
        รายวิชา: {{ $course->course_code }} - {{ $course->name_th }} |
        ภาคเรียนที่ {{ $semester }}/{{ $academicYear }} |
        ไฟล์: {{ $fileName }} |
        วันที่ส่งออก: {{ $generatedAt }} |
        จำนวนที่ถูกข้าม: {{ count($skippedRows) }} รายการ
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 7%;">แถว</th>
                <th style="width: 18%;">รหัสนักศึกษา</th>
                <th style="width: 28%;">ชื่อ - นามสกุล</th>
                <th style="width: 10%;">เกรด</th>
                <th style="width: 37%;">หมายเหตุ (สาเหตุที่ถูกข้าม)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($skippedRows as $row)
                <tr>
                    <td>{{ $row['row_number'] }}</td>
                    <td>{{ $row['student_code'] !== '' ? $row['student_code'] : '-' }}</td>
                    <td>{{ $row['full_name'] }}</td>
                    <td>{{ $row['grade'] !== '' ? $row['grade'] : '-' }}</td>
                    <td class="note">{{ $row['note'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
