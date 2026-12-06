<x-layouts.admin title="ตรวจสอบข้อมูลอาจารย์ก่อนนำเข้า (Pre-validation)">
    <x-admin.user-import-preview
        :previewData="$previewData"
        :type="$type"
        :fileName="$fileName"
        :importRoute="route('admin.faculty.import')"
        :confirmRoute="route('admin.faculty.import.confirm')"
        confirmRedirectLabel="ส่งกลับไปยังหน้าจัดการรายชื่ออาจารย์"
    />
</x-layouts.admin>
