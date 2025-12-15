@extends('layout.master')
@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container my-5">
    <h2 class="text-center mb-4 fw-bold text-primary">📈 لوحة الإحصائيات</h2>

    <div class="row g-4">
        @foreach ($result as $product)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body text-center">
                        <h5 class="card-title text-dark mb-3">{{ $product->name }}</h5>
                        <canvas id="chart-{{ $product->id }}" height="200"></canvas>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- تشارت إجمالي في الآخر --}}
    <div class="mt-5 card shadow-lg border-0 rounded-4">
        <div class="card-body">
            <h4 class="text-center text-success mb-3">إجمالي الأسعار والكمية لكل منتج</h4>
            <canvas id="summaryChart" height="300"></canvas>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const products = @json($result);

        // تشارت منفصل لكل منتج
        products.forEach(product => {
            const ctx = document.getElementById(`chart-${product.id}`);
            if (!ctx) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['الكمية', 'السعر'],
                    datasets: [{
                        label: product.name,
                        data: [product.quntity, product.price],
                        backgroundColor: ['#4e73df', '#f6c23e'],
                        borderRadius: 10,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: `تفاصيل المنتج: ${product.name}`,
                            font: { size: 14 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
        });

        // تشارت إجمالي تحت كل المنتجات
        const summaryCtx = document.getElementById('summaryChart');
        if (summaryCtx) {
            new Chart(summaryCtx, {
                type: 'line',
                data: {
                    labels: products.map(p => p.name),
                    datasets: [
                        {
                            label: 'الكمية',
                            data: products.map(p => p.quntity),
                            borderColor: '#36a2eb',
                            backgroundColor: 'rgba(54,162,235,0.2)',
                            tension: 0.3,
                        },
                        {
                            label: 'السعر',
                            data: products.map(p => p.price),
                            borderColor: '#ff6384',
                            backgroundColor: 'rgba(255,99,132,0.2)',
                            tension: 0.3,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                        title: {
                            display: true,
                            text: 'مقارنة إجمالية بين الأسعار والكميات',
                            font: { size: 16 }
                        }
                    }
                }
            });
        }
    });
</script>

@endsection
