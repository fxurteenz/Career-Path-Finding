<dialog x-ref="deleteSkill" aria-labelledby="delete-catalog-skill-{{ $skill->id }}"
    class="m-auto max-h-[90dvh] w-11/12 max-w-lg overflow-y-auto rounded-bento border border-border bg-surface p-6 text-foreground shadow-soft-lg backdrop:bg-foreground/50">
    <h2 id="delete-catalog-skill-{{ $skill->id }}" class="font-heading text-lg font-semibold">ลบทักษะ {{ $skill->code }}</h2>
    <p class="mt-2 text-sm text-muted">
        การลบ {{ $skill->name_th }} จะลบคำอธิบายระดับ Bloom การเชื่อมกับตำแหน่งงานและรายวิชา รวมถึงระดับทักษะของนักศึกษาที่ระบบคำนวณและเก็บไว้สำหรับทักษะนี้
    </p>
    <form method="POST" action="{{ route('admin.bloom-skills.destroy', $skill) }}" class="mt-5 flex flex-wrap justify-end gap-2">
        @csrf
        @method('DELETE')
        <button type="button" @click="$refs.deleteSkill.close()" autofocus
            class="min-h-11 rounded-full border border-border px-4 text-sm font-semibold hover:bg-surface-hover">ยกเลิก</button>
        <button type="submit" class="min-h-11 rounded-full border border-rose-200 bg-rose-50 px-4 text-sm font-semibold text-rose-700 hover:bg-rose-100">
            ยืนยันการลบทักษะ
        </button>
    </form>
</dialog>
