<?php

namespace App\Filament\Resources\Sales\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Collection;

class SalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('customer.name')
                    ->searchable()
                    ->sortable()
                    ->default('Walk-in Customer')
                    ->placeholder('Walk-in'),

                TextColumn::make('user.name')
                    ->label('Cashier')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('saleItems_count')
                    ->label('Items')
                    ->counts('saleItems')
                    ->alignCenter()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('total')
                    ->money('PHP')
                    ->sortable()
                    ->weight('semibold')
                    ->summarize([
                        \Filament\Tables\Columns\Summarizers\Sum::make()
                            ->money('PHP')
                            ->label('Total Sales'),
                    ]),

                TextColumn::make('amount_paid')
                    ->money('PHP')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('change')
                    ->money('PHP')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('payment_method')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'cash' => 'success',
                        'card' => 'info',
                        'gcash' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('sold_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->since()
                    ->toggleable()
                    ->description(fn ($record) => $record->sold_at->format('M d, Y')),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sold_at', 'desc')
            ->filters([
                SelectFilter::make('payment_method')
                    ->options([
                        'cash' => 'Cash',
                        'card' => 'Card',
                        'gcash' => 'GCash',
                    ])
                    ->native(false),

                SelectFilter::make('customer')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->native(false),

                SelectFilter::make('user')
                    ->relationship('user', 'name')
                    ->label('Cashier')
                    ->searchable()
                    ->preload()
                    ->native(false),

                Filter::make('sold_at')
                    ->form([
                        DatePicker::make('sold_from')
                            ->label('Sold from')
                            ->native(false),
                        DatePicker::make('sold_until')
                            ->label('Sold until')
                            ->native(false),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['sold_from'],
                                fn ($q) => $q->whereDate('sold_at', '>=', $data['sold_from'])
                            )
                            ->when(
                                $data['sold_until'],
                                fn ($q) => $q->whereDate('sold_at', '<=', $data['sold_until'])
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['sold_from'] ?? null) {
                            $indicators[] = 'Sold from ' . \Carbon\Carbon::parse($data['sold_from'])->toFormattedDateString();
                        }

                        if ($data['sold_until'] ?? null) {
                            $indicators[] = 'Sold until ' . \Carbon\Carbon::parse($data['sold_until'])->toFormattedDateString();
                        }

                        return $indicators;
                    }),
            ])
            ->actions([
                ViewAction::make(),
                //EditAction::make(),
                //DeleteAction::make(),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('Export to Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->form([
                        Section::make('Export Options')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        DatePicker::make('export_from')
                                            ->label('From Date')
                                            ->default(now()->startOfMonth())
                                            ->native(false)
                                            ->required(),
                                        DatePicker::make('export_until')
                                            ->label('Until Date')
                                            ->default(now())
                                            ->native(false)
                                            ->required(),
                                    ]),
                                \Filament\Forms\Components\Select::make('payment_method')
                                    ->label('Payment Method (Optional)')
                                    ->options([
                                        'cash' => 'Cash',
                                        'card' => 'Card',
                                        'gcash' => 'GCash',
                                    ])
                                    ->placeholder('All Payment Methods')
                                    ->native(false),
                                \Filament\Forms\Components\Select::make('cashier')
                                    ->label('Cashier (Optional)')
                                    ->relationship('user', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('All Cashiers')
                                    ->native(false),
                            ]),
                    ])
                    ->action(function (array $data) {
                        return static::exportToExcel($data);
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('exportSelected')
                        ->label('Export Selected')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->action(function (Collection $records) {
                            return static::exportSelectedToExcel($records);
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->emptyStateHeading('No sales yet')
            ->emptyStateDescription('Create your first sale to get started.')
            ->emptyStateIcon('heroicon-o-shopping-cart');
    }

    protected static function exportToExcel(array $data)
    {
        $query = \App\Models\Sale::query()
            ->with(['customer', 'user', 'saleItems.product'])
            ->whereBetween('sold_at', [
                \Carbon\Carbon::parse($data['export_from'])->startOfDay(),
                \Carbon\Carbon::parse($data['export_until'])->endOfDay(),
            ]);

        if (!empty($data['payment_method'])) {
            $query->where('payment_method', $data['payment_method']);
        }

        if (!empty($data['cashier'])) {
            $query->where('user_id', $data['cashier']);
        }

        $sales = $query->orderBy('sold_at', 'desc')->get();

        return static::generateExcelFile($sales, $data);
    }

    protected static function exportSelectedToExcel(Collection $records)
    {
        $sales = $records->load(['customer', 'user', 'saleItems.product']);
        return static::generateExcelFile($sales);
    }

    protected static function generateExcelFile($sales, $data = null)
    {
        $filename = 'sales_export_' . now()->format('Y-m-d_His') . '.xlsx';
        $filePath = storage_path('app/public/' . $filename);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set title
        $dateRange = $data
            ? \Carbon\Carbon::parse($data['export_from'])->format('M d, Y') . ' - ' . \Carbon\Carbon::parse($data['export_until'])->format('M d, Y')
            : 'Selected Sales';
        $sheet->setCellValue('A1', 'Sales Report - ' . $dateRange);
        $sheet->mergeCells('A1:J1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Headers
        $headers = ['Invoice #', 'Customer', 'Cashier', 'Items', 'Total', 'Amount Paid', 'Change', 'Payment Method', 'Date', 'Time'];
        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '3', $header);
            $sheet->getStyle($column . '3')->getFont()->setBold(true);
            $sheet->getStyle($column . '3')->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('E5E7EB');
            $column++;
        }

        // Data
        $row = 4;
        foreach ($sales as $sale) {
            $sheet->setCellValue('A' . $row, $sale->invoice_number);
            $sheet->setCellValue('B' . $row, $sale->customer?->name ?? 'Walk-in Customer');
            $sheet->setCellValue('C' . $row, $sale->user?->name ?? 'N/A');
            $sheet->setCellValue('D' . $row, $sale->saleItems->count());
            $sheet->setCellValue('E' . $row, $sale->total);
            $sheet->setCellValue('F' . $row, $sale->amount_paid);
            $sheet->setCellValue('G' . $row, $sale->change);
            $sheet->setCellValue('H' . $row, ucfirst($sale->payment_method));
            $sheet->setCellValue('I' . $row, $sale->sold_at->format('M d, Y'));
            $sheet->setCellValue('J' . $row, $sale->sold_at->format('h:i A'));
            $row++;
        }

        // Totals row
        $sheet->setCellValue('D' . $row, 'TOTAL:');
        $sheet->setCellValue('E' . $row, '₱ ' . number_format($sales->sum('total'), 2));
        $sheet->getStyle('D' . $row . ':E' . $row)->getFont()->setBold(true);
        $sheet->getStyle('D' . $row . ':E' . $row)->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('FEF3C7');

        // Format currency columns
        $sheet->getStyle('E4:G' . ($row - 1))->getNumberFormat()
            ->setFormatCode('₱#,##0.00');

        // Auto-size columns
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Borders
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => 'D1D5DB'],
                ],
            ],
        ];
        $sheet->getStyle('A3:J' . $row)->applyFromArray($styleArray);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($filePath);

        \Filament\Notifications\Notification::make()
            ->success()
            ->title('Export Successful')
            ->body('Downloaded ' . $sales->count() . ' sales records.')
            ->send();

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
