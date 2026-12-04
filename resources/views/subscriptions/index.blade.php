@extends('layouts.app')

@section('title', 'الاشتراكات')

@section('content')

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

        <div>

            <p style="color:var(--muted)">
                إدارة اشتراكات المرضى
            </p>
        </div>

        <a
            href="{{ route('subscriptions.create') }}"
            class="btn"
        >
            + إضافة اشتراك
        </a>

    </div>

    @if(session('success'))

        <div class="alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="card">

        <div style="margin-bottom:20px">

            <input
                type="text"
                id="search"
                class="input"
                placeholder="بحث بالمريض أو الباقة..."
                value="{{ request('search') }}"
            >

        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>المريض</th>

                        <th>الباقة</th>

                        <th>القيمة</th>

                        <th>عدد الدفعات</th>

                        <th>الحالة</th>

                        <th width="140">
                            الإجراءات
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($subscriptions as $subscription)

                    <tr>

                        <td>
                            {{ $subscription->id }}
                        </td>

                        <td>
                            {{ $subscription->patient->name }}
                        </td>

                        <td>
                            {{ $subscription->package->name }}
                        </td>

                        <td>
                            {{ number_format($subscription->price,2) }}
                            ج.م
                        </td>

                        <td>
                            {{ $subscription->installments_count }}
                        </td>

                        <td>

                            @switch($subscription->status)

                                @case('active')
                                    نشط
                                    @break

                                @case('frozen')
                                    مجمد
                                    @break

                                @case('completed')
                                    مكتمل
                                    @break

                                @case('cancelled')
                                    ملغي
                                    @break

                                @case('refunded')
                                    مسترجع
                                    @break

                                @default
                                    {{ $subscription->status }}

                            @endswitch

                        </td>

                        <td>

                            <a
                                href="{{ route('subscriptions.show',$subscription) }}"
                                title="عرض"
                                class="action-icon"
                            >
                                <i class="bi bi-eye"></i>
                            </a>

                            <a
                                href="{{ route('subscriptions.edit',$subscription) }}"
                                title="تعديل"
                                class="action-icon"
                            >
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form
                                action="{{ route('subscriptions.destroy',$subscription) }}"
                                method="POST"
                                style="display:inline-block"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="action-btn"
                                    title="حذف"
                                    onclick="return confirm('حذف الاشتراك؟')"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="7"
                            style="text-align:center"
                        >
                            لا توجد اشتراكات
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div style="margin-top:20px">
            {{ $subscriptions->links() }}
        </div>

    </div>

</div>

<script>

let debounce;

document
    .getElementById('search')
    .addEventListener(
        'input',
        function () {

            clearTimeout(debounce);

            debounce = setTimeout(() => {

                let url =
                    new URL(
                        window.location.href
                    );

                if (this.value.trim()) {

                    url.searchParams.set(
                        'search',
                        this.value
                    );

                } else {

                    url.searchParams.delete(
                        'search'
                    );

                }

                window.location.href =
                    url.toString();

            }, 1000);

        }
    );

</script>

@endsection
