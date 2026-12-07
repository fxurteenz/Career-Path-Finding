/**
 * Micro-interaction "Click Burst" สำหรับฝั่งผู้เรียน (Notebook Arcade)
 *
 * เมื่อผู้ใช้คลิก/แตะปุ่มหรือลิงก์ที่อยู่ภายใน element ที่มี data-arcade
 * จะมีประกายจุดสีม่วง-ชมพู-เหลืองเล็ก ๆ กระจายออกจากจุดที่คลิก แล้วหายไปเอง
 *
 * - ไม่บล็อกการคลิก (ฟัง pointerdown แบบ passive และ element ประกายไม่รับ pointer event)
 * - ไม่ทำงานเมื่อผู้ใช้ตั้งค่า "ลดการเคลื่อนไหว" (prefers-reduced-motion)
 * - ไม่ทำงานกับปุ่ม/เมนูที่ disabled หรือ aria-disabled
 * - หน้าตาประกายกำหนดใน resources/css/app.css (.arcade-burst, .arcade-burst__dot)
 */

const CLICKABLE_SELECTOR = 'a[href], button, select, summary, label[for], [role="button"]';

// สัดส่วนสีตามกฎ 60/30/7/3: ม่วงเป็นหลัก ชมพู Bubblegum และเหลืองเป็นสีเน้นส่วนน้อย
// (8 จุด = ม่วง 4, ชมพู 2, เหลือง 2)
const DOT_COLORS = [
    'var(--color-primary)',
    'var(--color-bubblegum)',
    'var(--color-primary-soft)',
    'var(--color-secondary)',
];

const DOT_COUNT = 8;
const LIFETIME_MS = 600;

/**
 * สร้างประกาย ณ ตำแหน่งพิกัดหน้าจอ (clientX, clientY)
 */
function spawnBurst(x, y) {
    const burst = document.createElement('span');
    burst.className = 'arcade-burst';
    burst.setAttribute('aria-hidden', 'true');
    burst.style.transform = `translate(${x}px, ${y}px)`;

    for (let i = 0; i < DOT_COUNT; i++) {
        // กระจายรอบวงกลมเท่า ๆ กัน และสุ่มมุม/ระยะเล็กน้อยให้ดูเป็นธรรมชาติ
        const angle = (Math.PI * 2 * i) / DOT_COUNT + (Math.random() - 0.5) * 0.5;
        const distance = 16 + Math.random() * 12;

        const dot = document.createElement('span');
        dot.className = 'arcade-burst__dot';
        dot.style.setProperty('--dx', `${(Math.cos(angle) * distance).toFixed(1)}px`);
        dot.style.setProperty('--dy', `${(Math.sin(angle) * distance).toFixed(1)}px`);
        dot.style.setProperty('--dot-color', DOT_COLORS[i % DOT_COLORS.length]);
        burst.appendChild(dot);
    }

    document.body.appendChild(burst);
    window.setTimeout(() => burst.remove(), LIFETIME_MS);
}

/**
 * เริ่มฟังการคลิกทั้งหน้า (เรียกครั้งเดียวจาก app.js)
 */
export function initClickBurst() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    document.addEventListener(
        'pointerdown',
        (event) => {
            if (reduceMotion.matches || event.button !== 0) {
                return;
            }

            const target = event.target instanceof Element ? event.target : null;
            if (!target || !target.closest('[data-arcade]')) {
                return;
            }

            const clickable = target.closest(CLICKABLE_SELECTOR);
            if (!clickable || clickable.matches(':disabled') || clickable.closest('[aria-disabled="true"]')) {
                return;
            }

            spawnBurst(event.clientX, event.clientY);
        },
        { passive: true },
    );
}
