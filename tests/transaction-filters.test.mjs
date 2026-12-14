import { strict as assert } from 'node:assert';
import { test } from 'node:test';
import { matchesTransactionFilters } from '../resources/js/lib/transaction-filters.ts';

const transaction = {
    batch_number: null,
    fund_number: '01 101 407',
    release_name: 'LGSF',
    release_type: 'FA',
    saro_number: 'SARO-001',
    nca_number: null,
    bank_name: 'LBP',
    status: 'Partially Allocated',
};

void test('search combines with selected release, status and bank', () => {
    const filters = {
        search: '  saro-001  ',
        release: 'LGSF',
        status: 'Partially Allocated',
        bank: 'LBP',
    };

    assert.equal(matchesTransactionFilters(transaction, filters), true);
    for (const [field, value] of [
        ['search', 'missing'],
        ['release', 'NTA'],
        ['status', 'Allocated'],
        ['bank', 'DBP'],
    ]) {
        assert.equal(
            matchesTransactionFilters(transaction, {
                ...filters,
                [field]: value,
            }),
            false,
        );
    }
});

void test('empty filters show transactions with optional values missing', () => {
    assert.equal(
        matchesTransactionFilters(transaction, {
            search: '',
            release: '',
            status: '',
            bank: '',
        }),
        true,
    );
});
