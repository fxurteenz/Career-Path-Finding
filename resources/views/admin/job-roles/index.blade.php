<x-layouts.admin title="ตำแหน่งงานและทักษะ Bloom (F03)">
    @if ($jobRoles->isEmpty())
        <p class="rounded-bento border border-border bg-surface p-6 text-sm text-muted">
            ยังไม่มีตำแหน่งงานในระบบ
        </p>
    @else
        <div x-data="{ selectedRole: {{ $jobRoles->first()->id }} }" class="space-y-6">
            <div class="rounded-bento border border-border bg-surface p-6 shadow-soft-sm">
                <label for="job-role" class="block font-semibold text-foreground">เลือกตำแหน่งงาน</label>
                <select id="job-role" x-model.number="selectedRole"
                    class="mt-2 min-h-11 w-full rounded-xl border border-border bg-canvas px-3.5 py-2.5 text-sm text-foreground focus:border-primary focus:ring-2 focus:ring-primary/20 sm:max-w-xl">
                    @foreach ($jobRoles as $jobRole)
                        <option value="{{ $jobRole->id }}">{{ $jobRole->title_th }} ({{ $jobRole->title_en }})</option>
                    @endforeach
                </select>
            </div>

            @foreach ($jobRoles as $jobRole)
                <section x-show="selectedRole === {{ $jobRole->id }}" @if (! $loop->first) x-cloak @endif
                    aria-labelledby="role-title-{{ $jobRole->id }}" class="space-y-4">
                    <div>
                        <h2 id="role-title-{{ $jobRole->id }}" class="font-heading text-xl font-semibold text-foreground">{{ $jobRole->title_th }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ $jobRole->description_th }}</p>
                    </div>

                    @include('admin.job-roles.skill-details', ['skills' => $jobRole->skills])

                    <form method="POST" action="{{ route('admin.job-roles.confirm', $jobRole) }}" class="flex justify-end">
                        @csrf
                        <button type="submit" class="min-h-11 rounded-full bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-hover">
                            ยืนยันตำแหน่งงาน
                        </button>
                    </form>
                </section>
            @endforeach
        </div>
    @endif
</x-layouts.admin>
