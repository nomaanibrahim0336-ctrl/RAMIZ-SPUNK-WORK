export function normalizePakistanPhone(phone: string): string | null {
    const digits = phone.replace(/\D/g, '');

    if (!digits) {
        return null;
    }

    if (digits.length === 12 && digits.startsWith('92')) {
        const national = digits.slice(2);
        return /^3\d{9}$/.test(national) ? `+${digits}` : null;
    }

    if (digits.length === 11 && digits.startsWith('03')) {
        const national = digits.slice(1);
        return /^3\d{9}$/.test(national) ? `+92${national}` : null;
    }

    if (digits.length === 10 && digits.startsWith('3')) {
        return /^3\d{9}$/.test(digits) ? `+92${digits}` : null;
    }

    return null;
}

export function isValidPakistanPhone(phone: string): boolean {
    return normalizePakistanPhone(phone) !== null;
}
