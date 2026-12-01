import { exportMethod } from '@/routes/reports';

function xsrfToken(): string {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);

    return match ? decodeURIComponent(match[1]) : '';
}

/**
 * Requests an Excel workbook for the given transactions and saves it.
 * Throws an Error with a user-facing message when the download fails.
 */
export async function downloadReport(ids: number[]): Promise<void> {
    const response = await fetch(exportMethod().url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/octet-stream',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': xsrfToken(),
        },
        body: JSON.stringify({ ids }),
    }).catch(() => {
        throw new Error('Could not reach the server. Please try again.');
    });

    if (!response.ok) {
        throw new Error('The report could not be exported. Please try again.');
    }

    const disposition = response.headers.get('Content-Disposition') ?? '';
    const filename =
        disposition.match(/filename="?([^";]+)"?/)?.[1] ?? 'fund-report.xlsx';
    const url = URL.createObjectURL(await response.blob());
    const link = document.createElement('a');

    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
}
