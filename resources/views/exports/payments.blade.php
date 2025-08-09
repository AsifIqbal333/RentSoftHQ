<table>
    <thead>
        @if ($type === 'all')
            <tr>
                <th style="font-weight: 600;">ID</th>
                <th style="font-weight: 600;">TENANT</th>
                <th style="font-weight: 600;">ADDRESS</th>
                <th style="font-weight: 600;">RATE</th>
                <th style="font-weight: 600;">DUE DATE</th>
                <th style="font-weight: 600;">AMOUNT PAID</th>
                <th style="font-weight: 600;">LATE FEE</th>
                <th style="font-weight: 600;">TYPE</th>
                <th style="font-weight: 600;">MODE</th>
                <th style="font-weight: 600;">PREVIOUS BALANCE</th>
            </tr>
        @else
            <tr>
                <th style="font-weight: 600;">ID</th>
                <th style="font-weight: 600;">TENANT</th>
                <th style="font-weight: 600;">PROPERTY</th>
                <th style="font-weight: 600;">LOCATION</th>
                <th style="font-weight: 600;">RENT</th>
                <th style="font-weight: 600;">BALANCE</th>
                <th style="font-weight: 600;">LEASE DATE</th>
                <th style="font-weight: 600;">DUE DATE</th>
            </tr>
        @endif

    </thead>
    <tbody>
        @if ($type === 'all')
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $payment->lease ? $payment->lease->tenant?->fullname : '-' }}</td>
                    <td>{{ $payment->lease ? $payment->lease->property?->location : '-' }}</td>
                    <td>{{ $payment->lease ? $payment->lease->property?->rent : '-' }}</td>
                    <td>{{ $payment->paid_at->format('m-d-Y') }}</td>
                    <td>{{ $payment->amount }}</td>
                    <td>{{ $payment->invoice->fine ? $payment->invoice->fine->amount : '0' }}</td>
                    <td>{{ $payment->type->name }}</td>
                    <td>{{ $payment->mode->name }}</td>
                    <td>{{ $payment->previous_balance }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">Records not found.</td>
                </tr>
            @endforelse
        @else
            @forelse($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->id }}</td>
                    <td>{{ $invoice->lease ? $invoice->lease->tenant?->fullname : '-' }}</td>
                    <td>{{ $invoice->lease ? $invoice->lease->property?->house_no : '-' }}</td>
                    <td>{{ $invoice->lease ? $invoice->lease->property?->location : '-' }}</td>
                    <td>{{ number_format($invoice->amount, 2) }}</td>
                    <td>{{ lease_current_balance($invoice) }}</td>
                    <td>{{ $invoice->lease ? $invoice->lease->started_at->format('m-d-Y') : '-' }}</td>
                    <td>{{ $invoice->due_date->format('m-d-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Records not found.</td>
                </tr>
            @endforelse
        @endif

    </tbody>
</table>
