<x-filament-panels::page>
    {{ $this->infolist }}

    <style>
        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table thead tr {
            border-bottom: 2px solid rgba(0, 0, 0, 0.1);
        }

        .history-table th {
            padding: 24px 32px;
            text-align: left;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }

        .dark .history-table th {
            color: #d1d5db;
        }

        .history-table tbody tr {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dark .history-table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .history-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .dark .history-table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .history-table td {
            padding: 24px 32px;
            font-size: 15px;
        }

        .date-column {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .date-main {
            font-size: 16px;
            font-weight: 500;
            color: #111827;
        }

        .dark .date-main {
            color: #f9fafb;
        }

        .date-time {
            font-size: 14px;
            color: #6b7280;
        }

        .dark .date-time {
            color: #9ca3af;
        }

        .value-column {
            font-size: 15px;
            color: #374151;
            line-height: 1.8;
        }

        .dark .value-column {
            color: #d1d5db;
        }

        .new-value-column {
            font-size: 15px;
            font-weight: 600;
            color: #059669;
            line-height: 1.8;
        }

        .dark .new-value-column {
            color: #34d399;
        }

        .empty-state {
            padding: 80px 32px;
            text-align: center;
        }

        .empty-state-icon-wrapper {
            display: inline-flex;
            padding: 24px;
            border-radius: 50%;
            background-color: #f3f4f6;
            margin-bottom: 24px;
        }

        .dark .empty-state-icon-wrapper {
            background-color: #1f2937;
        }

        .empty-state-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
        }

        .dark .empty-state-title {
            color: #f9fafb;
        }

        .empty-state-description {
            font-size: 15px;
            color: #6b7280;
        }

        .dark .empty-state-description {
            color: #9ca3af;
        }

        .filters-container {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-label {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
        }

        .dark .filter-label {
            color: #d1d5db;
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            background-color: white;
            color: #111827;
            min-width: 180px;
        }

        .dark .filter-select {
            background-color: #1f2937;
            border-color: #374151;
            color: #f9fafb;
        }

        .filter-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        .dark .pagination-container {
            border-top-color: rgba(255, 255, 255, 0.1);
        }

        .pagination-info {
            font-size: 14px;
            color: #6b7280;
        }

        .dark .pagination-info {
            color: #9ca3af;
        }

        .pagination-controls {
            display: flex;
            gap: 8px;
        }

        .pagination-button {
            padding: 8px 16px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: white;
            color: #374151;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .dark .pagination-button {
            background-color: #1f2937;
            border-color: #374151;
            color: #d1d5db;
        }

        .pagination-button:hover:not(:disabled) {
            background-color: #f3f4f6;
        }

        .dark .pagination-button:hover:not(:disabled) {
            background-color: #374151;
        }

        .pagination-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-button.active {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
    </style>

    <div style="margin-top: 24px;">
        <x-filament::section>
            <x-slot name="heading">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <x-filament::icon icon="heroicon-o-clock" style="width: 24px; height: 24px;" />
                    <span style="font-size: 18px; font-weight: 600;">Price & Stock History</span>
                </div>
            </x-slot>

            <!-- Filters -->
            <div class="filters-container">
                <div class="filter-group">
                    <label class="filter-label">Change Type</label>
                    <select class="filter-select" wire:model.live="changeTypeFilter">
                        <option value="">All Changes</option>
                        <option value="price">Price Changes</option>
                        <option value="stock_sold">Stock Sold</option>
                        <option value="restocked">Restocked</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Action</label>
                    <select class="filter-select" wire:model.live="eventFilter">
                        <option value="">All Actions</option>
                        <option value="created">Created</option>
                        <option value="updated">Updated</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Per Page</label>
                    <select class="filter-select" wire:model.live="perPage">
                        <option value="10">10 per page</option>
                        <option value="25">25 per page</option>
                        <option value="50">50 per page</option>
                        <option value="100">100 per page</option>
                    </select>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="history-table">
                    <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Change Type</th>
                        <th>Old Value</th>
                        <th>New Value</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($this->getFilteredActivities() as $activity)
                        <tr>
                            <td>
                                <div class="date-column">
                                        <span class="date-main">
                                            {{ $activity->created_at->format('M d, Y') }}
                                        </span>
                                    <span class="date-time">
                                            {{ $activity->created_at->format('h:i A') }}
                                        </span>
                                </div>
                            </td>
                            <td>
                                <x-filament::badge color="info">
                                    {{ $activity->causer?->name ?? 'System' }}
                                </x-filament::badge>
                            </td>
                            <td>
                                <x-filament::badge
                                    :color="match($activity->event) {
                                            'created' => 'success',
                                            'updated' => 'warning',
                                            default => 'gray'
                                        }"
                                >
                                    {{ ucfirst($activity->event) }}
                                </x-filament::badge>
                            </td>
                            <td>
                                <x-filament::badge color="primary">
                                    {{ $this->getChangeType($activity) }}
                                </x-filament::badge>
                            </td>
                            <td>
                                <div class="value-column">
                                    {!! $this->getOldValues($activity) !!}
                                </div>
                            </td>
                            <td>
                                <div class="new-value-column">
                                    {!! $this->getNewValues($activity) !!}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-state-icon-wrapper">
                                        <x-filament::icon
                                            icon="heroicon-o-clock"
                                            style="width: 64px; height: 64px; color: #9ca3af;"
                                        />
                                    </div>
                                    <div>
                                        <p class="empty-state-title">No history found</p>
                                        <p class="empty-state-description">Try adjusting your filters or check back later.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($this->getFilteredActivities()->isNotEmpty())
                <div class="pagination-container">
                    <div class="pagination-info">
                        Showing {{ $this->getFilteredActivities()->firstItem() ?? 0 }} to {{ $this->getFilteredActivities()->lastItem() ?? 0 }}
                        of {{ $this->getFilteredActivities()->total() }} entries
                    </div>
                    <div class="pagination-controls">
                        @if ($this->getFilteredActivities()->onFirstPage())
                            <button class="pagination-button" disabled>Previous</button>
                        @else
                            <button class="pagination-button" wire:click="previousPage">Previous</button>
                        @endif

                        @foreach ($this->getFilteredActivities()->getUrlRange(1, $this->getFilteredActivities()->lastPage()) as $page => $url)
                            <button
                                class="pagination-button {{ $page == $this->getFilteredActivities()->currentPage() ? 'active' : '' }}"
                                wire:click="gotoPage({{ $page }})"
                            >
                                {{ $page }}
                            </button>
                        @endforeach

                        @if ($this->getFilteredActivities()->hasMorePages())
                            <button class="pagination-button" wire:click="nextPage">Next</button>
                        @else
                            <button class="pagination-button" disabled>Next</button>
                        @endif
                    </div>
                </div>
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>
