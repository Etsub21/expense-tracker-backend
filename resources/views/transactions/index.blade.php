@extends('layouts.app')

@section('content')
    <style>
        .page-header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .transaction-card {
            margin-bottom: 16px;
            transition: transform 0.2s;
        }

        .transaction-card:hover {
            transform: translateY(-2px);
        }

        .t-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
        }

        .t-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .t-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(var(--primary-rgb), 0.1);
        }

        .t-details h4 {
            font-size: 1rem;
            margin-bottom: 4px;
        }

        .t-details p {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .t-amount {
            font-weight: 700;
            font-size: 1.1rem;
        }

        .positive { color: var(--primary); }
        .negative { color: var(--danger); }

        .btn-add {
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>

    <div class="page-header">
        <div>
            <h1 class="page-title">Transactions</h1>
            <p style="color: var(--text-muted)">Manage and track your expenses and income.</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn-add">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add New
        </a>
    </div>

    @forelse($transactions as $transaction)
        <div class="glass-card transaction-card">
            <div class="t-row">
                <div class="t-info">
                    <div class="t-icon">
                        @if($transaction->type == 'income')
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                        @else
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2"><polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline><polyline points="16 17 22 17 22 11"></polyline></svg>
                        @endif
                    </div>
                    <div class="t-details">
                        <h4>{{ $transaction->note ?: ($transaction->category ? $transaction->category->name : 'No Category') }}</h4>
                        <p>{{ $transaction->category ? $transaction->category->name : 'Uncategorized' }} • {{ \Carbon\Carbon::parse($transaction->date)->format('M d, Y') }}</p>
                    </div>
                </div>
                <div class="t-amount {{ $transaction->type == 'income' ? 'positive' : 'negative' }}">
                    {{ $transaction->type == 'income' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                </div>
            </div>
        </div>
    @empty
        <div class="glass-card" style="text-align: center; padding: 60px;">
            <p style="color: var(--text-muted)">No transactions found.</p>
            <a href="{{ route('transactions.create') }}" class="btn-add" style="display: inline-flex; margin-top: 20px;">Add your first transaction</a>
        </div>
    @endforelse
@endsection
