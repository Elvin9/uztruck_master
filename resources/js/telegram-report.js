/**
 * Uzbek-formatted diagnostic report for Telegram / copy-paste to truck owner.
 */
export function buildTelegramReport(fault, brandLabelFn = (b) => b) {
    const brand = brandLabelFn(fault.brand);
    const steps = (fault.fix_steps_uz ?? [])
        .map((step, i) => `${i + 1}. ${step}`)
        .join('\n');

    return [
        '🛠 UzTruck-Master — Diagnostika hisoboti',
        '',
        `🚛 Brend: ${brand}`,
        `⚠️ Kod: ${fault.code} (${fault.code_type})`,
        `🔧 Motor: ${fault.engine_model}`,
        '',
        '📌 Muammo:',
        fault.title_uz,
        '',
        '📍 Joylashuv:',
        fault.location_uz || '—',
        '',
        '✅ Ta\'mirlash:',
        steps,
        '',
        '— UzTruck-Master | O\'zbekiston',
    ].join('\n');
}

export function buildTelegramShareUrl(reportText) {
    const text = encodeURIComponent(reportText);
    return `https://t.me/share/url?url=${encodeURIComponent('https://uztruck.uz')}&text=${text}`;
}
