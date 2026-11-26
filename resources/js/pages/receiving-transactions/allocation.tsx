import { useEffect, useRef, useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { Plus, Trash2 } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    formatAmount,
    projectBreakdown,
    sumAmounts,
} from '@/lib/allocation-amounts';
import { show } from '@/routes/receiving-transactions';
import { store } from '@/routes/receiving-transactions/allocations';

type Project = {
    id: number;
    name: string;
    amount: string;
};

type Place = {
    id: number;
    level: 'Province' | 'Municipality' | 'Barangay';
    provinceId: string;
    municipalityId: string;
    barangayId: string;
    branchId: string;
    amount: string;
    projects: Project[];
};

type Props = {
    transaction: {
        id: number;
        batch_number: string | null;
        total_amount: string;
        bank_name: string;
    };
    branches: { id: number; branch_name: string }[];
    provinces: { id: number; province_name: string }[];
    municipalities: {
        id: number;
        province_id: number;
        municipality_name: string;
    }[];
    barangays: { id: number; municipality_id: number; barangay_name: string }[];
};

const selectClass =
    'border-input focus-visible:border-ring focus-visible:ring-ring/50 flex h-9 w-full rounded-md border bg-transparent px-3 py-1 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm dark:bg-card';

export default function AllocationForm({
    transaction,
    branches,
    provinces,
    municipalities,
    barangays,
}: Props) {
    const nextId = useRef(2);
    const { errors } = usePage().props;
    const [processing, setProcessing] = useState(false);
    const [focusedProjectId, setFocusedProjectId] = useState<number | null>(
        null,
    );
    const [places, setPlaces] = useState<Place[]>([
        {
            id: 0,
            level: 'Province',
            provinceId: '',
            municipalityId: '',
            barangayId: '',
            branchId: '',
            amount: '',
            projects: [{ id: 1, name: '', amount: '' }],
        },
    ]);
    const total = sumAmounts(places.map((place) => place.amount));

    useEffect(() => {
        if (focusedProjectId !== null) {
            document
                .getElementById(`project-name-${focusedProjectId}`)
                ?.focus();
        }
    }, [focusedProjectId]);

    const updatePlace = (id: number, changes: Partial<Place>) => {
        setPlaces((current) =>
            current.map((place) =>
                place.id === id ? { ...place, ...changes } : place,
            ),
        );
    };

    const addPlace = () => {
        const id = nextId.current++;
        const projectId = nextId.current++;
        setPlaces((current) => [
            ...current,
            {
                id,
                level: 'Province',
                provinceId: '',
                municipalityId: '',
                barangayId: '',
                branchId: '',
                amount: '',
                projects: [{ id: projectId, name: '', amount: '' }],
            },
        ]);
    };

    const updateProject = (
        placeId: number,
        projectId: number,
        changes: Partial<Project>,
    ) => {
        setPlaces((current) =>
            current.map((place) =>
                place.id === placeId
                    ? {
                          ...place,
                          projects: place.projects.map((project) =>
                              project.id === projectId
                                  ? { ...project, ...changes }
                                  : project,
                          ),
                      }
                    : place,
            ),
        );
    };

    const addProject = (placeId: number) => {
        const id = nextId.current++;
        setFocusedProjectId(id);
        setPlaces((current) =>
            current.map((place) =>
                place.id === placeId
                    ? {
                          ...place,
                          projects: [
                              ...place.projects,
                              { id, name: '', amount: '' },
                          ],
                      }
                    : place,
            ),
        );
    };

    return (
        <>
            <Head title="LGU Allocation" />
            <div className="flex flex-col gap-6 p-4 md:p-8">
                <div>
                    <Link
                        href={show(transaction.id)}
                        className="text-sm text-muted-foreground hover:text-foreground"
                    >
                        &larr; Back to transaction
                    </Link>
                    <h1 className="mt-4 text-3xl font-semibold">
                        LGU Allocation
                    </h1>
                    <p className="mt-1 text-muted-foreground">
                        {transaction.batch_number
                            ? `Batch ${transaction.batch_number}`
                            : `Transaction #${transaction.id}`}
                        {' · '}Fund amount: PHP {transaction.total_amount}
                    </p>
                </div>

                <p className="text-sm text-muted-foreground">
                    Choose a {transaction.bank_name} branch for each place.
                    Place amounts cannot exceed the remaining transaction
                    amount, and project amounts cannot exceed their place
                    amount.
                </p>

                {branches.length === 0 && (
                    <p role="alert" className="text-sm text-destructive">
                        No branches are available for {transaction.bank_name}. A
                        branch is required to save an allocation.
                    </p>
                )}
                {Object.keys(errors).length > 0 && (
                    <div
                        role="alert"
                        className="rounded-lg border border-destructive p-4 text-sm text-destructive"
                    >
                        <p className="font-semibold">
                            Please correct the following:
                        </p>
                        <ul className="mt-2 list-inside list-disc">
                            {Object.entries(errors).map(([field, message]) => (
                                <li key={field}>{message}</li>
                            ))}
                        </ul>
                    </div>
                )}

                <form
                    onSubmit={(event) => {
                        event.preventDefault();
                        router.post(
                            store.url(transaction.id),
                            { places },
                            {
                                preserveState: true,
                                onStart: () => setProcessing(true),
                                onFinish: () => setProcessing(false),
                            },
                        );
                    }}
                    className="space-y-6"
                >
                    {places.map((place, index) => {
                        const placeMunicipalities = municipalities.filter(
                            (municipality) =>
                                String(municipality.province_id) ===
                                place.provinceId,
                        );
                        const placeBarangays = barangays.filter(
                            (barangay) =>
                                String(barangay.municipality_id) ===
                                place.municipalityId,
                        );
                        const {
                            budget: placeAmount,
                            total: projectTotal,
                            remaining,
                        } = projectBreakdown(
                            place.amount,
                            place.projects.map((project) => project.amount),
                        );

                        return (
                            <section
                                key={place.id}
                                className="space-y-6 rounded-xl border border-border bg-card p-6"
                            >
                                <div className="flex items-center justify-between gap-4">
                                    <h2 className="text-lg font-semibold">
                                        Place {index + 1}
                                    </h2>
                                    {places.length > 1 && (
                                        <Button
                                            type="button"
                                            variant="outline"
                                            onClick={() =>
                                                setPlaces((current) =>
                                                    current.filter(
                                                        (item) =>
                                                            item.id !==
                                                            place.id,
                                                    ),
                                                )
                                            }
                                        >
                                            <Trash2 className="size-4" /> Remove
                                            place
                                        </Button>
                                    )}
                                </div>

                                <div className="grid gap-4 md:grid-cols-2">
                                    <div className="space-y-2">
                                        <Label htmlFor={`level-${place.id}`}>
                                            Allocation level
                                        </Label>
                                        <select
                                            id={`level-${place.id}`}
                                            className={selectClass}
                                            value={place.level}
                                            onChange={(event) => {
                                                const level =
                                                    event.target.value;
                                                if (
                                                    level === 'Province' ||
                                                    level === 'Municipality' ||
                                                    level === 'Barangay'
                                                ) {
                                                    updatePlace(place.id, {
                                                        level,
                                                        municipalityId: '',
                                                        barangayId: '',
                                                    });
                                                }
                                            }}
                                        >
                                            <option value="Province">
                                                Province
                                            </option>
                                            <option value="Municipality">
                                                Municipality
                                            </option>
                                            <option value="Barangay">
                                                Barangay
                                            </option>
                                        </select>
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor={`province-${place.id}`}>
                                            Province
                                        </Label>
                                        <select
                                            id={`province-${place.id}`}
                                            className={selectClass}
                                            value={place.provinceId}
                                            required
                                            onChange={(event) =>
                                                updatePlace(place.id, {
                                                    provinceId:
                                                        event.target.value,
                                                    municipalityId: '',
                                                    barangayId: '',
                                                })
                                            }
                                        >
                                            <option value="">
                                                Select a province
                                            </option>
                                            {provinces.map((province) => (
                                                <option
                                                    key={province.id}
                                                    value={province.id}
                                                >
                                                    {province.province_name}
                                                </option>
                                            ))}
                                        </select>
                                    </div>
                                    {place.level !== 'Province' && (
                                        <div className="space-y-2">
                                            <Label
                                                htmlFor={`municipality-${place.id}`}
                                            >
                                                Municipality or city
                                            </Label>
                                            <select
                                                id={`municipality-${place.id}`}
                                                className={selectClass}
                                                value={place.municipalityId}
                                                disabled={!place.provinceId}
                                                required
                                                onChange={(event) =>
                                                    updatePlace(place.id, {
                                                        municipalityId:
                                                            event.target.value,
                                                        barangayId: '',
                                                    })
                                                }
                                            >
                                                <option value="">
                                                    Select a municipality or
                                                    city
                                                </option>
                                                {placeMunicipalities.map(
                                                    (municipality) => (
                                                        <option
                                                            key={
                                                                municipality.id
                                                            }
                                                            value={
                                                                municipality.id
                                                            }
                                                        >
                                                            {
                                                                municipality.municipality_name
                                                            }
                                                        </option>
                                                    ),
                                                )}
                                            </select>
                                            {place.provinceId &&
                                                placeMunicipalities.length ===
                                                    0 && (
                                                    <p className="text-sm text-muted-foreground">
                                                        No municipalities are
                                                        available for this
                                                        province.
                                                    </p>
                                                )}
                                        </div>
                                    )}
                                    {place.level === 'Barangay' && (
                                        <div className="space-y-2">
                                            <Label
                                                htmlFor={`barangay-${place.id}`}
                                            >
                                                Barangay
                                            </Label>
                                            <select
                                                id={`barangay-${place.id}`}
                                                className={selectClass}
                                                value={place.barangayId}
                                                disabled={!place.municipalityId}
                                                required
                                                onChange={(event) =>
                                                    updatePlace(place.id, {
                                                        barangayId:
                                                            event.target.value,
                                                    })
                                                }
                                            >
                                                <option value="">
                                                    Select a barangay
                                                </option>
                                                {placeBarangays.map(
                                                    (barangay) => (
                                                        <option
                                                            key={barangay.id}
                                                            value={barangay.id}
                                                        >
                                                            {
                                                                barangay.barangay_name
                                                            }
                                                        </option>
                                                    ),
                                                )}
                                            </select>
                                            {place.municipalityId &&
                                                placeBarangays.length === 0 && (
                                                    <p className="text-sm text-muted-foreground">
                                                        No barangays are
                                                        available for this
                                                        municipality.
                                                    </p>
                                                )}
                                        </div>
                                    )}
                                    <div className="space-y-2">
                                        <Label htmlFor={`branch-${place.id}`}>
                                            Destination branch
                                        </Label>
                                        <select
                                            id={`branch-${place.id}`}
                                            className={selectClass}
                                            value={place.branchId}
                                            required
                                            onChange={(event) =>
                                                updatePlace(place.id, {
                                                    branchId:
                                                        event.target.value,
                                                })
                                            }
                                        >
                                            <option value="">
                                                Select a branch
                                            </option>
                                            {branches.map((branch) => (
                                                <option
                                                    key={branch.id}
                                                    value={branch.id}
                                                >
                                                    {branch.branch_name}
                                                </option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor={`amount-${place.id}`}>
                                            Place amount (PHP)
                                        </Label>
                                        <Input
                                            id={`amount-${place.id}`}
                                            type="number"
                                            min="0.01"
                                            step="0.01"
                                            max="9999999999999.99"
                                            required
                                            value={place.amount}
                                            onChange={(event) =>
                                                updatePlace(place.id, {
                                                    amount: event.target.value,
                                                })
                                            }
                                            placeholder="0.00"
                                        />
                                    </div>
                                </div>

                                <div className="space-y-4 border-t pt-6">
                                    <div className="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <h3 className="text-base font-semibold">
                                                Project breakdown
                                            </h3>
                                            <p className="mt-1 text-sm text-muted-foreground">
                                                Add each project funded for this
                                                place. Their combined amount
                                                cannot exceed the place amount.
                                            </p>
                                        </div>
                                        <span className="text-sm text-muted-foreground">
                                            {place.projects.length}{' '}
                                            {place.projects.length === 1
                                                ? 'project'
                                                : 'projects'}
                                        </span>
                                    </div>

                                    <div
                                        className="rounded-lg border bg-muted/30 p-4"
                                        aria-live="polite"
                                    >
                                        <dl className="grid gap-3 text-sm sm:grid-cols-3">
                                            <div>
                                                <dt className="text-muted-foreground">
                                                    Place amount
                                                </dt>
                                                <dd className="mt-1 font-medium tabular-nums">
                                                    {placeAmount === null
                                                        ? 'Not set'
                                                        : `PHP ${formatAmount(placeAmount)}`}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-muted-foreground">
                                                    Project amounts entered
                                                </dt>
                                                <dd className="mt-1 font-medium tabular-nums">
                                                    {projectTotal === null
                                                        ? 'Check amounts'
                                                        : `PHP ${formatAmount(projectTotal)}`}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-muted-foreground">
                                                    Unallocated
                                                </dt>
                                                <dd
                                                    className={`mt-1 font-medium tabular-nums ${remaining !== null && remaining < 0n ? 'text-destructive' : ''}`}
                                                >
                                                    {remaining === null
                                                        ? 'Not available'
                                                        : remaining < 0n
                                                          ? `Over by PHP ${formatAmount(-remaining)}`
                                                          : `PHP ${formatAmount(remaining)}`}
                                                </dd>
                                            </div>
                                        </dl>
                                        <p className="mt-3 text-xs text-muted-foreground">
                                            {projectTotal === null
                                                ? 'Enter valid amounts with up to two decimal places.'
                                                : remaining !== null &&
                                                    remaining < 0n
                                                  ? 'Reduce the project amounts or increase the place amount.'
                                                  : 'You may leave part of the place amount unallocated.'}
                                        </p>
                                    </div>
                                    {place.projects.map(
                                        (project, projectIndex) => (
                                            <fieldset
                                                key={project.id}
                                                className="rounded-lg border p-4"
                                            >
                                                <legend className="px-1 text-sm font-medium">
                                                    Project {projectIndex + 1}
                                                </legend>
                                                <div className="grid items-end gap-4 sm:grid-cols-[minmax(0,1fr)_minmax(9rem,12rem)_auto]">
                                                    <div className="space-y-2">
                                                        <Label
                                                            htmlFor={`project-name-${project.id}`}
                                                        >
                                                            Project name
                                                        </Label>
                                                        <Input
                                                            id={`project-name-${project.id}`}
                                                            required
                                                            maxLength={255}
                                                            placeholder="e.g. Road improvement"
                                                            value={project.name}
                                                            onChange={(event) =>
                                                                updateProject(
                                                                    place.id,
                                                                    project.id,
                                                                    {
                                                                        name: event
                                                                            .target
                                                                            .value,
                                                                    },
                                                                )
                                                            }
                                                        />
                                                    </div>
                                                    <div className="space-y-2">
                                                        <Label
                                                            htmlFor={`project-amount-${project.id}`}
                                                        >
                                                            Amount (PHP)
                                                        </Label>
                                                        <Input
                                                            id={`project-amount-${project.id}`}
                                                            type="number"
                                                            inputMode="decimal"
                                                            min="0.01"
                                                            step="0.01"
                                                            max="9999999999999.99"
                                                            required
                                                            value={
                                                                project.amount
                                                            }
                                                            onChange={(event) =>
                                                                updateProject(
                                                                    place.id,
                                                                    project.id,
                                                                    {
                                                                        amount: event
                                                                            .target
                                                                            .value,
                                                                    },
                                                                )
                                                            }
                                                            placeholder="0.00"
                                                        />
                                                    </div>
                                                    {place.projects.length >
                                                        1 && (
                                                        <Button
                                                            type="button"
                                                            variant="ghost"
                                                            className="justify-self-start"
                                                            aria-label={`Remove project ${projectIndex + 1} from place ${index + 1}`}
                                                            onClick={() =>
                                                                updatePlace(
                                                                    place.id,
                                                                    {
                                                                        projects:
                                                                            place.projects.filter(
                                                                                (
                                                                                    item,
                                                                                ) =>
                                                                                    item.id !==
                                                                                    project.id,
                                                                            ),
                                                                    },
                                                                )
                                                            }
                                                        >
                                                            <Trash2
                                                                className="size-4"
                                                                aria-hidden="true"
                                                            />{' '}
                                                            Remove
                                                        </Button>
                                                    )}
                                                </div>
                                            </fieldset>
                                        ),
                                    )}
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() => addProject(place.id)}
                                    >
                                        <Plus
                                            className="size-4"
                                            aria-hidden="true"
                                        />{' '}
                                        Add another project
                                    </Button>
                                </div>
                            </section>
                        );
                    })}
                    <Button type="button" variant="outline" onClick={addPlace}>
                        <Plus className="size-4" /> Add another place
                    </Button>
                    <div className="border-t pt-4">
                        <p className="mb-4 text-sm font-medium">
                            Allocation total:{' '}
                            {total === null
                                ? 'Enter all place amounts'
                                : `PHP ${formatAmount(total)}`}
                        </p>
                        <Button
                            type="submit"
                            disabled={processing || branches.length === 0}
                        >
                            {processing ? 'Saving...' : 'Save allocation'}
                        </Button>
                    </div>
                </form>
            </div>
        </>
    );
}
