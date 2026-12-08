@if ($medicalCenter ?? null)
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-soft-primary overflow-hidden">
                <div class="card-body p-3">
                    <div class="row flex-between-center g-2">
                        <div class="col-md-8">
                            <h5 class="mb-2 text-primary fw-bold"><span class="fas fa-hospital me-2"></span>My Medical Center Information</h5>
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <p class="mb-0 fs--1 text-800"><strong>Name:</strong> {{ $medicalCenter->name }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-0 fs--1 text-800"><strong>Location:</strong> {{ $medicalCenter->location ?? 'N/A' }}{{ ($cityName ?? null) ? ', ' . $cityName : '' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <a href="{{ route('medical-requests.index') }}" class="btn btn-falcon-primary btn-sm">
                                <span class="fas fa-list me-1"></span> All Medical Requests
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- Row 1: Doctor Queue & Personal Productivity --}}
<div class="row g-3 mb-3">
    <div class="col-md-6 col-xxl-3">
        <x-falcon.statistic-card
            value="{{ $pendingPaid ?? 0 }}"
            label="Waiting in Queue"
            icon="fas fa-stethoscope"
            color="info"
            trend="Unpaid Pending: {{ $pendingUnpaid ?? 0 }}"
            trendColor="warning"
        />
    </div>
    <div class="col-md-6 col-xxl-3">
        <x-falcon.statistic-card
            value="{{ $myTodayTotal ?? 0 }}"
            label="Examined by Me Today"
            icon="fas fa-user-md"
            color="primary"
            trend="Passed: {{ $myTodayPassed ?? 0 }} | Failed: {{ $myTodayFailed ?? 0 }}"
            trendColor="success"
        />
    </div>
    <div class="col-md-6 col-xxl-3">
        <x-falcon.statistic-card
            value="{{ $myMonthTotal ?? 0 }}"
            label="My Exams (This Month)"
            icon="fas fa-chart-line"
            color="success"
            trend="Pass Rate: {{ $myMonthPassRate ?? 0 }}%"
            trendColor="primary"
        />
    </div>
    <div class="col-md-6 col-xxl-3">
        <x-falcon.statistic-card
            value="{{ ($passedThisMonth ?? 0) + ($failedThisMonth ?? 0) }}"
            label="Center Total (This Month)"
            icon="fas fa-hospital-user"
            color="warning"
            trend="Passed: {{ $passedThisMonth ?? 0 }} | Failed: {{ $failedThisMonth ?? 0 }}"
            trendColor="info"
        />
    </div>
</div>

{{-- Row 2: Ready for Examination (Paid & Pending Queue) --}}
<div class="row g-3 mb-3">
    <div class="col-12">
        <x-falcon.card title="Ready for Examination (Paid Queue)" bodyClass="p-0">
            <x-slot name="headerActions">
                <span class="badge badge-soft-info fs--2">{{ ($actionableQueue ?? collect())->count() }} Shown</span>
            </x-slot>

            <x-falcon.table>
                <thead class="bg-200 text-900">
                    <tr>
                        <th class="ps-3">Citizen</th>
                        <th>CNIC</th>
                        <th>PSID</th>
                        <th>Waiting Since</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actionableQueue ?? [] as $request)
                        @php /** @var \App\Models\MedicalRequest $request */ @endphp
                        <tr>
                            <td class="ps-3 align-middle fw-bold">
                                <a href="{{ route('medical-requests.show', $request->id) }}" class="text-dark text-decoration-none">
                                    {{ $request->citizen?->full_name ? \Illuminate\Support\Str::title($request->citizen->full_name) : 'N/A' }}
                                </a>
                            </td>
                            <td class="align-middle font-monospace fs--2 text-muted">{{ $request->citizen->cnic ?? 'N/A' }}</td>
                            <td class="align-middle font-monospace fs--2 text-700">{{ $request->psid }}</td>
                            <td class="align-middle text-muted fs--2">{{ $request->created_at->diffForHumans() }}</td>
                            <td class="align-middle text-end pe-3 white-space-nowrap">
                                <a href="{{ route('medical-requests.show', $request->id) }}" class="btn btn-falcon-default btn-sm me-1" title="View Details">
                                    <span class="fas fa-eye text-info"></span>
                                </a>
                                <form action="{{ route('medical-requests.update', $request->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="action" value="passed">
                                    <button type="submit" class="btn btn-falcon-success btn-sm me-1" title="Pass Exam">
                                        <span class="fas fa-check me-1"></span>Pass
                                    </button>
                                </form>
                                <form action="{{ route('medical-requests.update', $request->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="action" value="failed">
                                    <button type="submit" class="btn btn-falcon-danger btn-sm" title="Fail Exam">
                                        <span class="fas fa-times me-1"></span>Fail
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted fs--1">No paid requests waiting for examination.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-falcon.table>
        </x-falcon.card>
    </div>
</div>

{{-- Row 3: My Recent Decisions --}}
<div class="row">
    <div class="col-12">
        <x-falcon.card title="My Recent Examination Decisions" bodyClass="p-0">
            <x-slot name="headerActions">
                <a href="{{ route('medical-requests.index') }}" class="btn btn-link btn-sm px-0 fw-bold">
                    View All <span class="fas fa-chevron-right ms-1 fs--2"></span>
                </a>
            </x-slot>

            <x-falcon.table>
                <thead class="bg-200 text-900">
                    <tr>
                        <th class="ps-3">Citizen</th>
                        <th>PSID</th>
                        <th>Decision</th>
                        <th class="text-end pe-3">Examined At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myRecentDecisions ?? [] as $request)
                        @php /** @var \App\Models\MedicalRequest $request */ @endphp
                        <tr>
                            <td class="ps-3 align-middle fw-bold text-dark">
                                {{ $request->citizen?->full_name ? \Illuminate\Support\Str::title($request->citizen->full_name) : 'N/A' }}
                            </td>
                            <td class="align-middle font-monospace fs--2 text-700">{{ $request->psid }}</td>
                            <td class="align-middle">
                                <x-falcon.badge :variant="$request->status === 'passed' ? 'success' : 'danger'">
                                    {{ ucfirst($request->status) }}
                                </x-falcon.badge>
                            </td>
                            <td class="align-middle text-end pe-3 text-muted fs--2">
                                {{ $request->doctor_action_at ? $request->doctor_action_at->format('M d, Y h:i A') : 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted fs--1">No examinations completed yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-falcon.table>
        </x-falcon.card>
    </div>
</div>
