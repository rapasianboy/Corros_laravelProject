<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lost & Found Report</title>

    <style>
        /* General Body Styling */
        body {
            font-family: 'DejaVu Sans', sans-serif; /* Standard for PDF Unicode support */
            font-size: 12px;
            color: #374151; /* Zinc-700 */
            line-height: 1.5;
        }

        /* Header Layout */
        .header-table {
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 2px solid #3b82f6; /* Blue-500 */
            padding-bottom: 10px;
        }
        .header-title {
            font-size: 24px;
            font-weight: bold;
            color: #111827; /* Gray-900 */
            text-transform: uppercase;
        }
        .header-meta {
            text-align: right;
            font-size: 10px;
            color: #6b7280; /* Gray-500 */
        }

        /* Data Table Styling */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .data-table th {
            background-color: #f3f4f6; /* Gray-100 */
            color: #1f2937; /* Gray-800 */
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 10px 8px;
            border-bottom: 2px solid #d1d5db;
            text-align: left;
        }

        .data-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e5e7eb; /* Gray-200 */
            vertical-align: top;
        }

        /* Zebra Striping */
        .data-table tr:nth-child(even) {
            background-color: #f9fafb; /* Gray-50 */
        }

        /* Status Colors */
        .status-claimed {
            color: #059669; /* Emerald-600 */
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }
        .status-unclaimed {
            color: #d97706; /* Amber-600 */
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 9px;
            text-align: center;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }

        /* Helper for description truncation */
        .text-muted {
            color: #6b7280;
            font-size: 10px;
            display: block;
            margin-top: 2px;
        }
    </style>
</head>
<body>

    {{-- Header Section --}}
    <table class="header-table">
        <tr>
            <td style="vertical-align: bottom;">
                <div class="header-title">Lost & Found</div>
                <div>Official Items Report</div>
            </td>
            <td class="header-meta" style="vertical-align: bottom;">
                <div><strong>Generated On:</strong> {{ now()->format('F d, Y, h:i A') }}</div>
                <div><strong>Total Items:</strong> {{ count($items) }}</div>
            </td>
        </tr>
    </table>

    {{-- Items Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 30%;">Item Details</th>
                <th style="width: 15%;">Category</th>
                <th style="width: 20%;">Location</th>
                <th style="width: 15%;">Date Found</th>
                <th style="width: 15%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->item_name }}</strong>
                        @if($item->description)
                            <span class="text-muted">{{ Str::limit($item->description, 60) }}</span>
                        @endif
                    </td>
                    <td>{{ $item->category->name ?? 'N/A' }}</td>
                    <td>{{ $item->location_found }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->date_found)->format('M d, Y') }}</td>
                    <td>
                        <span class="{{ $item->status === 'Claimed' ? 'status-claimed' : 'status-unclaimed' }}">
                            {{ $item->status }}
                        </span>
                        @if($item->status === 'Claimed' && $item->claimant_name)
                            <div class="text-muted" style="font-size: 9px; margin-top:2px;">
                                by {{ Str::limit($item->claimant_name, 15) }}
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        This document was generated automatically. For internal use only.
    </div>

</body>
</html>