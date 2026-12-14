import { strict as assert } from 'node:assert';
import { test } from 'node:test';
import {
    formatAmount,
    parseAmount,
    projectBreakdown,
    sumAmounts,
} from '../resources/js/lib/allocation-amounts.ts';

void test('amounts are summed exactly, including large and fractional values', () => {
    assert.equal(sumAmounts(['0.10', '0.20']), 30n);
    assert.equal(
        formatAmount(sumAmounts(['9999999999999.99', '0.01'])),
        '10,000,000,000,000.00',
    );
    assert.equal(formatAmount(-1n), '-0.01');
});

void test('incomplete or invalid amounts do not produce a total', () => {
    for (const amount of ['', '-1', '1.001', '1e3', '10000000000000']) {
        assert.equal(parseAmount(amount), null);
        assert.equal(sumAmounts(['1.00', amount]), null);
    }
});

void test('project breakdown accounts for blank, over-budget and invalid amounts', () => {
    assert.deepEqual(projectBreakdown('0.30', ['0.10', '', '0.20']), {
        budget: 30n,
        total: 30n,
        remaining: 0n,
    });
    assert.equal(projectBreakdown('0.29', ['0.10', '0.20']).remaining, -1n);
    assert.equal(projectBreakdown('', ['0.10']).remaining, null);
    assert.equal(projectBreakdown('1.00', ['0.001']).remaining, null);
});
