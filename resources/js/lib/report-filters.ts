export type ReportRow = {
    id: number;
    batch_number: string | null;
    transaction_date: string | null;
    release_name: string;
    release_type: string | null;
    fund_number: string;
    saro_number: string | null;
    nca_number: string | null;
    status: string;
    bank_name: string;
    place_count: number;
    project_count: number;
    allocated_amount: string;
};

export type ReportSelectKey = 'release_name' | 'status' | 'bank_name';

export type ReportFilters = {
    search: string;
    dateFrom: string;
    dateTo: string;
} & Record<ReportSelectKey, string>;

export const emptyReportFilters: ReportFilters = {
    search: '',
    dateFrom: '',
    dateTo: '',
    release_name: '',
    status: '',
    bank_name: '',
};

export const reportSelectKeys: ReportSelectKey[] = [
    'release_name',
    'status',
    'bank_name',
];

export function matchesReportFilters(
    row: ReportRow,
    filters: ReportFilters,
): boolean {
    const query = filters.search.trim().toLowerCase();
    const matchesSearch =
        query === '' ||
        [
            row.batch_number,
            row.release_name,
            row.release_type,
            row.fund_number,
            row.saro_number,
            row.nca_number,
            row.status,
            row.bank_name,
        ].some((value) => value?.toLowerCase().includes(query));

    if (!matchesSearch) {
        return false;
    }

    if (
        reportSelectKeys.some(
            (key) => filters[key] && row[key] !== filters[key],
        )
    ) {
        return false;
    }

    if (
        filters.dateFrom &&
        (!row.transaction_date || row.transaction_date < filters.dateFrom)
    ) {
        return false;
    }

    if (
        filters.dateTo &&
        (!row.transaction_date || row.transaction_date > filters.dateTo)
    ) {
        return false;
    }

    return true;
}

export function sumAmounts(amounts: string[]): number {
    const cents = amounts.reduce(
        (total, amount) => total + Math.round(Number(amount) * 100),
        0,
    );

    return cents / 100;
}
