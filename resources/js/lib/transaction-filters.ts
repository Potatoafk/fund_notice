export type TransactionFilterFields = {
    batch_number: string | null;
    fund_number: string;
    release_name: string;
    release_type: string | null;
    saro_number: string | null;
    nca_number: string | null;
    bank_name: string;
    status: string;
};

export type TransactionFilters = {
    search: string;
    release: string;
    status: string;
    bank: string;
};

export function matchesTransactionFilters(
    transaction: TransactionFilterFields,
    filters: TransactionFilters,
): boolean {
    const query = filters.search.trim().toLowerCase();
    const matchesSearch = [
        transaction.batch_number,
        transaction.fund_number,
        transaction.release_name,
        transaction.release_type,
        transaction.saro_number,
        transaction.nca_number,
        transaction.bank_name,
        transaction.status,
    ].some((value) => value?.toLowerCase().includes(query));

    return (
        matchesSearch &&
        (!filters.release || transaction.release_name === filters.release) &&
        (!filters.status || transaction.status === filters.status) &&
        (!filters.bank || transaction.bank_name === filters.bank)
    );
}
