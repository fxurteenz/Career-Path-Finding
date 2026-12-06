<x-layouts.admin title="ตรวจสอบข้อมูลก่อนนำเข้า (Pre-validation)">
    <x-admin.user-import-preview
        :previewData="$previewData"
        :type="$type"
        :fileName="$fileName"
        :importRoute="route('admin.users.import')"
        :confirmRoute="route('admin.users.import.confirm')"
        confirmRedirectLabel="ส่งกลับไปยังหน้าแดชบอร์ด"
    />
</x-layouts.admin>
