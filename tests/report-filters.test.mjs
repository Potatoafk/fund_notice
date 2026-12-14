import { strict as assert } from 'node:assert';
import { test } from 'node:test';
import {
    emptyReportFilters,
    matchesReportFilters,
    sumAmounts,
} from '../resources/js/lib/report-filters.ts';

const row = {
    id: 1,
    batch_number: 'B-1',
    transaction_date: '2026-11-25',
    release_name: 'LGSF',
    release_type: 'FA',
    fund_number: '01 101 407',
    saro_number: null,
    nca_number: null,
    status: 'Allocated',
    bank_name: 'LBP',
    place_count: 2,
    project_count: 3,
    allocated_amount: '150.10',
};

void test('search, selects and date range combine', () => {
    const filters = {
        ...emptyReportFilters,
        search: ' b-1 ',
        bank_name: 'LBP',
        dateFrom: '2026-11-01',
        dateTo: '2026-11-25',
    };

    assert.equal(matchesReportFilters(row, filters), true);
    assert.equal(
        matchesReportFilters(row, { ...filters, status: 'Pending' }),
        false,
    );
    assert.equal(
        matchesReportFilters(row, { ...filters, dateTo: '2026-11-24' }),
        false,
    );
    assert.equal(
        matchesReportFilters(row, { ...filters, search: 'zzz' }),
        false,
    );
});

void test('date filters exclude rows without a date', () => {
    const filters = { ...emptyReportFilters, dateFrom: '2026-01-01' };

    assert.equal(
        matchesReportFilters({ ...row, transaction_date: null }, filters),
        false,
    );
});

void test('amounts are summed without floating point drift', () => {
    assert.equal(sumAmounts(['0.10', '0.20']), 0.3);
});
