<dialog
    id="change-password-dialog"
    aria-labelledby="change-password-title"
    aria-describedby="change-password-description"
    x-data="{ showPasswords: false, submitting: false }"
    x-init="if (@js($errors->changePassword->any())) {
        $nextTick(() => $el.showModal())
    }"
    @open-change-password.window="if (!$el.open) { $el.showModal() }"
    @close="
        $refs.passwordForm.reset();
        showPasswords = false;
        submitting = false;
    "
    class="m-auto w-11/12 max-w-md max-h-[90dvh] overflow-y-auto rounded-bento border border-border bg-surface p-6 text-foreground shadow-soft-lg backdrop:bg-foreground/50">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h2
                id="change-password-title"
                class="font-heading text-xl font-semibold">
                เปลี่ยนรหัสผ่าน
            </h2>

            <p
                id="change-password-description"
                class="mt-2 text-sm text-muted">
                ยืนยันรหัสผ่านปัจจุบัน แล้วกำหนดรหัสผ่านใหม่สำหรับบัญชีของคุณ
            </p>
        </div>

        <button
            type="button"
            @click="$el.closest('dialog').close()"
            aria-label="ปิดหน้าต่างเปลี่ยนรหัสผ่าน"
            class="inline-flex size-11 shrink-0 items-center justify-center rounded-full text-muted transition-colors hover:bg-canvas hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <svg
                class="size-5"
                aria-hidden="true"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <form
        x-ref="passwordForm"
        action="{{ route('student.password.update') }}"
        method="POST"
        @submit="submitting = true"
        class="mt-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label
                for="current_password"
                class="mb-2 block text-sm font-medium">
                รหัสผ่านปัจจุบัน
            </label>

            <input
                id="current_password"
                name="current_password"
                type="password"
                :type="showPasswords ? 'text' : 'password'"
                autocomplete="current-password"
                required
                autofocus
                aria-describedby="current-password-error"
                aria-invalid="{{ $errors->changePassword->has('current_password') ? 'true' : 'false' }}"
                class="w-full rounded-xl border border-border-strong bg-canvas px-4 py-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">

            <p
                id="current-password-error"
                class="mt-2 text-sm text-neon-rose-text"
                aria-live="polite">
                @error('current_password', 'changePassword')
                {{ $message }}
                @enderror
            </p>
        </div>

        <div>
            <label
                for="password"
                class="mb-2 block text-sm font-medium">
                รหัสผ่านใหม่
            </label>

            <input
                id="password"
                name="password"
                type="password"
                :type="showPasswords ? 'text' : 'password'"
                autocomplete="new-password"
                minlength="8"
                required
                aria-describedby="password-help password-error"
                aria-invalid="{{ $errors->changePassword->has('password') ? 'true' : 'false' }}"
                class="w-full rounded-xl border border-border-strong bg-canvas px-4 py-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">

            <p id="password-help" class="mt-2 text-xs text-muted">
                อย่างน้อย 8 ตัวอักษร และแตกต่างจากรหัสผ่านปัจจุบัน
            </p>

            <p
                id="password-error"
                class="mt-2 text-sm text-neon-rose-text"
                aria-live="polite">
                @error('password', 'changePassword')
                {{ $message }}
                @enderror
            </p>
        </div>

        <div>
            <label
                for="password_confirmation"
                class="mb-2 block text-sm font-medium">
                ยืนยันรหัสผ่านใหม่
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                :type="showPasswords ? 'text' : 'password'"
                autocomplete="new-password"
                required
                aria-describedby="password-confirmation-error"
                aria-invalid="{{ $errors->changePassword->has('password_confirmation') ? 'true' : 'false' }}"
                class="w-full rounded-xl border border-border-strong bg-canvas px-4 py-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">

            <p
                id="password-confirmation-error"
                class="mt-2 text-sm text-neon-rose-text"
                aria-live="polite">
                @error('password_confirmation', 'changePassword')
                {{ $message }}
                @enderror
            </p>
        </div>

        <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm">
            <input
                type="checkbox"
                x-model="showPasswords"
                class="size-4 accent-primary">
            <span>แสดงรหัสผ่านที่กรอก</span>
        </label>

        <div class="flex flex-wrap justify-end gap-3 border-t border-border pt-5">
            <button
                type="button"
                @click="$el.closest('dialog').close()"
                class="min-h-11 rounded-full border border-border-strong px-5 py-2.5 text-sm font-medium transition-colors hover:bg-canvas focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                ยกเลิก
            </button>

            <button
                type="submit"
                :disabled="submitting"
                class="min-h-11 rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-60">
                <span x-text="submitting ? 'กำลังบันทึก...' : 'บันทึกรหัสผ่านใหม่'">
                    บันทึกรหัสผ่านใหม่
                </span>
            </button>
        </div>
    </form>
</dialog>