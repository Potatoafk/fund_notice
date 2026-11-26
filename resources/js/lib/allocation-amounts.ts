export function parseAmount(amount: string): bigint | null {
    if (!/^\d{1,13}(\.\d{1,2})?$/.test(amount)) {
        return null;
    }

    const [whole, fraction = ''] = amount.split('.');

    return BigInt(whole) * 100n + BigInt(fraction.padEnd(2, '0'));
}

export function sumAmounts(amounts: string[]): bigint | null {
    let total = 0n;

    for (const amount of amounts) {
        const cents = parseAmount(amount);
        if (cents === null) {
            return null;
        }
        total += cents;
    }

    return total;
}

export function projectBreakdown(
    placeAmount: string,
    projectAmounts: string[],
) {
    const budget = parseAmount(placeAmount);
    const total = sumAmounts(projectAmounts.map((amount) => amount || '0'));

    return {
        budget,
        total,
        remaining: budget !== null && total !== null ? budget - total : null,
    };
}

export function formatAmount(cents: bigint): string {
    const absolute = cents < 0n ? -cents : cents;
    const sign = cents < 0n ? '-' : '';

    return `${sign}${(absolute / 100n).toLocaleString('en-PH')}.${String(absolute % 100n).padStart(2, '0')}`;
}
