<x-layouts.admin title="คลังทักษะ Bloom (F03)">
    <div x-data class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-heading text-xl font-semibold text-foreground">ทักษะในคลัง Bloom</h2>
                <p class="mt-1 text-sm tabular-nums text-muted">{{ $catalog->count() }} ทักษะ</p>
            </div>
            <button type="button" @click="$dispatch('open-create-bloom-skill')" aria-haspopup="dialog"
                class="min-h-11 rounded-full bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-hover">
                สร้างทักษะใหม่
            </button>
        </div>

        @if ($catalog->isEmpty())
            <p class="rounded-bento border border-border bg-surface p-5 text-sm text-muted">ยังไม่มีทักษะในคลัง Bloom</p>
        @else
            <ul class="grid gap-4 md:grid-cols-2">
                @foreach ($catalog as $skill)
                    <li x-data class="flex min-w-0 flex-col rounded-bento border border-border bg-surface p-5 shadow-soft-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold tabular-nums text-primary">{{ $skill->code }}</span>
                            <span class="break-words text-xs text-muted">{{ $skill->category }}</span>
                        </div>
                        <h3 class="mt-3 break-words font-heading font-semibold text-foreground">{{ $skill->name_th }}</h3>
                        <p class="mt-1 break-words text-sm text-muted">{{ $skill->name_en }}</p>
                        <p class="mt-3 break-words text-sm text-foreground">{{ $skill->description_th }}</p>
                        <div class="mt-auto flex justify-end gap-2 pt-4">
                            <button type="button" @click="$refs.details.showModal()" aria-haspopup="dialog"
                                aria-label="ดูรายละเอียด {{ $skill->code }}" title="ดูรายละเอียด"
                                class="inline-flex size-11 items-center justify-center rounded-full border border-border text-primary hover:bg-primary-light">
                                <svg class="size-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z" />
                                    <circle cx="12" cy="12" r="2.5" />
                                </svg>
                            </button>
                            <button type="button" @click="$refs.editSkill.showModal()" aria-haspopup="dialog" aria-label="แก้ไข {{ $skill->code }}" title="แก้ไข"
                                class="inline-flex size-11 items-center justify-center rounded-full border border-border text-primary hover:bg-primary-light">
                                <svg class="size-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.5 5.5 4 4M4 20l4.5-1 11-11a2.8 2.8 0 0 0-4-4l-11 11L4 20Z" />
                                </svg>
                            </button>
                            <button type="button" @click="$refs.deleteSkill.showModal()" aria-haspopup="dialog"
                                aria-label="ลบทักษะ {{ $skill->code }}" title="ลบทักษะ"
                                class="inline-flex size-11 items-center justify-center rounded-full border border-border text-rose-700 hover:bg-rose-50">
                                <svg class="size-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5" />
                                </svg>
                            </button>
                        </div>

                        @include('admin.job-roles.catalog-skill-details')
                        @include('admin.job-roles.edit-catalog-skill-dialog')
                        @include('admin.job-roles.delete-catalog-skill-dialog')
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($jobRole)
            <a href="{{ route('admin.job-roles.skills.edit', $jobRole) }}"
                class="inline-flex min-h-11 items-center rounded-full border border-border bg-surface px-4 text-sm font-semibold text-primary hover:bg-primary-light">
                กลับไปจัดการทักษะตำแหน่งงาน
            </a>
        @endif

        @include('admin.job-roles.create-skill-dialog')
    </div>
</x-layouts.admin>
