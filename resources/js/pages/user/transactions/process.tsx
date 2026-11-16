import { Form, Head, Link } from '@inertiajs/react';
import { ArrowLeft, Plus, Trash2 } from 'lucide-react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Place = {
    id: number;
    name: string;
    province_id?: number;
    municipality_id?: number;
};
type Project = { name?: string; amount?: string };
type Bank = { id: number; name: string };
type Allocation = {
    level: 'province' | 'municipality' | 'barangay';
    placeId?: string;
    bankId?: string;
    ncaNumber?: string;
    projects: Project[];
};

type Props = {
    transaction: {
        id: number;
        batch: string;
        fund_number: string;
        amount: string;
        release_type: { code: string; name: string };
    };
    provinces: Place[];
    municipalities: Place[];
    barangays: Place[];
    banks: Bank[];
    allocations: Array<{
        allocation_level: string;
        bank_id: number | null;
        nca: { nca_number: string } | null;
        province_id: number | null;
        municipality_id: number | null;
        barangay_id: number | null;
        projects: Project[];
    }>;
};

const fieldClassName =
    'h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]';

export default function ProcessFundTransaction({
    transaction,
    provinces,
    municipalities,
    barangays,
    banks,
    allocations: savedAllocations,
}: Props) {
    const [allocations, setAllocations] = useState<Allocation[]>(
        savedAllocations.length > 0
            ? savedAllocations.map((allocation) => ({
                  level: allocation.allocation_level as Allocation['level'],
                  placeId: String(
                      allocation.province_id ??
                          allocation.municipality_id ??
                          allocation.barangay_id ??
                          '',
                  ),
                  bankId: allocation.bank_id ? String(allocation.bank_id) : '',
                  ncaNumber: allocation.nca?.nca_number ?? '',
                  projects: allocation.projects,
              }))
            : [{ level: 'province', projects: [{}] }],
    );

    const total = allocations.reduce(
        (sum, allocation) =>
            sum +
            allocation.projects.reduce(
                (projectSum, project) =>
                    projectSum + Number(project.amount ?? 0),
                0,
            ),
        0,
    );

    const updateAllocation = (
        allocationIndex: number,
        update: Partial<Allocation>,
    ) => {
        setAllocations((current) =>
            current.map((allocation, index) =>
                index === allocationIndex
                    ? { ...allocation, ...update }
                    : allocation,
            ),
        );
    };

    const updateProject = (
        allocationIndex: number,
        projectIndex: number,
        update: Partial<Project>,
    ) => {
        setAllocations((current) =>
            current.map((allocation, index) =>
                index === allocationIndex
                    ? {
                          ...allocation,
                          projects: allocation.projects.map((project, index) =>
                              index === projectIndex
                                  ? { ...project, ...update }
                                  : project,
                          ),
                      }
                    : allocation,
            ),
        );
    };

    return (
        <>
            <Head title="Process LGSF allocation" />
            <div className="flex flex-col gap-8 p-4 md:p-8">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <Link
                            href="/user/transactions"
                            className="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground"
                        >
                            <ArrowLeft className="size-4" aria-hidden="true" />
                            Back to transactions
                        </Link>
                        <p className="mt-6 text-sm font-medium text-primary">
                            LGSF allocation
                        </p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight">
                            Process fund allocation
                        </h1>
                        <p className="mt-2 text-muted-foreground">
                            Select the places and projects funded by this
                            transaction.
                        </p>
                    </div>
                    <div className="rounded-lg border border-border bg-card px-4 py-3 text-sm">
                        <p className="text-muted-foreground">
                            Batch / Fund number
                        </p>
                        <p className="font-semibold">
                            {transaction.batch} / {transaction.fund_number}
                        </p>
                        <p className="mt-1 text-muted-foreground">
                            Total fund:{' '}
                            <strong className="text-foreground">
                                {transaction.amount}
                            </strong>
                        </p>
                    </div>
                </div>

                <Form
                    action={`/user/transactions/${transaction.id}/allocation`}
                    method="post"
                    className="grid gap-6"
                >
                    {({ errors, processing }) => (
                        <>
                            {allocations.map((allocation, allocationIndex) => (
                                <div
                                    key={allocationIndex}
                                    className="rounded-xl border border-border bg-card p-6"
                                >
                                    <div className="flex items-center justify-between gap-4">
                                        <h2 className="font-semibold">
                                            Allocation {allocationIndex + 1}
                                        </h2>
                                        {allocations.length > 1 && (
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="icon"
                                                onClick={() =>
                                                    setAllocations((current) =>
                                                        current.filter(
                                                            (_, index) =>
                                                                index !==
                                                                allocationIndex,
                                                        ),
                                                    )
                                                }
                                                aria-label="Remove place"
                                            >
                                                <Trash2 className="size-4" />
                                            </Button>
                                        )}
                                    </div>
                                    <div className="mt-4 grid gap-2">
                                        <Label
                                            htmlFor={`bank-${allocationIndex}`}
                                        >
                                            Bank
                                        </Label>
                                        <select
                                            id={`bank-${allocationIndex}`}
                                            name={`allocations[${allocationIndex}][bank_id]`}
                                            value={allocation.bankId ?? ''}
                                            onChange={(event) =>
                                                updateAllocation(
                                                    allocationIndex,
                                                    {
                                                        bankId: event.target
                                                            .value,
                                                        ncaNumber: '',
                                                    },
                                                )
                                            }
                                            className={fieldClassName}
                                            required
                                        >
                                            <option value="">
                                                Select a bank
                                            </option>
                                            {banks.map((bank) => (
                                                <option
                                                    key={bank.id}
                                                    value={bank.id}
                                                >
                                                    {bank.name}
                                                </option>
                                            ))}
                                        </select>
                                        <InputError
                                            message={
                                                errors[
                                                    `allocations.${allocationIndex}.bank_id`
                                                ]
                                            }
                                        />
                                        <Label
                                            htmlFor={`nca-${allocationIndex}`}
                                        >
                                            NCA
                                        </Label>
                                        <Input
                                            id={`nca-${allocationIndex}`}
                                            name={`allocations[${allocationIndex}][nca_number]`}
                                            value={allocation.ncaNumber ?? ''}
                                            onChange={(event) =>
                                                updateAllocation(
                                                    allocationIndex,
                                                    {
                                                        ncaNumber:
                                                            event.target.value,
                                                    },
                                                )
                                            }
                                            placeholder="Enter NCA number"
                                            required
                                        />
                                        <InputError
                                            message={
                                                errors[
                                                    `allocations.${allocationIndex}.nca_number`
                                                ]
                                            }
                                        />
                                        <Label
                                            htmlFor={`allocation-level-${allocationIndex}`}
                                        >
                                            Allocation level
                                        </Label>
                                        <select
                                            id={`allocation-level-${allocationIndex}`}
                                            name={`allocations[${allocationIndex}][allocation_level]`}
                                            value={allocation.level}
                                            onChange={(event) =>
                                                updateAllocation(
                                                    allocationIndex,
                                                    {
                                                        level: event.target
                                                            .value as Allocation['level'],
                                                        placeId: '',
                                                    },
                                                )
                                            }
                                            className={fieldClassName}
                                        >
                                            <option value="province">
                                                Province
                                            </option>
                                            <option value="municipality">
                                                Municipality
                                            </option>
                                            <option value="barangay">
                                                Barangay
                                            </option>
                                        </select>
                                        <InputError
                                            message={
                                                errors[
                                                    `allocations.${allocationIndex}.allocation_level`
                                                ]
                                            }
                                        />
                                        <Label
                                            htmlFor={`place-${allocationIndex}`}
                                        >
                                            {allocation.level[0].toUpperCase() +
                                                allocation.level.slice(1)}
                                        </Label>
                                        <select
                                            id={`place-${allocationIndex}`}
                                            name={`allocations[${allocationIndex}][${allocation.level}_id]`}
                                            value={allocation.placeId ?? ''}
                                            onChange={(event) =>
                                                updateAllocation(
                                                    allocationIndex,
                                                    {
                                                        placeId:
                                                            event.target.value,
                                                    },
                                                )
                                            }
                                            className={fieldClassName}
                                            required
                                        >
                                            <option value="">
                                                Select a place
                                            </option>
                                            {(allocation.level === 'province'
                                                ? provinces
                                                : allocation.level ===
                                                    'municipality'
                                                  ? municipalities
                                                  : barangays
                                            ).map((place) => (
                                                <option
                                                    key={place.id}
                                                    value={place.id}
                                                >
                                                    {place.name}
                                                </option>
                                            ))}
                                        </select>
                                        <InputError
                                            message={
                                                errors[
                                                    `allocations.${allocationIndex}.${allocation.level}_id`
                                                ]
                                            }
                                        />
                                    </div>

                                    <div className="mt-6 overflow-x-auto">
                                        <table className="w-full min-w-[36rem] text-left text-sm">
                                            <thead className="border-b border-border text-muted-foreground">
                                                <tr>
                                                    <th className="px-3 py-3 font-medium">
                                                        Project
                                                    </th>
                                                    <th className="w-48 px-3 py-3 font-medium">
                                                        Amount
                                                    </th>
                                                    <th className="w-16 px-3 py-3" />
                                                </tr>
                                            </thead>
                                            <tbody className="divide-y divide-border">
                                                {allocation.projects.map(
                                                    (project, projectIndex) => (
                                                        <tr key={projectIndex}>
                                                            <td className="px-3 py-3">
                                                                <Input
                                                                    name={`allocations[${allocationIndex}][projects][${projectIndex}][name]`}
                                                                    value={
                                                                        project.name ??
                                                                        ''
                                                                    }
                                                                    onChange={(
                                                                        event,
                                                                    ) =>
                                                                        updateProject(
                                                                            allocationIndex,
                                                                            projectIndex,
                                                                            {
                                                                                name: event
                                                                                    .target
                                                                                    .value,
                                                                            },
                                                                        )
                                                                    }
                                                                    placeholder="Project name"
                                                                    required
                                                                />
                                                            </td>
                                                            <td className="px-3 py-3">
                                                                <Input
                                                                    name={`allocations[${allocationIndex}][projects][${projectIndex}][amount]`}
                                                                    value={
                                                                        project.amount ??
                                                                        ''
                                                                    }
                                                                    onChange={(
                                                                        event,
                                                                    ) =>
                                                                        updateProject(
                                                                            allocationIndex,
                                                                            projectIndex,
                                                                            {
                                                                                amount: event
                                                                                    .target
                                                                                    .value,
                                                                            },
                                                                        )
                                                                    }
                                                                    type="number"
                                                                    min="0.01"
                                                                    step="0.01"
                                                                    placeholder="0.00"
                                                                    required
                                                                />
                                                            </td>
                                                            <td className="px-3 py-3">
                                                                {allocation
                                                                    .projects
                                                                    .length >
                                                                    1 && (
                                                                    <Button
                                                                        type="button"
                                                                        variant="ghost"
                                                                        size="icon"
                                                                        onClick={() =>
                                                                            updateAllocation(
                                                                                allocationIndex,
                                                                                {
                                                                                    projects:
                                                                                        allocation.projects.filter(
                                                                                            (
                                                                                                _,
                                                                                                index,
                                                                                            ) =>
                                                                                                index !==
                                                                                                projectIndex,
                                                                                        ),
                                                                                },
                                                                            )
                                                                        }
                                                                        aria-label="Remove project"
                                                                    >
                                                                        <Trash2 className="size-4" />
                                                                    </Button>
                                                                )}
                                                            </td>
                                                        </tr>
                                                    ),
                                                )}
                                            </tbody>
                                        </table>
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            className="mt-4"
                                            onClick={() =>
                                                updateAllocation(
                                                    allocationIndex,
                                                    {
                                                        projects: [
                                                            ...allocation.projects,
                                                            {},
                                                        ],
                                                    },
                                                )
                                            }
                                        >
                                            <Plus className="size-4" />
                                            Add project
                                        </Button>
                                    </div>
                                </div>
                            ))}

                            <div className="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-border bg-card p-6">
                                <div>
                                    <p className="text-sm text-muted-foreground">
                                        Allocation total
                                    </p>
                                    <p className="text-2xl font-semibold">
                                        {total.toFixed(2)} /{' '}
                                        {Number(transaction.amount).toFixed(2)}
                                    </p>
                                    <p className="mt-1 text-sm text-muted-foreground">
                                        The allocation total must equal the fund
                                        total before saving.
                                    </p>
                                </div>
                                <div className="flex gap-3">
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() =>
                                            setAllocations([
                                                ...allocations,
                                                {
                                                    level: 'province',
                                                    projects: [{}],
                                                },
                                            ])
                                        }
                                    >
                                        <Plus className="size-4" />
                                        Add place
                                    </Button>
                                    <Button
                                        type="submit"
                                        disabled={
                                            processing ||
                                            provinces.length +
                                                municipalities.length +
                                                barangays.length ===
                                                0
                                        }
                                    >
                                        Save allocation
                                    </Button>
                                </div>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

ProcessFundTransaction.layout = {
    breadcrumbs: [
        { title: 'Fund transactions', href: '/user/transactions' },
        { title: 'Process allocation', href: '#' },
    ],
};
