<x-layouts.admin title="ตรวจสอบข้อมูลนักศึกษาก่อนนำเข้า (Pre-validation)">
    <x-admin.user-import-preview
        :previewData="$previewData"
        :type="$type"
        :fileName="$fileName"
        :importRoute="route('admin.students.import')"
        :confirmRoute="route('admin.students.import.confirm')"
        confirmRedirectLabel="ส่งกลับไปยังหน้าจัดการรายชื่อนักศึกษา"
    />
</x-layouts.admin>
